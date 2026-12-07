<?php

namespace App\Services;

use App\Enums\ContractStatus;
use App\Enums\UnitStatus;
use App\Exceptions\BusinessException;
use App\Exceptions\LeaseOverlapException;
use App\Helpers\NumberToWordsHelper;
use App\Helpers\StorageUploadHelper;
use App\Models\Admin;
use App\Models\Building;
use App\Models\Contract;
use App\Models\ContractImage;
use App\Models\ContractUnit;
use App\Models\PropertyManager;
use App\Models\Sale;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class ContractService
{
    /**
     * Lấy danh sách hợp đồng có phân trang và bộ lọc.
     */
    public function getContracts(array $filters, mixed $user = null, int $perPage = 15): LengthAwarePaginator
    {
        $query = Contract::query()->with([
            'building:id,building_code,name',
            'tenant:id,tenant_code,company_name,tax_code',
            'units:id,unit_code,name,area_sqm',
        ]);

        if (!empty($filters['building_id'])) {
            $query->where('building_id', $filters['building_id']);
        }

        if (!empty($filters['tenant_id'])) {
            $query->where('tenant_id', $filters['tenant_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['search'])) {
            $keyword = '%' . trim($filters['search']) . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('contract_number', 'like', $keyword)
                  ->orWhereHas('tenant', fn ($t) => $t->where('company_name', 'like', $keyword)->orWhere('tax_code', 'like', $keyword));
            });
        }

        // Phân quyền dữ liệu theo vai trò (Data Isolation)
        if ($user instanceof PropertyManager) {
            $assignedBuildingIds = $user->buildings()->pluck('buildings.id')->toArray();
            $query->whereIn('building_id', $assignedBuildingIds);
        } elseif ($user instanceof \App\Models\Accountant) {
            $assignedBuildingIds = $user->buildings()->pluck('buildings.id')->toArray();
            $query->whereIn('building_id', $assignedBuildingIds)
                  ->whereNotIn('status', [ContractStatus::DRAFT, ContractStatus::RESERVED]);
        } elseif ($user instanceof \App\Models\Sale) {
            $query->where('created_by_sales_id', $user->id)
                  ->where('status', ContractStatus::DRAFT);
        }

        return $query->orderByDesc('created_at')->paginate($perPage);
    }

    /**
     * Lấy chi tiết hợp đồng thuê văn phòng.
     */
    public function getContractDetail(string $id, mixed $user = null): Contract
    {
        $contract = Contract::with([
            'building',
            'tenant',
            'units',
            'contractUnits.unit',
            'images',
            'parentContract',
            'renewedContracts',
            'approvedByAdmin',
            'approvedByPm',
            'terminatedByAdmin',
            'terminatedByPm',
            'createdBySales',
        ])->findOrFail($id);

        if ($user instanceof PropertyManager) {
            $this->ensurePmAssignedToBuilding($user, $contract->building_id);
        } elseif ($user instanceof \App\Models\Accountant) {
            $this->ensureAccountantAssignedToBuilding($user, $contract->building_id);
            if (in_array($contract->status, [ContractStatus::DRAFT, ContractStatus::RESERVED], true)) {
                throw new BusinessException('Bộ phận Kế toán không có quyền xem hợp đồng dự thảo hoặc giữ chỗ chưa ký duyệt.', 403);
            }
        } elseif ($user instanceof \App\Models\Sale) {
            $this->ensureSaleAssignedToContract($user, $contract);
        }

        return $contract;
    }

    /**
     * Khởi tạo Hợp đồng thuê bản nháp (DRAFT).
     */
    public function createDraftContract(array $data, ?string $salesId = null, mixed $actor = null): Contract
    {
        return DB::transaction(function () use ($data, $salesId, $actor) {
            $building = Building::findOrFail($data['building_id']);
            $actor = $actor ?? auth('sanctum')->user() ?? auth()->user();

            // Kiểm tra phân quyền theo vai trò (RBAC):
            // - Admin / Super Admin: Có toàn quyền tạo hợp đồng cho mọi tòa nhà và mọi khách thuê
            // - Property Manager: Phải được phân công quản lý tòa nhà này
            // - Sales: Phải được phân công phụ trách tòa nhà này
            if ($actor instanceof Admin) {
                // Admin / Super Admin có quyền tối cao trên toàn hệ thống
            } elseif ($actor instanceof PropertyManager) {
                $this->ensurePmAssignedToBuilding($actor, $data['building_id']);
            } elseif ($actor instanceof Sale) {
                if (!$actor->buildings()->where('buildings.id', $data['building_id'])->exists()) {
                    throw new BusinessException('Bạn không được phân công phụ trách tòa nhà ' . $building->name . ' nên không thể tạo hợp đồng.', 403);
                }
            } elseif (!$actor && $salesId) {
                $sale = Sale::find($salesId);
                if ($sale && !$sale->buildings()->where('buildings.id', $data['building_id'])->exists()) {
                    throw new BusinessException('Bạn không được phân công phụ trách tòa nhà ' . $building->name . ' nên không thể tạo hợp đồng.', 403);
                }
            }

            // Bắt buộc hợp đồng phải có ít nhất 1 mặt bằng cho thuê
            if (empty($data['units']) || !is_array($data['units']) || count($data['units']) === 0) {
                throw new BusinessException('Hợp đồng phải có ít nhất một mặt bằng cho thuê.', 422);
            }

            $normalizedUnits = [];
            foreach ($data['units'] as $unitItem) {
                $normalizedUnits[$unitItem['unit_id']] = $unitItem;
            }
            $unitIds = array_keys($normalizedUnits);
            $startDate = Carbon::parse($data['start_date'])->toDateString();
            $endDate = Carbon::parse($data['end_date'])->toDateString();

            // Khóa bi quan hàng loạt theo thứ tự ID tăng dần & kiểm tra trùng lịch trong 1 câu SQL
            $this->lockAndCheckUnits($unitIds, $data['building_id']);
            $this->validateNoOverlap($unitIds, $startDate, $endDate);

            $contractNumber = $data['contract_number'] ?? $this->generateContractNumber($building->building_code);

            // Tính tổng diện tích một lần duy nhất để thỏa mãn constraint chk_contracts_area (total_leased_area_sqm > 0)
            $initialTotalArea = 0.0;
            foreach ($normalizedUnits as $unitItem) {
                $initialTotalArea += (float) ($unitItem['leased_area_sqm'] ?? 0.0);
            }
            if ($initialTotalArea <= 0.0) {
                $initialTotalArea = 1.0;
            }

            $contract = Contract::create([
                'contract_number' => $contractNumber,
                'building_id' => $data['building_id'],
                'tenant_id' => $data['tenant_id'],
                'created_by_sales_id' => ($actor instanceof Sale ? $actor->id : ($salesId ?? $data['created_by_sales_id'] ?? null)),
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'total_leased_area_sqm' => $initialTotalArea,
                'deposit_amount' => $data['deposit_amount'],
                'booking_deposit_amount' => 0.00,
                'payment_cycle_months' => $data['payment_cycle_months'] ?? config('leasing.default_payment_cycle', 1),
                'payment_due_day' => $data['payment_due_day'] ?? config('leasing.default_payment_due_day', 5),
                'late_fee_interest_percent' => $data['late_fee_interest_percent'] ?? 0.05,
                'annual_price_escalation_percent' => $data['annual_price_escalation_percent'] ?? 0.00,
                'status' => ContractStatus::DRAFT,
            ]);

            // Chèn hàng loạt danh sách mặt bằng trong 1 câu lệnh SQL duy nhất
            $now = now();
            $rows = [];
            foreach ($normalizedUnits as $unitData) {
                $rows[] = [
                    'contract_id' => $contract->id,
                    'unit_id' => $unitData['unit_id'],
                    'building_id' => $contract->building_id,
                    'leased_area_sqm' => (float) $unitData['leased_area_sqm'],
                    'agreed_rental_price_per_sqm' => (float) $unitData['agreed_rental_price_per_sqm'],
                    'agreed_service_fee_per_sqm' => (float) ($unitData['agreed_service_fee_per_sqm'] ?? 0.0),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            ContractUnit::insert($rows);

            $notif = app(NotificationService::class);
            $notif->notifyRole(
                \App\Enums\UserRole::ADMIN->value,
                'contract',
                'info',
                'Hợp đồng dự thảo mới',
                "Dự thảo {$contract->contract_number} chờ duyệt",
                "Tòa nhà: {$building->name}",
                (string) $contract->building_id,
                '/admin/contracts'
            );
            $notif->notifyBuildingManagers(
                (string) $contract->building_id,
                'contract',
                'info',
                'Hợp đồng dự thảo chờ ký',
                "Dự thảo {$contract->contract_number} chờ BQL ký duyệt",
                "Tòa nhà: {$building->name}",
                '/pm/contracts'
            );

            return $contract->load(['contractUnits.unit']);
        });
    }

    /**
     * Khởi tạo Hợp đồng Đặt cọc giữ chỗ tạm thời (Booking / RESERVED).
     */
    public function createBookingContract(array $data, ?string $salesId = null, mixed $actor = null): Contract
    {
        return DB::transaction(function () use ($data, $salesId, $actor) {
            $building = Building::findOrFail($data['building_id']);
            $actor = $actor ?? auth('sanctum')->user() ?? auth()->user();

            // Kiểm tra phân quyền theo vai trò (RBAC):
            // - Admin / Super Admin: Có toàn quyền đặt cọc giữ chỗ cho mọi tòa nhà và mọi khách thuê
            // - Property Manager: Phải được phân công quản lý tòa nhà này
            // - Sales: Phải được phân công phụ trách tòa nhà này
            if ($actor instanceof Admin) {
                // Admin / Super Admin có quyền tối cao trên toàn hệ thống
            } elseif ($actor instanceof PropertyManager) {
                $this->ensurePmAssignedToBuilding($actor, $data['building_id']);
            } elseif ($actor instanceof Sale) {
                if (!$actor->buildings()->where('buildings.id', $data['building_id'])->exists()) {
                    throw new BusinessException('Bạn không được phân công phụ trách tòa nhà ' . $building->name . ' nên không thể đặt cọc giữ chỗ.', 403);
                }
            } elseif (!$actor && $salesId) {
                $sale = Sale::find($salesId);
                if ($sale && !$sale->buildings()->where('buildings.id', $data['building_id'])->exists()) {
                    throw new BusinessException('Bạn không được phân công phụ trách tòa nhà ' . $building->name . ' nên không thể đặt cọc giữ chỗ.', 403);
                }
            }

            if (empty($data['units']) || !is_array($data['units']) || count($data['units']) === 0) {
                throw new BusinessException('Hợp đồng giữ chỗ phải có ít nhất một mặt bằng.', 422);
            }

            $normalizedUnits = [];
            foreach ($data['units'] as $unitItem) {
                $normalizedUnits[$unitItem['unit_id']] = $unitItem;
            }
            $unitIds = array_keys($normalizedUnits);
            $startDate = Carbon::parse($data['start_date'])->toDateString();
            $endDate = Carbon::parse($data['end_date'])->toDateString();

            // Khóa bi quan hàng loạt theo thứ tự ID tăng dần & kiểm tra trùng lịch trong 1 câu SQL
            $this->lockAndCheckUnits($unitIds, $data['building_id']);
            $this->validateNoOverlap($unitIds, $startDate, $endDate);

            $contractNumber = $data['contract_number'] ?? $this->generateContractNumber($building->building_code, 'BOOKING');

            // Tính tổng diện tích một lần duy nhất để thỏa mãn constraint chk_contracts_area (total_leased_area_sqm > 0)
            $initialTotalArea = 0.0;
            foreach ($normalizedUnits as $unitItem) {
                $initialTotalArea += (float) ($unitItem['leased_area_sqm'] ?? 0.0);
            }
            if ($initialTotalArea <= 0.0) {
                $initialTotalArea = 1.0;
            }

            $contract = Contract::create([
                'contract_number' => $contractNumber,
                'building_id' => $data['building_id'],
                'tenant_id' => $data['tenant_id'],
                'created_by_sales_id' => ($actor instanceof Sale ? $actor->id : ($salesId ?? $data['created_by_sales_id'] ?? null)),
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'total_leased_area_sqm' => $initialTotalArea,
                'deposit_amount' => $data['deposit_amount'] ?? $data['booking_deposit_amount'],
                'booking_deposit_amount' => $data['booking_deposit_amount'],
                'reservation_expires_at' => $data['reservation_expires_at'],
                'payment_cycle_months' => $data['payment_cycle_months'] ?? config('leasing.default_payment_cycle', 1),
                'payment_due_day' => $data['payment_due_day'] ?? config('leasing.default_payment_due_day', 5),
                'late_fee_interest_percent' => $data['late_fee_interest_percent'] ?? 0.05,
                'annual_price_escalation_percent' => $data['annual_price_escalation_percent'] ?? 0.00,
                'status' => ContractStatus::RESERVED,
            ]);

            // Chèn hàng loạt mặt bằng và chuyển trạng thái phòng sang RESERVED bằng 1 câu SQL
            $now = now();
            $rows = [];
            foreach ($normalizedUnits as $unitData) {
                $rows[] = [
                    'contract_id' => $contract->id,
                    'unit_id' => $unitData['unit_id'],
                    'building_id' => $contract->building_id,
                    'leased_area_sqm' => (float) $unitData['leased_area_sqm'],
                    'agreed_rental_price_per_sqm' => (float) $unitData['agreed_rental_price_per_sqm'],
                    'agreed_service_fee_per_sqm' => (float) ($unitData['agreed_service_fee_per_sqm'] ?? 0.0),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            ContractUnit::insert($rows);

            Unit::whereIn('id', $unitIds)->update([
                'status' => UnitStatus::RESERVED,
                'last_status_changed_at' => $now,
            ]);

            $notif = app(NotificationService::class);
            $notif->notifyRole(
                \App\Enums\UserRole::ADMIN->value,
                'contract',
                'info',
                'Giữ chỗ mới (Booking)',
                "HĐ giữ chỗ {$contract->contract_number} vừa được lập",
                "Tòa nhà: {$building->name}",
                (string) $contract->building_id,
                '/admin/contracts'
            );
            $notif->notifyBuildingManagers(
                (string) $contract->building_id,
                'contract',
                'info',
                'Giữ chỗ sàn mới',
                "HĐ giữ chỗ {$contract->contract_number} vừa khóa mặt bằng",
                "Tòa nhà: {$building->name}",
                '/pm/contracts'
            );

            return $contract->load(['contractUnits.unit']);
        });
    }

    /**
     * Cập nhật điều khoản hợp đồng khi còn ở dạng DRAFT hoặc RESERVED.
     */
    public function updateDraftContract(Contract $contract, array $data): Contract
    {
        if (!in_array($contract->status, [ContractStatus::DRAFT, ContractStatus::RESERVED])) {
            throw new BusinessException('Tuyệt đối cấm sửa hợp đồng đã được phê duyệt hoặc có hiệu lực pháp lý.', 403);
        }

        return DB::transaction(function () use ($contract, $data) {
            $startDate = isset($data['start_date'])
                ? Carbon::parse($data['start_date'])->toDateString()
                : $contract->start_date->toDateString();
            $endDate = isset($data['end_date'])
                ? Carbon::parse($data['end_date'])->toDateString()
                : $contract->end_date->toDateString();

            $contractFields = collect($data)->except(['units'])->toArray();

            // Nếu cập nhật danh sách mặt bằng (hỗ trợ nhiều mặt bằng)
            if (isset($data['units'])) {
                if (!is_array($data['units']) || count($data['units']) === 0) {
                    throw new BusinessException('Hợp đồng phải có ít nhất một mặt bằng cho thuê.', 422);
                }

                $normalizedUnits = [];
                foreach ($data['units'] as $unitData) {
                    $normalizedUnits[$unitData['unit_id']] = $unitData;
                }
                $newUnitIds = array_keys($normalizedUnits);

                // Khóa bi quan & kiểm tra trùng lịch đúng 1 lần duy nhất cho toàn bộ danh sách mặt bằng mới
                $this->lockAndCheckUnits($newUnitIds, $contract->building_id);
                $this->validateNoOverlap($newUnitIds, $startDate, $endDate, $contract->id);

                $now = now();

                // Giải phóng trạng thái các mặt bằng cũ bị loại khỏi hợp đồng giữ chỗ
                if ($contract->status === ContractStatus::RESERVED) {
                    $removedUnitIds = $contract->contractUnits()->whereNotIn('unit_id', $newUnitIds)->pluck('unit_id')->all();
                    if (!empty($removedUnitIds)) {
                        Unit::whereIn('id', $removedUnitIds)
                            ->where('status', UnitStatus::RESERVED)
                            ->update([
                                'status' => UnitStatus::AVAILABLE,
                                'last_status_changed_at' => $now,
                            ]);
                    }
                }

                // Làm mới danh sách mặt bằng chi tiết bằng 1 lệnh delete + 1 lệnh bulk insert
                $contract->contractUnits()->delete();

                $rows = [];
                $totalArea = 0.0;
                foreach ($normalizedUnits as $unitData) {
                    $area = (float) $unitData['leased_area_sqm'];
                    $totalArea += $area;
                    $rows[] = [
                        'contract_id' => $contract->id,
                        'unit_id' => $unitData['unit_id'],
                        'building_id' => $contract->building_id,
                        'leased_area_sqm' => $area,
                        'agreed_rental_price_per_sqm' => (float) $unitData['agreed_rental_price_per_sqm'],
                        'agreed_service_fee_per_sqm' => (float) ($unitData['agreed_service_fee_per_sqm'] ?? 0.0),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
                ContractUnit::insert($rows);

                if ($contract->status === ContractStatus::RESERVED) {
                    Unit::whereIn('id', $newUnitIds)->update([
                        'status' => UnitStatus::RESERVED,
                        'last_status_changed_at' => $now,
                    ]);
                }

                if ($totalArea > 0) {
                    $contractFields['total_leased_area_sqm'] = $totalArea;
                }
            } elseif ($startDate !== $contract->start_date->toDateString() || $endDate !== $contract->end_date->toDateString()) {
                // Nếu thay đổi ngày nhưng giữ nguyên danh sách phòng, khóa và kiểm tra xung đột lịch trong 1 câu SQL
                $assignedUnitIds = $contract->contractUnits()->pluck('unit_id')->all();
                if (!empty($assignedUnitIds)) {
                    $this->lockAndCheckUnits($assignedUnitIds, $contract->building_id, false);
                    $this->validateNoOverlap($assignedUnitIds, $startDate, $endDate, $contract->id);
                }
            }

            if (!empty($contractFields)) {
                $contract->update($contractFields);
            }

            $notif = app(NotificationService::class);
            $code = $contract->contract_number ?? 'HĐ';
            $notif->notifyRole(\App\Enums\UserRole::ADMIN->value, 'contract', 'info', 'Cập nhật HĐ', "Hợp đồng dự thảo {$code} vừa được cập nhật", 'Kiểm tra lại thông số trước khi duyệt', (string) $contract->building_id, '/admin/contracts');
            if ($contract->created_by_sales_id) {
                $notif->notifyUser(\App\Enums\UserRole::SALES->value, (string) $contract->created_by_sales_id, 'contract', 'info', 'Cập nhật HĐ', "Hợp đồng dự thảo {$code} vừa được chỉnh sửa", 'Kiểm tra lại thông số hợp đồng', (string) $contract->building_id, '/sales/contracts');
            }

            return $contract->unsetRelation('contractUnits')->unsetRelation('units')->load(['contractUnits.unit']);
        });
    }

    /**
     * Hủy bỏ / Xóa hợp đồng bản nháp hoặc giữ chỗ.
     */
    public function deleteDraftContract(Contract $contract, mixed $user = null): void
    {
        if (!in_array($contract->status, [ContractStatus::DRAFT, ContractStatus::RESERVED])) {
            throw new BusinessException('Tuyệt đối cấm xóa hợp đồng đã được phê duyệt hoặc có hiệu lực pháp lý.', 403);
        }

        $oldStatus = $contract->status instanceof \BackedEnum ? $contract->status->value : (string) $contract->status;
        $contractClone = clone $contract;

        DB::transaction(function () use ($contract) {
            $unitIds = $contract->contractUnits()->pluck('unit_id')->toArray();

            // Nếu là hợp đồng giữ chỗ, giải phóng các mặt bằng về AVAILABLE
            if ($contract->status === ContractStatus::RESERVED) {
                Unit::whereIn('id', $unitIds)
                    ->where('status', UnitStatus::RESERVED)
                    ->update(['status' => UnitStatus::AVAILABLE]);
            }

            $contract->contractUnits()->delete();
            $contract->delete();
        });

        try {
            \App\Events\ContractStatusChangedEvent::dispatch(
                $contractClone,
                'REJECTED',
                $oldStatus,
                'CANCELLED',
                $user
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Broadcast realtime ContractStatusChangedEvent (reject/delete) failed: ' . $e->getMessage());
        }
    }

    /**
     * Gắn mặt bằng vào Hợp đồng với KHÓA BI QUAN (Pessimistic Lock) & CHỐNG TRÙNG LỊCH THUÊ.
     */
    public function attachUnitToContract(
        Contract $contract,
        string $unitId,
        float $leasedArea,
        float $rentalPrice,
        float $serviceFee = 0.0
    ): ContractUnit {
        return DB::transaction(function () use ($contract, $unitId, $leasedArea, $rentalPrice, $serviceFee) {
            // 1. Khóa bi quan hàng bản ghi Unit để serialize các request chốt phòng đồng thời
            $unit = Unit::where('id', $unitId)->lockForUpdate()->firstOrFail();

            if ($unit->building_id !== $contract->building_id) {
                throw new BusinessException('Mặt bằng không thuộc tòa nhà của hợp đồng này.', 422);
            }

            if ($unit->status === UnitStatus::MAINTENANCE) {
                throw new BusinessException(sprintf('Mặt bằng %s đang trong quá trình bảo trì kỹ thuật, tạm thời không thể đưa vào hợp đồng.', $unit->unit_code), 422);
            }

            // 2. Thuật toán kiểm tra giao thoa thời gian (StartA <= EndB && EndA >= StartB)
            $this->validateNoOverlap(
                $unit->id,
                $contract->start_date->toDateString(),
                $contract->end_date->toDateString(),
                $contract->id
            );

            // 3. Tạo hoặc cập nhật bản ghi contract_units
            $contractUnit = ContractUnit::updateOrCreate(
                [
                    'contract_id' => $contract->id,
                    'unit_id' => $unit->id,
                ],
                [
                    'building_id' => $contract->building_id,
                    'leased_area_sqm' => $leasedArea,
                    'agreed_rental_price_per_sqm' => $rentalPrice,
                    'agreed_service_fee_per_sqm' => $serviceFee,
                ]
            );

            // 4. Nếu hợp đồng là RESERVED, đổi trạng thái phòng sang RESERVED
            if ($contract->status === ContractStatus::RESERVED) {
                $unit->update(['status' => UnitStatus::RESERVED]);
            }

            // 5. Cập nhật lại tổng diện tích sàn thuê của hợp đồng
            $totalArea = $contract->contractUnits()->sum('leased_area_sqm');
            $contract->update(['total_leased_area_sqm' => $totalArea]);

            $notif = app(NotificationService::class);
            $code = $contract->contract_number ?? 'HĐ';
            $notif->notifyRole(\App\Enums\UserRole::ADMIN->value, 'contract', 'info', 'Gắn sàn vào HĐ', "Đã gắn sàn {$unit->unit_code} vào {$code}", "Diện tích thuê: {$leasedArea} m²", (string) $contract->building_id, '/admin/contracts');
            $notif->notifyBuildingManagers((string) $contract->building_id, 'contract', 'info', 'Gắn sàn vào HĐ', "Sàn {$unit->unit_code} vừa được gán vào {$code}", "Diện tích thuê: {$leasedArea} m²", '/pm/contracts');

            return $contractUnit;
        });
    }

    /**
     * Gỡ mặt bằng khỏi hợp đồng nháp.
     */
    public function detachUnitFromContract(Contract $contract, string $unitId): void
    {
        if (!in_array($contract->status, [ContractStatus::DRAFT, ContractStatus::RESERVED])) {
            throw new BusinessException('Chỉ có thể gỡ mặt bằng khi hợp đồng ở trạng thái Dự thảo hoặc Giữ chỗ.', 422);
        }

        DB::transaction(function () use ($contract, $unitId) {
            $unit = Unit::where('id', $unitId)->lockForUpdate()->firstOrFail();

            if ($contract->status !== ContractStatus::DRAFT && $contract->contractUnits()->count() <= 1) {
                throw new BusinessException('Không thể gỡ bỏ mặt bằng duy nhất trên hợp đồng đã ký kết.', 422);
            }

            $contract->contractUnits()->where('unit_id', $unit->id)->delete();

            if ($contract->status === ContractStatus::RESERVED && $unit->status === UnitStatus::RESERVED) {
                $unit->update(['status' => UnitStatus::AVAILABLE]);
            }

            $totalArea = (float) $contract->contractUnits()->sum('leased_area_sqm');
            $contract->update(['total_leased_area_sqm' => $totalArea]);

            $notif = app(NotificationService::class);
            $code = $contract->contract_number ?? 'HĐ';
            $notif->notifyRole(\App\Enums\UserRole::ADMIN->value, 'contract', 'warning', 'Gỡ sàn khỏi HĐ', "Đã gỡ sàn {$unit->unit_code} khỏi {$code}", 'Tổng diện tích thuê đã được tính lại', (string) $contract->building_id, '/admin/contracts');
            $notif->notifyBuildingManagers((string) $contract->building_id, 'contract', 'warning', 'Gỡ sàn khỏi HĐ', "Sàn {$unit->unit_code} đã được gỡ khỏi {$code}", 'Kiểm tra trạng thái mặt bằng', '/pm/contracts');
        });
    }

    /**
     * Ký duyệt & Kích hoạt hợp đồng chính thức (Sign).
     * Phân quyền: Admin hoặc Property Manager phụ trách tòa nhà.
     */
    public function signContract(Contract $contract, mixed $user): Contract
    {
        // Cơ chế Idempotent: Nếu hợp đồng đã ACTIVE do chính người dùng này duyệt trước đó (chống lỗi do nhấp đúp / trùng request), trả về luôn thành công
        $isAlreadyApprovedByCurrentUser = $contract->status === ContractStatus::ACTIVE && (
            ($user instanceof Admin && $contract->approved_by_admin_id === $user->id) ||
            ($user instanceof PropertyManager && $contract->approved_by_pm_id === $user->id)
        );

        if ($isAlreadyApprovedByCurrentUser) {
            return $contract->fresh(['contractUnits.unit', 'building', 'tenant']);
        }

        if (!in_array($contract->status, [ContractStatus::DRAFT, ContractStatus::RESERVED])) {
            throw new BusinessException('Hợp đồng đã được duyệt ký hoặc đang ở trạng thái không thể kích hoạt.', 422);
        }

        if ($contract->contractUnits()->count() === 0) {
            throw new BusinessException('Hợp đồng phải có ít nhất một mặt bằng văn phòng được gán trước khi ký duyệt.', 422);
        }

        if ($user instanceof PropertyManager) {
            $this->ensurePmAssignedToBuilding($user, $contract->building_id);
        } elseif ($user instanceof \App\Models\Accountant) {
            $this->ensureAccountantAssignedToBuilding($user, $contract->building_id);
            if (in_array($contract->status, [ContractStatus::DRAFT, ContractStatus::RESERVED], true)) {
                throw new BusinessException('Bộ phận Kế toán không có quyền xem hợp đồng dự thảo hoặc giữ chỗ chưa ký duyệt.', 403);
            }
        } elseif ($user instanceof \App\Models\Sale) {
            $this->ensureSaleAssignedToContract($user, $contract);
        }

        $signedContract = DB::transaction(function () use ($contract, $user) {
            $updateData = [
                'status' => ContractStatus::ACTIVE,
                'signed_date' => now()->toDateString(),
            ];

            if ($user instanceof Admin) {
                $updateData['approved_by_admin_id'] = $user->id;
                $updateData['approved_by_pm_id'] = null;
            } elseif ($user instanceof PropertyManager) {
                $updateData['approved_by_pm_id'] = $user->id;
                $updateData['approved_by_admin_id'] = null;
            }

            $contract->update($updateData);

            // Đổi toàn bộ mặt bằng trong hợp đồng sang LEASED (Đang cho thuê)
            $unitIds = $contract->contractUnits()->pluck('unit_id')->toArray();
            Unit::whereIn('id', $unitIds)->update([
                'status' => UnitStatus::LEASED,
                'last_status_changed_at' => now(),
            ]);

            // Tự động kích hoạt tài khoản Tenant Portal & cấp mật khẩu ngẫu nhiên an toàn nếu là lần đầu
            $tenant = $contract->tenant;
            $plainPassword = null;

            if ($tenant && ($tenant->last_login_at === null || $tenant->initial_password_issued_at === null)) {
                $plainPassword = \App\Helpers\PasswordHelper::generateSecurePassword(10);
                $tenant->update([
                    'password' => $plainPassword,
                    'status' => 'ACTIVE',
                    'must_change_password' => true,
                    'initial_password_issued_at' => now(),
                ]);
            }

            $freshContract = $contract->fresh(['contractUnits.unit', 'building', 'tenant']);

            // Gắn thông tin tài khoản vào model để UI Livewire / API hiển thị One-Time Modal
            if ($plainPassword && $tenant) {
                $freshContract->tenant_credential_issued = [
                    'company_name' => $tenant->company_name,
                    'tenant_code' => $tenant->tenant_code,
                    'login_email' => $tenant->login_email,
                    'billing_email' => $tenant->billing_email,
                    'password' => $plainPassword,
                    'building_name' => $freshContract->building?->name,
                    'contract_number' => $freshContract->contract_number,
                ];
            }

            return $freshContract;
        });

        // Gửi email bàn giao tài khoản sau khi DB commit thành công (không làm lỗi 500 nếu SMTP lỗi)
        if (!empty($signedContract->tenant_credential_issued['password']) && $signedContract->tenant) {
            app(NotificationService::class)->sendSafely(
                $signedContract->tenant,
                new \App\Notifications\Tenant\TenantCredentialNotification(
                    $signedContract,
                    $signedContract->tenant_credential_issued['password']
                ),
                'TenantCredentialNotification'
            );
        }

        try {
            \App\Events\ContractStatusChangedEvent::dispatch(
                $signedContract,
                'SIGNED',
                \App\Enums\ContractStatus::DRAFT->value,
                \App\Enums\ContractStatus::ACTIVE->value,
                $user
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Broadcast realtime ContractStatusChangedEvent (sign) failed: ' . $e->getMessage());
        }

        return $signedContract;
    }

    /**
     * Lập phụ lục gia hạn hợp đồng (Contract Renewal) bằng cách TẠO BẢN GHI MỚI liên kết parent_contract_id.
     */
    public function renewContract(Contract $oldContract, array $data, mixed $user): Contract
    {
        $newEndDate = $data['new_end_date'];

        // Idempotency Guard: Nếu hợp đồng cũ đã chuyển sang RENEWED trước đó (do request retry hoặc duplicate submit)
        if ($oldContract->status === ContractStatus::RENEWED) {
            $existingRenewedContract = Contract::where('parent_contract_id', $oldContract->id)
                ->where('end_date', $newEndDate)
                ->latest()
                ->first();

            if ($existingRenewedContract) {
                return $existingRenewedContract->load(['contractUnits.unit', 'parentContract']);
            }
        }

        if (!in_array($oldContract->status, [ContractStatus::ACTIVE, ContractStatus::EXPIRING_SOON])) {
            throw new BusinessException('Chỉ có thể gia hạn hợp đồng đang có hiệu lực hoặc sắp hết hạn.', 422);
        }

        if ($user instanceof PropertyManager) {
            $this->ensurePmAssignedToBuilding($user, $oldContract->building_id);
        }

        $newEndDate = $data['new_end_date'];
        if ($newEndDate <= $oldContract->end_date->toDateString()) {
            throw new BusinessException('Ngày kết thúc mới cho chu kỳ gia hạn phải lớn hơn ngày kết thúc hiện tại.', 422);
        }

        $cycleStartDate = Carbon::parse($oldContract->end_date)->addDay()->toDateString();

        $newContract = DB::transaction(function () use ($oldContract, $data, $user, $cycleStartDate, $newEndDate) {
            // 1. Khóa bi quan và kiểm tra giao thoa thời gian chu kỳ mới cho toàn bộ mặt bằng trong 1 câu SQL
            $oldContract->loadMissing('contractUnits');
            $units = $oldContract->contractUnits;
            $unitIds = $units->pluck('unit_id')->all();

            if (!empty($unitIds)) {
                $this->lockAndCheckUnits($unitIds, $oldContract->building_id, false);
                $this->validateNoOverlap($unitIds, $cycleStartDate, $newEndDate, $oldContract->id);
            }

            // 2. Chuyển hợp đồng cũ sang RENEWED
            $oldContract->update(['status' => ContractStatus::RENEWED]);

            // 3. Khởi tạo hợp đồng chu kỳ 2 (mới) kế thừa thông tin
            $escalation = (float) ($data['annual_price_escalation_percent'] ?? 0.00);
            $newContractNumber = $data['contract_number'] ?? ($oldContract->contract_number . '-PL01');

            $newContractData = [
                'contract_number' => $newContractNumber,
                'parent_contract_id' => $oldContract->id,
                'building_id' => $oldContract->building_id,
                'tenant_id' => $oldContract->tenant_id,
                'created_by_sales_id' => $oldContract->created_by_sales_id,
                'signed_date' => now()->toDateString(),
                'start_date' => $cycleStartDate,
                'end_date' => $newEndDate,
                'total_leased_area_sqm' => $oldContract->total_leased_area_sqm,
                'deposit_amount' => $data['deposit_amount'] ?? $oldContract->deposit_amount,
                'payment_cycle_months' => $oldContract->payment_cycle_months,
                'payment_due_day' => $oldContract->payment_due_day,
                'late_fee_interest_percent' => $oldContract->late_fee_interest_percent,
                'annual_price_escalation_percent' => $escalation,
                'status' => ContractStatus::ACTIVE,
            ];

            if ($user instanceof Admin) {
                $newContractData['approved_by_admin_id'] = $user->id;
            } elseif ($user instanceof PropertyManager) {
                $newContractData['approved_by_pm_id'] = $user->id;
            }

            $newContract = Contract::create($newContractData);

            // 4. Sao chép hàng loạt các mặt bằng sang hợp đồng mới kèm điều chỉnh giá theo biên độ leo thang
            if ($units->isNotEmpty()) {
                $now = now();
                $rows = [];
                foreach ($units as $cu) {
                    $rows[] = [
                        'contract_id' => $newContract->id,
                        'unit_id' => $cu->unit_id,
                        'building_id' => $newContract->building_id,
                        'leased_area_sqm' => (float) $cu->leased_area_sqm,
                        'agreed_rental_price_per_sqm' => round((float) $cu->agreed_rental_price_per_sqm * (1 + $escalation / 100), 2),
                        'agreed_service_fee_per_sqm' => (float) $cu->agreed_service_fee_per_sqm,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
                ContractUnit::insert($rows);

                // 5. Đổi trạng thái các mặt bằng về LEASED
                Unit::whereIn('id', $unitIds)->update([
                    'status' => UnitStatus::LEASED,
                    'last_status_changed_at' => $now,
                ]);
            }

            return $newContract->load(['contractUnits.unit', 'parentContract']);
        });

        try {
            \App\Events\ContractStatusChangedEvent::dispatch(
                $newContract,
                'RENEWED',
                $oldContract->status instanceof \BackedEnum ? $oldContract->status->value : (string) $oldContract->status,
                \App\Enums\ContractStatus::ACTIVE->value,
                $user
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Broadcast realtime ContractStatusChangedEvent (renew) failed: ' . $e->getMessage());
        }

        return $newContract;
    }

    /**
     * Thanh lý hợp đồng & Phân định tiền cọc (Terminate).
     * Phân quyền: Chỉ Property Manager phụ trách tòa nhà.
     */
    public function terminateContract(Contract $contract, array $data, mixed $user): Contract
    {
        if (!($user instanceof PropertyManager)) {
            throw new BusinessException('Chỉ Ban quản lý tòa nhà (PM) phụ trách mới có quyền thực hiện thanh lý hợp đồng.', 403);
        }

        $this->ensurePmAssignedToBuilding($user, $contract->building_id);

        // Idempotency Guard: Nếu hợp đồng đã thanh lý trước đó (do request retry hoặc duplicate submit)
        if ($contract->status === ContractStatus::TERMINATED) {
            return $contract->fresh(['contractUnits.unit', 'building', 'tenant']);
        }

        if (!in_array($contract->status, [ContractStatus::ACTIVE, ContractStatus::EXPIRING_SOON, ContractStatus::EXPIRED])) {
            throw new BusinessException('Chỉ có thể thanh lý hợp đồng đang hiệu lực, sắp hết hạn hoặc đã hết hạn chờ quyết toán.', 422);
        }

        $terminatedAt = $data['terminated_at'] ?? now()->toDateString();
        if ($contract->start_date && $terminatedAt < $contract->start_date->toDateString()) {
            throw new BusinessException('Ngày thanh lý không được nhỏ hơn ngày bắt đầu hiệu lực của hợp đồng.', 422);
        }

        $refund = (float) $data['refund_deposit_amount'];
        $penalty = (float) $data['penalty_deposit_amount'];
        $deposit = (float) $contract->deposit_amount;

        if (round($refund + $penalty, 2) > round($deposit, 2)) {
            throw new BusinessException(sprintf('Tổng tiền cọc hoàn lại (%s) và tiền phạt vi phạm (%s) không được vượt quá số tiền cọc ban đầu (%s).', number_format($refund), number_format($penalty), number_format($deposit)), 422);
        }

        $releaseStatus = ($data['release_unit_status'] ?? 'AVAILABLE') === 'MAINTENANCE'
            ? UnitStatus::MAINTENANCE
            : UnitStatus::AVAILABLE;

        $oldStatus = $contract->status instanceof \BackedEnum ? $contract->status->value : (string) $contract->status;

        $terminatedContract = DB::transaction(function () use ($contract, $data, $user, $terminatedAt, $refund, $penalty, $releaseStatus) {
            $updateData = [
                'status' => ContractStatus::TERMINATED,
                'terminated_at' => $terminatedAt,
                'termination_note' => $data['termination_note'],
                'refund_deposit_amount' => $refund,
                'penalty_deposit_amount' => $penalty,
                'terminated_by_pm_id' => $user->id,
                'terminated_by_admin_id' => null,
            ];

            $contract->update($updateData);

            // Tự động giải phóng toàn bộ các mặt bằng trong hợp đồng về AVAILABLE hoặc MAINTENANCE
            $unitIds = $contract->contractUnits()->pluck('unit_id')->toArray();
            if (!empty($unitIds)) {
                Unit::whereIn('id', $unitIds)->update([
                    'status' => $releaseStatus,
                    'last_status_changed_at' => now(),
                ]);
            }

            return $contract->fresh(['contractUnits.unit', 'building', 'tenant']);
        });

        try {
            \App\Events\ContractStatusChangedEvent::dispatch(
                $terminatedContract,
                'TERMINATED',
                $oldStatus,
                \App\Enums\ContractStatus::TERMINATED->value,
                $user
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Broadcast realtime ContractStatusChangedEvent (terminate) failed: ' . $e->getMessage());
        }

        return $terminatedContract;
    }

    /**
     * Lập và lưu Biên bản bàn giao mặt bằng (Handover Minutes).
     * Phân quyền: Chỉ Property Manager phụ trách tòa nhà.
     */
    public function recordHandover(Contract $contract, array $data, ?UploadedFile $file, mixed $user): Contract
    {
        if (!($user instanceof PropertyManager)) {
            throw new BusinessException('Chỉ Ban quản lý tòa nhà (PM) phụ trách mới có quyền lập biên bản bàn giao mặt bằng.', 403);
        }

        $this->ensurePmAssignedToBuilding($user, $contract->building_id);

        if (!in_array($contract->status, [ContractStatus::ACTIVE, ContractStatus::EXPIRING_SOON, ContractStatus::EXPIRED, ContractStatus::TERMINATED])) {
            throw new BusinessException('Chỉ có thể lập biên bản bàn giao cho hợp đồng đã kích hoạt hoặc đã kết thúc.', 422);
        }

        if ($file instanceof UploadedFile) {
            $this->uploadContractFiles($contract, $file, 'HANDOVER_MINUTES');
        }

        $handoverSummary = sprintf(
            '[BÀN GIAO %s | %s] %s',
            $data['handover_date'],
            $data['handover_condition'],
            trim((string) ($data['handover_notes'] ?? 'Đã kiểm tra và bàn giao hiện trạng mặt bằng.'))
        );

        $existingNote = trim((string) ($contract->termination_note ?? ''));
        $newNote = $existingNote !== '' ? ($existingNote . "\n" . $handoverSummary) : $handoverSummary;
        $contract->update([
            'termination_note' => Str::limit($newNote, 500, ''),
        ]);

        return $contract->fresh(['contractUnits.unit', 'images', 'building', 'tenant']);
    }

    /**
     * Tải lên các tệp scan hợp đồng, biên bản bàn giao, phụ lục vào Private Bucket.
     */
    public function uploadContractFiles(Contract $contract, mixed $files, string $documentType = 'SIGNED_CONTRACT_SCAN'): array
    {
        $uploadedRecords = [];
        $files = is_array($files) ? $files : [$files];

        $items = [];
        foreach ($files as $index => $file) {
            if (!$file instanceof UploadedFile) {
                continue;
            }
            $storedName = 'contract_' . $contract->id . '_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $items[$index] = [
                'file' => $file,
                'path' => "contracts/{$contract->id}/{$storedName}",
                'fallback_dir' => "contracts/{$contract->id}",
                'filename' => $storedName,
            ];
        }

        $uploadResults = StorageUploadHelper::uploadBatch($items, 'supabase_private', 'local', 'private');

        foreach ($uploadResults as $result) {
            $path = $result['path'];
            $imageRecord = ContractImage::create([
                'contract_id' => $contract->id,
                'image_url' => $path,
                'file_name' => $result['original_name'],
                'document_type' => $documentType,
            ]);

            // Nếu là bản scan hợp đồng chính hoặc biên bản bàn giao, cập nhật đường dẫn trên hợp đồng
            if ($documentType === 'SIGNED_CONTRACT_SCAN' && empty($contract->contract_pdf_private_path)) {
                $contract->update(['contract_pdf_private_path' => $path]);
            } elseif ($documentType === 'HANDOVER_MINUTES') {
                $contract->update(['handover_minutes_private_path' => $path]);
            }

            $uploadedRecords[] = $imageRecord;
        }

        if (!empty($uploadedRecords)) {
            $notif = app(NotificationService::class);
            $code = $contract->contract_number ?? 'HĐ';
            $countFiles = count($uploadedRecords);
            $notif->notifyRole(\App\Enums\UserRole::ADMIN->value, 'contract', 'success', 'Tài liệu HĐ', "Đã tải lên {$countFiles} tệp hồ sơ cho {$code}", "Loại chứng từ: {$documentType}", (string) $contract->building_id, '/admin/contracts');
            $notif->notifyBuildingManagers((string) $contract->building_id, 'contract', 'info', 'Tài liệu HĐ', "Hồ sơ {$code} vừa bổ sung {$countFiles} tệp đính kèm", "Loại chứng từ: {$documentType}", '/pm/contracts');
            if ($contract->tenant_id) {
                $notif->notifyUser(\App\Enums\UserRole::TENANT->value, (string) $contract->tenant_id, 'contract', 'info', 'Tài liệu HĐ', "Hợp đồng {$code} vừa cập nhật tài liệu đính kèm", 'Quý khách có thể xem và tải xuống trong Cổng Khách Thuê', (string) $contract->building_id, '/tenant/portal?tab=workspace');
            }
        }

        return $uploadedRecords;
    }

    /**
     * Sinh Signed URL tạm thời tải file scan hợp đồng.
     */
    public function generateFileDownloadUrl(Contract $contract, int $fileId, ?int $expirationMinutes = null): string
    {
        $file = $contract->images()->findOrFail($fileId);
        $ttl = $expirationMinutes ?? (int) env('SUPABASE_SIGNED_URL_EXPIRATION', 10);
        $path = $file->image_url;

        // Ưu tiên sinh Temporary URL từ Supabase Private Storage nếu có cấu hình
        if (!empty(config('filesystems.disks.supabase_private.key'))) {
            try {
                return Storage::disk('supabase_private')->temporaryUrl(
                    $path,
                    now()->addMinutes($ttl)
                );
            } catch (\Throwable $e) {
                Log::warning("Supabase temporaryUrl failed, fallback to local/signed route: " . $e->getMessage());
            }
        }

        // Fallback cho môi trường local storage hoặc route ký số
        try {
            return Storage::disk('local')->temporaryUrl(
                $path,
                now()->addMinutes($ttl)
            );
        } catch (\Throwable $e) {
            return URL::temporarySignedRoute(
                'v1.admin.contracts.downloadFile',
                now()->addMinutes($ttl),
                ['id' => $contract->id, 'fileId' => $file->id]
            );
        }
    }

    /**
     * Khóa bi quan danh sách mặt bằng theo thứ tự định danh tăng dần (chống Deadlock chéo)
     * và kiểm tra ràng buộc thuộc tòa nhà, trạng thái bảo trì.
     *
     * @param array<int, string> $unitIds
     * @param string $buildingId
     * @param bool $checkMaintenance
     * @return void
     * @throws BusinessException
     */
    protected function lockAndCheckUnits(array $unitIds, string $buildingId, bool $checkMaintenance = true): void
    {
        $sortedIds = array_values(array_unique($unitIds));
        if (empty($sortedIds)) {
            return;
        }
        sort($sortedIds);

        $units = Unit::whereIn('id', $sortedIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        if ($units->count() !== count($sortedIds)) {
            $missingIds = array_values(array_diff($sortedIds, $units->keys()->all()));
            throw (new \Illuminate\Database\Eloquent\ModelNotFoundException())->setModel(Unit::class, $missingIds);
        }

        foreach ($unitIds as $uid) {
            $unit = $units->get($uid);
            if ($unit->building_id !== $buildingId) {
                throw new BusinessException('Mặt bằng không thuộc tòa nhà của hợp đồng này.', 422);
            }

            if ($checkMaintenance && $unit->status === UnitStatus::MAINTENANCE) {
                throw new BusinessException(
                    sprintf('Mặt bằng %s đang trong quá trình bảo trì kỹ thuật, tạm thời không thể đưa vào hợp đồng.', $unit->unit_code),
                    422
                );
            }
        }
    }

    /**
     * THUẬT TOÁN TOÁN HỌC CHỐNG TRÙNG LỊCH THUÊ MẶT BẰNG:
     * Hai khoảng thời gian [StartA, EndA] và [StartB, EndB] giao nhau khi:
     * (StartA <= EndB) AND (EndA >= StartB)
     * Hỗ trợ kiểm tra một mặt bằng hoặc danh sách nhiều mặt bằng trong 1 câu SQL duy nhất.
     *
     * @param string|array<int, string> $unitIds
     * @param string $startDate
     * @param string $endDate
     * @param string|null $ignoreContractId
     * @return void
     * @throws LeaseOverlapException
     */
    public function validateNoOverlap(string|array $unitIds, string $startDate, string $endDate, ?string $ignoreContractId = null): void
    {
        $ids = array_values(array_unique(array_filter((array) $unitIds)));
        if (empty($ids)) {
            return;
        }

        $overlappingContract = Contract::query()
            ->join('contract_units', 'contracts.id', '=', 'contract_units.contract_id')
            ->whereIn('contract_units.unit_id', $ids)
            ->whereNull('contracts.deleted_at')
            ->whereIn('contracts.status', [
                ContractStatus::ACTIVE,
                ContractStatus::EXPIRING_SOON,
                ContractStatus::RESERVED,
                ContractStatus::DRAFT,
            ])
            ->when($ignoreContractId, fn ($q) => $q->where('contracts.id', '!=', $ignoreContractId))
            ->where(function ($q) use ($startDate, $endDate) {
                $q->where('contracts.start_date', '<=', $endDate)
                  ->where('contracts.end_date', '>=', $startDate);
            })
            ->select(['contracts.*', 'contract_units.unit_id as conflicting_unit_id'])
            ->first();

        if ($overlappingContract) {
            $conflictingUnitId = (string) $overlappingContract->conflicting_unit_id;
            $unit = Unit::find($conflictingUnitId);
            $unitCode = $unit?->unit_code ?? $conflictingUnitId;

            throw new LeaseOverlapException(
                sprintf(
                    'Mặt bằng %s đã có hợp đồng thuê khác (%s) trong khoảng thời gian từ %s đến %s. Không thể xếp trùng lịch.',
                    $unitCode,
                    $overlappingContract->contract_number,
                    $overlappingContract->start_date->format('d/m/Y'),
                    $overlappingContract->end_date->format('d/m/Y')
                ),
                [
                    'unit_id' => $conflictingUnitId,
                    'unit_code' => $unitCode,
                    'conflicting_contract_id' => $overlappingContract->id,
                    'conflicting_contract_number' => $overlappingContract->contract_number,
                    'conflicting_range' => [
                        'start' => $overlappingContract->start_date->toDateString(),
                        'end' => $overlappingContract->end_date->toDateString(),
                    ],
                ]
            );
        }
    }

    /**
     * Đảm bảo Property Manager được phân công quản lý tòa nhà này.
     */
    protected function ensurePmAssignedToBuilding(PropertyManager $pm, string $buildingId): void
    {
        $isAssigned = $pm->buildings()->where('buildings.id', $buildingId)->exists();
        if (!$isAssigned) {
            throw new BusinessException('Bạn không được phân công quản lý tòa nhà này. Hành động bị từ chối.', 403);
        }
    }

    /**
     * Đảm bảo Kế toán được phân công quản lý tài chính/công nợ tòa nhà này qua account_buildings.
     */
    protected function ensureAccountantAssignedToBuilding(\App\Models\Accountant $accountant, string $buildingId): void
    {
        $isAssigned = $accountant->buildings()->where('buildings.id', $buildingId)->exists();
        if (!$isAssigned) {
            throw new BusinessException('Bạn không được phân công quản lý tài chính tòa nhà này. Hành động bị từ chối.', 403);
        }
    }

    /**
     * Đảm bảo Sales chỉ được xem hợp đồng do chính mình phụ trách/tạo lập hoặc thuộc tòa nhà được phân công.
     */
    protected function ensureSaleAssignedToContract(\App\Models\Sale $sale, Contract $contract): void
    {
        $isCreator = $contract->created_by_sales_id === $sale->id;
        $isDraft = $contract->status === ContractStatus::DRAFT;
        if (!$isCreator || !$isDraft) {
            throw new BusinessException('Bạn không có quyền truy cập hồ sơ hợp đồng này. Chuyên viên Sales chỉ có thẩm quyền xem và thao tác trên hợp đồng dự thảo do chính mình tạo lập.', 403);
        }
    }

    /**
     * Tự động sinh mã hợp đồng kế tiếp duy nhất từ CSDL.
     * Quy tắc chuẩn: HD-{BUILDING_CODE}-{YYYY}-{SEQ:0004}
     * Ví dụ: HD-NEXUS-2026-0003
     */
    public function getNextContractCode(?string $buildingId = null, string $prefix = 'HD'): string
    {
        $year = date('Y');
        $bCode = 'NEXUS';
        if ($buildingId) {
            $building = Building::find($buildingId);
            if ($building) {
                $rawCode = strtoupper(trim($building->building_code ?: $building->name));
                $parts = explode('-', $rawCode);
                $bCode = $parts[0] ?: 'GEN';
                $bCode = preg_replace('/[^A-Z0-9]/', '', $bCode);
                if (empty($bCode)) $bCode = 'NEXUS';
            }
        }

        $codePattern = sprintf('%s-%s-%s-', $prefix, $bCode, $year);

        // Tìm tất cả các mã hợp đồng hiện có theo pattern này
        $existingCodes = Contract::withTrashed()
            ->where('contract_number', 'LIKE', $codePattern . '%')
            ->pluck('contract_number');

        $maxSeq = 0;
        foreach ($existingCodes as $code) {
            if (preg_match('/-(\d+)$/', (string) $code, $matches)) {
                $seq = (int) $matches[1];
                if ($seq > $maxSeq) {
                    $maxSeq = $seq;
                }
            }
        }

        do {
            $maxSeq++;
            $candidate = sprintf('%s-%s-%s-%04d', $prefix, $bCode, $year, $maxSeq);
        } while (Contract::withTrashed()->where('contract_number', $candidate)->exists());

        return $candidate;
    }

    /**
     * Tự động sinh số hiệu hợp đồng pháp lý duy nhất: HD-{BUILDING_CODE}-{YYYY}-{SEQ:0004}.
     */
    public function generateContractNumber(string $buildingCode, string $prefix = 'HD'): string
    {
        $year = date('Y');
        $parts = explode('-', strtoupper($buildingCode));
        $bCode = preg_replace('/[^A-Z0-9]/', '', $parts[0] ?: 'GEN');
        if (empty($bCode)) $bCode = 'NEXUS';

        $codePattern = sprintf('%s-%s-%s-', $prefix, $bCode, $year);
        $existingCodes = Contract::withTrashed()
            ->where('contract_number', 'LIKE', $codePattern . '%')
            ->pluck('contract_number');

        $maxSeq = 0;
        foreach ($existingCodes as $code) {
            if (preg_match('/-(\d+)$/', (string) $code, $matches)) {
                $seq = (int) $matches[1];
                if ($seq > $maxSeq) {
                    $maxSeq = $seq;
                }
            }
        }

        do {
            $maxSeq++;
            $candidate = sprintf('%s-%s-%s-%04d', $prefix, $bCode, $year, $maxSeq);
        } while (Contract::withTrashed()->where('contract_number', $candidate)->exists());

        return $candidate;
    }

    /**
     * Chuẩn bị dữ liệu pháp lý & tài chính đầy đủ để phục vụ Xem trước và Xuất PDF Hợp đồng thuê.
     *
     * @return array<string, mixed>
     */
    public function getContractPrintData(string $contractId): array
    {
        $contract = Contract::with([
            'building',
            'tenant',
            'contractUnits.unit',
            'createdBySales',
            'approvedByAdmin',
            'approvedByPm',
        ])->findOrFail($contractId);

        // Tính toán tổng tiền thuê và phí dịch vụ hàng tháng
        $monthlyRent = 0.0;
        $monthlyServiceFee = 0.0;

        foreach ($contract->contractUnits as $cu) {
            $area = (float) $cu->leased_area_sqm;
            $rentPrice = (float) $cu->agreed_rental_price_per_sqm;
            $serviceFee = (float) $cu->agreed_service_fee_per_sqm;

            $monthlyRent += $area * $rentPrice;
            $monthlyServiceFee += $area * $serviceFee;
        }

        $monthlyTotal = $monthlyRent + $monthlyServiceFee;
        $depositAmount = (float) $contract->deposit_amount;

        // Tính số tháng thuê thực tế
        $start = Carbon::parse($contract->start_date);
        $end = Carbon::parse($contract->end_date);
        $leaseDurationMonths = max(1, (int) round($start->diffInMonths($end)));

        // Thông tin Bên A (Chủ sở hữu / Đơn vị quản lý tòa nhà) - Chuẩn địa giới 2 cấp (không hiện quận trong dòng địa chỉ)
        $building = $contract->building;
        if ($building) {
            $parts = array_filter([
                $building->address,
                $building->ward,
                $building->province,
            ], fn($part) => !empty($part) && trim((string)$part) !== '');
            $buildingAddress = !empty($parts) ? implode(', ', $parts) : 'Địa chỉ tòa nhà';
        } else {
            $buildingAddress = 'Địa chỉ tòa nhà';
        }
        $representativeA = $contract->approvedByAdmin?->full_name 
            ?? $contract->approvedByPm?->full_name 
            ?? $contract->createdBySales?->full_name 
            ?? 'Ban Quản Lý Tòa Nhà';

        $partyA = [
            'company_name' => "BAN QUẢN LÝ / CHỦ ĐẦU TƯ TÒA NHÀ " . mb_strtoupper($building?->name ?? 'VĂN PHÒNG'),
            'address' => $buildingAddress,
            'tax_code' => '0301234567-001',
            'representative' => $representativeA,
            'position' => 'Đại Diện Ban Quản Lý Tòa Nhà',
            'phone' => $contract->approvedByPm?->phone ?? '028.7300.8888',
            'bank_account' => '1903.8888.9999 - Ngân hàng TMCP Ngoại Thương Việt Nam (Vietcombank) - CN TP.HCM',
        ];

        // Thông tin Bên B (Doanh nghiệp thuê)
        $tenant = $contract->tenant;
        $partyB = [
            'company_name' => mb_strtoupper($tenant?->company_name ?? 'CÔNG TY KHÁCH THUÊ'),
            'address' => $tenant?->headquarter_address ?? 'Trụ sở chính khách thuê',
            'tax_code' => $tenant?->tax_code ?? 'Đang cập nhật',
            'representative' => $tenant?->representative_name ?? 'Đại diện theo pháp luật',
            'position' => $tenant?->representative_position ?? 'Tổng Giám Đốc',
            'phone' => $tenant?->contact_phone ?? 'Đang cập nhật',
            'email' => $tenant?->billing_email ?? $tenant?->login_email ?? 'Đang cập nhật',
        ];

        $bookingDeposit = (float) ($contract->booking_deposit_amount ?? 0);
        $isBooking = ($contract->status === \App\Enums\ContractStatus::RESERVED || $contract->status?->value === 'RESERVED' || $bookingDeposit > 0);

        return [
            'contract' => $contract,
            'is_booking' => $isBooking,
            'booking_deposit_amount' => $bookingDeposit,
            'booking_deposit_amount_words' => NumberToWordsHelper::toVietnameseWords($bookingDeposit),
            'booking_deposit_words' => NumberToWordsHelper::toVietnameseWords($bookingDeposit),
            'reservation_expires_at' => $contract->reservation_expires_at ? Carbon::parse($contract->reservation_expires_at)->format('d/m/Y') : null,
            'party_a' => $partyA,
            'party_b' => $partyB,
            'monthly_rent' => $monthlyRent,
            'monthly_rent_words' => NumberToWordsHelper::toVietnameseWords($monthlyRent),
            'monthly_service_fee' => $monthlyServiceFee,
            'monthly_service_fee_words' => NumberToWordsHelper::toVietnameseWords($monthlyServiceFee),
            'monthly_total' => $monthlyTotal,
            'monthly_total_words' => NumberToWordsHelper::toVietnameseWords($monthlyTotal),
            'deposit_amount' => $depositAmount,
            'deposit_amount_words' => NumberToWordsHelper::toVietnameseWords($depositAmount),
            'lease_duration_months' => $leaseDurationMonths,
            'contract_units' => $contract->contractUnits,
            'signed_day' => Carbon::now()->format('d'),
            'signed_month' => Carbon::now()->format('m'),
            'signed_year' => Carbon::now()->format('Y'),
        ];
    }
}
