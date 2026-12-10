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
     * 5. Route /admin/billing và chức năng Doanh thu & Công nợ trên sidebar/dashboard Admin đã được xóa bỏ,
     * trong khi Dashboard Admin & PM vẫn render chuẩn.
     */
    public function test_admin_billing_and_dashboard_revenue_are_removed_cleanly(): void
    {
        $adminToken = $this->superAdmin->createToken('ui-admin-billing', ['admin'])->plainTextToken;
        $this->withCookie('auth_token', $adminToken)->get('/admin/billing')->assertStatus(404);

        // Kiểm tra Dashboard & Staff Admin không còn hiển thị mục Doanh thu & Công nợ hay các menu đã ẩn
        $dashResp = $this->withCookie('auth_token', $adminToken)->get('/admin/dashboard');
        $dashResp->assertStatus(200);
        $dashResp->assertSee('Quản lý hệ thống', false);
        $dashResp->assertSee('bms-kpi-grid--3', false);
        $dashResp->assertDontSee('Doanh thu &amp; Công nợ', false);
        $dashResp->assertDontSee('DOANH THU &amp; CÔNG NỢ KỲ', false);
        $dashResp->assertDontSee('doanh thu công nợ', false);
        $dashResp->assertDontSeeText('Super Admin');
        $dashResp->assertDontSee('Hợp đồng &amp; Bàn giao', false);
        $dashResp->assertDontSee('Xử lý Ticket sự cố', false);
        $dashResp->assertDontSee('admin.demo@officeleasing.vn', false);

        $pmDashResp = $this->withCookie('auth_token', $this->pm->createToken('ui-pm-header', ['pm'])->plainTextToken)->get('/pm/dashboard');
        $pmDashResp->assertStatus(200);
        $pmDashResp->assertSee('TỶ LỆ LẤP ĐẦY THEO DIỆN TÍCH', false);
        $pmDashResp->assertDontSee('DOANH THU &amp; CÔNG NỢ KỲ', false);
        $pmDashResp->assertDontSee('pm.demo@officeleasing.vn', false);

        $staffResp = $this->withCookie('auth_token', $adminToken)->get('/admin/staff');
        $staffResp->assertStatus(200);
        $staffResp->assertDontSeeText('Super Admin');
        $staffResp->assertDontSee('Doanh thu &amp; Công nợ', false);

        // Vẫn giữ nguyên view vận hành cho Kế toán
        $accToken = $this->accountant->createToken('ui-acc-billing', ['accountant'])->plainTextToken;
        $this->withCookie('auth_token', $accToken)
            ->get('/accountant/billing')
            ->assertStatus(200)
            ->assertSee('Danh Sách Thông Báo Phí Hàng Tháng', false);
    }
}
