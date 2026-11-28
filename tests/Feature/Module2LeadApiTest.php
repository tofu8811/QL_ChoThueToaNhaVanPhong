<?php

namespace Tests\Feature;

use App\Enums\LeadStatus;
use App\Events\LeadAssignedToSalesEvent;
use App\Events\LeadPendingAssignmentEvent;
use App\Models\Admin;
use App\Models\Building;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\Province;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class Module2LeadApiTest extends TestCase
{
    use RefreshDatabase;

    protected Province $province;
    protected Building $building;
    protected Unit $unit;
    protected Admin $admin;
    protected string $adminToken;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'employee_code' => 'ADM-M2-01',
            'full_name' => 'Admin Module 2',
            'email' => 'admin.m2@officeleasing.vn',
            'phone' => '0912345681',
            'password' => 'secret123',
            'role' => 'SUPER_ADMIN',
            'is_super_admin' => true,
            'status' => 'ACTIVE',
        ]);
        $this->adminToken = $this->admin->createToken('admin-m2', ['admin'])->plainTextToken;

        $this->province = Province::create([
            'code' => 79,
            'name' => 'TP Hồ Chí Minh',
            'slug' => 'tp-ho-chi-minh',
            'code_name' => 'thanh_pho_ho_chi_minh',
        ]);

        $this->building = Building::create([
            'building_code' => 'B-TEST-001',
            'name' => 'Bitexco Financial Tower',
            'slug' => 'bitexco-financial-tower',
            'address' => '2 Hải Triều',
            'ward' => 'Bến Nghé',
            'district' => 'Quận 1',
            'province' => 'TP Hồ Chí Minh',
            'province_code' => 79,
            'total_floors' => 68,
            'total_leasable_area_sqm' => 37000,
            'electricity_unit_price' => 4500,
            'water_unit_price' => 20000,
            'default_service_fee_per_sqm' => 150000,
            'min_rent_price_per_sqm' => 850000,
            'grade' => 'A',
            'is_published' => true,
        ]);

        $this->unit = Unit::create([
            'building_id' => $this->building->id,
            'unit_code' => 'P.1201',
            'name' => 'Văn phòng P.1201',
            'floor_number' => 12,
            'area_sqm' => 250,
            'base_rental_price' => 950000,
            'status' => 'AVAILABLE',
        ]);
    }

    protected function createSales(string $name, string $code, int $maxLeads = 10): Sale
    {
        $sale = Sale::create([
            'employee_code' => $code,
            'full_name' => $name,
            'email' => strtolower($code) . '@office.vn',
            'phone' => '09' . str_pad((string) mt_rand(10000000, 99999999), 8, '0', STR_PAD_LEFT),
            'password' => bcrypt('password123'),
            'commission_rate' => 1.5,
            'max_concurrent_leads' => $maxLeads,
            'status' => 'ACTIVE',
        ]);

        $sale->buildings()->attach($this->building->id, [
            'is_active' => true,
        ]);

        return $sale;
    }

    /**
     * Test phân bổ Lead cho Sales có ít Lead active nhất.
     */
    public function test_public_portal_submits_lead_and_allocates_to_least_active_sales(): void
    {
        Event::fake([LeadAssignedToSalesEvent::class]);

        $saleA = $this->createSales('Nguyễn Văn A', 'SALE-A', 10);
        $saleB = $this->createSales('Trần Thị B', 'SALE-B', 10);

        // Sale A đang có 2 active leads
        Lead::create([
            'contact_full_name' => 'Khách Cũ 1',
            'phone' => '0911111111',
            'email' => 'old1@mail.com',
            'building_id' => $this->building->id,
            'assigned_sales_id' => $saleA->id,
            'status' => LeadStatus::NEW,
        ]);
        Lead::create([
            'contact_full_name' => 'Khách Cũ 2',
            'phone' => '0911111112',
            'email' => 'old2@mail.com',
            'building_id' => $this->building->id,
            'assigned_sales_id' => $saleA->id,
            'status' => LeadStatus::NEGOTIATING,
        ]);

        // Sale B có 0 active leads -> Phải được chọn!
        $response = $this->postJson('/api/v1/portal/leads', [
            'contact_full_name' => 'Phạm Minh Mới',
            'company_name' => 'Công Ty Công Nghệ Alpha',
            'phone' => '0988776655',
            'email' => 'alpha@tech.vn',
            'building_id' => $this->building->id,
            'unit_id' => $this->unit->id,
            'desired_area_sqm' => 250,
            'customer_note' => 'Cần xem mặt bằng vào sáng thứ Hai',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.assigned_sales_id', $saleB->id)
            ->assertJsonPath('data.status', 'NEW');

        Event::assertDispatched(LeadAssignedToSalesEvent::class);
    }

    /**
     * Test Tie-Breaker: Khi số Lead active bằng nhau, ưu tiên người có last_assigned_at sớm nhất.
     */
    public function test_tie_breaker_allocates_to_sales_with_earliest_last_assigned_at(): void
    {
        Event::fake([LeadAssignedToSalesEvent::class]);

        $saleA = $this->createSales('Sales A', 'SALE-A1', 10);
        $saleB = $this->createSales('Sales B', 'SALE-B1', 10);

        // Cả 2 cùng có 1 active lead, nhưng Sale A nhận hôm nay, Sale B nhận 5 ngày trước
        Lead::create([
            'contact_full_name' => 'Khách Sale A',
            'phone' => '0922222221',
            'email' => 'a@mail.com',
            'building_id' => $this->building->id,
            'assigned_sales_id' => $saleA->id,
            'assigned_at' => now(),
            'status' => LeadStatus::NEW,
        ]);

        Lead::create([
            'contact_full_name' => 'Khách Sale B',
            'phone' => '0922222222',
            'email' => 'b@mail.com',
            'building_id' => $this->building->id,
            'assigned_sales_id' => $saleB->id,
            'assigned_at' => now()->subDays(5),
            'status' => LeadStatus::NEW,
        ]);

        // Gửi Lead mới -> Sale B nhận (vì thời điểm nhận lead cũ xa hơn)
        $response = $this->postJson('/api/v1/portal/leads', [
            'contact_full_name' => 'Khách Hàng Tie Breaker',
            'phone' => '0933333333',
            'email' => 'tie@break.vn',
            'building_id' => $this->building->id,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.assigned_sales_id', $saleB->id);
    }

    /**
     * Test Fallback sang PENDING_ASSIGN khi toàn bộ Sales chạm trần tải.
     */
    public function test_fallback_to_pending_assign_when_all_sales_exceed_concurrency_cap(): void
    {
        Event::fake([LeadPendingAssignmentEvent::class]);

        $saleFull = $this->createSales('Sales Bận', 'SALE-FULL', 1);

        // Đã đạt trần tải 1 lead
        Lead::create([
            'contact_full_name' => 'Khách 1',
            'phone' => '0944444441',
            'email' => 'c1@mail.com',
            'building_id' => $this->building->id,
            'assigned_sales_id' => $saleFull->id,
            'status' => LeadStatus::NEW,
        ]);

        $response = $this->postJson('/api/v1/portal/leads', [
            'contact_full_name' => 'Khách Chờ Phân Bổ',
            'phone' => '0955555555',
            'email' => 'pending@mail.com',
            'building_id' => $this->building->id,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.status', 'PENDING_ASSIGN')
            ->assertJsonPath('data.assigned_sales_id', null);

        Event::assertDispatched(LeadPendingAssignmentEvent::class);
    }

    /**
     * Test chống trùng lặp 30 ngày: không tạo Lead mới, append nhật ký vào Lead cũ.
     */
    public function test_anti_duplicate_30_days_appends_activity(): void
    {
        $sale = $this->createSales('Sales Chăm Sóc', 'SALE-CARE', 10);

        // Gửi lần 1
        $res1 = $this->postJson('/api/v1/portal/leads', [
            'contact_full_name' => 'Nguyễn Trùng Lặp',
            'phone' => '0966666666',
            'email' => 'duplicate@mail.com',
            'building_id' => $this->building->id,
            'customer_note' => 'Yêu cầu lần 1',
        ]);
        $res1->assertStatus(201);
        $leadId = $res1->json('data.id');

        // Gửi lần 2 với cùng số điện thoại
        $res2 = $this->postJson('/api/v1/portal/leads', [
            'contact_full_name' => 'Nguyễn Trùng Lặp',
            'phone' => '0966666666',
            'email' => 'other_mail@mail.com',
            'building_id' => $this->building->id,
            'customer_note' => 'Yêu cầu lần 2 gửi lại',
        ]);

        $res2->assertStatus(201)
            ->assertJsonPath('data.id', $leadId);

        // Tổng số Lead vẫn chỉ là 1
        $this->assertEquals(1, Lead::where('phone', '0966666666')->count());

        // Kiểm tra đã append vào lead_activities
        $this->assertDatabaseHas('lead_activities', [
            'lead_id' => $leadId,
            'activity_type' => 'NOTE',
            'content' => 'Yêu cầu lần 2 gửi lại',
        ]);
    }

    /**
     * Test chặn truy cập CRM khi chưa xác thực (401 Unauthorized).
     */
    public function test_unauthenticated_user_cannot_access_crm(): void
    {
        $response = $this->getJson('/api/v1/crm/leads');
        $response->assertStatus(401);
    }

    /**
     * Test chặn nhân viên Sales tự ý điều phối Lead (chỉ Admin mới được điều phối).
     */
    public function test_sales_cannot_reassign_lead_without_admin_role(): void
    {
        $sale = $this->createSales('Sales Role Test', 'SALE-RT1', 10);
        $saleToken = $sale->createToken('sale-rt1', ['sales'])->plainTextToken;

        $lead = Lead::create([
            'contact_full_name' => 'Khách Cần Điều Phối',
            'phone' => '0977665544',
            'email' => 'sales-role-test@company.vn',
            'building_id' => $this->building->id,
            'status' => LeadStatus::NEW,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$saleToken}")
            ->postJson("/api/v1/crm/leads/{$lead->id}/assign", [
                'sales_id' => $sale->id,
            ]);

        $response->assertStatus(403);
    }

    /**
     * Test chuyển đổi trạng thái Pipeline và ràng buộc lý do khi LOST.
     */
    public function test_pipeline_status_and_lost_validation(): void
    {
        $sale = $this->createSales('Sales Test', 'SALE-T1', 10);
        $lead = Lead::create([
            'contact_full_name' => 'Khách Pipeline',
            'phone' => '0977777777',
            'email' => 'pipeline@mail.com',
            'building_id' => $this->building->id,
            'assigned_sales_id' => $sale->id,
            'status' => LeadStatus::NEW,
        ]);

        // Thử chuyển sang LOST mà không có lý do -> HTTP 422
        $resFail = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->patchJson("/api/v1/crm/leads/{$lead->id}/status", [
                'status' => 'LOST',
            ]);
        $resFail->assertStatus(422);

        // Chuyển sang LOST kèm lý do đầy đủ -> Thành công
        $resSuccess = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->patchJson("/api/v1/crm/leads/{$lead->id}/status", [
                'status' => 'LOST',
                'lost_reason_category' => 'Giá quá cao so với ngân sách',
                'lost_reason_detail' => 'Khách chỉ có ngân sách tối đa 500k/m2.',
            ]);
        $resSuccess->assertStatus(200)
            ->assertJsonPath('data.status', 'LOST')
            ->assertJsonPath('data.lost_reason_category', 'Giá quá cao so với ngân sách');
    }

    /**
     * Test ghi nhật ký tương tác tự động cập nhật first_contacted_at.
     */
    public function test_logging_activity_triggers_first_contacted_at(): void
    {
        $sale = $this->createSales('Sales Contact', 'SALE-C1', 10);
        $saleToken = $sale->createToken('sale-c1', ['sales'])->plainTextToken;

        $lead = Lead::create([
            'contact_full_name' => 'Khách Cần Gọi',
            'phone' => '0988888888',
            'email' => 'call@mail.com',
            'building_id' => $this->building->id,
            'assigned_sales_id' => $sale->id,
            'status' => LeadStatus::NEW,
            'first_contacted_at' => null,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$saleToken}")
            ->postJson("/api/v1/crm/leads/{$lead->id}/activities", [
                'activity_type' => 'CALL',
                'title' => 'Gọi điện chào giá và khảo sát sơ bộ',
                'content' => 'Khách đã nghe máy và hẹn 10h sáng mai gửi brochure chi tiết.',
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.activity_type', 'CALL');

        $lead->refresh();
        $this->assertNotNull($lead->first_contacted_at);
        $this->assertEquals(LeadStatus::NEGOTIATING, $lead->status);
    }

    /**
     * Test điều phối / Gán lại Sales và ghi audit log bởi Admin.
     */
    public function test_manual_assign_sales_and_system_note(): void
    {
        $saleA = $this->createSales('Sales Ban Đầu', 'SALE-INIT', 10);
        $saleB = $this->createSales('Sales Thay Thế', 'SALE-NEXT', 10);

        $lead = Lead::create([
            'contact_full_name' => 'Khách Điều Phối',
            'phone' => '0999999999',
            'email' => 'reassign@mail.com',
            'building_id' => $this->building->id,
            'assigned_sales_id' => $saleA->id,
            'status' => LeadStatus::NEW,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->postJson("/api/v1/crm/leads/{$lead->id}/assign", [
                'sales_id' => $saleB->id,
                'assignment_note' => 'Sales A bận công tác đột xuất.',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.assigned_sales_id', $saleB->id);

        $this->assertDatabaseHas('lead_activities', [
            'lead_id' => $lead->id,
            'activity_type' => 'NOTE',
            'title' => 'Điều phối nhân sự phụ trách',
        ]);
    }

    /**
     * Test gán lại Sales thất bại nếu Sales không được phân công phụ trách tòa nhà của Lead.
     */
    public function test_manual_assign_sales_fails_if_sales_not_assigned_to_lead_building(): void
    {
        $saleA = $this->createSales('Sales Tòa A', 'SALE-BLD-A', 10);

        // Tạo Sales B gắn với một tòa nhà khác hoàn toàn
        $otherBuilding = Building::create([
            'building_code' => 'OTHER-BLD-01',
            'name' => 'Tòa Nhà Khác Landmark',
            'slug' => 'toa-nha-khac-landmark',
            'address' => 'Số 999 Đường Khác, Q.1',
            'ward' => 'Bến Nghé',
            'district' => 'Quận 1',
            'province' => 'TP Hồ Chí Minh',
            'province_code' => $this->province->code,
            'total_floors' => 20,
            'total_basements' => 2,
            'total_leasable_area_sqm' => 10000,
            'ceiling_height_meters' => 2.7,
            'elevators_count' => 4,
            'grade' => 'B',
            'is_published' => true,
        ]);

        $saleB = Sale::create([
            'employee_code' => 'SALE-OTHER-01',
            'full_name' => 'Sales Tòa Khác',
            'email' => 'other.sale@office.vn',
            'phone' => '0988112233',
            'password' => bcrypt('password123'),
            'commission_rate' => 1.5,
            'max_concurrent_leads' => 10,
            'status' => 'ACTIVE',
        ]);
        $saleB->buildings()->attach($otherBuilding->id, ['is_active' => true]);

        // Lead có nhu cầu tại tòa $this->building
        $lead = Lead::create([
            'contact_full_name' => 'Khách Cần Tòa Chính',
            'phone' => '0987654321',
            'email' => 'lead.main@mail.com',
            'building_id' => $this->building->id,
            'assigned_sales_id' => $saleA->id,
            'status' => LeadStatus::NEW,
        ]);

        // Admin cố tình gán Sales B (không quản lý tòa chính) cho Lead
        $response = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->postJson("/api/v1/crm/leads/{$lead->id}/assign", [
                'sales_id' => $saleB->id,
                'assignment_note' => 'Gán nhầm nhân sự.',
            ]);

        $response->assertStatus(422)
            ->assertJsonPath('status', 'error');

        $this->assertStringContainsString('không được phân công phụ trách tòa nhà', $response->json('message'));
    }

    /**
     * Test gán lại Sales thành công nếu Lead không yêu cầu tòa nhà cụ thể (building_id = null).
     */
    public function test_manual_assign_sales_succeeds_for_lead_without_building(): void
    {
        $sale = $this->createSales('Sales Tự Do', 'SALE-FREE-01', 10);

        $lead = Lead::create([
            'contact_full_name' => 'Khách Vãng Lai Không Tòa Nhà',
            'phone' => '0912999888',
            'email' => 'free.lead@mail.com',
            'building_id' => null,
            'assigned_sales_id' => null,
            'status' => LeadStatus::PENDING_ASSIGN,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->postJson("/api/v1/crm/leads/{$lead->id}/assign", [
                'sales_id' => $sale->id,
                'assignment_note' => 'Gán tư vấn khách vãng lai.',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.assigned_sales_id', $sale->id);
    }

    /**
     * Test chuyển đổi Lead sang Khách thuê chính thức (Tenant) và đổi trạng thái WON.
     */
    public function test_convert_lead_to_tenant_success(): void
    {
        $sale = $this->createSales('Sales Chốt Deal', 'SALE-DEAL', 10);
        $saleToken = $sale->createToken('sale-deal', ['sales'])->plainTextToken;

        $lead = Lead::create([
            'contact_full_name' => 'Trần Văn Giám Đốc',
            'company_name' => 'Tập Đoàn Bất Động Sản Toàn Cầu',
            'phone' => '0912345678',
            'email' => 'ceo@global.vn',
            'building_id' => $this->building->id,
            'assigned_sales_id' => $sale->id,
            'status' => LeadStatus::NEGOTIATING,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$saleToken}")
            ->postJson("/api/v1/crm/leads/{$lead->id}/convert-to-tenant", [
                'tax_code' => '0312345678',
                'representative_position' => 'Tổng Giám Đốc',
                'headquarter_address' => 'Tầng 12, Bitexco, Q.1, TP.HCM',
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.company_name', 'Tập Đoàn Bất Động Sản Toàn Cầu')
            ->assertJsonPath('data.tax_code', '0312345678');

        $lead->refresh();
        $this->assertEquals(LeadStatus::WON, $lead->status);
        $this->assertNotNull($lead->converted_tenant_id);
        $this->assertNotNull($lead->converted_at);

        $this->assertDatabaseHas('tenants', [
            'id' => $lead->converted_tenant_id,
            'tax_code' => '0312345678',
        ]);
    }

    /**
     * Test đầy đủ CRUD cho Lead CRM và lấy Timeline Activities.
     */
    public function test_crm_lead_crud_and_activity_list(): void
    {
        // 1. Tạo mới Lead qua POST /api/v1/crm/leads
        $createRes = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->postJson('/api/v1/crm/leads', [
                'contact_full_name' => 'Nguyễn Quản Trị',
                'phone' => '0933333333',
                'email' => 'crmtest@company.vn',
                'company_name' => 'Công Ty Công Nghệ CRM',
                'building_id' => $this->building->id,
                'lead_source' => 'HOTLINE',
            ]);
        $createRes->assertStatus(201);
        $leadId = $createRes->json('data.id');

        // 2. Lấy danh sách qua GET /api/v1/crm/leads
        $listRes = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->getJson('/api/v1/crm/leads');
        $listRes->assertStatus(200);

        // 3. Lấy chi tiết qua GET /api/v1/crm/leads/{id}
        $detailRes = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->getJson("/api/v1/crm/leads/{$leadId}");
        $detailRes->assertStatus(200)
            ->assertJsonPath('data.id', $leadId);

        // 4. Cập nhật thông tin qua PUT /api/v1/crm/leads/{id}
        $updateRes = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->putJson("/api/v1/crm/leads/{$leadId}", [
                'contact_full_name' => 'Nguyễn Quản Trị Cập Nhật',
                'expected_area_sqm' => 200,
            ]);
        $updateRes->assertStatus(200);

        // 5. Thêm hoạt động và lấy danh sách timeline qua GET /api/v1/crm/leads/{id}/activities
        $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->postJson("/api/v1/crm/leads/{$leadId}/activities", [
                'activity_type' => 'NOTE',
                'title' => 'Ghi chú hệ thống',
                'content' => 'Kiểm thử ghi nhận hoạt động.',
            ]);

        $actListRes = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->getJson("/api/v1/crm/leads/{$leadId}/activities");
        $actListRes->assertStatus(200);

        // 6. Xóa mềm Lead qua DELETE /api/v1/crm/leads/{id}
        $deleteRes = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->deleteJson("/api/v1/crm/leads/{$leadId}");
        $deleteRes->assertStatus(200);
    }

    /**
     * Test các bản vá bảo mật và logic mới:
     * - Ánh xạ SITE_VISIT -> SITE_TOUR và summary -> title
     * - Chặn đổi trạng thái WON trực tiếp khi chưa convert
     * - Chặn đảo ngược trạng thái Lead đã WON
     * - Chống trùng lặp 30 ngày trên kênh CRM
     */
    public function test_security_and_new_logic_enhancements(): void
    {
        $sale1 = $this->createSales('Sales 1', 'SALE-SEC1', 10);
        $sale2 = $this->createSales('Sales 2', 'SALE-SEC2', 10);

        // 1. Test ghi activity với SITE_VISIT và summary
        $lead = Lead::create([
            'contact_full_name' => 'Khách Bảo Mật',
            'phone' => '0933333333',
            'email' => 'baomat@gmail.com',
            'building_id' => $this->building->id,
            'assigned_sales_id' => $sale1->id,
            'status' => LeadStatus::NEW,
        ]);

        Sanctum::actingAs($sale1, ['sales']);

        $actRes = $this->postJson("/api/v1/crm/leads/{$lead->id}/activities", [
            'activity_type' => 'SITE_VISIT',
            'summary' => 'Hẹn xem thực tế mặt bằng tầng 5',
            'content' => 'Khách rất ưng ý diện tích 150m2.',
        ]);
        $actRes->assertStatus(201)
            ->assertJsonPath('data.activity_type', 'SITE_TOUR')
            ->assertJsonPath('data.title', 'Hẹn xem thực tế mặt bằng tầng 5');

        // Lead tự động chuyển sang NEGOTIATING
        $this->assertEquals(LeadStatus::NEGOTIATING, $lead->fresh()->status);

        // 2. Test chặn chuyển sang WON trực tiếp qua status PATCH
        $wonPatchRes = $this->patchJson("/api/v1/crm/leads/{$lead->id}/status", [
            'status' => 'WON',
        ]);
        $wonPatchRes->assertStatus(422);

        // 3. Test Sales 2 không thể convert Lead của Sales 1 -> 403 Forbidden
        Sanctum::actingAs($sale2, ['sales']);

        $convertFail = $this->postJson("/api/v1/crm/leads/{$lead->id}/convert-to-tenant", [
            'tax_code' => '0319998888',
            'company_name' => 'Công Ty Trộm Deal',
        ]);
        $convertFail->assertStatus(403);

        // 4. Sales 1 convert hợp lệ -> thành công mã TNT-2026-XXXX
        Sanctum::actingAs($sale1, ['sales']);

        $convertSuccess = $this->postJson("/api/v1/crm/leads/{$lead->id}/convert-to-tenant", [
            'tax_code' => '0319998888',
            'company_name' => 'Công Ty Khách Chuẩn',
        ]);
        $convertSuccess->assertStatus(201)
            ->assertJsonPath('data.company_name', 'Công Ty Khách Chuẩn');
        $this->assertStringStartsWith('TNT-', $convertSuccess->json('data.tenant_code'));
        $this->assertEquals(LeadStatus::WON, $lead->fresh()->status);

        // 5. Chặn đảo ngược trạng thái Lead đã WON
        $revertRes = $this->patchJson("/api/v1/crm/leads/{$lead->id}/status", [
            'status' => 'LOST',
            'lost_reason_category' => 'Hủy',
            'lost_reason_detail' => 'Hủy hợp đồng',
        ]);
        $revertRes->assertStatus(422);

        // 6. Test chống trùng lặp 30 ngày trên CRM khi Sales khác cố tình tạo trùng SĐT
        Sanctum::actingAs($sale2, ['sales']);

        $dupFailRes = $this->postJson('/api/v1/crm/leads', [
            'contact_full_name' => 'Khách Bị Cướp',
            'phone' => '0933333333',
            'email' => 'baomat_khac@gmail.com',
            'building_id' => $this->building->id,
        ]);
        $dupFailRes->assertStatus(422);
    }
}
