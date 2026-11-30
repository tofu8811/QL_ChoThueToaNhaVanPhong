<?php

namespace App\Services;

use App\Enums\LeadStatus;
use App\Events\LeadAssignedToSalesEvent;
use App\Events\LeadPendingAssignmentEvent;
use App\Exceptions\BusinessException;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\Unit;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Service tầng nghiệp vụ (BLL) phụ trách CRM & Quản lý Khách hàng tiềm năng (Leads).
 */
class LeadService
{
    public function __construct(
        protected ?TenantService $tenantService = null
    ) {
        $this->tenantService = $tenantService ?? app(TenantService::class);
    }
    /**
     * Tiếp nhận yêu cầu tư vấn / Báo giá / Site tour từ Public Portal.
     *
    /**
     * [HÀM CHA] Tiếp nhận Lead từ Public Portal, chống trùng 30 ngày & tự động điều phối Sales.
     * Trình tự: check trùng (phone/email + building trong 30 ngày) -> kiểm tra Unit thuộc Building
     * -> gọi hàm con $this->findOptimalSales($buildingId) -> lưu DB::transaction -> bắn Reverb Event.
     * [LÝ DO & SO SÁNH]: Tách logic khỏi Controller giúp tái sử dụng chung cho cả Livewire Form và API /api/v1/portal/leads;
     * chống trùng nối thêm LeadActivity thay vì chặn lỗi 422 hay tạo Lead rác làm sai KPI Sales.
     *
     * @param array<string, mixed> $data
     * @return Lead
     * @throws BusinessException
     */
    public function storePortalLead(array $data): Lead
    {
        $buildingId = $data['building_id'] ?? null;
        $unitId = $data['unit_id'] ?? null;
        $phone = trim($data['phone']);
        $email = trim($data['email']);

        // 1. Kiểm tra chống trùng lặp 30 ngày theo tòa nhà + mặt bằng (bỏ qua Lead đã chốt WON)
        $existingLead = $this->findRecentDuplicateLead($buildingId, $unitId, $phone, $email, excludeWon: true, matchUnit: true);

        if ($existingLead) {
            $isReopened = false;
            // Nếu Lead cũ từng bị đóng LOST trước đó -> Tự động mở lại trạng thái NEW để Sales chăm sóc lại
            if ($existingLead->status === LeadStatus::LOST) {
                $existingLead->status = LeadStatus::NEW;
                $existingLead->lost_reason_category = null;
                $existingLead->lost_reason_detail = null;
                $isReopened = true;
            }

            // Cập nhật thông số nhu cầu mới nếu có
            if (!empty($data['desired_area_sqm'])) {
                $existingLead->desired_area_sqm = $data['desired_area_sqm'];
            }
            if (!empty($data['budget_min'])) {
                $existingLead->budget_min = $data['budget_min'];
            }
            if (!empty($data['budget_max'])) {
                $existingLead->budget_max = $data['budget_max'];
            }
            if (!empty($data['preferred_site_tour_at'])) {
                $existingLead->preferred_site_tour_at = $data['preferred_site_tour_at'];
            }
            if (!empty($data['unit_id'])) {
                $existingLead->unit_id = $data['unit_id'];
            }

            // Append một dòng hoạt động mới vào Lead cũ thay vì nhân bản Lead rác
            LeadActivity::create([
                'lead_id' => $existingLead->id,
                'sales_id' => $existingLead->assigned_sales_id,
                'activity_type' => 'NOTE',
                'title' => $isReopened ? 'Khách gửi lại yêu cầu (Tự động mở lại hồ sơ)' : 'Khách gửi lại yêu cầu tư vấn từ Website',
                'content' => $data['customer_note'] ?? ($isReopened ? 'Khách hàng gửi lại form liên hệ sau khi hồ sơ từng bị đóng thất bại.' : 'Khách hàng gửi lại form liên hệ trên Portal.'),
                'event_at' => now(),
            ]);

            $existingLead->save();
            return $existingLead;
        }

        // 2. Ràng buộc toàn vẹn: Mặt bằng (nếu chọn) phải thuộc đúng tòa nhà
        if (!empty($data['unit_id'])) {
            if (empty($buildingId)) {
                throw new BusinessException('Không thể chọn mặt bằng khi chưa chọn tòa nhà.', 422);
            }

            $unitExists = Unit::query()
                ->where('id', $data['unit_id'])
                ->where('building_id', $buildingId)
                ->exists();

            if (!$unitExists) {
                throw new BusinessException('Mặt bằng văn phòng đã chọn không thuộc tòa nhà này.', 422);
            }
        }

        // 3. Phân bổ Sales theo giải thuật Least-Active-Leads
        $optimalSales = $this->findOptimalSales($buildingId);

        // Nhận diện tài khoản Khách thuê hiện hữu (Existing Tenant)
        $tenantId = $data['tenant_id'] ?? null;
        if (!$tenantId) {
            $matchedTenant = Tenant::where('login_email', $email)
                ->orWhere('billing_email', $email)
                ->orWhere('contact_phone', $phone)
                ->first();
            $tenantId = $matchedTenant?->id;
        }

        return DB::transaction(function () use ($data, $optimalSales, $tenantId) {
            $isAssigned = $optimalSales !== null;

            $lead = Lead::create([
                'contact_full_name' => $data['contact_full_name'],
                'company_name' => $data['company_name'] ?? null,
                'phone' => $data['phone'],
                'email' => $data['email'],
                'lead_source' => $data['lead_source'] ?? 'WEBSITE',
                'building_id' => $data['building_id'] ?? null,
                'unit_id' => $data['unit_id'] ?? null,
                'desired_area_sqm' => $data['desired_area_sqm'] ?? null,
                'budget_min' => $data['budget_min'] ?? null,
                'budget_max' => $data['budget_max'] ?? null,
                'preferred_site_tour_at' => $data['preferred_site_tour_at'] ?? null,
                'customer_note' => $data['customer_note'] ?? null,
                'converted_tenant_id' => $tenantId,
                'assigned_sales_id' => $isAssigned ? $optimalSales->id : null,
                'assigned_at' => $isAssigned ? now() : null,
                'first_contacted_at' => null,
                'status' => $isAssigned ? LeadStatus::NEW : LeadStatus::PENDING_ASSIGN,
            ]);

            // Nếu là đối tác hiện hữu, tự động ghi chú hoạt động để Sales nắm bắt ngay
            if ($tenantId) {
                LeadActivity::create([
                    'lead_id' => $lead->id,
                    'sales_id' => $lead->assigned_sales_id,
                    'activity_type' => 'NOTE',
                    'title' => 'Đối tác gửi yêu cầu thuê thêm',
                    'content' => 'Hệ thống nhận diện yêu cầu thuê thêm mặt bằng từ doanh nghiệp đối tác đã có hồ sơ trong hệ thống.',
                    'event_at' => now(),
                ]);
            }

            // 4. Phát sóng Realtime qua Reverb (an toàn, không làm hỏng transaction nếu Reverb chưa bật)
            try {
                if ($isAssigned) {
                    try {
                LeadAssignedToSalesEvent::dispatch($lead);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Broadcast realtime failed: ' . $e->getMessage());
            }
                } else {
                    LeadPendingAssignmentEvent::dispatch($lead);
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Broadcast realtime failed: ' . $e->getMessage());
            }

            return $lead;
        });
    }

    /**
     * [HÀM CON] Tìm kiếm Sales tối ưu nhất theo giải thuật Least-Active-Leads kết hợp Tie-Breaker.
     * Được gọi bởi hàm cha storePortalLead().
     * [LÝ DO & SO SÁNH]: Dùng withCount() + withMax() đếm trực tiếp bằng subquery SQL rồi sắp xếp theo
     * số lead đang chăm -> chưa từng nhận lead -> thời gian nhận xa nhất; vượt trội hơn Random (dễ dồn việc cho 1 người)
     * hoặc Round-Robin thuần (vẫn chia cho Sales đã chạm ngưỡng max_concurrent_leads hoặc đang quá tải).
     *
     * @param string|null $buildingId
     * @return Sale|null
     */
    public function findOptimalSales(?string $buildingId = null): ?Sale
    {
        return Sale::query()
            ->where('status', 'ACTIVE')
            ->when($buildingId, function ($q) use ($buildingId) {
                $q->whereHas('buildings', function ($bQ) use ($buildingId) {
                    $bQ->where('buildings.id', $buildingId)
                      ->where('sale_buildings.is_active', true);
                });
            })
            ->withCount(['leads as active_leads_count' => function ($q) {
                $q->whereIn('status', [LeadStatus::NEW, LeadStatus::NEGOTIATING]);
            }])
            ->withMax(['leads as last_assigned_at' => function ($q) {
                $q->whereNotNull('assigned_at');
            }], 'assigned_at')
            ->get()
            ->filter(fn (Sale $s) => $s->active_leads_count < $s->max_concurrent_leads)
            ->sort(function (Sale $a, Sale $b) {
                // 1. Ưu tiên Sales có ít lead active nhất
                if ($a->active_leads_count !== $b->active_leads_count) {
                    return $a->active_leads_count <=> $b->active_leads_count;
                }

                // 2. Tie-Breaker: Ưu tiên người chưa từng nhận lead (last_assigned_at is null)
                if ($a->last_assigned_at === null && $b->last_assigned_at !== null) {
                    return -1;
                }
                if ($a->last_assigned_at !== null && $b->last_assigned_at === null) {
                    return 1;
                }

                // 3. Ưu tiên người có lần nhận lead cuối cùng sớm nhất (xa nhất trong quá khứ)
                return strcmp((string)$a->last_assigned_at, (string)$b->last_assigned_at);
            })
            ->first();
    }

    /**
     * Lấy danh sách Leads có phân trang và bộ lọc chuyên sâu cho CRM.
     *
     * @param array<string, mixed> $filters
     * @param mixed $user
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getLeads(array $filters = [], mixed $user = null, int $perPage = 15): LengthAwarePaginator
    {
        $query = Lead::query()
            ->with(['building', 'unit', 'assignedSales', 'convertedTenant']);

        // Phân quyền dữ liệu theo vai trò (Data Isolation cá nhân cho Sales)
        if ($user instanceof Sale) {
            $query->where(function ($q) use ($user, $filters) {
                // Kiểm tra xem Sales có đang chủ động xem tab "Chờ phân bổ" để nhận lead không
                $rawStatus = $filters['status'] ?? $filters['pipeline_status'] ?? null;
                $statusValue = is_string($rawStatus) ? strtoupper($rawStatus) : ($rawStatus?->value ?? '');
                $isUnassignedTab = !empty($filters['unassigned']) || $statusValue === 'PENDING_ASSIGN' || $statusValue === 'UNASSIGNED';

                if ($isUnassignedTab) {
                    $q->where(function ($sub) {
                        $sub->whereNull('assigned_sales_id')
                            ->orWhere('status', LeadStatus::PENDING_ASSIGN);
                    })->whereHas('building.sales', function ($b) use ($user) {
                        $b->where('sales.id', $user->id);
                    });
                } else {
                    // Mặc định hoặc xem các tiến trình pipeline khác: CHỈ hiển thị lead do chính cá nhân Sales này phụ trách
                    $q->where('assigned_sales_id', $user->id);
                }
            });
        }

        // Lọc theo trạng thái phễu Pipeline (hỗ trợ cả tham số status và pipeline_status)
        $rawStatus = $filters['status'] ?? $filters['pipeline_status'] ?? null;
        if (!empty($rawStatus)) {
            $statusValue = is_string($rawStatus) ? strtoupper($rawStatus) : $rawStatus->value;
            if ($statusValue === 'PENDING_ASSIGN' || $statusValue === 'UNASSIGNED') {
                $query->where(function ($q) {
                    $q->where('status', LeadStatus::PENDING_ASSIGN)
                      ->orWhereNull('assigned_sales_id');
                });
            } else {
                $query->where('status', $statusValue);
            }
        }

        // Lọc các Lead chưa phân bổ (Unassigned Leads)
        if (!empty($filters['unassigned'])) {
            $query->where(function ($q) {
                $q->where('status', LeadStatus::PENDING_ASSIGN)
                  ->orWhereNull('assigned_sales_id');
            });
        }

        // Lọc theo Tòa nhà quan tâm
        if (!empty($filters['building_id'])) {
            $query->where('building_id', $filters['building_id']);
        }

        // Lọc theo Nhân viên Sales phụ trách
        if (!empty($filters['assigned_sales_id'])) {
            $query->where('assigned_sales_id', $filters['assigned_sales_id']);
        }

        // Lọc theo Nguồn tiếp nhận
        if (!empty($filters['lead_source'])) {
            $query->where('lead_source', strtoupper($filters['lead_source']));
        }

        // Tìm kiếm theo từ khóa (hỗ trợ cả tham số keyword và search: Họ tên, SĐT, Email, Tên công ty, Tòa nhà)
        $rawKeyword = $filters['keyword'] ?? $filters['search'] ?? '';
        if (!empty($rawKeyword)) {
            $kw = trim((string) $rawKeyword);
            $query->where(function ($q) use ($kw) {
                $q->where('contact_full_name', 'like', "%{$kw}%")
                  ->orWhere('company_name', 'like', "%{$kw}%")
                  ->orWhere('phone', 'like', "%{$kw}%")
                  ->orWhere('email', 'like', "%{$kw}%")
                  ->orWhereHas('building', fn ($b) => $b->where('name', 'like', "%{$kw}%"));
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Tạo Lead thủ công từ CRM (Sales tiếp nhận qua hotline/gặp trực tiếp).
     *
     * @param array<string, mixed> $data
     * @param mixed $user
     * @return Lead
     */
    public function storeCrmLead(array $data, mixed $user = null): Lead
    {
        $buildingId = $data['building_id'] ?? null;
        $unitId = $data['unit_id'] ?? null;
        $phone = trim((string) ($data['phone'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));

        // Kiểm tra chống trùng lặp 30 ngày trên kênh CRM theo tòa nhà (bảo vệ quyền lợi Sales kể cả Lead đã WON)
        if ($phone || $email) {
            $existingLead = $this->findRecentDuplicateLead($buildingId, $unitId, $phone, $email, withSales: true, excludeWon: false, matchUnit: false);

            if ($existingLead) {
                $assignedName = $existingLead->assignedSales?->full_name ?? 'Chưa phân bổ';

                // Nếu khách hàng đang được Sales khác chăm sóc, chặn tạo mới để bảo vệ quyền lợi Sales
                if ($user instanceof Sale && $existingLead->assigned_sales_id && (string) $existingLead->assigned_sales_id !== (string) $user->id) {
                    throw new BusinessException("Khách hàng này (SĐT: {$phone}) đã tồn tại trong hệ thống và đang được chuyên viên [{$assignedName}] chăm sóc trong vòng 30 ngày qua.", 422);
                }

                $isReopened = false;
                if ($existingLead->status === LeadStatus::LOST) {
                    $existingLead->status = LeadStatus::NEW;
                    $existingLead->lost_reason_category = null;
                    $existingLead->lost_reason_detail = null;
                    $isReopened = true;
                }

                // Ghi nhận hoạt động liên hệ mới vào Lead đã tồn tại thay vì nhân bản Lead rác
                LeadActivity::create([
                    'lead_id' => $existingLead->id,
                    'sales_id' => $existingLead->assigned_sales_id ?? ($user instanceof Sale ? $user->id : null),
                    'activity_type' => 'NOTE',
                    'title' => $isReopened ? 'Khách liên hệ lại (Tự động mở lại hồ sơ)' : 'Khách liên hệ lại qua Hotline/Trực tiếp',
                    'content' => $data['customer_note'] ?? ($isReopened ? 'Khách hàng liên hệ lại sau khi hồ sơ từng bị đóng thất bại.' : 'Khách hàng liên hệ lại qua kênh tiếp nhận trực tiếp tại văn phòng.'),
                    'event_at' => now(),
                ]);

                $existingLead->save();
                return $existingLead;
            }
        }

        $salesId = $data['assigned_sales_id'] ?? ($user instanceof Sale ? $user->id : null);

        // Nhận diện tài khoản Khách thuê hiện hữu (Existing Tenant)
        $tenantId = $data['tenant_id'] ?? $data['converted_tenant_id'] ?? null;
        if (!$tenantId && ($phone || $email)) {
            $matchedTenant = Tenant::where(function ($q) use ($phone, $email) {
                if ($email) $q->where('login_email', $email)->orWhere('billing_email', $email);
                if ($phone) $q->orWhere('contact_phone', $phone);
            })->first();
            $tenantId = $matchedTenant?->id;
        }

        // Nếu chưa gán sales, tự động tìm sales theo tòa nhà hoặc toàn hệ thống
        if (!$salesId) {
            $optimal = $this->findOptimalSales($data['building_id'] ?? null);
            $salesId = $optimal?->id;
        }

        $isAssigned = !empty($salesId);

        return DB::transaction(function () use ($data, $salesId, $isAssigned, $tenantId) {
            $lead = Lead::create([
                'contact_full_name' => $data['contact_full_name'],
                'company_name' => $data['company_name'] ?? null,
                'phone' => $data['phone'],
                'email' => $data['email'],
                'lead_source' => $data['lead_source'] ?? 'HOTLINE',
                'building_id' => $data['building_id'] ?? null,
                'unit_id' => $data['unit_id'] ?? null,
                'desired_area_sqm' => $data['desired_area_sqm'] ?? null,
                'budget_min' => $data['budget_min'] ?? null,
                'budget_max' => $data['budget_max'] ?? null,
                'preferred_site_tour_at' => $data['preferred_site_tour_at'] ?? null,
                'customer_note' => $data['customer_note'] ?? null,
                'converted_tenant_id' => $tenantId,
                'assigned_sales_id' => $salesId,
                'assigned_at' => $isAssigned ? now() : null,
                'first_contacted_at' => null,
                'status' => $isAssigned ? LeadStatus::NEW : LeadStatus::PENDING_ASSIGN,
            ]);

            if ($tenantId) {
                LeadActivity::create([
                    'lead_id' => $lead->id,
                    'sales_id' => $salesId,
                    'activity_type' => 'NOTE',
                    'title' => 'Đối tác liên hệ trực tiếp',
                    'content' => 'Hệ thống nhận diện yêu cầu thuê mặt bằng từ doanh nghiệp đối tác đã có hồ sơ trong hệ thống.',
                    'event_at' => now(),
                ]);
            }

            if ($isAssigned) {
                try {
                LeadAssignedToSalesEvent::dispatch($lead);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Broadcast realtime failed: ' . $e->getMessage());
            }
            } else {
                LeadPendingAssignmentEvent::dispatch($lead);
            }

            return $lead;
        });
    }

    /**
     * Cập nhật thông tin nhu cầu của Lead.
     *
     * @param Lead $lead
     * @param array<string, mixed> $data
     * @return Lead
     * @throws BusinessException
     */
    public function updateLead(Lead $lead, array $data): Lead
    {
        if ($lead->status === LeadStatus::WON) {
            throw new BusinessException('Không thể chỉnh sửa thông tin Lead đã ký hợp đồng thành công.', 422);
        }

        $buildingId = $data['building_id'] ?? $lead->building_id;
        $unitId = $data['unit_id'] ?? $lead->unit_id;

        if ($unitId) {
            if (!$buildingId) {
                throw new BusinessException('Không thể gán mặt bằng khi chưa chọn tòa nhà.', 422);
            }

            $unitExists = Unit::query()
                ->where('id', $unitId)
                ->where('building_id', $buildingId)
                ->exists();

            if (!$unitExists) {
                throw new BusinessException('Mặt bằng văn phòng đã chọn không thuộc tòa nhà này.', 422);
            }
        }

        $lead->update($data);
        return $lead->fresh(['building', 'unit', 'assignedSales']);
    }

    /**
     * Xóa mềm hồ sơ Lead (Chỉ áp dụng khi Lead rác hoặc trùng lặp).
     *
     * @param Lead $lead
     * @return bool
     * @throws BusinessException
     */
    public function deleteLead(Lead $lead): bool
    {
        if ($lead->status === LeadStatus::WON) {
            throw new BusinessException('Không thể xóa Lead đã chốt thuê và chuyển đổi thành Khách thuê chính thức.', 422);
        }

        return (bool) $lead->delete();
    }

    /**
     * Cập nhật trạng thái tiến trình Sales (Pipeline Status).
     *
     * @param Lead $lead
     * @param string|LeadStatus $status
     * @param string|null $lostCategory
     * @param string|null $lostDetail
     * @return Lead
     * @throws BusinessException
     */
    public function updateLeadStatus(
        Lead $lead,
        string|LeadStatus $status,
        ?string $lostCategory = null,
        ?string $lostDetail = null
    ): Lead {
        $newStatus = is_string($status) ? LeadStatus::from($status) : $status;

        // Ràng buộc bảo toàn: Không cho phép đổi trạng thái của Lead đã chốt thuê thành công (WON)
        if ($lead->status === LeadStatus::WON && $newStatus !== LeadStatus::WON) {
            throw new BusinessException('Không thể thay đổi trạng thái của hồ sơ Lead đã chốt hợp đồng thành công (WON).', 422);
        }

        // Ràng buộc quy trình: Trạng thái WON chỉ được xác lập khi đã chuyển đổi sang Khách thuê chính thức
        if ($newStatus === LeadStatus::WON && empty($lead->converted_tenant_id)) {
            throw new BusinessException('Không thể chuyển trực tiếp sang trạng thái WON. Vui lòng sử dụng tính năng "Chốt Khách Thuê" để hoàn tất tạo hồ sơ doanh nghiệp.', 422);
        }

        // Ràng buộc cấm đóng trạng thái LOST mà thiếu lý do
        if ($newStatus === LeadStatus::LOST) {
            if (empty($lostCategory) || empty($lostDetail)) {
                throw new BusinessException('Bắt buộc phải cung cấp danh mục và chi tiết lý do khi chuyển sang trạng thái Thất bại (LOST).', 422);
            }
            $lead->lost_reason_category = $lostCategory;
            $lead->lost_reason_detail = $lostDetail;
        }

        // Tự động kích hoạt first_contacted_at nếu chuyển sang NEGOTIATING mà chưa có
        if ($newStatus === LeadStatus::NEGOTIATING && $lead->first_contacted_at === null) {
            $lead->first_contacted_at = now();
        }

        if ($newStatus === LeadStatus::WON && empty($lead->converted_at)) {
            $lead->converted_at = now();
        }

        $lead->status = $newStatus;
        $lead->save();

        $notif = app(NotificationService::class);
        $leadName = $lead->company_name ?: $lead->contact_full_name;
        $bName = $lead->building?->name ?? 'Tòa nhà văn phòng';
        $notifType = $newStatus === LeadStatus::LOST ? 'warning' : ($newStatus === LeadStatus::WON ? 'success' : 'info');
        $notif->notifyRole(\App\Enums\UserRole::ADMIN->value, 'lead', $notifType, "Lead {$newStatus->value}", "Lead {$leadName} chuyển sang {$newStatus->value}", "Tòa nhà: {$bName}", $lead->building_id ? (string) $lead->building_id : null, '/admin/leads');
        if ($lead->assigned_sales_id) {
            $notif->notifyUser(\App\Enums\UserRole::SALES->value, (string) $lead->assigned_sales_id, 'lead', $notifType, "Lead {$newStatus->value}", "Cập nhật trạng thái Lead {$leadName}: {$newStatus->value}", "Tòa nhà: {$bName}", $lead->building_id ? (string) $lead->building_id : null, '/sales/leads');
        }

        return $lead;
    }

    /**
     * Điều phối thủ công / Gán Lead cho Sales khác.
     *
     * @param Lead $lead
     * @param string $salesId
     * @param string|null $assignmentNote
     * @return Lead
     * @throws BusinessException
     */
    public function assignSales(Lead $lead, string $salesId, ?string $note = null): Lead
    {
        $sale = Sale::findOrFail($salesId);

        if ($sale->status !== 'ACTIVE') {
            throw new BusinessException('Nhân viên Sales được chỉ định đang bị khóa hoặc không hoạt động.', 422);
        }

        // Kiểm tra trần tải của Sales
        $activeCount = Lead::query()
            ->where('assigned_sales_id', $sale->id)
            ->whereIn('status', [LeadStatus::NEW, LeadStatus::NEGOTIATING])
            ->count();

        if ($activeCount >= $sale->max_concurrent_leads) {
            throw new BusinessException("Nhân viên [{$sale->full_name}] đã đạt trần tải tối đa ({$sale->max_concurrent_leads} leads đang xử lý).", 422);
        }

        // Ràng buộc RBAC: Nếu Lead yêu cầu tòa nhà cụ thể, Sales phải được phân công phụ trách tòa nhà đó
        if (!empty($lead->building_id)) {
            $isAssignedToBuilding = $sale->buildings()
                ->where('buildings.id', $lead->building_id)
                ->where('sale_buildings.is_active', true)
                ->exists();

            if (!$isAssignedToBuilding) {
                $bldName = $lead->building?->name ?? 'tòa nhà này';
                throw new BusinessException("Nhân viên Sales [{$sale->full_name}] không được phân công phụ trách tòa nhà [{$bldName}].", 422);
            }
        }

        return DB::transaction(function () use ($lead, $sale, $note) {
            $oldSalesName = $lead->assignedSales?->full_name ?? 'Chưa phân bổ';

            $lead->assigned_sales_id = $sale->id;
            $lead->assigned_at = now();

            if ($lead->status === LeadStatus::PENDING_ASSIGN) {
                $lead->status = LeadStatus::NEW;
            }

            $lead->save();

            // Ghi nhật ký chuyển giao hệ thống vào lead_activities
            LeadActivity::create([
                'lead_id' => $lead->id,
                'sales_id' => $sale->id,
                'activity_type' => 'NOTE',
                'title' => 'Điều phối nhân sự phụ trách',
                'content' => "Bàn giao khách hàng từ [{$oldSalesName}] sang [{$sale->full_name}]. " . ($note ? "Ghi chú: {$note}" : ''),
                'event_at' => now(),
            ]);

            try {
                LeadAssignedToSalesEvent::dispatch($lead);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Broadcast realtime failed: ' . $e->getMessage());
            }

            return $lead->fresh(['assignedSales', 'building']);
        });
    }

    /**
     * Chuyển đổi Lead thành công (WON) sang Khách thuê chính thức (Tenant).
     *
     * @param Lead $lead
     * @param array<string, mixed> $tenantData
     * @return Tenant
     * @throws BusinessException
     */
    public function convertToTenant(Lead $lead, array $tenantData): Tenant
    {
        // Idempotency Guard: Nếu hồ sơ Lead này đã được chuyển đổi thành công trước đó (do request retry hoặc duplicate submit)
        $freshLead = $lead->fresh() ?? $lead;
        if ($freshLead->converted_tenant_id !== null) {
            $convertedTenant = Tenant::find($freshLead->converted_tenant_id);
            if ($convertedTenant) {
                return $convertedTenant;
            }
        }

        $taxCode = trim($tenantData['tax_code'] ?? '');
        if (empty($taxCode)) {
            throw new BusinessException('Mã số thuế doanh nghiệp là bắt buộc khi chuyển đổi thành khách thuê chính thức.', 422);
        }

        // Kiểm tra chống trùng lặp mã số thuế với các khách thuê trong hệ thống
        $existingTenantWithTax = Tenant::withTrashed()->where('tax_code', $taxCode)->first();
        if ($existingTenantWithTax) {
            // Idempotency check: Nếu đúng là khách thuê được tạo từ chính Lead này
            if ($existingTenantWithTax->converted_from_lead_id === $lead->id) {
                return $existingTenantWithTax;
            }

            // Trường hợp 1: Công ty cũ thuê thêm mặt bằng ở tòa nhà khác (Multi-building Tenant Expansion)
            return DB::transaction(function () use ($lead, $existingTenantWithTax) {
                $lead->status = LeadStatus::WON;
                $lead->converted_tenant_id = $existingTenantWithTax->id;
                $lead->converted_at = now();
                $lead->save();

                LeadActivity::create([
                    'lead_id'       => $lead->id,
                    'sales_id'      => $lead->assigned_sales_id,
                    'activity_type' => 'NOTE',
                    'title'         => 'Chốt hợp đồng - Khách thuê mở rộng',
                    'content'       => "Chốt hợp đồng thành công. Lead được liên kết với hồ sơ Khách thuê hiện hữu: {$existingTenantWithTax->company_name} ({$existingTenantWithTax->tenant_code}).",
                    'event_at'      => now(),
                ]);

                $notif = app(NotificationService::class);
                $bId = $lead->building_id ? (string) $lead->building_id : null;
                $sub = "Mã KH: {$existingTenantWithTax->tenant_code} • MST: {$existingTenantWithTax->tax_code}";
                $notif->notifyRole(\App\Enums\UserRole::ADMIN->value, 'tenant', 'success', 'Khách thuê mở rộng', "Chốt hợp đồng thuê thêm mặt bằng: {$existingTenantWithTax->company_name}", $sub, $bId, '/admin/tenants');
                if ($bId) {
                    $notif->notifyRole(\App\Enums\UserRole::PROPERTY_MANAGER->value, 'tenant', 'info', 'Khách thuê mở rộng', "Doanh nghiệp đối tác mở rộng thuê thêm: {$existingTenantWithTax->company_name}", $sub, $bId, '/pm/tenants');
                }

                return $existingTenantWithTax;
            });
        }

        // Kiểm tra chống trùng lặp login_email với các khách thuê trong hệ thống
        $loginEmail = trim($tenantData['login_email'] ?? $lead->email ?? '');
        if (!empty($loginEmail)) {
            $existingTenantWithEmail = Tenant::withTrashed()->where('login_email', $loginEmail)->first();
            if ($existingTenantWithEmail) {
                throw new BusinessException('Email đã được sử dụng, vui lòng dùng email khác.', 422);
            }
        }

        return DB::transaction(function () use ($lead, $tenantData, $taxCode, $loginEmail) {
            $tenantCode = $tenantData['tenant_code'] ?? $this->tenantService->generateTenantCode();

            $hasExplicitPassword = !empty($tenantData['password']);
            $rawPassword = $hasExplicitPassword ? $tenantData['password'] : \App\Helpers\PasswordHelper::DEFAULT_PASSWORD;

            $tenant = Tenant::create([
                'tenant_code' => $tenantCode,
                'converted_from_lead_id' => $lead->id,
                'company_name' => $tenantData['company_name'] ?? $lead->company_name ?? $lead->contact_full_name,
                'tax_code' => $taxCode,
                'business_license_private_path' => $tenantData['business_license_private_path'] ?? 'licenses/default.pdf',
                'representative_name' => $tenantData['representative_name'] ?? $lead->contact_full_name,
                'representative_position' => $tenantData['representative_position'] ?? 'Đại diện theo pháp luật',
                'headquarter_address' => $tenantData['headquarter_address'] ?? 'Đang cập nhật',
                'login_email' => $loginEmail,
                'billing_email' => $tenantData['billing_email'] ?? $loginEmail,
                'contact_phone' => $tenantData['contact_phone'] ?? $lead->phone,
                'password' => $rawPassword,
                'must_change_password' => true,
                'initial_password_issued_at' => $hasExplicitPassword ? now() : null,
                'status' => 'ACTIVE',
                'created_by_sales_id' => $lead->assigned_sales_id,
            ]);

            if ($hasExplicitPassword) {
                $tenant->initial_plain_password = $rawPassword;
            }

            $lead->status = LeadStatus::WON;
            $lead->converted_tenant_id = $tenant->id;
            $lead->converted_at = now();
            $lead->save();

            LeadActivity::create([
                'lead_id' => $lead->id,
                'sales_id' => $lead->assigned_sales_id,
                'activity_type' => 'NOTE',
                'title' => 'Chuyển đổi thành công sang Khách thuê chính thức',
                'content' => "Khách hàng chốt thuê thành công và được tạo hồ sơ doanh nghiệp mã [{$tenant->tenant_code}].",
                'event_at' => now(),
            ]);

            $notif = app(NotificationService::class);
            $bId = $lead->building_id ? (string) $lead->building_id : null;
            $sub = "Mã KH: {$tenant->tenant_code} • MST: {$tenant->tax_code}";
            $notif->notifyRole(\App\Enums\UserRole::ADMIN->value, 'tenant', 'success', 'Chốt Khách thuê', "Chuyển đổi Lead thành Khách thuê: {$tenant->company_name}", $sub, $bId, '/admin/tenants');
            if ($bId) {
                $notif->notifyBuildingAccountants($bId, 'tenant', 'info', 'Khách thuê mới', "Khách thuê mới chờ lập hợp đồng: {$tenant->company_name}", $sub, '/accountant/tenants');
            } else {
                $notif->notifyRole(\App\Enums\UserRole::ACCOUNTANT->value, 'tenant', 'info', 'Khách thuê mới', "Khách thuê mới chờ lập hợp đồng: {$tenant->company_name}", $sub, null, '/accountant/tenants');
            }
            if ($lead->assigned_sales_id) {
                $notif->notifyUser(\App\Enums\UserRole::SALES->value, (string) $lead->assigned_sales_id, 'lead', 'success', 'Chốt Lead WON', "Đã chuyển đổi {$tenant->company_name} thành Khách thuê", $sub, $bId, '/sales/contracts');
            }

            return $tenant;
        });
    }

    /**
     * Tìm Lead trùng lặp trong 30 ngày gần nhất theo cùng tòa nhà, cùng mặt bằng và SĐT/Email,
     * loại trừ các Lead đã chốt thành công (WON) để khách thuê cũ hỏi thuê thêm sàn vẫn tạo Lead NEW mới.
     */
    private function findRecentDuplicateLead(
        ?string $buildingId,
        ?string $unitId,
        string $phone,
        string $email,
        bool $withSales = false,
        bool $excludeWon = true,
        bool $matchUnit = true
    ): ?Lead {
        return Lead::query()
            ->when($buildingId, fn($q) => $q->where('building_id', $buildingId), fn($q) => $q->whereNull('building_id'))
            ->when($matchUnit && $unitId, fn($q) => $q->where('unit_id', $unitId))
            ->when($excludeWon, fn($q) => $q->where('status', '!=', LeadStatus::WON->value))
            ->where('created_at', '>=', now()->subDays(30))
            ->where(function ($q) use ($phone, $email) {
                if ($phone !== '' && $email !== '') {
                    $q->where('phone', $phone)->orWhere('email', $email);
                } elseif ($phone !== '') {
                    $q->where('phone', $phone);
                } elseif ($email !== '') {
                    $q->where('email', $email);
                }
            })
            ->when($withSales, fn($q) => $q->with('assignedSales'))
            ->first();
    }
}
