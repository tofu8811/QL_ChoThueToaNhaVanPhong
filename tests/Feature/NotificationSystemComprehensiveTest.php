<?php

namespace Tests\Feature;

use App\Enums\ContractStatus;
use App\Enums\DebitNoteStatus;
use App\Enums\UnitStatus;
use App\Models\Accountant;
use App\Models\Admin;
use App\Models\Building;
use App\Models\Contract;
use App\Models\DebitNote;
use App\Models\PropertyManager;
use App\Models\Province;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\Unit;
use App\Services\BuildingAssignmentService;
use App\Services\ContractService;
use App\Services\LeadService;
use App\Services\TicketService;
use Database\Seeders\ProvinceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * Bộ kiểm thử Hệ thống Thông báo Dùng chung (Shared Notification API & Frontend Engine)
 * đồng bộ cho toàn bộ 5 vai trò (Admin, PM, Sales, Accountant, Tenant) & Guest.
 */
class NotificationSystemComprehensiveTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;
    private PropertyManager $pmA;
    private PropertyManager $pmB;
    private Sale $saleA;
    private Accountant $accA;
    private Tenant $tenant;

    private Building $buildingA;
    private Building $buildingB;
    private Unit $unitA;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ProvinceSeeder::class);

        $this->admin = Admin::create([
            'employee_code' => 'ADM-NTF-01',
            'full_name' => 'Admin Notif',
            'email' => 'adm.ntf@office.vn',
            'phone' => '0901110001',
            'password' => '1234566Aa@',
            'role' => 'SUPER_ADMIN',
            'is_super_admin' => true,
            'status' => 'ACTIVE',
        ]);

        $this->pmA = PropertyManager::create([
            'employee_code' => 'PM-NTF-A',
            'full_name' => 'PM Building A',
            'email' => 'pma.ntf@office.vn',
            'phone' => '0902220001',
            'password' => '1234566Aa@',
            'status' => 'ACTIVE',
        ]);

        $this->pmB = PropertyManager::create([
            'employee_code' => 'PM-NTF-B',
            'full_name' => 'PM Building B',
            'email' => 'pmb.ntf@office.vn',
            'phone' => '0902220002',
            'password' => '1234566Aa@',
            'status' => 'ACTIVE',
        ]);

        $this->saleA = Sale::create([
            'employee_code' => 'SALE-NTF-A',
            'full_name' => 'Sale Building A',
            'email' => 'salea.ntf@office.vn',
            'phone' => '0903330001',
            'password' => '1234566Aa@',
            'commission_rate' => 1.5,
            'max_concurrent_leads' => 5,
            'status' => 'ACTIVE',
        ]);

        $this->accA = Accountant::create([
            'employee_code' => 'ACC-NTF-A',
            'full_name' => 'Accountant A',
            'email' => 'acca.ntf@office.vn',
            'phone' => '0904440001',
            'password' => '1234566Aa@',
            'status' => 'ACTIVE',
        ]);

        $this->buildingA = Building::create([
            'building_code' => 'BLD-NTF-A',
            'name' => 'Nexus Notif Tower A',
            'slug' => 'nexus-notif-tower-a',
            'address' => '01 Tôn Đức Thắng',
            'ward' => 'Bến Nghé',
            'district' => 'Quận 1',
            'province' => 'Thành phố Hồ Chí Minh',
            'province_code' => 79,
            'total_floors' => 25,
            'total_leasable_area_sqm' => 10000,
            'min_rent_price_per_sqm' => 900000,
            'grade' => 'A',
            'is_published' => true,
            'status' => 'PUBLISHED',
        ]);

        $this->buildingB = Building::create([
            'building_code' => 'BLD-NTF-B',
            'name' => 'Sun Notif Tower B',
            'slug' => 'sun-notif-tower-b',
            'address' => '99 Lê Lợi',
            'ward' => 'Bến Thành',
            'district' => 'Quận 1',
            'province' => 'Thành phố Hồ Chí Minh',
            'province_code' => 79,
            'total_floors' => 20,
            'total_leasable_area_sqm' => 7000,
            'min_rent_price_per_sqm' => 700000,
            'grade' => 'B',
            'is_published' => true,
            'status' => 'PUBLISHED',
        ]);

        $this->unitA = Unit::create([
            'building_id' => $this->buildingA->id,
            'unit_code' => 'NTF.101',
            'name' => 'Văn phòng NTF 101',
            'floor_number' => 10,
            'area_sqm' => 220,
            'base_rental_price' => 950000,
            'status' => UnitStatus::AVAILABLE,
        ]);

        $this->pmA->buildings()->attach($this->buildingA->id, ['is_primary' => true, 'assigned_by_admin_id' => $this->admin->id]);
        $this->pmB->buildings()->attach($this->buildingB->id, ['is_primary' => true, 'assigned_by_admin_id' => $this->admin->id]);
        $this->saleA->buildings()->attach($this->buildingA->id, ['is_active' => true, 'assigned_by_admin_id' => $this->admin->id]);
        $this->accA->buildings()->attach($this->buildingA->id, ['assigned_by_admin_id' => $this->admin->id]);

        $this->tenant = Tenant::create([
            'tenant_code' => 'TNT-NTF-01',
            'company_name' => 'Công ty TNHH Notif Tech',
            'tax_code' => '0317778889',
            'business_license_private_path' => 'licenses/ntf.pdf',
            'representative_name' => 'Ngô Văn Thông',
            'representative_position' => 'Giám đốc',
            'headquarter_address' => '01 Tôn Đức Thắng, Q1',
            'login_email' => 'ceo@notiftech.vn',
            'billing_email' => 'billing@notiftech.vn',
            'contact_phone' => '0989777888',
            'password' => '1234566Aa@',
            'status' => 'ACTIVE',
            'created_by_sales_id' => $this->saleA->id,
        ]);
    }

    private function asToken(string $token): self
    {
        Auth::forgetGuards();
        return $this->withHeader('Authorization', "Bearer {$token}");
    }

    /**
     * 1. Guest không có token bị chặn 401 khi truy cập API Thông báo dùng chung.
     */
    public function test_guest_is_blocked_from_shared_notification_api(): void
    {
        $this->getJson('/api/v1/notifications')->assertStatus(401);
        $this->postJson('/api/v1/notifications/read-all')->assertStatus(401);
    }

    /**
     * 2. Toàn bộ các sự kiện nghiệp vụ phát sinh thông báo đồng bộ cho đúng từng Role & phạm vi tòa nhà
     *    (Admin, PM, Sales, Accountant, Tenant) — KHÔNG rò rỉ thông báo chéo tòa nhà/chéo role.
     */
    public function test_shared_notification_api_synchronizes_all_five_roles_with_proper_scoping(): void
    {
        Notification::fake();

        // A. Phân công Sales vào tòa B -> chỉ Sales nhận thông báo phân công
        app(BuildingAssignmentService::class)->assignSales($this->buildingB->id, [$this->saleA->id], true, $this->admin);

        // B. Khách gửi Lead ở Tòa A -> LeadService dispatch Event -> Sales nhận thông báo Lead mới;
        //    Khách gửi Lead chưa có Sales phụ trách (PENDING_ASSIGN) -> Admin nhận thông báo Lead chờ phân bổ
        app(LeadService::class)->storePortalLead([
            'contact_full_name' => 'Ông Trần Minh Lead',
            'phone' => '0912345001',
            'email' => 'lead@notif.vn',
            'company_name' => 'Lead Corp',
            'building_id' => $this->buildingA->id,
        ]);
        \App\Models\Lead::create([
            'contact_full_name' => 'Bà Phạm Chờ Phân Bổ',
            'phone' => '0912345999',
            'email' => 'pending.lead@notif.vn',
            'company_name' => 'Pending Lead Corp',
            'building_id' => $this->buildingB->id,
            'status' => \App\Enums\LeadStatus::PENDING_ASSIGN,
        ]);

        // C. Lập Draft Hợp đồng & Ký duyệt Hợp đồng -> Admin, PM A, Sales A, Accountant A & Tenant nhận thông báo
        /** @var ContractService $contractService */
        $contractService = app(ContractService::class);
        $contract = $contractService->createDraftContract([
            'building_id' => $this->buildingA->id,
            'tenant_id' => $this->tenant->id,
            'start_date' => '2026-01-01',
            'end_date' => '2027-01-01',
            'deposit_amount' => 300000000,
            'units' => [[
                'unit_id' => $this->unitA->id,
                'leased_area_sqm' => 220,
                'agreed_rental_price_per_sqm' => 950000,
            ]],
        ], $this->saleA->id, $this->saleA);
        $contractService->signContract($contract, $this->pmA);

        // D. Hóa đơn đến hạn / quá hạn của Tenant -> Tenant & Accountant A nhận cảnh báo
        DebitNote::create([
            'debit_note_code' => 'DN-NTF-01',
            'building_id' => $this->buildingA->id,
            'tenant_id' => $this->tenant->id,
            'contract_id' => $contract->id,
            'billing_year' => 2026,
            'billing_month' => 11,
            'note_type' => 'REGULAR',
            'issue_date' => '2026-11-01',
            'due_date' => '2026-11-10',
            'sub_total_amount' => 100000000,
            'vat_percent' => 10,
            'previous_debt_amount' => 0,
            'late_fee_amount' => 0,
            'total_amount' => 110000000,
            'paid_amount' => 0,
            'status' => DebitNoteStatus::OVERDUE,
            'created_by_accountant_id' => $this->accA->id,
        ]);

        // E. Ticket tạo -> PM A tiếp nhận -> chuyển WAITING_CONFIRMATION -> Tenant nhận thông báo
        /** @var TicketService $ticketService */
        $ticketService = app(TicketService::class);
        $ticket = $ticketService->createTenantTicket([
            'building_id' => $this->buildingA->id,
            'unit_id' => $this->unitA->id,
            'category' => 'MAINTENANCE',
            'priority' => 'HIGH',
            'title' => 'Kiểm tra hệ thống chiếu sáng phòng họp',
            'description' => 'Đèn nhấp nháy tại khu vực sảnh chính.',
        ], $this->tenant);
        $ticketService->assignTicket($ticket->id, ['assigned_pm_id' => $this->pmA->id], $this->pmA);
        $ticketService->updateTicketStatus($ticket->id, ['status' => 'RESOLVED', 'resolution_summary' => 'Đã thay chấn lưu mới'], $this->pmA);

        // Kiểm tra từng Role gọi CÙNG 1 endpoint /api/v1/notifications
        $adminToken = $this->admin->createToken('adm', ['admin'])->plainTextToken;
        $pmAToken = $this->pmA->createToken('pma', ['pm'])->plainTextToken;
        $pmBToken = $this->pmB->createToken('pmb', ['pm'])->plainTextToken;
        $saleToken = $this->saleA->createToken('sale', ['sales'])->plainTextToken;
        $accToken = $this->accA->createToken('acc', ['accountant'])->plainTextToken;
        $tenToken = $this->tenant->createToken('ten', ['tenant'])->plainTextToken;

        // 1. Admin chỉ nhận thông báo đúng thẩm quyền (Lead chờ phân bổ, Tòa nhà, Khách thuê, Nhân sự) — KHÔNG nhận hợp đồng, ticket hay nhắc nợ
        $admFeed = $this->asToken($adminToken)->getJson('/api/v1/notifications')->assertStatus(200)->json('data');
        $this->assertEquals('admin', $admFeed['role']);
        $this->assertGreaterThan(0, $admFeed['unread_count']);
        $this->assertNotEmpty($admFeed['latest_id']);
        $this->assertIsArray($admFeed['sidebar_counts']);
        $this->assertArrayHasKey('pending_leads', $admFeed['sidebar_counts']);
        $this->assertArrayNotHasKey('pending_contracts', $admFeed['sidebar_counts']);
        $this->assertArrayNotHasKey('open_tickets', $admFeed['sidebar_counts']);
        $this->assertArrayNotHasKey('pending_debit_notes', $admFeed['sidebar_counts']);
        $admJson = json_encode($admFeed['items'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $this->assertStringContainsString('/admin/leads', $admJson);
        $this->assertStringNotContainsString('/admin/contracts', $admJson);
        $this->assertStringNotContainsString('/admin/tickets', $admJson);
        $this->assertStringNotContainsString('Công nợ •', $admJson);
        $this->assertEquals(0, substr_count($admJson, 'Hợp đồng dự thảo'));

        // 2. PM A nhận thông báo Tòa A; PM B KHÔNG thấy thông báo hợp đồng/ticket của Tòa A!
        $pmAFeed = $this->asToken($pmAToken)->getJson('/api/v1/notifications')->assertStatus(200)->json('data');
        $this->assertEquals('property_manager', $pmAFeed['role']);
        $this->assertArrayHasKey('pending_contracts', $pmAFeed['sidebar_counts']);
        $this->assertEquals(0, $pmAFeed['sidebar_counts']['pending_contracts']);
        $this->assertStringContainsString('Nexus Notif Tower A', json_encode($pmAFeed['items'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        $pmBFeed = $this->asToken($pmBToken)->getJson('/api/v1/notifications')->assertStatus(200)->json('data');
        $this->assertStringNotContainsString('Nexus Notif Tower A', json_encode($pmBFeed['items'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        // 3. Sales A nhận thông báo Lead mới & hợp đồng đã ký (/sales/...)
        $saleFeed = $this->asToken($saleToken)->getJson('/api/v1/notifications')->assertStatus(200)->json('data');
        $this->assertEquals('sales', $saleFeed['role']);
        $this->assertArrayHasKey('active_leads', $saleFeed['sidebar_counts']);
        $this->assertStringContainsString('Lead Corp', json_encode($saleFeed['items'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        // 4. Accountant A nhận thông báo Công nợ quá hạn & HĐ mới ký (/accountant/...)
        $accFeed = $this->asToken($accToken)->getJson('/api/v1/notifications')->assertStatus(200)->json('data');
        $this->assertEquals('accountant', $accFeed['role']);
        $this->assertGreaterThanOrEqual(1, $accFeed['sidebar_counts']['pending_debit_notes']);
        $this->assertStringContainsString('DN-NTF-01', json_encode($accFeed['items'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        // 5. Tenant nhận thông báo HĐ kích hoạt, Hóa đơn quá hạn & Ticket chờ nghiệm thu (/tenant/portal?tab=...)
        $tenFeed = $this->asToken($tenToken)->getJson('/api/v1/notifications')->assertStatus(200)->json('data');
        $this->assertEquals('tenant', $tenFeed['role']);
        $this->assertNotEmpty($tenFeed['latest_id']);
        $this->assertArrayHasKey('pending_debit_notes', $tenFeed['sidebar_counts']);
        $tenJson = json_encode($tenFeed['items'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $this->assertStringContainsString('DN-NTF-01', $tenJson);
        $this->assertStringContainsString('/tenant/portal?tab=tickets', $tenJson);

        // 6. Test đánh dấu 1 thông báo đã đọc & Đọc tất cả lưu bền vững trong DB
        $firstKey = $tenFeed['items'][0]['id'];
        $initialUnread = $tenFeed['unread_count'];

        $this->asToken($tenToken)
            ->patchJson('/api/v1/notifications/' . urlencode($firstKey) . '/read')
            ->assertStatus(200)
            ->assertJsonPath('data.unread_count', max(0, $initialUnread - 1));

        $this->asToken($tenToken)
            ->postJson('/api/v1/notifications/read-all')
            ->assertStatus(200)
            ->assertJsonPath('data.unread_count', 0);

        $tenFeedAfter = $this->asToken($tenToken)->getJson('/api/v1/notifications')->assertStatus(200)->json('data');
        $this->assertEquals(0, $tenFeedAfter['unread_count']);
    }

    /**
     * 3. Không còn hàm alert() thô nào sót lại trong các module JS nghiệp vụ (trừ fallback wrapper trong notifications.js).
     */
    public function test_frontend_js_modules_use_shared_notification_engine_without_raw_alerts(): void
    {
        $this->assertFileExists(base_path('public/js/core/notifications.js'));

        $jsFiles = glob(base_path('public/js/{core,bms,portal,guards,contracts}/*.js'), GLOB_BRACE);
        $this->assertNotEmpty($jsFiles);

        foreach ($jsFiles as $file) {
            if (basename($file) === 'notifications.js') {
                continue;
            }
            $content = file_get_contents($file);
            $hasRawAlert = preg_match('/(?<![\w.])alert\(/', $content) === 1;
            $this->assertFalse($hasRawAlert, "File " . basename($file) . " vẫn còn gọi raw alert() thay vì moNotify/moToast");
        }

        // Kiểm tra không còn onclick="alert(...)" hoặc @click="alert(...)" trong Blade views
        $viewFiles = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator(resource_path('views'))
        );
        foreach ($viewFiles as $file) {
            if ($file->getExtension() !== 'php' || str_contains($file->getPathname(), 'vendor')) {
                continue;
            }
            $content = file_get_contents($file->getPathname());
            $hasRawAlert = preg_match('/(?<![\w.])alert\(/', $content) === 1;
            $this->assertFalse($hasRawAlert, "View " . $file->getFilename() . " vẫn còn gọi raw alert()");
        }
    }
}
