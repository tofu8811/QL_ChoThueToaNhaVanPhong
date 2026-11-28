<?php

namespace App\Services;

use App\Exceptions\BusinessException;
use App\Helpers\PasswordHelper;
use App\Models\Admin;
use App\Models\Lead;
use App\Models\Sale;
use App\Notifications\Sale\SaleCredentialNotification;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Service tầng nghiệp vụ quản lý tài khoản Nhân viên Sales.
 * Thuộc Module 5: Nhân sự & RBAC (Endpoints 77 - 81).
 */
class SaleUserService
{
    /**
     * Danh sách nhân viên kinh doanh / môi giới (Sales) có phân trang, tìm kiếm và thống kê Lead.
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getSaleList(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Sale::query()
            ->with(['buildings:id,building_code,name,address'])
            ->withCount([
                'leads as active_leads_count' => fn ($q) => $q->whereNotIn('status', ['WON', 'LOST']),
                'leads as total_leads_count',
            ]);

        // 1. Tìm kiếm theo từ khóa (họ tên, email, số điện thoại, mã nhân viên)
        $keyword = $filters['keyword'] ?? $filters['search'] ?? $filters['q'] ?? null;
        if (!empty($keyword)) {
            $term = '%' . trim($keyword) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('full_name', 'like', $term)
                  ->orWhere('email', 'like', $term)
                  ->orWhere('phone', 'like', $term)
                  ->orWhere('employee_code', 'like', $term);
            });
        }

        // 2. Lọc theo trạng thái tài khoản (ACTIVE, LOCKED, PENDING)
        if (!empty($filters['status'])) {
            $query->where('status', strtoupper(trim($filters['status'])));
        }

        // 3. Lọc theo tòa nhà phụ trách
        if (!empty($filters['building_id'])) {
            $query->whereHas('buildings', fn ($q) => 
                $q->where('buildings.id', $filters['building_id'])
                  ->where('sale_buildings.is_active', true)
            );
        }

        return $query->latest('created_at')->paginate($perPage);
    }

    /**
     * Tạo mới nhân viên Sales và gán danh sách tòa nhà phụ trách.
     *
     * @param array $data
     * @param Admin $admin
     * @return Sale
     */
    public function createSale(array $data, Admin $admin): Sale
    {
        return DB::transaction(function () use ($data, $admin) {
            // 1. Tự động sinh mã nhân viên nếu chưa có (VD: NV-SALE-001)
            $code = $data['employee_code'] ?? null;
            if (empty($code)) {
                $codes = Sale::withTrashed()->whereNotNull('employee_code')->pluck('employee_code');
                $maxSeq = 0;
                foreach ($codes as $c) {
                    if (preg_match('/(\d+)$/', (string) $c, $m)) {
                        $n = (int) $m[1];
                        if ($n > $maxSeq) {
                            $maxSeq = $n;
                        }
                    }
                }
                $code = sprintf('NV-SALE-%03d', $maxSeq + 1);
            }

            // 2. Khởi tạo bản ghi Sales
            $plainPassword = !empty($data['password'])
                ? trim((string) $data['password'])
                : PasswordHelper::generateSecurePassword(10, 'Sa@');

            $sale = Sale::create([
                'employee_code'        => $code,
                'full_name'            => $data['full_name'],
                'email'                => $data['email'],
                'phone'                => $data['phone'] ?? null,
                'password'             => Hash::make($plainPassword),
                'commission_rate'      => $data['commission_rate'] ?? 1.50,
                'max_concurrent_leads' => $data['max_concurrent_leads'] ?? 10,
                'status'               => $data['status'] ?? 'ACTIVE',
                'created_by_admin_id'  => $admin->id,
            ]);

            // 3. Phân công tòa nhà bán/cho thuê
            $buildingNames = [];
            if (!empty($data['building_ids']) && is_array($data['building_ids'])) {
                $syncData = [];
                foreach ($data['building_ids'] as $buildingId) {
                    $syncData[$buildingId] = [
                        'is_active'            => true,
                        'assigned_by_admin_id' => $admin->id,
                        'assigned_at'          => now(),
                    ];
                }
                $sale->buildings()->sync($syncData);
                $buildingNames = $sale->buildings()->pluck('name')->toArray();

                try {
                    $assignedBuildings = \App\Models\Building::whereIn('id', $data['building_ids'])->get();
                    foreach ($assignedBuildings as $bld) {
                        \App\Events\BuildingAssignedToStaffEvent::dispatch($bld, $sale->id, \App\Enums\UserRole::SALES, $admin);
                    }
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('Broadcast realtime BuildingAssignedToStaffEvent on createSale failed: ' . $e->getMessage());
                }
            }

            // 4. Gửi email thông báo cấp tài khoản Sales sau khi commit
            $sale->notify(
                (new SaleCredentialNotification(
                    plainPassword: $plainPassword,
                    sale: $sale,
                    assignedBuildings: $buildingNames,
                    isReset: false
                ))->afterCommit()
            );

            $sale->plain_password = $plainPassword;

            $notif = app(NotificationService::class);
            $notif->notifyRole(\App\Enums\UserRole::ADMIN->value, 'staff', 'success', 'Nhân sự Sales', "Tạo tài khoản Chuyên viên Sales: {$sale->full_name}", "{$sale->employee_code} • {$sale->email}", null, '/admin/staff');
            $notif->notifyUser(\App\Enums\UserRole::SALES->value, (string) $sale->id, 'staff', 'success', 'Chào mừng Sales', 'Tài khoản Chuyên viên Sales của bạn đã được kích hoạt', $sale->email, null, '/sales/dashboard');

            $notif = app(NotificationService::class);
            $notif->notifyRole(\App\Enums\UserRole::ADMIN->value, 'staff', 'info', 'Cập nhật Sales', "Cập nhật nhân viên Sales: {$sale->full_name}", "Trạng thái: {$sale->status}", null, '/admin/staff');
            $notif->notifyUser(\App\Enums\UserRole::SALES->value, (string) $sale->id, 'staff', 'info', 'Hồ sơ Sales', 'Thông tin & tòa nhà phụ trách của bạn vừa được cập nhật', "Trạng thái: {$sale->status}", null, '/sales/dashboard');

            return $sale->load(['buildings']);
        });
    }

    /**
     * Xem chi tiết hồ sơ nhân viên Sales và thống kê tỷ lệ chốt hợp đồng thành công.
     *
     * @param string $id
     * @param mixed $user
     * @return array
     * @throws BusinessException
     */
    public function getSaleDetail(string $id, mixed $user): array
    {
        // Phân quyền: Chỉ Admin hoặc chính nhân viên Sales đó mới được xem
        if ($user instanceof Sale && $user->id !== $id) {
            throw new BusinessException('Bạn chỉ có quyền xem thông tin hồ sơ của chính mình.', 403);
        }

        if (!($user instanceof Admin) && !($user instanceof Sale)) {
            throw new BusinessException('Không có quyền truy cập hồ sơ nhân viên Sales.', 403);
        }

        $sale = Sale::with(['buildings:id,building_code,name,address'])->findOrFail($id);

        $totalLeads = $sale->leads()->count();
        $wonLeads = $sale->leads()->where('status', 'WON')->count();
        $lostLeads = $sale->leads()->where('status', 'LOST')->count();
        $activeLeads = $sale->leads()->whereNotIn('status', ['WON', 'LOST'])->count();
        $conversionRate = $totalLeads > 0 ? round(($wonLeads / $totalLeads) * 100, 2) : 0.0;

        $response = $sale->toArray();
        $response['statistics'] = [
            'total_leads'     => $totalLeads,
            'won_leads'       => $wonLeads,
            'lost_leads'      => $lostLeads,
            'active_leads'    => $activeLeads,
            'conversion_rate' => $conversionRate,
        ];

        return $response;
    }

    /**
     * Cập nhật thông tin nhân viên Sales và danh sách tòa nhà phụ trách.
     *
     * @param string $id
     * @param array $data
     * @param Admin $admin
     * @return Sale
     */
    public function updateSale(string $id, array $data, Admin $admin): Sale
    {
        return DB::transaction(function () use ($id, $data, $admin) {
            $sale = Sale::findOrFail($id);

            $updateData = [];

            if (array_key_exists('full_name', $data)) {
                $updateData['full_name'] = $data['full_name'];
            }
            if (array_key_exists('email', $data)) {
                $updateData['email'] = $data['email'];
            }
            if (array_key_exists('phone', $data)) {
                $updateData['phone'] = $data['phone'];
            }
            if (!empty($data['password'])) {
                $updateData['password'] = Hash::make($data['password']);
            }
            if (array_key_exists('commission_rate', $data)) {
                $updateData['commission_rate'] = $data['commission_rate'];
            }
            if (array_key_exists('max_concurrent_leads', $data)) {
                $updateData['max_concurrent_leads'] = $data['max_concurrent_leads'];
            }
            if (array_key_exists('status', $data)) {
                $updateData['status'] = $data['status'];
            }

            $sale->update($updateData);

            if (array_key_exists('building_ids', $data) && is_array($data['building_ids'])) {
                $oldBuildingIds = $sale->buildings()->pluck('buildings.id')->toArray();
                $newBuildingIds = (array) $data['building_ids'];

                $syncData = [];
                foreach ($newBuildingIds as $buildingId) {
                    $syncData[$buildingId] = [
                        'is_active'            => true,
                        'assigned_by_admin_id' => $admin->id,
                        'assigned_at'          => now(),
                    ];
                }
                $sale->buildings()->sync($syncData);

                $addedIds = array_diff($newBuildingIds, $oldBuildingIds);
                $removedIds = array_diff($oldBuildingIds, $newBuildingIds);

                if (!empty($addedIds)) {
                    try {
                        $addedBuildings = \App\Models\Building::whereIn('id', $addedIds)->get();
                        foreach ($addedBuildings as $bld) {
                            \App\Events\BuildingAssignedToStaffEvent::dispatch($bld, $sale->id, \App\Enums\UserRole::SALES, $admin);
                        }
                    } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::warning('Broadcast realtime BuildingAssignedToStaffEvent on updateSale failed: ' . $e->getMessage());
                    }
                }

                if (!empty($removedIds)) {
                    try {
                        $removedBuildings = \App\Models\Building::whereIn('id', $removedIds)->get();
                        foreach ($removedBuildings as $bld) {
                            \App\Events\BuildingStaffRemovedEvent::dispatch($bld, $sale->id, \App\Enums\UserRole::SALES);
                        }
                    } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::warning('Broadcast realtime BuildingStaffRemovedEvent on updateSale failed: ' . $e->getMessage());
                    }
                }
            }

            $notif = app(NotificationService::class);
            $notif->notifyRole(\App\Enums\UserRole::ADMIN->value, 'staff', 'info', 'Cập nhật Sales', "Cập nhật nhân viên Sales: {$sale->full_name}", "Trạng thái: {$sale->status}", null, '/admin/staff');
            $notif->notifyUser(\App\Enums\UserRole::SALES->value, (string) $sale->id, 'staff', 'info', 'Hồ sơ Sales', 'Thông tin & tòa nhà phụ trách của bạn vừa được cập nhật', "Trạng thái: {$sale->status}", null, '/sales/dashboard');

            return $sale->load(['buildings']);
        });
    }

    /**
     * Xóa mềm nhân viên Sales.
     * Kiểm tra và cảnh báo hoặc chuyển giao (re-assign) các Lead đang hoạt động trước khi xóa.
     *
     * @param string $id
     * @param string|null $reAssignToSalesId
     * @return bool
     * @throws BusinessException
     */
    public function deleteSale(string $id, ?string $reAssignToSalesId = null): bool
    {
        $sale = Sale::findOrFail($id);

        $activeLeads = $sale->leads()->whereNotIn('status', [
            \App\Enums\LeadStatus::WON->value,
            \App\Enums\LeadStatus::LOST->value,
        ])->get();
        $activeLeadsCount = $activeLeads->count();

        if ($activeLeadsCount > 0) {
            if ($reAssignToSalesId === 'unassign' || $reAssignToSalesId === 'pending') {
                foreach ($activeLeads as $lead) {
                    $lead->update([
                        'assigned_sales_id' => null,
                        'assigned_at' => null,
                        'status' => \App\Enums\LeadStatus::PENDING_ASSIGN,
                    ]);
                    try {
                        \App\Events\LeadPendingAssignmentEvent::dispatch($lead);
                    } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::warning('Broadcast realtime LeadPendingAssignmentEvent failed: ' . $e->getMessage());
                    }
                }
            } elseif (empty($reAssignToSalesId)) {
                throw new BusinessException("Không thể xóa nhân viên Sales này vì đang có {$activeLeadsCount} Lead chưa hoàn tất (trạng thái khác WON và LOST). Vui lòng chuyển giao (re-assign) Lead hoặc đưa về hàng đợi trước khi xóa.", 422);
            } else {
                $targetSale = Sale::where('status', 'ACTIVE')->findOrFail($reAssignToSalesId);

                foreach ($activeLeads as $lead) {
                    $lead->update([
                        'assigned_sales_id' => $targetSale->id,
                        'assigned_at' => now(),
                    ]);
                    try {
                        \App\Events\LeadAssignedToSalesEvent::dispatch($lead);
                    } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::warning('Broadcast realtime LeadAssignedToSalesEvent failed: ' . $e->getMessage());
                    }
                }
            }
        }

        $name = $sale->full_name;
        $email = $sale->email;
        $deleted = (bool) $sale->delete();
        if ($deleted) {
            app(NotificationService::class)->notifyRole(\App\Enums\UserRole::ADMIN->value, 'staff', 'warning', 'Xóa Sales', "Đã xóa tài khoản nhân viên Sales: {$name}", $email, null, '/admin/staff');
        }

        return $deleted;
    }

    /**
     * Cấp lại mật khẩu cho Chuyên viên Sales (Admin-Assisted Reset).
     *
     * @param string $id
     * @param Admin $actor
     * @return string Mật khẩu ngẫu nhiên mới sinh ra (chuỗi thuần)
     */
    public function adminResetPassword(string $id, Admin $actor): string
    {
        return DB::transaction(function () use ($id, $actor) {
            $sale = Sale::findOrFail($id);

            $newPassword = PasswordHelper::generateSecurePassword(10, 'Sa@');

            $sale->update([
                'password' => Hash::make($newPassword),
            ]);

            // Thu hồi toàn bộ Sanctum tokens phiên cũ để chặn truy cập trái phép
            $sale->tokens()->delete();

            // Lấy danh sách tên các tòa nhà phụ trách
            $buildingNames = $sale->buildings()->pluck('name')->toArray();

            // Gửi email thông báo cấp lại mật khẩu qua Queue sau khi Commit
            $sale->notify(
                (new SaleCredentialNotification(
                    plainPassword: $newPassword,
                    sale: $sale,
                    assignedBuildings: $buildingNames,
                    isReset: true
                ))->afterCommit()
            );

            $notif = app(NotificationService::class);
            $notif->notifyUser(\App\Enums\UserRole::SALES->value, (string) $sale->id, 'staff', 'warning', 'Cấp lại mật khẩu', 'Mật khẩu tài khoản Sales của bạn vừa được cấp lại', 'Vui lòng đổi lại mật khẩu sau khi đăng nhập', null, '/sales/dashboard');
            $notif->notifyRole(\App\Enums\UserRole::ADMIN->value, 'staff', 'info', 'Bảo mật nhân sự', "Đã cấp lại mật khẩu cho Sales: {$sale->full_name}", $sale->email, null, '/admin/staff');

            return $newPassword;
        });
    }
}
