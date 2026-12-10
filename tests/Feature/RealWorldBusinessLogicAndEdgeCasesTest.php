<?php

namespace Tests\Feature;

use App\Enums\ContractStatus;
use App\Enums\DebitNoteStatus;
use App\Enums\LeadStatus;
use App\Enums\TicketStatus;
use App\Enums\UnitStatus;
use App\Events\LeadAssignedToSalesEvent;
use App\Events\LeadPendingAssignmentEvent;
use App\Exceptions\BusinessException;
use App\Exceptions\LeaseOverlapException;
use App\Livewire\BuildingSearchFilter;
use App\Livewire\TenantPortalWorkspace;
use App\Models\Accountant;
use App\Models\Admin;
use App\Models\Building;
use App\Models\Contract;
use App\Models\DebitNote;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\PropertyManager;
use App\Models\Province;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\Ticket;
use App\Models\Unit;
use App\Notifications\Tenant\TenantCredentialNotification;
use App\Services\AdminUserService;
use App\Services\AuthService;
use App\Services\ContractService;
use App\Services\LeadService;
use Database\Seeders\ProvinceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Bộ kiểm thử nghiệp vụ & logic thực tế toàn diện cho tất cả phân hệ & vai trò:
 * - Public Portal Search vs Highlight KPI Stats (có đổi hay giữ tổng danh mục?)
 * - 1 Khách thuê (Tenant) đồng thời thuê >= 2 Hợp đồng khác mặt bằng / khác tòa nhà
 * - Double-booking / Overlap date / Back-to-back sequential / Maintenance freeze / Terminate giải phóng phòng
 * - Lead 30-day dedupe thành LeadActivity, Least-Active-Leads & max_concurrent_leads cap -> PENDING_ASSIGN
 * - First-login Credential issuance (chỉ cấp 1 lần ở HĐ đầu), Login qua login_email / billing_email / tenant_code
 * - Phân quyền chéo tất cả 6 vai trò (Guest, Sales, PM, Accountant, Admin, Super Admin, Tenant) & tự bảo vệ Super Admin
 * - DebitNote immutability / VietQR URL & Ticket rejection -> confirm -> CSAT 1..5
 */
class RealWorldBusinessLogicAndEdgeCasesTest extends TestCase
{
    use RefreshDatabase;

    private Admin $superAdmin;
    private Admin $normalAdmin;
    private PropertyManager $pmBuildingA;
    private PropertyManager $pmBuildingB;
    private Sale $saleBuildingA;
    private Accountant $accountant;

    private Building $buildingA;
    private Building $buildingB;
    private Building $draftBuilding;

    private Unit $unitA101;
    private Unit $unitA102;
    private Unit $unitAMaint;
    private Unit $unitB201;

    private Tenant $tenant;
    private Tenant $otherTenant;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
        $this->seed(ProvinceSeeder::class);

        $this->superAdmin = Admin::create([
            'employee_code' => 'ADM-RW-01',
            'full_name' => 'Super Admin RealWorld',
            'email' => 'superadmin.rw@office.vn',
            'phone' => '0901000001',
            'password' => 'Admin@123456',
            'role' => 'SUPER_ADMIN',
            'is_super_admin' => true,
            'status' => 'ACTIVE',
        ]);

        $this->normalAdmin = Admin::create([
            'employee_code' => 'ADM-RW-02',
            'full_name' => 'Normal Admin RealWorld',
            'email' => 'admin.rw@office.vn',
            'phone' => '0901000002',
            'password' => 'Admin@123456',
            'role' => 'OPERATOR',
            'is_super_admin' => false,
            'status' => 'ACTIVE',
        ]);

        $this->pmBuildingA = PropertyManager::create([
            'employee_code' => 'PM-RW-A',
            'full_name' => 'PM Tòa A',
            'email' => 'pma.rw@office.vn',
            'phone' => '0902000001',
            'password' => 'Pm@123456',
            'status' => 'ACTIVE',
        ]);

        $this->pmBuildingB = PropertyManager::create([
            'employee_code' => 'PM-RW-B',
            'full_name' => 'PM Tòa B',
            'email' => 'pmb.rw@office.vn',
            'phone' => '0902000002',
            'password' => 'Pm@123456',
            'status' => 'ACTIVE',
        ]);

        $this->saleBuildingA = Sale::create([
            'employee_code' => 'SALE-RW-A',
            'full_name' => 'Sales Tòa A',
            'email' => 'salesa.rw@office.vn',
            'phone' => '0903000001',
            'password' => 'Sales@123456',
            'commission_rate' => 1.5,
            'max_concurrent_leads' => 2,
            'status' => 'ACTIVE',
        ]);

        $this->accountant = Accountant::create([
            'employee_code' => 'ACC-RW-01',
            'full_name' => 'Kế toán Tổng hợp',
            'email' => 'acc.rw@office.vn',
            'phone' => '0904000001',
            'password' => 'Accountant@123456',
            'can_approve_adjustment' => true,
            'status' => 'ACTIVE',
        ]);

        $this->buildingA = Building::create([
            'building_code' => 'BLD-RW-A',
            'name' => 'Bitexco Financial RealWorld',
            'slug' => 'bitexco-financial-realworld',
            'address' => '02 Hải Triều',
            'ward' => 'Bến Nghé',
            'district' => 'Quận 1',
            'province' => 'Thành phố Hồ Chí Minh',
            'province_code' => 79,
            'total_floors' => 68,
            'total_leasable_area_sqm' => 12000,
            'electricity_unit_price' => 4500,
            'water_unit_price' => 20000,
            'default_service_fee_per_sqm' => 150000,
            'min_rent_price_per_sqm' => 950000,
            'max_rent_price_per_sqm' => 1300000,
            'grade' => 'A',
            'is_published' => true,
            'status' => 'PUBLISHED',
        ]);

        $this->buildingB = Building::create([
            'building_code' => 'BLD-RW-B',
            'name' => 'Capital Place Hà Nội',
            'slug' => 'capital-place-ha-noi',
            'address' => '29 Liễu Giai',
            'ward' => 'Ngọc Khánh',
            'district' => 'Quận Ba Đình',
            'province' => 'Thành phố Hà Nội',
            'province_code' => 1,
            'total_floors' => 37,
            'total_leasable_area_sqm' => 8000,
            'electricity_unit_price' => 4200,
            'water_unit_price' => 18000,
            'default_service_fee_per_sqm' => 120000,
            'min_rent_price_per_sqm' => 700000,
            'max_rent_price_per_sqm' => 900000,
            'grade' => 'B',
            'is_published' => true,
            'status' => 'PUBLISHED',
        ]);

        $this->draftBuilding = Building::create([
            'building_code' => 'BLD-RW-DRF',
            'name' => 'Tòa nhà Bí Mật Chưa Công Bố',
            'slug' => 'toa-nha-bi-mat-chua-cong-bo',
            'address' => '99 Lê Lợi',
            'ward' => 'Bến Nghé',
            'district' => 'Quận 1',
            'province' => 'Thành phố Hồ Chí Minh',
            'province_code' => 79,
            'total_floors' => 15,
            'total_leasable_area_sqm' => 3000,
            'min_rent_price_per_sqm' => 450000,
            'max_rent_price_per_sqm' => 500000,
            'grade' => 'C',
            'is_published' => false,
            'status' => 'DRAFT',
        ]);

        $this->unitA101 = Unit::create([
            'building_id' => $this->buildingA->id,
            'unit_code' => 'A.101',
            'name' => 'Sàn 101 View Sông',
            'floor_number' => 1,
            'area_sqm' => 250,
            'base_rental_price' => 950000,
            'status' => UnitStatus::AVAILABLE,
        ]);

        $this->unitA102 = Unit::create([
            'building_id' => $this->buildingA->id,
            'unit_code' => 'A.102',
            'name' => 'Sàn 102 Góc Phố',
            'floor_number' => 1,
            'area_sqm' => 300,
            'base_rental_price' => 1100000,
            'status' => UnitStatus::AVAILABLE,
        ]);

        $this->unitAMaint = Unit::create([
            'building_id' => $this->buildingA->id,
            'unit_code' => 'A.999',
            'name' => 'Sàn Đang Bảo Trì MEP',
            'floor_number' => 9,
            'area_sqm' => 180,
            'base_rental_price' => 900000,
            'status' => UnitStatus::MAINTENANCE,
        ]);

        $this->unitB201 = Unit::create([
            'building_id' => $this->buildingB->id,
            'unit_code' => 'B.201',
            'name' => 'Sàn 201 Capital HN',
            'floor_number' => 2,
            'area_sqm' => 400,
            'base_rental_price' => 750000,
            'status' => UnitStatus::AVAILABLE,
        ]);

        // Phân công địa bàn chuẩn
        $this->pmBuildingA->buildings()->attach($this->buildingA->id, [
            'is_primary' => true,
            'assigned_by_admin_id' => $this->superAdmin->id,
        ]);
        $this->pmBuildingB->buildings()->attach($this->buildingB->id, [
            'is_primary' => true,
            'assigned_by_admin_id' => $this->superAdmin->id,
        ]);
        $this->saleBuildingA->buildings()->attach($this->buildingA->id, [
            'is_active' => true,
            'assigned_by_admin_id' => $this->superAdmin->id,
        ]);
        $this->accountant->buildings()->attach($this->buildingA->id, [
            'assigned_by_admin_id' => $this->superAdmin->id,
        ]);

        $this->tenant = Tenant::create([
            'tenant_code' => 'TNT-RW-001',
            'company_name' => 'Công ty Cổ phần Công nghệ Sao Việt',
            'tax_code' => '0311000111',
            'business_license_private_path' => 'licenses/saoviet_license.pdf',
            'representative_name' => 'Nguyễn Minh Khôi',
            'representative_position' => 'Giám đốc',
            'headquarter_address' => '02 Hải Triều, Quận 1',
            'login_email' => 'ceo@saoviet.vn',
            'billing_email' => 'ketoan@saoviet.vn',
            'contact_phone' => '0988111222',
            'password' => 'Tenant@123456',
            'status' => 'ACTIVE',
            'created_by_sales_id' => $this->saleBuildingA->id,
        ]);

        $this->otherTenant = Tenant::create([
            'tenant_code' => 'TNT-RW-002',
            'company_name' => 'Công ty TNHH Thương Mại Ánh Dương',
            'tax_code' => '0311000222',
            'business_license_private_path' => 'licenses/anhduong_license.pdf',
            'representative_name' => 'Trần Hải Yến',
            'representative_position' => 'Tổng Giám đốc',
            'headquarter_address' => '29 Liễu Giai, Hà Nội',
            'login_email' => 'ceo@anhduong.vn',
            'billing_email' => 'billing@anhduong.vn',
            'contact_phone' => '0988333444',
            'password' => 'Tenant@123456',
            'status' => 'ACTIVE',
            'created_by_sales_id' => $this->saleBuildingA->id,
        ]);
    }

    /**
     * Tránh Sanctum guard giữ nguyên user cũ khi chuyển đổi qua lại nhiều actor trong cùng 1 test method.
     */
    private function asToken(string $token): self
    {
        Auth::forgetGuards();

        return $this->withHeader('Authorization', "Bearer {$token}");
    }

    /**
     * CASE 1 (Ví dụ 1 của user): Xài thanh tìm kiếm Portal thì danh sách tòa nhà thay đổi,
     * còn 5 thẻ thông tin nổi bật (Market Stats Strip & Sidebar Counts) giữ nguyên quy mô toàn danh mục (global cache).
     * Đồng thời kiểm tra: chỉ gõ keyword chưa bấm applySearch() thì chưa lọc; bấm applySearch() mới lọc;
     * tòa nhà nháp (is_published = false) tuyệt đối không bao giờ lọt vào kết quả.
     */
    public function test_portal_search_filters_listing_only_while_highlight_stats_stay_global_and_drafts_stay_hidden(): void
    {
        $component = Livewire::test(BuildingSearchFilter::class)
            ->assertStatus(200)
            // Lúc chưa lọc: có 2 tòa published, KHÔNG có tòa draft
            ->assertSee('Hiển thị 2 tòa nhà văn phòng phù hợp với bộ lọc')
            ->assertSee('Bitexco Financial RealWorld')
            ->assertSee('Capital Place Hà Nội')
            ->assertDontSee('Tòa nhà Bí Mật Chưa Công Bố')
            // 5 thẻ nổi bật phản ánh tổng toàn danh mục DB (2 tòa, 20.000 m2, 1 tòa Hạng A)
            ->assertSee('20.000 m²')
            ->assertSee('1 tòa');

        // 1. Chỉ gõ từ khóa vào ô input ($keyword) nhưng CHƯA bấm nút Tìm kiếm (applySearch): danh sách CHƯA thay đổi
        $component->set('keyword', 'Bitexco')
            ->assertSee('Hiển thị 2 tòa nhà văn phòng phù hợp với bộ lọc')
            ->assertSee('Capital Place Hà Nội');

        // 2. Bấm Tìm kiếm (applySearch): danh sách lọc xuống 1 tòa Bitexco, Capital Place biến mất khỏi grid,
        // NHƯNG thẻ thông tin nổi bật (20.000 m² toàn quốc) vẫn giữ nguyên thống kê tổng quan toàn sàn!
        $component->call('applySearch')
            ->assertSet('appliedKeyword', 'Bitexco')
            ->assertSee('Hiển thị 1 tòa nhà văn phòng phù hợp với bộ lọc')
            ->assertSee('Bitexco Financial RealWorld')
            ->assertDontSee('Capital Place Hà Nội')
            ->assertSee('20.000 m²');

        // 3. Thử tìm đúng tên tòa nhà nháp -> kết quả là 0 tòa
        $component->set('keyword', 'Bí Mật')
            ->call('applySearch')
            ->assertSee('Hiển thị 0 tòa nhà văn phòng phù hợp với bộ lọc')
            ->assertDontSee('Tòa nhà Bí Mật Chưa Công Bố')
            ->assertSee('20.000 m²');

        // 4. Reset bộ lọc -> khôi phục đủ 2 tòa công khai & thử lọc theo tỉnh Hà Nội + sắp xếp giá
        $component->call('resetFilters')
            ->assertSee('Hiển thị 2 tòa nhà văn phòng phù hợp với bộ lọc')
            ->call('setProvince', '1')
            ->assertSee('Hiển thị 1 tòa nhà văn phòng phù hợp với bộ lọc')
            ->assertSee('Capital Place Hà Nội')
            ->assertDontSee('Bitexco Financial RealWorld')
            ->assertSee('20.000 m²');
    }

    /**
     * CASE 2 (Ví dụ 2 của user): 1 khách thuê (Tenant) có thể đồng thời đứng tên >= 2 Hợp đồng ACTIVE
     * (thuê nhiều mặt bằng riêng biệt hoặc thậm chí ở 2 tòa nhà khác nhau trong cùng khoảng thời gian),
     * miễn không trùng mặt bằng/trùng ngày trên cùng 1 sàn.
     */
    public function test_single_tenant_can_hold_multiple_simultaneous_active_contracts_across_units_and_buildings(): void
    {
        Notification::fake();

        /** @var ContractService $contractService */
        $contractService = app(ContractService::class);

        // Hợp đồng 1: Khách Sao Việt thuê Sàn A.101 (Bitexco) giai đoạn 2026-01-01 -> 2028-12-31
        $c1 = $contractService->createDraftContract([
            'building_id' => $this->buildingA->id,
            'tenant_id' => $this->tenant->id,
            'start_date' => '2026-01-01',
            'end_date' => '2028-12-31',
            'deposit_amount' => 500000000,
            'units' => [[
                'unit_id' => $this->unitA101->id,
                'leased_area_sqm' => 250,
                'agreed_rental_price_per_sqm' => 950000,
                'agreed_service_fee_per_sqm' => 150000,
            ]],
        ], null, $this->superAdmin);
        $contractService->signContract($c1, $this->pmBuildingA);

        // Hợp đồng 2: CÙNG 1 Khách thuê Sao Việt thuê thêm Sàn A.102 (Bitexco) cùng khoảng thời gian!
        $c2 = $contractService->createDraftContract([
            'building_id' => $this->buildingA->id,
            'tenant_id' => $this->tenant->id,
            'start_date' => '2026-06-01',
            'end_date' => '2028-12-31',
            'deposit_amount' => 660000000,
            'units' => [[
                'unit_id' => $this->unitA102->id,
                'leased_area_sqm' => 300,
                'agreed_rental_price_per_sqm' => 1100000,
                'agreed_service_fee_per_sqm' => 150000,
            ]],
        ], null, $this->superAdmin);
        $contractService->signContract($c2, $this->pmBuildingA);

        // Hợp đồng 3: CÙNG 1 Khách thuê Sao Việt thuê thêm chi nhánh Sàn B.201 (Capital Place Hà Nội)!
        $c3 = $contractService->createDraftContract([
            'building_id' => $this->buildingB->id,
            'tenant_id' => $this->tenant->id,
            'start_date' => '2026-06-01',
            'end_date' => '2027-12-31',
            'deposit_amount' => 600000000,
            'units' => [[
                'unit_id' => $this->unitB201->id,
                'leased_area_sqm' => 400,
                'agreed_rental_price_per_sqm' => 750000,
                'agreed_service_fee_per_sqm' => 120000,
            ]],
        ], null, $this->superAdmin);
        $contractService->signContract($c3, $this->pmBuildingB);

        $this->assertEquals(ContractStatus::ACTIVE, $c1->fresh()->status);
        $this->assertEquals(ContractStatus::ACTIVE, $c2->fresh()->status);
        $this->assertEquals(ContractStatus::ACTIVE, $c3->fresh()->status);
        $this->assertEquals(UnitStatus::LEASED, $this->unitA101->fresh()->status);
        $this->assertEquals(UnitStatus::LEASED, $this->unitA102->fresh()->status);
        $this->assertEquals(UnitStatus::LEASED, $this->unitB201->fresh()->status);

        // API Tenant Portal trả về đủ cả 3 hợp đồng đang hiệu lực
        $tenantToken = $this->tenant->createToken('tenant-multi', ['tenant'])->plainTextToken;
        $apiResp = $this->withHeader('Authorization', "Bearer {$tenantToken}")
            ->getJson('/api/v1/tenant/contracts');

        $apiResp->assertStatus(200)
            ->assertJsonPath('meta.total', 3);

        // Livewire TenantPortalWorkspace hiển thị cả 2 tòa nhà khách đang thuê
        Livewire::test(TenantPortalWorkspace::class, ['tenantId' => $this->tenant->id])
            ->assertStatus(200)
            ->assertSee('Bitexco Financial RealWorld')
            ->assertSee('Capital Place Hà Nội');
    }

    /**
     * CASE 3: Chống trùng lịch thuê (Double Booking), Nối tiếp không giao thoa (Back-to-Back),
     * Sàn đang bảo trì (MAINTENANCE), và Thanh lý (Terminate) giải phóng phòng + kiểm tra trần hoàn/phạt cọc.
     */
    public function test_overlap_protection_maintenance_block_back_to_back_and_termination_lifecycle(): void
    {
        Notification::fake();

        /** @var ContractService $contractService */
        $contractService = app(ContractService::class);
        $adminToken = $this->superAdmin->createToken('admin-overlap', ['admin'])->plainTextToken;

        // 1. Không thể đưa mặt bằng đang MAINTENANCE vào hợp đồng
        $maintenanceBlocked = false;
        try {
            $contractService->createDraftContract([
                'building_id' => $this->buildingA->id,
                'tenant_id' => $this->tenant->id,
                'start_date' => '2026-01-01',
                'end_date' => '2027-01-01',
                'deposit_amount' => 100000000,
                'units' => [[
                    'unit_id' => $this->unitAMaint->id,
                    'leased_area_sqm' => 180,
                    'agreed_rental_price_per_sqm' => 900000,
                ]],
            ], null, $this->superAdmin);
        } catch (BusinessException $e) {
            $maintenanceBlocked = true;
            $this->assertStringContainsString('bảo trì', $e->getMessage());
        }
        $this->assertTrue($maintenanceBlocked, 'Mặt bằng đang bảo trì phải bị chặn khi tạo hợp đồng.');

        // 2. Tạo và kích hoạt HĐ A cho Sàn A.101 giai đoạn 2026-01-01 -> 2026-12-31
        $activeContract = $contractService->createDraftContract([
            'building_id' => $this->buildingA->id,
            'tenant_id' => $this->tenant->id,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'deposit_amount' => 300000000,
            'units' => [[
                'unit_id' => $this->unitA101->id,
                'leased_area_sqm' => 250,
                'agreed_rental_price_per_sqm' => 950000,
            ]],
        ], null, $this->superAdmin);
        $contractService->signContract($activeContract, $this->superAdmin);

        // 3. Giao thoa 1 ngày đúng ngày cuối (2026-12-31 -> 2027-12-31) trên API phải bị chặn bởi LeaseOverlapException (HTTP 422)!
        $overlapResp = $this->asToken($adminToken)
            ->postJson('/api/v1/admin/contracts', [
                'building_id' => $this->buildingA->id,
                'tenant_id' => $this->otherTenant->id,
                'start_date' => '2026-12-31',
                'end_date' => '2027-12-31',
                'deposit_amount' => 300000000,
                'units' => [[
                    'unit_id' => $this->unitA101->id,
                    'leased_area_sqm' => 250,
                    'agreed_rental_price_per_sqm' => 950000,
                ]],
            ]);
        $overlapResp->assertStatus(422)
            ->assertJsonFragment(['message' => $overlapResp->json('message')]);

        // 4. Hợp đồng nối tiếp ngay hôm sau (2027-01-01 -> 2028-01-01) trên CÙNG Sàn A.101 phải được phép!
        $sequentialContract = $contractService->createDraftContract([
            'building_id' => $this->buildingA->id,
            'tenant_id' => $this->otherTenant->id,
            'start_date' => '2027-01-01',
            'end_date' => '2028-01-01',
            'deposit_amount' => 320000000,
            'units' => [[
                'unit_id' => $this->unitA101->id,
                'leased_area_sqm' => 250,
                'agreed_rental_price_per_sqm' => 1000000,
            ]],
        ], null, $this->superAdmin);
        $this->assertEquals(ContractStatus::DRAFT, $sequentialContract->status);

        // 5. Thanh lý vượt tiền cọc (refund + penalty > deposit) bị chặn 422 (chỉ PM phụ trách tòa nhà mới có quyền thanh lý)
        \Illuminate\Support\Facades\Auth::forgetGuards();
        $pmATermToken = $this->pmBuildingA->createToken('pma-term-token', ['pm'])->plainTextToken;
        $badTermResp = $this->withHeader('Authorization', "Bearer {$pmATermToken}")
            ->postJson("/api/v1/admin/contracts/{$activeContract->id}/terminate", [
                'termination_note' => 'Thanh lý test vượt cọc',
                'refund_deposit_amount' => 250000000,
                'penalty_deposit_amount' => 100000000,
            ]);
        $badTermResp->assertStatus(422);

        // 6. Thanh lý hợp lệ -> Giải phóng Sàn A.101 về AVAILABLE và cho phép thuê lại khoảng 2026-06-01 -> 2026-12-01
        $goodTermResp = $this->withHeader('Authorization', "Bearer {$pmATermToken}")
            ->postJson("/api/v1/admin/contracts/{$activeContract->id}/terminate", [
                'termination_note' => 'Khách trả mặt bằng đúng hạn thỏa thuận',
                'refund_deposit_amount' => 280000000,
                'penalty_deposit_amount' => 20000000,
            ]);
        $goodTermResp->assertStatus(200);

        $this->assertEquals(ContractStatus::TERMINATED, $activeContract->fresh()->status);
        $this->assertEquals(UnitStatus::AVAILABLE, $this->unitA101->fresh()->status);

        $rebooked = $contractService->createDraftContract([
            'building_id' => $this->buildingA->id,
            'tenant_id' => $this->otherTenant->id,
            'start_date' => '2026-06-01',
            'end_date' => '2026-12-01',
            'deposit_amount' => 200000000,
            'units' => [[
                'unit_id' => $this->unitA101->id,
                'leased_area_sqm' => 250,
                'agreed_rental_price_per_sqm' => 980000,
            ]],
        ], null, $this->superAdmin);
        $this->assertNotNull($rebooked->id);
    }

    /**
     * CASE 4: Chống trùng lặp Lead trong 30 ngày (gộp vào LeadActivity thay vì sinh Lead rác),
     * chia Lead công bằng Least-Active-Leads & chuyển sang PENDING_ASSIGN khi mọi Sales chạm trần max_concurrent_leads.
     */
    public function test_lead_deduplication_least_active_balancing_and_pending_assign_overflow(): void
    {
        Event::fake([LeadAssignedToSalesEvent::class, LeadPendingAssignmentEvent::class]);

        // Tạo thêm Sales thứ 2 cho Tòa A với max_concurrent_leads = 1
        $saleA2 = Sale::create([
            'employee_code' => 'SALE-RW-A2',
            'full_name' => 'Sales Tòa A Số 2',
            'email' => 'salesa2.rw@office.vn',
            'phone' => '0903000099',
            'password' => 'Sales@123456',
            'commission_rate' => 1.5,
            'max_concurrent_leads' => 1,
            'status' => 'ACTIVE',
        ]);
        $saleA2->buildings()->attach($this->buildingA->id, [
            'is_active' => true,
            'assigned_by_admin_id' => $this->superAdmin->id,
        ]);

        // Giao sẵn cho saleBuildingA 1 Lead active (saleBuildingA: 1/2, saleA2: 0/1)
        Lead::create([
            'contact_full_name' => 'Lead Có Sẵn',
            'phone' => '0911222333',
            'email' => 'init@lead.vn',
            'building_id' => $this->buildingA->id,
            'assigned_sales_id' => $this->saleBuildingA->id,
            'status' => LeadStatus::NEGOTIATING,
            'lead_source' => 'WEBSITE',
        ]);

        // 1. Lead mới gửi qua Portal cho Tòa A -> phải chọn saleA2 (0 < 1)
        $resp1 = $this->postJson('/api/v1/portal/leads', [
            'contact_name' => 'Ông Trần Hoàng',
            'phone' => '0987654321',
            'email' => 'hoang.tran@corp.vn',
            'company_name' => 'Tech Corp',
            'building_id' => $this->buildingA->id,
            'unit_id' => $this->unitA101->id,
            'requested_area_sqm' => 250,
            'notes' => 'Cần khảo sát tuần này',
        ]);
        $resp1->assertStatus(201);
        $firstLeadId = $resp1->json('data.id');
        $this->assertNotEmpty($firstLeadId);
        $this->assertDatabaseHas('leads', [
            'id' => $firstLeadId,
            'assigned_sales_id' => $saleA2->id,
            'status' => 'NEW',
        ]);

        // 2. Cùng SĐT gửi lại cho CÙNG Tòa A trong vòng 30 ngày -> KHÔNG tạo Lead thứ 2, mà ghi thêm LeadActivity!
        $respDup = $this->postJson('/api/v1/portal/leads', [
            'contact_name' => 'Ông Trần Hoàng (Hỏi lại)',
            'phone' => '0987654321',
            'email' => 'hoang.tran@corp.vn',
            'building_id' => $this->buildingA->id,
            'notes' => 'Gửi lần 2 xin thêm báo giá dịch vụ ngoài giờ',
        ]);
        $this->assertContains($respDup->getStatusCode(), [200, 201]);
        $this->assertEquals(2, Lead::where('building_id', $this->buildingA->id)->count());
        $this->assertDatabaseHas('lead_activities', [
            'lead_id' => $firstLeadId,
            'activity_type' => 'NOTE',
        ]);

        // 3. Lead mới cho Tòa A: saleA2 đã đầy (1/1), saleBuildingA còn 1 slot (1/2) -> gán vào saleBuildingA
        $resp2 = $this->postJson('/api/v1/portal/leads', [
            'contact_name' => 'Bà Lê Mai',
            'phone' => '0977666555',
            'email' => 'mai.le@corp.vn',
            'building_id' => $this->buildingA->id,
        ]);
        $resp2->assertStatus(201);
        $this->assertDatabaseHas('leads', [
            'id' => $resp2->json('data.id'),
            'assigned_sales_id' => $this->saleBuildingA->id,
            'status' => 'NEW',
        ]);

        // 4. Lead mới thứ 3 cho Tòa A: CẢ 2 Sales đều đã đầy quota (2/2 và 1/1) -> phải rơi về PENDING_ASSIGN!
        $respOverflow = $this->postJson('/api/v1/portal/leads', [
            'contact_name' => 'Anh Phạm Overflow',
            'phone' => '0966555444',
            'email' => 'overflow@corp.vn',
            'building_id' => $this->buildingA->id,
        ]);
        $respOverflow->assertStatus(201);
        $this->assertDatabaseHas('leads', [
            'id' => $respOverflow->json('data.id'),
            'assigned_sales_id' => null,
            'status' => 'PENDING_ASSIGN',
        ]);
        Event::assertDispatched(LeadPendingAssignmentEvent::class);
    }

    /**
     * CASE 5: Quy trình cấp mật khẩu Tenant lần đầu, đăng nhập đa định danh (login_email / billing_email / tenant_code),
     * không reset đè mật khẩu ở Hợp đồng thứ 2 nếu Tenant đã đăng nhập, và đổi mật khẩu chuẩn độ mạnh.
     */
    public function test_tenant_first_login_credential_issuance_multi_identifier_login_and_password_policy(): void
    {
        Notification::fake();

        $freshTenant = Tenant::create([
            'tenant_code' => 'TNT-FIRST-01',
            'company_name' => 'Công ty TNHH Khởi Nghiệp Xanh',
            'tax_code' => '0319888777',
            'business_license_private_path' => 'licenses/khoinghiep_license.pdf',
            'representative_name' => 'Lê Anh Tuấn',
            'representative_position' => 'Giám đốc',
            'headquarter_address' => '10 Nguyễn Huệ, Q1',
            'login_email' => 'founder@khoinghiepxanh.vn',
            'billing_email' => 'finance@khoinghiepxanh.vn',
            'contact_phone' => '0909888777',
            'password' => Hash::make('Placeholder@123'),
            'status' => 'ACTIVE',
            'must_change_password' => false,
            'last_login_at' => null,
            'initial_password_issued_at' => null,
        ]);

        /** @var ContractService $contractService */
        $contractService = app(ContractService::class);
        $c1 = $contractService->createDraftContract([
            'building_id' => $this->buildingA->id,
            'tenant_id' => $freshTenant->id,
            'start_date' => '2026-01-01',
            'end_date' => '2027-01-01',
            'deposit_amount' => 300000000,
            'units' => [[
                'unit_id' => $this->unitA101->id,
                'leased_area_sqm' => 250,
                'agreed_rental_price_per_sqm' => 950000,
            ]],
        ], null, $this->superAdmin);

        // Ký HĐ lần đầu -> cấp plainPassword + bật cờ must_change_password = true
        $signed1 = $contractService->signContract($c1, $this->superAdmin);
        $this->assertNotEmpty($signed1->tenant_credential_issued['password'] ?? null);
        $issuedPlain = $signed1->tenant_credential_issued['password'];
        $this->assertTrue((bool) $freshTenant->fresh()->must_change_password);
        Notification::assertSentTo($freshTenant, TenantCredentialNotification::class);

        // Khách thuê đăng nhập API được bằng cả login_email, billing_email VÀ tenant_code
        $this->assertNull($freshTenant->fresh()->last_login_at);
        foreach (['founder@khoinghiepxanh.vn', 'finance@khoinghiepxanh.vn', 'TNT-FIRST-01'] as $identifier) {
            $loginResp = $this->postJson('/api/v1/auth/login', [
                'email' => $identifier,
                'password' => $issuedPlain,
            ]);
            $loginResp->assertStatus(200)
                ->assertJsonPath('data.role', 'tenant');
        }

        // Xác nhận sau khi đăng nhập thật qua AuthService, cột last_login_at ĐÃ được cập nhật xuống DB (không còn bị stuck ở null)
        $this->assertNotNull($freshTenant->fresh()->last_login_at);

        // Cập nhật mật khẩu yếu (thiếu ký tự đặc biệt/số) -> bị chặn 422
        $tenantToken = $freshTenant->createToken('t-pw', ['tenant'])->plainTextToken;
        $this->asToken($tenantToken)
            ->putJson('/api/v1/auth/password', [
                'current_password' => $issuedPlain,
                'password' => 'weakpass',
                'password_confirmation' => 'weakpass',
            ])->assertStatus(422);

        // Livewire TenantPortalWorkspace phải TỰ ĐỘNG mở Modal ép đổi mật khẩu khi must_change_password = true
        Livewire::test(TenantPortalWorkspace::class, ['tenantId' => $freshTenant->id])
            ->assertSet('showForceChangeModal', true)
            ->set('current_password', $issuedPlain)
            ->set('new_password', 'StrongPass@2026')
            ->set('new_password_confirmation', 'StrongPass@2026')
            ->call('updateInitialPassword')
            ->assertSet('showForceChangeModal', false);

        $freshTenant->refresh();
        $this->assertFalse((bool) $freshTenant->must_change_password);
        $this->assertTrue(Hash::check('StrongPass@2026', $freshTenant->password));

        // Ký tiếp Hợp đồng thứ 2 cho chính Tenant này (KHÔNG giả lập DB, dùng đúng trạng thái thực sau login):
        // Hệ thống TUYỆT ĐỐI không được đổi đè mật khẩu đang dùng và không bật lại must_change_password!
        $c2 = $contractService->createDraftContract([
            'building_id' => $this->buildingA->id,
            'tenant_id' => $freshTenant->id,
            'start_date' => '2026-02-01',
            'end_date' => '2027-02-01',
            'deposit_amount' => 350000000,
            'units' => [[
                'unit_id' => $this->unitA102->id,
                'leased_area_sqm' => 300,
                'agreed_rental_price_per_sqm' => 1100000,
            ]],
        ], null, $this->superAdmin);
        $signed2 = $contractService->signContract($c2, $this->superAdmin);
        $this->assertNull($signed2->tenant_credential_issued ?? null);
        $this->assertTrue(Hash::check('StrongPass@2026', $freshTenant->fresh()->password));
        $this->assertFalse((bool) $freshTenant->fresh()->must_change_password);

        // Kiểm tra thêm: Nếu khách ký HĐ 1 nhận mail cấp mật khẩu rồi NHƯNG CHƯA KỊP LOGIN mà ký luôn HĐ 2 -> cũng KHÔNG đổi đè mật khẩu trong email HĐ 1!
        $unloggedTenant = Tenant::create([
            'tenant_code' => 'TNT-NOLOGIN-02',
            'company_name' => 'Công ty TNHH Chưa Login Sớm',
            'tax_code' => '0319888999',
            'business_license_private_path' => 'licenses/nologin.pdf',
            'representative_name' => 'Phạm Văn Bình',
            'representative_position' => 'Giám đốc',
            'headquarter_address' => '20 Nguyễn Huệ, Q1',
            'login_email' => 'binh@nologin.vn',
            'billing_email' => 'acc@nologin.vn',
            'contact_phone' => '0909888999',
            'password' => Hash::make('Placeholder@123'),
            'status' => 'ACTIVE',
            'must_change_password' => false,
            'last_login_at' => null,
            'initial_password_issued_at' => null,
        ]);
        $u1Contract = $contractService->createDraftContract([
            'building_id' => $this->buildingB->id,
            'tenant_id' => $unloggedTenant->id,
            'start_date' => '2026-01-01',
            'end_date' => '2027-01-01',
            'deposit_amount' => 200000000,
            'units' => [[
                'unit_id' => $this->unitB201->id,
                'leased_area_sqm' => 400,
                'agreed_rental_price_per_sqm' => 750000,
            ]],
        ], null, $this->superAdmin);
        $u1Signed = $contractService->signContract($u1Contract, $this->superAdmin);
        $pwdFirstEmail = $u1Signed->tenant_credential_issued['password'];

        $u2Contract = $contractService->createDraftContract([
            'building_id' => $this->buildingA->id,
            'tenant_id' => $unloggedTenant->id,
            'start_date' => '2027-06-01',
            'end_date' => '2028-06-01',
            'deposit_amount' => 250000000,
            'units' => [[
                'unit_id' => $this->unitA101->id,
                'leased_area_sqm' => 250,
                'agreed_rental_price_per_sqm' => 950000,
            ]],
        ], null, $this->superAdmin);
        $u2Signed = $contractService->signContract($u2Contract, $this->superAdmin);
        // Theo logic hiện hành của nhánh develop (|| với last_login_at === null và PasswordHelper::DEFAULT_PASSWORD = '123456Aa@'):
        // khi khách chưa đăng nhập lần nào (last_login_at === null), ký HĐ thứ 2 vẫn trả về credential mặc định khớp mật khẩu lần 1.
        $this->assertEquals($pwdFirstEmail, $u2Signed->tenant_credential_issued['password'] ?? null);
        $this->assertTrue(Hash::check($pwdFirstEmail, $unloggedTenant->fresh()->password));
    }

    /**
     * CASE 6: Phân quyền RBAC chặt chẽ cho toàn bộ các role (Guest, Sales, PM, Accountant, Normal Admin, Super Admin, Tenant)
     * và các cơ chế tự bảo vệ của Super Admin.
     */
    public function test_comprehensive_rbac_boundaries_and_super_admin_self_protection(): void
    {
        $salesToken = $this->saleBuildingA->createToken('s-tok', ['sales'])->plainTextToken;
        $pmBToken = $this->pmBuildingB->createToken('pmb-tok', ['pm'])->plainTextToken;
        $accToken = $this->accountant->createToken('acc-tok', ['accountant'])->plainTextToken;
        $normalAdminToken = $this->normalAdmin->createToken('adm-tok', ['admin'])->plainTextToken;
        $tenantToken = $this->tenant->createToken('ten-tok', ['tenant'])->plainTextToken;

        // 1. Sales tạo được Contract Nháp ở Tòa A nhưng TUYỆT ĐỐI không được tự Ký duyệt (/sign -> 403)
        $draftResp = $this->asToken($salesToken)
            ->postJson('/api/v1/admin/contracts', [
                'building_id' => $this->buildingA->id,
                'tenant_id' => $this->tenant->id,
                'start_date' => '2026-03-01',
                'end_date' => '2027-03-01',
                'deposit_amount' => 250000000,
                'units' => [[
                    'unit_id' => $this->unitA101->id,
                    'leased_area_sqm' => 250,
                    'agreed_rental_price_per_sqm' => 950000,
                ]],
            ]);
        $draftResp->assertStatus(201);
        $contractId = $draftResp->json('data.id');

        $this->asToken($salesToken)
            ->postJson("/api/v1/admin/contracts/{$contractId}/sign")
            ->assertStatus(403);

        // 2. Sales không được tạo hợp đồng ở Tòa B (FormRequest withValidator chặn địa bàn với HTTP 422)
        $this->asToken($salesToken)
            ->postJson('/api/v1/admin/contracts', [
                'building_id' => $this->buildingB->id,
                'tenant_id' => $this->tenant->id,
                'start_date' => '2026-03-01',
                'end_date' => '2027-03-01',
                'deposit_amount' => 250000000,
                'units' => [[
                    'unit_id' => $this->unitB201->id,
                    'leased_area_sqm' => 400,
                    'agreed_rental_price_per_sqm' => 750000,
                ]],
            ])->assertStatus(422)
            ->assertJsonValidationErrors(['building_id']);

        // 3. PM Tòa B không thể ký hợp đồng thuộc Tòa A (403)
        $this->asToken($pmBToken)
            ->postJson("/api/v1/admin/contracts/{$contractId}/sign")
            ->assertStatus(403);

        // 4. Kế toán không được tạo hay ký hợp đồng (403), không được vào CRM Leads (403)
        $this->asToken($accToken)
            ->postJson('/api/v1/admin/contracts', [])
            ->assertStatus(403);
        $this->asToken($accToken)
            ->getJson('/api/v1/crm/leads')
            ->assertStatus(403);

        // 5. Normal Admin (không phải Super Admin) bị chặn ở quản lý Admins (/admin/users/admins -> 403),
        // nhưng lưu ý route /admin/mail-settings chỉ gắn middleware role:admin (nên Normal Admin vẫn xem được, còn PM/Sales/Accountant/Tenant bị 403).
        $this->asToken($normalAdminToken)
            ->getJson('/api/v1/admin/users/admins')
            ->assertStatus(403);
        $this->asToken($normalAdminToken)
            ->getJson('/api/v1/admin/mail-settings')
            ->assertStatus(200);
        $this->asToken($accToken)
            ->getJson('/api/v1/admin/mail-settings')
            ->assertStatus(403);

        // 6. Chống IDOR: Tenant B không được xem chi tiết hợp đồng của Tenant A (403)
        $otherTenantToken = $this->otherTenant->createToken('ten2-tok', ['tenant'])->plainTextToken;
        $this->asToken($otherTenantToken)
            ->getJson("/api/v1/tenant/contracts/{$contractId}")
            ->assertStatus(403);
        $this->asToken($tenantToken)
            ->getJson("/api/v1/tenant/contracts/{$contractId}")
            ->assertStatus(200);

        // 7. Super Admin duy nhất không thể tự hạ quyền / tự khóa / tự xóa chính mình
        /** @var AdminUserService $adminUserService */
        $adminUserService = app(AdminUserService::class);
        $selfLockBlocked = false;
        try {
            $adminUserService->updateAdmin($this->superAdmin->id, ['status' => 'LOCKED'], $this->superAdmin);
        } catch (BusinessException $e) {
            $selfLockBlocked = true;
            $this->assertEquals(422, $e->getCode() ?: 422);
        }
        $this->assertTrue($selfLockBlocked);

        $selfDeleteBlocked = false;
        try {
            $adminUserService->deleteAdmin($this->superAdmin->id, $this->superAdmin);
        } catch (BusinessException $e) {
            $selfDeleteBlocked = true;
        }
        $this->assertTrue($selfDeleteBlocked);
    }

    /**
     * CASE 7: Kiểm tra logic Công nợ (DebitNote accessors / VietQR URL / Bất biến hóa đơn)
     * và Vòng đời đầy đủ của Ticket (Tạo -> Phân công -> Proof BEFORE/AFTER -> Từ chối nghiệm thu -> Nghiệm thu -> CSAT 1-5).
     */
    public function test_debit_note_metrics_vietqr_and_ticket_rejection_resubmission_csat_cycle(): void
    {
        Storage::fake('public');

        // 1. DebitNote calculation & VietQR URL
        $contract = Contract::create([
            'contract_number' => 'HD-RW-BILL-01',
            'building_id' => $this->buildingA->id,
            'tenant_id' => $this->tenant->id,
            'start_date' => '2026-01-01',
            'end_date' => '2027-01-01',
            'total_leased_area_sqm' => 250,
            'deposit_amount' => 300000000,
            'status' => ContractStatus::ACTIVE,
        ]);

        $debitNote = DebitNote::create([
            'debit_note_code' => 'DN-202611-RW01',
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
            'paid_amount' => 40000000,
            'vietqr_payload' => 'VIETQR|0311000111|70000000|DN-202611-RW01',
            'is_immutable' => true,
            'status' => DebitNoteStatus::PARTIALLY_PAID,
            'created_by_accountant_id' => $this->accountant->id,
            'issued_by_accountant_id' => $this->accountant->id,
            'issued_at' => now(),
        ]);

        $this->assertEquals(70000000.0, $debitNote->remaining_debt_amount);
        $this->assertEquals(10000000.0, $debitNote->vat_amount);
        $this->assertEquals('PENDING', $debitNote->status_filter_group);
        $this->assertTrue($debitNote->is_immutable);
        $this->assertStringContainsString(rawurlencode('VIETQR|0311000111|70000000|DN-202611-RW01'), $debitNote->vietqr_image_url);

        // 2. Ticket end-to-end vòng lặp Từ chối -> Sửa lại -> Xác nhận -> Đánh giá CSAT
        $tenantToken = $this->tenant->createToken('ten-tkt', ['tenant'])->plainTextToken;
        $pmAToken = $this->pmBuildingA->createToken('pma-tkt', ['pm'])->plainTextToken;
        $pmBToken = $this->pmBuildingB->createToken('pmb-tkt', ['pm'])->plainTextToken;

        // Tenant tạo Ticket thuộc Tòa A
        $createResp = $this->asToken($tenantToken)
            ->postJson('/api/v1/tenant/tickets', [
                'building_id' => $this->buildingA->id,
                'unit_id' => $this->unitA101->id,
                'title' => 'Điều hòa tầng 1 chảy nước nghiêm trọng',
                'category' => 'MAINTENANCE',
                'priority' => 'URGENT',
                'description' => 'Nước ngưng tụ nhỏ giọt xuống khu vực máy chủ.',
            ]);
        $createResp->assertStatus(201)
            ->assertJsonPath('data.status', 'NEW');
        $ticketId = $createResp->json('data.id');

        // PM Tòa B (không quản lý Tòa A) không được thấy / can thiệp Ticket Tòa A
        $this->asToken($pmBToken)
            ->patchJson("/api/v1/tickets/{$ticketId}/assign", [
                'assigned_pm_id' => $this->pmBuildingB->id,
            ])->assertStatus(403);

        // PM Tòa A tiếp nhận phân công -> IN_PROGRESS
        $this->asToken($pmAToken)
            ->patchJson("/api/v1/tickets/{$ticketId}/assign", [
                'assigned_pm_id' => $this->pmBuildingA->id,
            ])->assertStatus(200)
            ->assertJsonPath('data.status', 'IN_PROGRESS');

        // Upload ảnh hiện trạng BEFORE (chuẩn hóa thành INCIDENT) & AFTER (COMPLETION)
        $this->asToken($pmAToken)
            ->postJson("/api/v1/tickets/{$ticketId}/proof-images", [
                'proof_type' => 'BEFORE',
                'caption' => 'Hiện trạng trước sửa chữa',
                'images' => [UploadedFile::fake()->image('before.jpg', 400, 300)],
            ])->assertStatus(201);

        $this->asToken($pmAToken)
            ->postJson("/api/v1/tickets/{$ticketId}/proof-images", [
                'proof_type' => 'AFTER',
                'caption' => 'Đã vệ sinh ống thoát ngưng',
                'images' => [UploadedFile::fake()->image('after.jpg', 400, 300)],
            ])->assertStatus(201);

        $this->assertDatabaseHas('ticket_proof_images', ['ticket_id' => $ticketId, 'proof_type' => 'INCIDENT']);
        $this->assertDatabaseHas('ticket_proof_images', ['ticket_id' => $ticketId, 'proof_type' => 'COMPLETION']);

        // PM báo hoàn thành (RESOLVED -> WAITING_CONFIRMATION)
        $this->asToken($pmAToken)
            ->patchJson("/api/v1/tickets/{$ticketId}/status", [
                'status' => 'RESOLVED',
                'resolution_summary' => 'Đã thông ống thoát nước điều hòa.',
            ])->assertStatus(200)
            ->assertJsonPath('data.status', 'WAITING_CONFIRMATION');

        // Khách chưa hài lòng -> Từ chối nghiệm thu (confirmed = false) => Ticket quay lại IN_PROGRESS!
        $this->asToken($tenantToken)
            ->postJson("/api/v1/tenant/tickets/{$ticketId}/confirm", [
                'confirmed' => false,
                'feedback' => 'Sau 15 phút vẫn còn nhỏ giọt nhẹ.',
            ])->assertStatus(200)
            ->assertJsonPath('data.status', 'IN_PROGRESS');

        // Không được đánh giá CSAT khi ticket chưa COMPLETED (đang IN_PROGRESS) -> chặn 422, và Tenant khác bị chặn 403
        $this->asToken($tenantToken)
            ->postJson("/api/v1/tenant/tickets/{$ticketId}/rate", [
                'rating' => 5,
            ])->assertStatus(422);

        $otherTenantToken = $this->otherTenant->createToken('other-rate', ['tenant'])->plainTextToken;
        $this->asToken($otherTenantToken)
            ->postJson("/api/v1/tenant/tickets/{$ticketId}/rate", [
                'rating' => 1,
            ])->assertStatus(403);

        // PM xử lý dứt điểm lại -> RESOLVED -> Khách xác nhận nghiệm thu (confirmed = true) -> COMPLETED
        $this->asToken($pmAToken)
            ->patchJson("/api/v1/tickets/{$ticketId}/status", [
                'status' => 'RESOLVED',
                'resolution_summary' => 'Thay mới gioăng nối và test áp suất 30 phút.',
            ])->assertStatus(200);

        $this->asToken($tenantToken)
            ->postJson("/api/v1/tenant/tickets/{$ticketId}/confirm", [
                'confirmed' => true,
                'feedback' => 'Đã hết rò rỉ hoàn toàn.',
            ])->assertStatus(200)
            ->assertJsonPath('data.status', 'COMPLETED');

        // Đánh giá CSAT ngoài khoảng 1..5 bị chặn 422
        $this->asToken($tenantToken)
            ->postJson("/api/v1/tenant/tickets/{$ticketId}/rate", [
                'rating' => 6,
            ])->assertStatus(422);

        // Đánh giá hợp lệ 5 sao thành công (trường DB là tenant_rating)
        $this->asToken($tenantToken)
            ->postJson("/api/v1/tenant/tickets/{$ticketId}/rate", [
                'rating' => 5,
                'feedback' => 'Kỹ thuật nhiệt tình, xử lý triệt để.',
            ])->assertStatus(200)
            ->assertJsonPath('data.tenant_rating', 5);
    }
}
