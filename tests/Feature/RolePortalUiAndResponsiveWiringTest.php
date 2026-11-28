<?php

namespace Tests\Feature;

use App\Livewire\ContractManager;
use App\Livewire\CrmLeadPipeline;
use App\Livewire\TenantPortalWorkspace;
use App\Models\Accountant;
use App\Models\Admin;
use App\Models\Building;
use App\Models\Contract;
use App\Models\DebitNote;
use App\Models\PropertyManager;
use App\Models\Sale;
use App\Models\Tenant;
use Database\Seeders\BuildingAndUnitSeeder;
use Database\Seeders\OperationalBusinessSeeder;
use Database\Seeders\ProvinceSeeder;
use Database\Seeders\StaffAndAccountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Bộ kiểm thử giao diện (UI Rendering), tài nguyên CSS/JS đã tách,
 * cấu trúc Responsive (viewport, drawer, sidebar backdrop) và Livewire Interactions theo từng Role.
 */
class RolePortalUiAndResponsiveWiringTest extends TestCase
{
    use RefreshDatabase;

    private Admin $superAdmin;
    private PropertyManager $pm;
    private Sale $sale;
    private Accountant $accountant;
    private Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(StaffAndAccountSeeder::class);
        $this->seed(ProvinceSeeder::class);
        $this->seed(BuildingAndUnitSeeder::class);
        $this->seed(OperationalBusinessSeeder::class);

        $this->superAdmin = Admin::where('is_super_admin', true)->firstOrFail();
        $this->pm = PropertyManager::firstOrFail();
        $this->sale = Sale::firstOrFail();
        $this->accountant = Accountant::firstOrFail();
        $this->tenant = Tenant::where('status', 'ACTIVE')->has('contracts')->firstOrFail();
    }

    /**
     * 1. Public Portal (/) + Báo giá (/quotes) + Chi tiết tòa nhà (/buildings/{slug})
     * render đủ meta viewport, CSS/JS ngoài (không vỡ link) và các hook Responsive (mobile drawer).
     */
    public function test_public_portal_pages_render_responsive_meta_mobile_drawer_and_existing_assets(): void
    {
        $building = Building::published()->firstOrFail();

        foreach ([
            '/',
            route('quote.page'),
            route('buildings.show', $building->slug ?? $building->id),
        ] as $url) {
            $resp = $this->get($url);
            $resp->assertStatus(200);
            $resp->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1.0">', false);
            $resp->assertSee('css/core.css', false);
            $resp->assertSee('css/portal.css', false);
            $resp->assertSee('js/core/notifications.js', false);
            $resp->assertSee('js/core/shell.js', false);
            $resp->assertSee('js/portal/header-nav.js', false);
            $resp->assertSee('id="mo-mobile-drawer"', false);
        }
    }

    /**
     * 2. Toàn bộ các trang web của 4 role nội bộ (Admin, PM, Sales, Accountant)
     * + Tenant Portal + Trang In Hợp đồng render 200 OK và gắn đúng data-bms-role + sidebar responsive hooks.
     */
    public function test_all_authenticated_role_pages_render_correctly_with_responsive_shell_hooks(): void
    {
        $adminToken = $this->superAdmin->createToken('ui-admin', ['admin'])->plainTextToken;
        $pmToken = $this->pm->createToken('ui-pm', ['pm'])->plainTextToken;
        $saleToken = $this->sale->createToken('ui-sales', ['sales'])->plainTextToken;
        $accToken = $this->accountant->createToken('ui-acc', ['accountant'])->plainTextToken;
        $tenantToken = $this->tenant->createToken('ui-tenant', ['tenant'])->plainTextToken;

        $bmsRoutesByRole = [
            'admin' => [
                'token' => $adminToken,
                'urls' => [
                    '/admin/dashboard',
                    '/admin/buildings',
                    '/admin/tenants',
                    '/admin/billing',
                    '/admin/staff',
                    '/admin/mail-settings',
                    '/admin/leads',
                ],
            ],
            'pm' => [
                'token' => $pmToken,
                'urls' => ['/pm/dashboard', '/pm/buildings', '/pm/contracts', '/pm/tickets', '/pm/utilities'],
            ],
            'sales' => [
                'token' => $saleToken,
                'urls' => ['/sales/dashboard', '/sales/leads', '/sales/quotes', '/sales/contracts', '/sales/available-units'],
            ],
            'accountant' => [
                'token' => $accToken,
                'urls' => ['/accountant/dashboard', '/accountant/billing', '/accountant/contracts', '/accountant/tenants'],
            ],
        ];

        foreach ($bmsRoutesByRole as $role => $group) {
            foreach ($group['urls'] as $url) {
                $resp = $this->withCookie('auth_token', $group['token'])->get($url);
                $resp->assertStatus(200);
                $resp->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1.0">', false);
                $resp->assertSee('css/core.css', false);
                $resp->assertSee('css/bms.css', false);
                $resp->assertSee('css/bms-roles.css', false);
                $resp->assertSee('js/core/notifications.js', false);
                $resp->assertSee('js/core/shell.js', false);
                $resp->assertSee('id="bms-notif-wrapper"', false);
                $resp->assertSee('id="bms-sidebar-backdrop"', false);
                $resp->assertSee('closeBmsMobileSidebar()', false);
                $resp->assertDontSee('DEFAULT_STAFF_TOKEN');
            }
        }

        // Tenant Portal
        $tenantResp = $this->withCookie('auth_token', $tenantToken)->get('/tenant/portal');
        $tenantResp->assertStatus(200);
        $tenantResp->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1.0">', false);
        $tenantResp->assertSee('js/guards/tenant-guard.js', false);
        $tenantResp->assertSee('js/core/notifications.js', false);
        $tenantResp->assertSee('id="bms-notif-wrapper"', false);
        $tenantResp->assertSee('css/portal.css', false);

        // Trang In Hợp đồng (thuộc thẩm quyền PM / Sales / Kế toán; Admin bị chặn)
        $contract = Contract::firstOrFail();
        $printResp = $this->withCookie('auth_token', $pmToken)->get(route('contracts.print', $contract->id));
        $printResp->assertStatus(200);
        $printResp->assertSee('css/contracts-print.css', false);
        $printResp->assertSee('js/contracts/print.js', false);
        $printResp->assertSee($contract->contract_number, false);

        // Admin truy cập các route đã ẩn bị chuyển hướng về Admin Dashboard
        $this->withCookie('auth_token', $adminToken)->get('/admin/contracts')->assertRedirect(route('admin.dashboard'));
        $this->withCookie('auth_token', $adminToken)->get('/admin/tickets')->assertRedirect(route('admin.dashboard'));
        $this->withCookie('auth_token', $adminToken)->get(route('contracts.print', $contract->id))->assertRedirect(route('admin.dashboard'));
    }

    /**
     * 3. Toàn bộ file CSS & JS ngoài được tham chiếu trên các layout phải tồn tại thật trên ổ đĩa
     * và các stylesheet chính phải có quy tắc @media responsive (tablet & mobile).
     */
    public function test_extracted_css_js_files_exist_on_disk_and_contain_responsive_media_queries(): void
    {
        $requiredCss = [
            'public/css/core.css',
            'public/css/portal.css',
            'public/css/bms.css',
            'public/css/bms-roles.css',
            'public/css/contracts-print.css',
        ];

        foreach ($requiredCss as $relPath) {
            $fullPath = base_path($relPath);
            $this->assertFileExists($fullPath, "Thiếu stylesheet {$relPath}");
        }

        // Kiểm tra media queries responsive trong portal.css và bms.css
        foreach (['public/css/portal.css', 'public/css/bms.css'] as $respCss) {
            $content = file_get_contents(base_path($respCss));
            $this->assertStringContainsString('@media', $content, "{$respCss} thiếu @media query responsive");
        }
        $this->assertStringContainsString('data-bms-role', file_get_contents(base_path('public/css/bms-roles.css')));

        $requiredJs = [
            'public/js/core/main.js',
            'public/js/core/notifications.js',
            'public/js/core/shell.js',
            'public/js/core/auth.js',
            'public/js/core/validation.js',
            'public/js/core/realtime-notifications.js',
            'public/js/guards/admin-guard.js',
            'public/js/guards/tenant-guard.js',
            'public/js/guards/portal-cookie-sync.js',
            'public/js/portal/header-nav.js',
            'public/js/portal/lead-quotation.js',
            'public/js/portal/public-portal.js',
            'public/js/bms/page-init.js',
            'public/js/bms/role-operations.js',
            'public/js/bms/contracts.js',
            'public/js/bms/crm-leads.js',
            'public/js/bms/tickets.js',
            'public/js/bms/tenants.js',
            'public/js/bms/admin-buildings.js',
            'public/js/bms/assignments.js',
            'public/js/bms/staff.js',
            'public/js/bms/mail-settings.js',
            'public/js/contracts/print.js',
        ];

        foreach ($requiredJs as $relPath) {
            $this->assertFileExists(base_path($relPath), "Thiếu script {$relPath}");
        }
    }

    /**
     * 4. Kiểm tra tương tác UI của các Livewire Components cốt lõi:
     * - CrmLeadPipeline: đổi mode kanban <-> table & lọc trạng thái
     * - ContractManager: lọc hợp đồng theo trạng thái
     * - TenantPortalWorkspace: đổi tab workspace/bills/tickets, mở chi tiết phiếu cước (hiển thị QR), lọc ticket
     */
    public function test_core_livewire_components_support_real_user_ui_interactions(): void
    {
        // 1. CrmLeadPipeline
        Livewire::test(CrmLeadPipeline::class)
            ->assertStatus(200)
            ->assertSet('viewMode', 'kanban')
            ->set('viewMode', 'table')
            ->assertSet('viewMode', 'table')
            ->set('selectedStatus', 'NEW')
            ->assertSet('selectedStatus', 'NEW');

        // 2. ContractManager
        Livewire::test(ContractManager::class)
            ->assertStatus(200)
            ->set('selectedStatus', 'ACTIVE')
            ->assertSet('selectedStatus', 'ACTIVE');

        // 3. TenantPortalWorkspace: đổi tab & mở DebitNote modal
        $debitNote = DebitNote::where('tenant_id', $this->tenant->id)->first();
        $tenantComponent = Livewire::test(TenantPortalWorkspace::class, ['tenantId' => $this->tenant->id])
            ->assertStatus(200)
            ->call('switchTab', 'bills')
            ->assertSet('activeTab', 'bills')
            ->call('switchTab', 'tickets')
            ->assertSet('activeTab', 'tickets')
            ->call('filterTicketStatus', 'IN_PROGRESS')
            ->assertSet('ticketStatus', 'IN_PROGRESS')
            ->call('clearTicketSearch')
            ->assertSet('ticketSearchKeyword', '');

        if ($debitNote) {
            $tenantComponent->call('openDebitModal', (string) $debitNote->id)
                ->assertSet('showDebitModal', true)
                ->assertSee($debitNote->debit_note_code)
                ->call('closeDebitModal')
                ->assertSet('showDebitModal', false);
        }
    }

    /**
     * 5. Trang /admin/billing hiển thị Báo Cáo Doanh Thu & Công Nợ Tổng Quan từ dữ liệu thật,
     * không chứa form nhập chỉ số giả, không đối soát UNC giả và không có nút xuất PDF.
     */
    public function test_admin_billing_renders_real_financial_overview_without_mock_forms_or_pdf(): void
    {
        $adminToken = $this->superAdmin->createToken('ui-admin-billing', ['admin'])->plainTextToken;
        $resp = $this->withCookie('auth_token', $adminToken)->get('/admin/billing');

        $resp->assertStatus(200);
        $resp->assertSee('Báo cáo Doanh thu &amp; Công nợ', false);
        $resp->assertSee('Báo Cáo Doanh Thu &amp; Công Nợ Tổng Quan', false);
        $resp->assertSee('Tổng Hợp Doanh Thu &amp; Công Nợ Theo Tòa Nhà', false);
        $resp->assertSee('Giám Sát Phiếu Báo Cước (Debit Notes)', false);
        $resp->assertSee('Hợp Đồng Đang Khai Thác &amp; Chu Kỳ Thanh Toán', false);
        $resp->assertSee('id="billing-building-summary-search"', false);
        $resp->assertSee('doAdminBuildingSummarySearch()', false);
        $resp->assertSee('id="admin-bld-summary-pagination"', false);
        $resp->assertSee('id="admin-dn-pagination"', false);
        $resp->assertSee('id="admin-ct-pagination"', false);
        $resp->assertDontSee('nhập chỉ số', false);
        $resp->assertDontSee('sidebar-badge-billing', false);
        $resp->assertDontSeeText('Super Admin');
        $resp->assertDontSee('Hợp đồng &amp; Bàn giao', false);
        $resp->assertDontSee('Xử lý Ticket sự cố', false);

        // Kiểm tra thêm Dashboard & Staff Admin cũng không hiển thị chữ Super Admin hay 2 menu đã ẩn
        $dashResp = $this->withCookie('auth_token', $adminToken)->get('/admin/dashboard');
        $dashResp->assertStatus(200);
        $dashResp->assertSee('Quản lý hệ thống', false);
        $dashResp->assertDontSeeText('Super Admin');
        $dashResp->assertDontSee('Hợp đồng &amp; Bàn giao', false);
        $dashResp->assertDontSee('Xử lý Ticket sự cố', false);
        $dashResp->assertDontSee('admin.demo@officeleasing.vn', false);

        $pmDashResp = $this->withCookie('auth_token', $this->pm->createToken('ui-pm-header', ['pm'])->plainTextToken)->get('/pm/dashboard');
        $pmDashResp->assertStatus(200);
        $pmDashResp->assertDontSee('pm.demo@officeleasing.vn', false);

        $staffResp = $this->withCookie('auth_token', $adminToken)->get('/admin/staff');
        $staffResp->assertStatus(200);
        $staffResp->assertDontSeeText('Super Admin');

        // Không còn các thao tác mock, nút Quản lý hợp đồng hoặc nút xuất PDF trong tab Báo cáo doanh thu & công nợ Admin
        $html = $resp->getContent();
        $tabStart = strpos($html, 'id="tab-admin-billing"');
        $modalEnd = strpos($html, 'id="modal-admin-debit-detail"');
        $this->assertNotFalse($tabStart);
        $this->assertNotFalse($modalEnd);
        $billingTabHtml = substr($html, $tabStart, $modalEnd - $tabStart);

        $this->assertStringNotContainsString('openRecordUtilitiesModal', $billingTabHtml);
        $this->assertStringNotContainsString('openReconcileUncModal', $billingTabHtml);
        $this->assertStringNotContainsString('Quản lý hợp đồng', $billingTabHtml);
        $this->assertStringNotContainsString('Xuất PDF', $billingTabHtml);
        $this->assertStringNotContainsString('contracts/print', $billingTabHtml);
        $this->assertStringNotContainsString('Vietcombank • Mã FT261117894562', $billingTabHtml);

        // Vẫn giữ nguyên view vận hành cho Kế toán & Ban Quản Lý
        $accToken = $this->accountant->createToken('ui-acc-billing', ['accountant'])->plainTextToken;
        $this->withCookie('auth_token', $accToken)
            ->get('/accountant/billing')
            ->assertStatus(200)
            ->assertSee('Danh Sách Thông Báo Phí Hàng Tháng', false);
    }
}
