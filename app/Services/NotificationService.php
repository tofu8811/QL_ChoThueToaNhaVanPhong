<?php

namespace App\Services;

use App\Enums\ContractStatus;
use App\Enums\DebitNoteStatus;
use App\Enums\LeadStatus;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Enums\UnitStatus;
use App\Enums\UserRole;
use App\Models\Accountant;
use App\Models\Admin;
use App\Models\Building;
use App\Models\Contract;
use App\Models\DebitNote;
use App\Models\Lead;
use App\Models\PropertyManager;
use App\Models\Sale;
use App\Models\SystemNotification;
use App\Models\SystemNotificationRead;
use App\Models\Tenant;
use App\Models\Ticket;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Service Thông báo Dùng chung Toàn Hệ thống (Shared Notification Engine)
 * cho cả 5 vai trò: Admin, Property Manager, Sales, Accountant, Tenant.
 */
class NotificationService
{
    private const STYLE_MAP = [
        'lead'       => ['icon' => 'fa-solid fa-filter-circle-dollar', 'bg' => '#fff7ed', 'color' => '#ea580c', 'badge' => 'background:#fff7ed;color:#c2410c;'],
        'contract'   => ['icon' => 'fa-solid fa-file-signature',       'bg' => '#eff6ff', 'color' => '#2563eb', 'badge' => 'background:#eff6ff;color:#1d4ed8;'],
        'ticket'     => ['icon' => 'fa-solid fa-screwdriver-wrench',   'bg' => '#fef2f2', 'color' => '#e11d48', 'badge' => 'background:#fef2f2;color:#e11d48;'],
        'billing'    => ['icon' => 'fa-solid fa-file-invoice-dollar',  'bg' => '#fef3c7', 'color' => '#d97706', 'badge' => 'background:#fef3c7;color:#b45309;'],
        'unit'       => ['icon' => 'fa-solid fa-building-circle-check','bg' => '#f0fdf4', 'color' => '#16a34a', 'badge' => 'background:#f0fdf4;color:#15803d;'],
        'building'   => ['icon' => 'fa-solid fa-city',                 'bg' => '#eff6ff', 'color' => '#2563eb', 'badge' => 'background:#eff6ff;color:#1d4ed8;'],
        'assignment' => ['icon' => 'fa-solid fa-user-check',           'bg' => '#eef2ff', 'color' => '#4f46e5', 'badge' => 'background:#eef2ff;color:#4338ca;'],
        'tenant'     => ['icon' => 'fa-solid fa-building-user',        'bg' => '#ecfdf5', 'color' => '#059669', 'badge' => 'background:#ecfdf5;color:#047857;'],
        'staff'      => ['icon' => 'fa-solid fa-users-gear',           'bg' => '#f3e8ff', 'color' => '#7e22ce', 'badge' => 'background:#f3e8ff;color:#6b21a8;'],
        'mail'       => ['icon' => 'fa-solid fa-envelope-circle-check','bg' => '#ecfeff', 'color' => '#0891b2', 'badge' => 'background:#ecfeff;color:#0e7490;'],
        'system'     => ['icon' => 'fa-solid fa-bell',                 'bg' => '#f1f5f9', 'color' => '#334155', 'badge' => 'background:#f1f5f9;color:#334155;'],
    ];

    /**
     * Ma trận danh mục thông báo được phép hiển thị trên chuông theo đúng thẩm quyền từng Role.
     *
     * @var array<string, list<string>>
     */
    private const ALLOWED_CATEGORIES_BY_ROLE = [
        UserRole::ADMIN->value            => ['lead', 'building', 'unit', 'tenant', 'staff', 'assignment', 'mail', 'system'],
        UserRole::PROPERTY_MANAGER->value => ['contract', 'ticket', 'unit', 'building', 'assignment', 'system'],
        UserRole::SALES->value            => ['lead', 'contract', 'unit', 'building', 'assignment', 'tenant', 'system'],
        UserRole::ACCOUNTANT->value       => ['billing', 'contract', 'tenant', 'assignment', 'system'],
        UserRole::TENANT->value           => ['billing', 'ticket', 'contract', 'system'],
    ];

    /**
     * Gửi Notification (email/queue) an toàn sau khi DB transaction đã commit.
     * Bọc try-catch để lỗi cấu hình hoặc kết nối SMTP không làm HTTP 500 cho nghiệp vụ đã lưu.
     */
    public function sendSafely(mixed $notifiable, mixed $notification, string $context = 'email'): void
    {
        try {
            $notifiable->notify($notification);
        } catch (\Throwable $e) {
            Log::warning("Gửi thông báo ({$context}) thất bại sau commit: " . $e->getMessage());
        }
    }

    /**
     * Ghi nhận một thông báo mới vào CSDL (bọc try-catch an toàn để không làm gián đoạn nghiệp vụ chính).
     */
    public function push(array $payload): ?SystemNotification
    {
        try {
            if (!Schema::hasTable('system_notifications')) {
                return null;
            }

            return SystemNotification::create([
                'event_key'      => $payload['event_key'] ?? null,
                'target_role'    => $payload['target_role'] ?? 'all',
                'target_user_id' => $payload['target_user_id'] ?? null,
                'building_id'    => $payload['building_id'] ?? null,
                'type'           => $payload['type'] ?? 'info',
                'category'       => $payload['category'] ?? 'system',
                'badge_text'     => $payload['badge_text'] ?? 'THÔNG BÁO',
                'title'          => $payload['title'] ?? 'Thông báo hệ thống',
                'subtitle'       => $payload['subtitle'] ?? '',
                'action_url'     => $payload['action_url'] ?? null,
                'target_tab'     => $payload['target_tab'] ?? null,
                'nav_id'         => $payload['nav_id'] ?? null,
                'meta'           => $payload['meta'] ?? null,
            ]);
        } catch (\Throwable $e) {
            Log::warning('NotificationService::push failed: ' . $e->getMessage());
            return null;
        }
    }

    public function notifyRole(string $role, string $category, string $type, string $badgeText, string $title, string $subtitle, ?string $buildingId = null, ?string $actionUrl = null): void
    {
        $this->push([
            'target_role' => $role,
            'building_id' => $buildingId,
            'type'        => $type,
            'category'    => $category,
            'badge_text'  => $badgeText,
            'title'       => $title,
            'subtitle'    => $subtitle,
            'action_url'  => $actionUrl,
        ]);
    }

    public function notifyUser(string $role, string $userId, string $category, string $type, string $badgeText, string $title, string $subtitle, ?string $buildingId = null, ?string $actionUrl = null): void
    {
        $this->push([
            'target_role'    => $role,
            'target_user_id' => $userId,
            'building_id'    => $buildingId,
            'type'           => $type,
            'category'       => $category,
            'badge_text'     => $badgeText,
            'title'          => $title,
            'subtitle'       => $subtitle,
            'action_url'     => $actionUrl,
        ]);
    }

    /**
     * Gửi thông báo tới Ban Quản Lý (hoặc Kế toán/Sales) phụ trách một tòa nhà cụ thể.
     */
    public function notifyBuildingManagers(string $buildingId, string $category, string $type, string $badgeText, string $title, string $subtitle, ?string $actionUrl = '/pm/contracts'): void
    {
        try {
            if (!Schema::hasTable('manager_buildings')) {
                return;
            }
            $pmIds = DB::table('manager_buildings')->where('building_id', $buildingId)->pluck('pm_id')->unique();
            foreach ($pmIds as $pmId) {
                $this->notifyUser(UserRole::PROPERTY_MANAGER->value, (string) $pmId, $category, $type, $badgeText, $title, $subtitle, $buildingId, $actionUrl);
            }
        } catch (\Throwable $e) {
            Log::warning('NotificationService::notifyBuildingManagers failed: ' . $e->getMessage());
        }
    }

    public function notifyBuildingAccountants(string $buildingId, string $category, string $type, string $badgeText, string $title, string $subtitle, ?string $actionUrl = '/accountant/billing'): void
    {
        try {
            if (!Schema::hasTable('account_buildings')) {
                return;
            }
            $accIds = DB::table('account_buildings')->where('building_id', $buildingId)->pluck('accountant_id')->unique();
            foreach ($accIds as $accId) {
                $this->notifyUser(UserRole::ACCOUNTANT->value, (string) $accId, $category, $type, $badgeText, $title, $subtitle, $buildingId, $actionUrl);
            }
        } catch (\Throwable $e) {
            Log::warning('NotificationService::notifyBuildingAccountants failed: ' . $e->getMessage());
        }
    }

    public function notifyBuildingSales(string $buildingId, string $category, string $type, string $badgeText, string $title, string $subtitle, ?string $actionUrl = '/sales/available-units'): void
    {
        try {
            if (!Schema::hasTable('sale_buildings')) {
                return;
            }
            $salesIds = DB::table('sale_buildings')
                ->where('building_id', $buildingId)
                ->where('is_active', true)
                ->pluck('sales_id')
                ->unique();
            foreach ($salesIds as $saleId) {
                $this->notifyUser(UserRole::SALES->value, (string) $saleId, $category, $type, $badgeText, $title, $subtitle, $buildingId, $actionUrl);
            }
        } catch (\Throwable $e) {
            Log::warning('NotificationService::notifyBuildingSales failed: ' . $e->getMessage());
        }
    }

    /**
     * Tổng hợp danh sách thông báo đồng bộ cho đúng Role & Phạm vi dữ liệu của User đang đăng nhập.
     *
     * @return array{role: string, unread_count: int, total: int, items: array<int, array<string, mixed>>}
     */
    public function getFeedForUser(mixed $user, int $limit = 20): array
    {
        if (!$user) {
            return ['role' => 'guest', 'unread_count' => 0, 'total' => 0, 'items' => []];
        }

        $role = $this->resolveRole($user);
        $assignedBuildingIds = $this->resolveAssignedBuildingIds($user, $role);

        $readKeys = [];
        if (Schema::hasTable('system_notification_reads')) {
            $readKeys = SystemNotificationRead::where('reader_type', get_class($user))
                ->where('reader_id', (string) $user->id)
                ->pluck('notification_key')
                ->flip()
                ->all();
        }

        $items = [];

        // 1. Thông báo sự kiện lưu bền vững trong DB (system_notifications), lọc chặt theo category & route từng Role
        $allowedCategories = self::ALLOWED_CATEGORIES_BY_ROLE[$role] ?? ['system'];
        if (Schema::hasTable('system_notifications')) {
            $dbNotifs = SystemNotification::query()
                ->whereIn('target_role', [$role, 'all'])
                ->whereIn('category', $allowedCategories)
                ->where(function ($q) use ($user) {
                    $q->whereNull('target_user_id')
                      ->orWhere('target_user_id', (string) $user->id);
                })
                ->when($role === UserRole::ADMIN->value, function ($q) {
                    $q->where(function ($sub) {
                        $sub->whereNull('action_url')
                            ->orWhere(function ($u) {
                                $u->where('action_url', 'not like', '%/contracts%')
                                  ->where('action_url', 'not like', '%/tickets%');
                            });
                    });
                })
                ->when(
                    in_array($role, [UserRole::PROPERTY_MANAGER->value, UserRole::SALES->value, UserRole::ACCOUNTANT->value], true),
                    function ($q) use ($assignedBuildingIds) {
                        $q->where(function ($sub) use ($assignedBuildingIds) {
                            $sub->whereNull('building_id');
                            if (!empty($assignedBuildingIds)) {
                                $sub->orWhereIn('building_id', $assignedBuildingIds);
                            }
                        });
                    }
                )
                ->latest()
                ->take($limit)
                ->get();

            foreach ($dbNotifs as $n) {
                $key = 'db:' . $n->id;
                $items[] = $this->formatItem(
                    key: $key,
                    category: $n->category,
                    type: $n->type,
                    badgeText: $n->badge_text,
                    title: $n->title,
                    subtitle: (string) $n->subtitle,
                    actionUrl: $n->action_url ?: $this->defaultUrlForCategory($role, $n->category),
                    targetTab: $n->target_tab ?: $this->defaultTabForCategory($n->category),
                    navId: $n->nav_id ?: $this->defaultNavForCategory($n->category),
                    isRead: isset($readKeys[$key]),
                    createdAt: $n->created_at?->toIso8601String(),
                    createdAtHuman: $n->created_at?->diffForHumans() ?? 'Vừa xong'
                );
            }
        }

        // 2. Cảnh báo nghiệp vụ sống theo đúng Scope của từng Role (Live Operational Alerts)
        $liveItems = $this->buildLiveAlertsForRole($user, $role, $assignedBuildingIds, $readKeys);

        // Gộp & loại bỏ trùng lắp đơn giản, giữ tối đa $limit
        $merged = array_slice(array_merge($items, $liveItems), 0, $limit);
        $unreadCount = count(array_filter($merged, fn (array $item) => empty($item['is_read'])));
        $latestId = $merged[0]['id'] ?? null;
        $sidebarCounts = $this->buildSidebarCounts($user, $role, $assignedBuildingIds);

        return [
            'role'           => $role,
            'unread_count'   => $unreadCount,
            'total'          => count($merged),
            'latest_id'      => $latestId,
            'sidebar_counts' => $sidebarCounts,
            'items'          => array_values($merged),
        ];
    }

    /**
     * Tính toán số đếm badge trên Sidebar theo đúng vai trò & phạm vi tòa nhà được phân công.
     *
     * @return array<string, int>
     */
    public function buildSidebarCounts(mixed $user, string $role, array $assignedBuildingIds): array
    {
        $scopedBuildings = $assignedBuildingIds ?: ['__none__'];

        try {
            if ($role === UserRole::ADMIN->value) {
                return [
                    'total_buildings' => Schema::hasTable('buildings') ? Building::count() : 0,
                    'pending_leads'   => Schema::hasTable('leads')
                        ? Lead::where(fn ($q) => $q->whereNull('assigned_sales_id')->orWhere('status', LeadStatus::PENDING_ASSIGN))->count()
                        : 0,
                    'total_tenants'   => Schema::hasTable('tenants') ? Tenant::count() : 0,
                ];
            }

            if ($role === UserRole::PROPERTY_MANAGER->value) {
                return [
                    'total_buildings'     => count($assignedBuildingIds),
                    'pending_contracts'   => Schema::hasTable('contracts')
                        ? Contract::whereIn('building_id', $scopedBuildings)
                            ->whereIn('status', [ContractStatus::DRAFT, ContractStatus::RESERVED])
                            ->count()
                        : 0,
                    'open_tickets'        => Schema::hasTable('tickets')
                        ? Ticket::whereIn('building_id', $scopedBuildings)
                            ->whereIn('status', [TicketStatus::NEW, TicketStatus::IN_PROGRESS, TicketStatus::ON_HOLD])
                            ->count()
                        : 0,
                    'pending_debit_notes' => Schema::hasTable('debitnotes')
                        ? DebitNote::whereIn('building_id', $scopedBuildings)
                            ->whereIn('status', [DebitNoteStatus::ISSUED, DebitNoteStatus::PARTIALLY_PAID, DebitNoteStatus::OVERDUE])
                            ->count()
                        : 0,
                ];
            }

            if ($role === UserRole::SALES->value) {
                return [
                    'active_leads'      => Schema::hasTable('leads')
                        ? Lead::where('assigned_sales_id', $user->id)
                            ->whereNotIn('status', [LeadStatus::WON, LeadStatus::LOST])
                            ->count()
                        : 0,
                    'pending_contracts' => Schema::hasTable('contracts')
                        ? Contract::where(function ($q) use ($user) {
                            $q->where('created_by_sales_id', $user->id)
                              ->orWhereHas('tenant', fn ($t) => $t->where('created_by_sales_id', $user->id));
                        })
                            ->whereIn('status', [ContractStatus::DRAFT, ContractStatus::RESERVED])
                            ->count()
                        : 0,
                    'available_units'   => Schema::hasTable('units')
                        ? Unit::whereIn('building_id', $scopedBuildings)
                            ->whereIn('status', [UnitStatus::AVAILABLE, UnitStatus::EXPIRING_SOON])
                            ->count()
                        : 0,
                ];
            }

            if ($role === UserRole::ACCOUNTANT->value) {
                return [
                    'pending_debit_notes' => Schema::hasTable('debitnotes')
                        ? DebitNote::whereIn('building_id', $scopedBuildings)
                            ->whereIn('status', [DebitNoteStatus::ISSUED, DebitNoteStatus::PARTIALLY_PAID, DebitNoteStatus::OVERDUE])
                            ->count()
                        : 0,
                    'total_tenants'       => Schema::hasTable('tenants') ? Tenant::count() : 0,
                ];
            }

            if ($role === UserRole::TENANT->value) {
                return [
                    'open_tickets'        => Schema::hasTable('tickets')
                        ? Ticket::where('tenant_id', $user->id)
                            ->whereIn('status', [
                                TicketStatus::NEW,
                                TicketStatus::IN_PROGRESS,
                                TicketStatus::ON_HOLD,
                                TicketStatus::WAITING_CONFIRMATION,
                            ])->count()
                        : 0,
                    'pending_debit_notes' => Schema::hasTable('debitnotes')
                        ? DebitNote::where('tenant_id', $user->id)
                            ->whereIn('status', [DebitNoteStatus::ISSUED, DebitNoteStatus::PARTIALLY_PAID, DebitNoteStatus::OVERDUE])
                            ->count()
                        : 0,
                ];
            }
        } catch (\Throwable $e) {
            Log::warning('NotificationService::buildSidebarCounts failed: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * Đánh dấu 1 thông báo đã đọc (bền vững trong DB).
     */
    public function markAsRead(mixed $user, string $notificationKey): bool
    {
        if (!$user || !Schema::hasTable('system_notification_reads')) {
            return false;
        }

        SystemNotificationRead::updateOrCreate(
            [
                'reader_type'      => get_class($user),
                'reader_id'        => (string) $user->id,
                'notification_key' => $notificationKey,
            ],
            ['read_at' => now()]
        );

        return true;
    }

    /**
     * Đánh dấu toàn bộ thông báo hiện tại của user là đã đọc.
     */
    public function markAllAsRead(mixed $user): int
    {
        if (!$user || !Schema::hasTable('system_notification_reads')) {
            return 0;
        }

        $feed = $this->getFeedForUser($user, 50);
        $marked = 0;

        foreach ($feed['items'] as $item) {
            if (empty($item['is_read']) && !empty($item['id'])) {
                $this->markAsRead($user, (string) $item['id']);
                $marked++;
            }
        }

        return $marked;
    }

    protected function resolveRole(mixed $user): string
    {
        return match (true) {
            $user instanceof Admin           => UserRole::ADMIN->value,
            $user instanceof PropertyManager => UserRole::PROPERTY_MANAGER->value,
            $user instanceof Sale            => UserRole::SALES->value,
            $user instanceof Accountant      => UserRole::ACCOUNTANT->value,
            $user instanceof Tenant          => UserRole::TENANT->value,
            default                          => 'guest',
        };
    }

    protected function resolveAssignedBuildingIds(mixed $user, string $role): array
    {
        if (!in_array($role, [UserRole::PROPERTY_MANAGER->value, UserRole::SALES->value, UserRole::ACCOUNTANT->value], true)) {
            return [];
        }

        if (method_exists($user, 'buildings')) {
            return $user->buildings()->pluck('buildings.id')->map(fn ($id) => (string) $id)->all();
        }

        return [];
    }

    protected function buildLiveAlertsForRole(mixed $user, string $role, array $buildingIds, array $readKeys): array
    {
        $items = [];

        if ($role === UserRole::TENANT->value) {
            // Tenant: Hóa đơn chờ đóng / quá hạn, Ticket đang xử lý / chờ nghiệm thu, Hợp đồng sắp hết hạn
            if (Schema::hasTable('debitnotes')) {
                $notes = DebitNote::where('tenant_id', $user->id)
                    ->whereIn('status', [DebitNoteStatus::OVERDUE, DebitNoteStatus::ISSUED, DebitNoteStatus::PARTIALLY_PAID])
                    ->latest('due_date')
                    ->take(4)
                    ->get();

                foreach ($notes as $dn) {
                    $isOverdue = $dn->status === DebitNoteStatus::OVERDUE;
                    $key = 'live:tenant-dn:' . $dn->id . ':' . ($dn->status->value ?? $dn->status);
                    $items[] = $this->formatItem(
                        key: $key,
                        category: 'billing',
                        type: $isOverdue ? 'error' : 'warning',
                        badgeText: $isOverdue ? 'Hóa đơn quá hạn' : 'Thông báo cước',
                        title: 'Phiếu báo cước ' . $dn->debit_note_code . ': ' . number_format((float) $dn->remaining_debt_amount, 0, ',', '.') . ' đ',
                        subtitle: 'Hạn thanh toán: ' . ($dn->due_date?->format('d/m/Y') ?? '---'),
                        actionUrl: '/tenant/portal?tab=bills',
                        targetTab: 'bills',
                        navId: '',
                        isRead: isset($readKeys[$key])
                    );
                }
            }

            if (Schema::hasTable('tickets')) {
                $tickets = Ticket::where(function ($q) use ($user) {
                    $q->where('tenant_id', $user->id)->orWhere('creator_tenant_id', $user->id);
                })
                    ->whereIn('status', [TicketStatus::WAITING_CONFIRMATION, TicketStatus::IN_PROGRESS, TicketStatus::ON_HOLD])
                    ->latest('updated_at')
                    ->take(4)
                    ->get();

                foreach ($tickets as $tk) {
                    $isWaiting = $tk->status === TicketStatus::WAITING_CONFIRMATION;
                    $key = 'live:tenant-tk:' . $tk->id . ':' . ($tk->status->value ?? $tk->status);
                    $items[] = $this->formatItem(
                        key: $key,
                        category: 'ticket',
                        type: $isWaiting ? 'success' : 'info',
                        badgeText: $isWaiting ? 'Chờ nghiệm thu' : 'Đang xử lý',
                        title: ($isWaiting ? 'Cần nghiệm thu: ' : 'Ticket cập nhật: ') . $tk->title,
                        subtitle: 'Mã: ' . $tk->ticket_code,
                        actionUrl: '/tenant/portal?tab=tickets',
                        targetTab: 'tickets',
                        navId: '',
                        isRead: isset($readKeys[$key])
                    );
                }
            }

            if (Schema::hasTable('contracts')) {
                $tenantContracts = Contract::with('building')
                    ->where('tenant_id', $user->id)
                    ->whereIn('status', [ContractStatus::EXPIRING_SOON, ContractStatus::RESERVED])
                    ->latest('end_date')
                    ->take(2)
                    ->get();

                foreach ($tenantContracts as $tc) {
                    $isExpiring = $tc->status === ContractStatus::EXPIRING_SOON;
                    $key = 'live:tenant-contract:' . $tc->id . ':' . ($tc->status->value ?? $tc->status);
                    $items[] = $this->formatItem(
                        key: $key,
                        category: 'contract',
                        type: $isExpiring ? 'warning' : 'info',
                        badgeText: $isExpiring ? 'Hợp đồng sắp hết hạn' : 'Hợp đồng giữ chỗ',
                        title: ($tc->contract_number ?? 'HĐ') . ' • ' . ($tc->building?->name ?? 'Tòa nhà'),
                        subtitle: $isExpiring
                            ? ('Hết hạn ngày ' . ($tc->end_date?->format('d/m/Y') ?? '---') . ' • Liên hệ gia hạn')
                            : 'Đang giữ chỗ mặt bằng chờ hoàn tất ký duyệt',
                        actionUrl: '/tenant/portal?tab=workspace',
                        targetTab: 'workspace',
                        navId: '',
                        isRead: isset($readKeys[$key])
                    );
                }
            }

            return $items;
        }

        // Các role nội bộ BMS:
        if ($role === UserRole::PROPERTY_MANAGER->value && Schema::hasTable('tickets')) {
            $tickets = Ticket::with('building')
                ->when($role === UserRole::PROPERTY_MANAGER->value, fn ($q) => $q->whereIn('building_id', $buildingIds ?: ['__none__']))
                ->whereIn('status', [TicketStatus::NEW, TicketStatus::IN_PROGRESS, TicketStatus::ON_HOLD])
                ->latest()
                ->take(3)
                ->get();

            foreach ($tickets as $tk) {
                $priorityEnum = $tk->priority instanceof TicketPriority ? $tk->priority : TicketPriority::tryFrom((string) $tk->priority);
                $key = 'live:tk:' . $tk->id . ':' . ($tk->status instanceof \BackedEnum ? $tk->status->value : $tk->status);
                $items[] = $this->formatItem(
                    key: $key,
                    category: 'ticket',
                    type: 'warning',
                    badgeText: 'Ticket • ' . ($priorityEnum?->label() ?? 'Xử lý'),
                    title: $tk->title ?? 'Yêu cầu bảo trì kỹ thuật',
                    subtitle: ($tk->ticket_code ?? 'Ticket') . ' • ' . ($tk->building?->name ?? 'Tòa nhà'),
                    actionUrl: $role === UserRole::PROPERTY_MANAGER->value ? '/pm/tickets' : '/admin/tickets',
                    targetTab: 'tab-admin-tickets',
                    navId: 'nav-item-tickets',
                    isRead: isset($readKeys[$key])
                );
            }
        }

        if ($role === UserRole::ACCOUNTANT->value && Schema::hasTable('debitnotes')) {
            $notes = DebitNote::with('tenant')
                ->when($role === UserRole::ACCOUNTANT->value, fn ($q) => $q->whereIn('building_id', $buildingIds ?: ['__none__']))
                ->whereIn('status', [DebitNoteStatus::OVERDUE, DebitNoteStatus::ISSUED, DebitNoteStatus::PARTIALLY_PAID])
                ->latest()
                ->take(3)
                ->get();

            foreach ($notes as $dn) {
                $isOverdue = $dn->status === DebitNoteStatus::OVERDUE;
                $key = 'live:dn:' . $dn->id . ':' . ($dn->status instanceof \BackedEnum ? $dn->status->value : $dn->status);
                $items[] = $this->formatItem(
                    key: $key,
                    category: 'billing',
                    type: $isOverdue ? 'error' : 'warning',
                    badgeText: 'Công nợ • ' . $dn->status_label,
                    title: ($dn->tenant?->company_name ?? 'Khách thuê') . ' — ' . number_format((float) $dn->total_amount, 0, ',', '.') . ' đ',
                    subtitle: 'Hóa đơn ' . $dn->debit_note_code . ' • Hạn: ' . ($dn->due_date?->format('d/m/Y') ?? '---'),
                    actionUrl: $role === UserRole::ACCOUNTANT->value ? '/accountant/billing' : '/admin/dashboard',
                    targetTab: 'tab-admin-billing',
                    navId: 'nav-item-billing',
                    isRead: isset($readKeys[$key])
                );
            }
        }

        if (in_array($role, [UserRole::ADMIN->value, UserRole::SALES->value], true) && Schema::hasTable('leads')) {
            $leads = Lead::with('building')
                ->when($role === UserRole::ADMIN->value, function ($q) {
                    $q->where(fn ($sub) => $sub->whereNull('assigned_sales_id')->orWhere('status', LeadStatus::PENDING_ASSIGN));
                })
                ->when($role === UserRole::SALES->value, fn ($q) => $q->where('assigned_sales_id', $user->id)->whereIn('status', [LeadStatus::NEW, LeadStatus::NEGOTIATING]))
                ->latest()
                ->take(3)
                ->get();

            foreach ($leads as $lead) {
                $isPending = ($lead->status === LeadStatus::PENDING_ASSIGN || $lead->assigned_sales_id === null);
                $key = 'live:lead:' . $lead->id . ':' . ($lead->status instanceof \BackedEnum ? $lead->status->value : $lead->status);
                $items[] = $this->formatItem(
                    key: $key,
                    category: 'lead',
                    type: $isPending ? 'warning' : 'info',
                    badgeText: $isPending ? 'Lead chờ phân bổ' : 'Lead cần chăm sóc',
                    title: ($lead->company_name ?: $lead->contact_full_name),
                    subtitle: 'Quan tâm: ' . ($lead->building?->name ?? 'Tòa nhà') . ' • SĐT: ' . ($lead->phone ?? '---'),
                    actionUrl: $role === UserRole::SALES->value ? '/sales/leads' : '/admin/leads',
                    targetTab: 'tab-sales-leads',
                    navId: 'nav-item-leads',
                    isRead: isset($readKeys[$key])
                );
            }
        }

        if (in_array($role, [UserRole::PROPERTY_MANAGER->value, UserRole::SALES->value], true) && Schema::hasTable('contracts')) {
            $alertContracts = Contract::with(['building', 'tenant'])
                ->when($role === UserRole::PROPERTY_MANAGER->value, fn ($q) => $q->whereIn('building_id', $buildingIds ?: ['__none__']))
                ->when($role === UserRole::SALES->value, fn ($q) => $q->where('created_by_sales_id', $user->id))
                ->whereIn('status', [ContractStatus::DRAFT, ContractStatus::RESERVED])
                ->latest()
                ->take(3)
                ->get();

            foreach ($alertContracts as $c) {
                $stEnum = $c->status instanceof ContractStatus ? $c->status : ContractStatus::tryFrom((string) $c->status);
                $stVal = $stEnum?->value ?? (string) $c->status;
                $key = 'live:contract:' . $c->id . ':' . $stVal;
                $badgeLabel = $stEnum === ContractStatus::RESERVED ? 'Hợp đồng giữ chỗ mới' : 'Hợp đồng dự thảo mới';
                $items[] = $this->formatItem(
                    key: $key,
                    category: 'contract',
                    type: 'info',
                    badgeText: $badgeLabel,
                    title: ($c->contract_number ?? 'HĐ') . ' • ' . ($c->tenant?->company_name ?? 'Khách thuê'),
                    subtitle: 'Tòa nhà: ' . ($c->building?->name ?? '---') . ' • Chờ xử lý / ký duyệt',
                    actionUrl: match ($role) {
                        UserRole::PROPERTY_MANAGER->value => '/pm/contracts',
                        UserRole::SALES->value            => '/sales/contracts',
                        UserRole::ACCOUNTANT->value       => '/accountant/contracts',
                        default                           => '/admin/contracts',
                    },
                    targetTab: 'tab-admin-contracts',
                    navId: 'nav-item-contracts',
                    isRead: isset($readKeys[$key])
                );
            }
        }

        if (in_array($role, [UserRole::ADMIN->value, UserRole::PROPERTY_MANAGER->value], true) && Schema::hasTable('units')) {
            $expCount = Unit::where('status', UnitStatus::EXPIRING_SOON)
                ->when($role === UserRole::PROPERTY_MANAGER->value, fn ($q) => $q->whereIn('building_id', $buildingIds ?: ['__none__']))
                ->count();

            if ($expCount > 0) {
                $key = 'live:expiring-units:' . $role . ':' . $expCount;
                $items[] = $this->formatItem(
                    key: $key,
                    category: 'unit',
                    type: 'warning',
                    badgeText: 'Mặt bằng sắp hết hạn',
                    title: "Có {$expCount} mặt bằng sắp hết hạn hợp đồng",
                    subtitle: 'Cần liên hệ gia hạn hoặc chuẩn bị mở chào thuê lại',
                    actionUrl: $role === UserRole::PROPERTY_MANAGER->value ? '/pm/buildings' : '/admin/buildings',
                    targetTab: 'tab-admin-buildings',
                    navId: 'nav-item-buildings',
                    isRead: isset($readKeys[$key])
                );
            }
        }

        return $items;
    }

    protected function formatItem(
        string $key,
        string $category,
        string $type,
        string $badgeText,
        string $title,
        string $subtitle,
        string $actionUrl,
        string $targetTab,
        string $navId,
        bool $isRead = false,
        ?string $createdAt = null,
        string $createdAtHuman = 'Hệ thống'
    ): array {
        $style = self::STYLE_MAP[$category] ?? self::STYLE_MAP['system'];

        return [
            'id'               => $key,
            'category'         => $category,
            'type'             => $type,
            'icon'             => $style['icon'],
            'icon_bg'          => $style['bg'],
            'icon_color'       => $style['color'],
            'badge_text'       => $badgeText,
            'badge_style'      => $style['badge'],
            'title'            => $title,
            'subtitle'         => $subtitle,
            'action_url'       => $actionUrl,
            'target_tab'       => $targetTab,
            'nav_id'           => $navId,
            'is_read'          => $isRead,
            'created_at'       => $createdAt,
            'created_at_human' => $createdAtHuman,
        ];
    }

    protected function defaultUrlForCategory(string $role, string $category): string
    {
        if ($role === UserRole::TENANT->value) {
            return match ($category) {
                'billing' => '/tenant/portal?tab=bills',
                'ticket'  => '/tenant/portal?tab=tickets',
                default   => '/tenant/portal?tab=workspace',
            };
        }

        $prefix = match ($role) {
            UserRole::PROPERTY_MANAGER->value => '/pm',
            UserRole::SALES->value            => '/sales',
            UserRole::ACCOUNTANT->value       => '/accountant',
            default                           => '/admin',
        };

        return match ($category) {
            'building', 'unit' => $role === UserRole::SALES->value ? '/sales/available-units' : "{$prefix}/buildings",
            'contract'         => "{$prefix}/contracts",
            'lead'             => $role === UserRole::ADMIN->value ? '/admin/leads' : '/sales/leads',
            'tenant'           => $role === UserRole::ACCOUNTANT->value ? '/accountant/tenants' : '/admin/tenants',
            'ticket'           => $role === UserRole::PROPERTY_MANAGER->value ? '/pm/tickets' : '/admin/tickets',
            'billing'          => $role === UserRole::ACCOUNTANT->value ? '/accountant/billing' : ($role === UserRole::PROPERTY_MANAGER->value ? '/pm/utilities' : '/admin/dashboard'),
            'staff'               => '/admin/staff',
            'assignment'          => match ($role) {
                UserRole::PROPERTY_MANAGER->value => '/pm/buildings',
                UserRole::SALES->value            => '/sales/available-units',
                UserRole::ACCOUNTANT->value       => '/accountant/billing',
                default                           => '/admin/staff',
            },
            'mail'                => '/admin/mail-settings',
            default            => "{$prefix}/dashboard",
        };
    }

    protected function defaultTabForCategory(string $category): string
    {
        return match ($category) {
            'building', 'unit' => 'tab-admin-buildings',
            'contract'         => 'tab-admin-contracts',
            'lead'             => 'tab-sales-leads',
            'tenant'           => 'tab-admin-tenants',
            'ticket'           => 'tab-admin-tickets',
            'billing'          => 'tab-admin-billing',
            'staff', 'assignment' => 'tab-admin-staff',
            'mail'             => 'tab-admin-mail-settings',
            default            => 'tab-admin-dashboard',
        };
    }

    protected function defaultNavForCategory(string $category): string
    {
        return match ($category) {
            'building', 'unit' => 'nav-item-buildings',
            'contract'         => 'nav-item-contracts',
            'lead'             => 'nav-item-leads',
            'tenant'           => 'nav-item-tenants',
            'ticket'           => 'nav-item-tickets',
            'billing'          => 'nav-item-billing',
            'staff', 'assignment' => 'nav-item-staff',
            'mail'             => 'nav-item-mail-settings',
            default            => 'nav-item-dashboard',
        };
    }
}
