<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Services\PortalDashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller chuyên trách Phân hệ Quản trị & Vận hành Tòa nhà (Super Admin & Admin Portal).
 */
class AdminWebController extends Controller
{
    public function __construct(
        protected PortalDashboardService $portalDashboardService
    ) {}

    /**
     * Bảng điều khiển Tổng quan Quản trị Vận hành (Admin BMS Dashboard).
     */
    public function dashboard(Request $request): View
    {
        $viewData = $this->getAdminViewData($request, 'dashboard', 'Tổng quan vận hành toàn hệ thống');
        return view('admin.dashboard', $viewData);
    }

    /**
     * Quản lý Danh mục Tòa nhà & Mặt bằng.
     */
    public function buildings(Request $request): View
    {
        $viewData = $this->getAdminViewData($request, 'buildings', 'Quản lý tài nguyên mặt bằng tòa nhà');
        return view('admin.buildings', $viewData);
    }

    /**
     * Quản lý Hợp đồng thuê & Biên bản bàn giao.
     */
    public function contracts(Request $request): View|RedirectResponse
    {
        $user = $request->attributes->get('current_web_user') ?? auth()->user();
        $currentRole = $request->attributes->get('current_web_role');
        if (($user instanceof \App\Models\Sale || $currentRole === 'sales') && !$request->is('sales/*')) {
            return redirect()->route('sales.contracts');
        }
        $viewData = $this->getAdminViewData($request, 'contracts', 'Hợp đồng thuê & Biên bản bàn giao');
        return view('admin.contracts', $viewData);
    }

    /**
     * Quản lý Danh bạ Khách thuê doanh nghiệp.
     */
    public function tenants(Request $request): View
    {
        $viewData = $this->getAdminViewData($request, 'tenants', 'Quản lý khách hàng thuê');
        return view('admin.tenants', $viewData);
    }

    /**
     * Quản lý Ticket sự cố & Thi công kỹ thuật.
     */
    public function tickets(Request $request): View
    {
        $viewData = $this->getAdminViewData($request, 'tickets', 'Tiếp nhận & Xử lý Ticket sự cố');
        return view('admin.tickets', $viewData);
    }

    /**
     * Quản lý Kế toán & Công nợ toàn hệ thống.
     */
    public function billing(Request $request): View
    {
        $viewData = $this->getAdminViewData($request, 'billing', 'Báo cáo Doanh thu & Công nợ');
        return view('admin.billing', $viewData);
    }

    /**
     * Quản trị Nhân sự & Phân quyền RBAC (Chỉ dành riêng cho Super Admin).
     */
    public function staff(Request $request): View
    {
        $viewData = $this->getAdminViewData($request, 'staff', 'Quản trị nhân sự & Phân quyền RBAC');
        return view('admin.staff', $viewData);
    }

    /**
     * Thiết lập Cấu hình Email SMTP.
     */
    public function mailSettings(Request $request): View
    {
        $viewData = $this->getAdminViewData($request, 'mail-settings', 'Cấu hình Email hệ thống');
        return view('admin.mail-settings', $viewData);
    }

    // Quản lý Phễu khách hàng tiềm năng & Điều phối Lead CRM
    public function leads(Request $request): View
    {
        $viewData = $this->getAdminViewData($request, 'leads', 'Quản lý Leads khách hàng & Pipeline CRM');
        return view('admin.leads', $viewData);
    }

    /**
     * Tuyến điều hướng tương thích ngược (/admin).
     */
    public function index(Request $request): RedirectResponse
    {
        return redirect()->route('admin.dashboard');
    }

    /**
     * Chuẩn bị dữ liệu hiển thị đồng bộ cho Phân hệ Admin.
     */
    protected function getAdminViewData(Request $request, string $activeTab, string $breadcrumb): array
    {
        $user = $request->attributes->get('current_web_user') ?? auth()->user();
        $viewData = $this->portalDashboardService->getDashboardPortalData();

        $isSuper = ($user instanceof Admin && $user->is_super_admin);

        if ($user instanceof \App\Models\Sale) {
            $viewData['currentUserName'] = $user->name ?: 'Phạm Kinh Doanh (Sales)';
            $viewData['currentUserEmail'] = $user->email;
            $viewData['currentUserSub'] = 'Chuyên viên Sales • Phụ trách tòa nhà';
            $viewData['currentUserRoleLabel'] = 'SALES';
            $viewData['avatarInitial'] = 'SL';
            $viewData['roleBadge'] = 'Chuyên Viên Sales';

            $assignedBuildingIds = $user->buildings()->pluck('buildings.id')->toArray();
            $viewData['serverBuildings'] = collect($viewData['serverBuildings'] ?? [])->filter(function ($b) use ($assignedBuildingIds) {
                $bId = is_array($b) ? ($b['id'] ?? '') : ($b->id ?? '');
                return in_array($bId, $assignedBuildingIds);
            })->values();

            if (!empty($viewData['recentContracts'])) {
                $viewData['recentContracts'] = collect($viewData['recentContracts'])->filter(function ($c) use ($user) {
                    $creatorId = is_array($c) ? ($c['created_by_sales_id'] ?? null) : ($c->created_by_sales_id ?? null);
                    $status = is_array($c) ? ($c['status'] ?? '') : ($c->status ?? '');
                    $statusVal = $status instanceof \App\Enums\ContractStatus ? $status->value : (string) $status;
                    return $creatorId === $user->id && $statusVal === 'DRAFT';
                })->values();
            }
        } elseif ($user instanceof \App\Models\PropertyManager) {
            $viewData['currentUserName'] = $user->name ?: 'Đỗ Minh Quang (PM)';
            $viewData['currentUserEmail'] = $user->email;
            $viewData['currentUserSub'] = 'Ban Quản Lý • Phụ trách cao ốc';
            $viewData['currentUserRoleLabel'] = 'PM';
            $viewData['avatarInitial'] = 'PM';
            $viewData['roleBadge'] = 'Ban Quản Lý';

            $assignedBuildingIds = $user->buildings()->pluck('buildings.id')->toArray();
            if (!empty($assignedBuildingIds)) {
                $viewData['serverBuildings'] = collect($viewData['serverBuildings'] ?? [])->filter(function ($b) use ($assignedBuildingIds) {
                    $bId = is_array($b) ? ($b['id'] ?? '') : ($b->id ?? '');
                    return in_array($bId, $assignedBuildingIds);
                })->values();

                if (!empty($viewData['recentContracts'])) {
                    $viewData['recentContracts'] = collect($viewData['recentContracts'])->filter(function ($c) use ($assignedBuildingIds) {
                        $bId = is_array($c) ? ($c['building_id'] ?? '') : ($c->building_id ?? '');
                        return in_array($bId, $assignedBuildingIds);
                    })->values();
                }
            }
        } else {
            $rawName = (string) ($user?->name ?? ($isSuper ? 'Nguyễn Quản Trị Hệ Thống' : 'Phạm Quản Trị'));
            $viewData['currentUserName'] = trim((string) str_ireplace('Super Admin', 'Admin', $rawName));
            $viewData['currentUserEmail'] = $user?->email ?? 'admin.demo@officeleasing.vn';
            $viewData['currentUserSub'] = 'Quản lý hệ thống';
            $viewData['currentUserRoleLabel'] = 'ADMIN';
            $viewData['avatarInitial'] = 'AD';
            $viewData['roleBadge'] = 'Admin';
        }
        $viewData['bms_role'] = 'admin';
        $viewData['activeTab'] = $activeTab;
        $viewData['breadcrumb'] = $breadcrumb;

        if ($user) {
            $feed = app(\App\Services\NotificationService::class)->getFeedForUser($user);
            $viewData['notifications'] = $feed['items'];
            $viewData['notificationUnreadCount'] = $feed['unread_count'];
        }

        return $viewData;
    }
}
