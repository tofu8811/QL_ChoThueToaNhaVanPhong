<?php

namespace Tests\Feature;

use App\Enums\LeadStatus;
use App\Enums\UnitStatus;
use App\Exceptions\BusinessException;
use App\Models\Admin;
use App\Models\Building;
use App\Models\Lead;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\Unit;
use App\Services\LeadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MultiLeadAndTenantExpansionTest extends TestCase
{
    use RefreshDatabase;

    private Building $buildingA;
    private Building $buildingB;
    private Unit $unitA;
    private Unit $unitB;
    private Sale $sales;
    private Admin $admin;
    private LeadService $leadService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->buildingA = Building::create([
            'building_code' => 'BLD-EXP-A',
            'name' => 'Nexus Tower A',
            'slug' => 'nexus-tower-a',
            'total_floors' => 20,
            'total_leasable_area_sqm' => 8000.00,
            'address' => '01 Lê Duẩn',
            'district' => 'Quận 1',
            'ward' => 'Bến Nghé',
            'province' => 'Hồ Chí Minh',
            'grade' => 'A',
            'status' => 'PUBLISHED',
        ]);

        $this->buildingB = Building::create([
            'building_code' => 'BLD-EXP-B',
            'name' => 'Bitexco Tower B',
            'slug' => 'bitexco-tower-b',
            'total_floors' => 30,
            'total_leasable_area_sqm' => 12000.00,
            'address' => '02 Hải Triều',
            'district' => 'Quận 1',
            'ward' => 'Bến Nghé',
            'province' => 'Hồ Chí Minh',
            'grade' => 'A',
            'status' => 'PUBLISHED',
        ]);

        $this->unitA = Unit::create([
            'building_id' => $this->buildingA->id,
            'unit_code' => 'NXA-101',
            'name' => 'Văn phòng Tầng 10 - NXA 101',
            'floor_number' => 10,
            'area_sqm' => 150.00,
            'base_rental_price' => 900000.00,
            'status' => UnitStatus::AVAILABLE,
        ]);

        $this->unitB = Unit::create([
            'building_id' => $this->buildingB->id,
            'unit_code' => 'BTX-201',
            'name' => 'Văn phòng Tầng 20 - BTX 201',
            'floor_number' => 20,
            'area_sqm' => 250.00,
            'base_rental_price' => 1100000.00,
            'status' => UnitStatus::AVAILABLE,
        ]);

        $this->sales = Sale::create([
            'employee_code' => 'SALES-EXP-01',
            'full_name' => 'Trần Kinh Doanh',
            'email' => 'sales.exp@officeleasing.vn',
            'password' => Hash::make('password123'),
            'phone' => '0901234567',
            'commission_rate' => 1.5,
            'max_concurrent_leads' => 20,
            'status' => 'ACTIVE',
        ]);
        $this->sales->buildings()->attach([$this->buildingA->id, $this->buildingB->id]);

        $this->admin = Admin::create([
            'employee_code' => 'ADM-EXP-01',
            'full_name' => 'Admin Exp',
            'email' => 'admin.exp@officeleasing.vn',
            'password' => Hash::make('password123'),
            'role' => 'SUPER_ADMIN',
            'status' => 'ACTIVE',
        ]);

        $this->leadService = app(LeadService::class);
    }

    /**
     * 1. Test cùng 1 tòa nhà gửi lại -> gộp vào Lead cũ, không sinh bản ghi mới.
     */
    public function test_same_building_duplicate_lead_is_appended_to_existing_lead(): void
    {
        $payload1 = [
            'contact_full_name' => 'Nguyễn Văn Khách',
            'phone' => '0912345678',
            'email' => 'khach@techdemo.vn',
            'building_id' => $this->buildingA->id,
            'desired_area_sqm' => 100,
            'customer_note' => 'Yêu cầu lần 1',
        ];
        $lead1 = $this->leadService->storePortalLead($payload1);

        $payload2 = [
            'contact_full_name' => 'Nguyễn Văn Khách',
            'phone' => '0912345678',
            'email' => 'khach@techdemo.vn',
            'building_id' => $this->buildingA->id,
            'desired_area_sqm' => 180,
            'customer_note' => 'Yêu cầu lần 2 cần gấp',
        ];
        $lead2 = $this->leadService->storePortalLead($payload2);

        $this->assertEquals($lead1->id, $lead2->id);
        $this->assertEquals(1, Lead::count());
        $this->assertEquals(180, $lead1->fresh()->desired_area_sqm);
        $this->assertDatabaseHas('lead_activities', [
            'lead_id' => $lead1->id,
            'title' => 'Khách gửi lại yêu cầu tư vấn từ Website',
        ]);
    }

    /**
     * 2. Test Lead cũ bị LOST, khi khách gửi lại cùng tòa nhà -> tự động Reopen sang NEW.
     */
    public function test_same_building_reopens_lost_lead_to_new(): void
    {
        $lead = $this->leadService->storePortalLead([
            'contact_full_name' => 'Nguyễn Văn Khách',
            'phone' => '0912345678',
            'email' => 'khach@techdemo.vn',
            'building_id' => $this->buildingA->id,
        ]);

        // Đóng Lead sang LOST
        $lead->status = LeadStatus::LOST;
        $lead->lost_reason_category = 'PRICE_HIGH';
        $lead->lost_reason_detail = 'Khách chê giá đắt';
        $lead->save();

        // Khách gửi lại form
        $reopenedLead = $this->leadService->storePortalLead([
            'contact_full_name' => 'Nguyễn Văn Khách',
            'phone' => '0912345678',
            'email' => 'khach@techdemo.vn',
            'building_id' => $this->buildingA->id,
            'customer_note' => 'Em muốn xem lại phòng',
        ]);

        $this->assertEquals($lead->id, $reopenedLead->id);
        $this->assertEquals(LeadStatus::NEW, $reopenedLead->status);
        $this->assertNull($reopenedLead->lost_reason_category);
        $this->assertNull($reopenedLead->lost_reason_detail);
        $this->assertDatabaseHas('lead_activities', [
            'lead_id' => $lead->id,
            'title' => 'Khách gửi lại yêu cầu (Tự động mở lại hồ sơ)',
        ]);
    }

    /**
     * 3. Test không chọn tòa nhà (building_id IS NULL) gửi lại -> gộp vào Lead cũ và mở lại nếu LOST.
     */
    public function test_null_building_lead_duplicate_handling(): void
    {
        $lead = $this->leadService->storePortalLead([
            'contact_full_name' => 'Trần Thị Thuê',
            'phone' => '0987654321',
            'email' => 'thue@nullbld.vn',
            'building_id' => null,
            'customer_note' => 'Tư vấn chung lần 1',
        ]);

        $lead->status = LeadStatus::LOST;
        $lead->lost_reason_category = 'NO_NEED';
        $lead->lost_reason_detail = 'Chưa có nhu cầu';
        $lead->save();

        $reopened = $this->leadService->storePortalLead([
            'contact_full_name' => 'Trần Thị Thuê',
            'phone' => '0987654321',
            'email' => 'thue@nullbld.vn',
            'building_id' => null,
            'customer_note' => 'Giờ công ty em cần thuê gấp',
        ]);

        $this->assertEquals($lead->id, $reopened->id);
        $this->assertEquals(LeadStatus::NEW, $reopened->status);
    }

    /**
     * 4. Test gửi cho 2 tòa nhà khác nhau -> tạo 2 Lead riêng biệt.
     */
    public function test_different_buildings_create_separate_leads(): void
    {
        $leadA = $this->leadService->storePortalLead([
            'contact_full_name' => 'Lê Doanh Nghiệp',
            'phone' => '0933445566',
            'email' => 'contact@doanhnghiep.vn',
            'building_id' => $this->buildingA->id,
        ]);

        $leadB = $this->leadService->storePortalLead([
            'contact_full_name' => 'Lê Doanh Nghiệp',
            'phone' => '0933445566',
            'email' => 'contact@doanhnghiep.vn',
            'building_id' => $this->buildingB->id,
        ]);

        $this->assertNotEquals($leadA->id, $leadB->id);
        $this->assertEquals(2, Lead::count());
        $this->assertEquals($this->buildingA->id, $leadA->building_id);
        $this->assertEquals($this->buildingB->id, $leadB->building_id);
    }

    /**
     * 5. Test chốt cả 2 tòa nhà (Chuyển cả 2 thành WON với cùng Mã Số Thuế) -> tự động liên kết, không lỗi trùng.
     */
    public function test_multi_building_both_won_with_same_tax_code_reuses_tenant(): void
    {
        $leadA = $this->leadService->storePortalLead([
            'contact_full_name' => 'Công ty Cổ phần Alpha',
            'phone' => '0911223344',
            'email' => 'ceo@alphacorp.vn',
            'building_id' => $this->buildingA->id,
            'unit_id' => $this->unitA->id,
        ]);

        $leadB = $this->leadService->storePortalLead([
            'contact_full_name' => 'Công ty Cổ phần Alpha',
            'phone' => '0911223344',
            'email' => 'ceo@alphacorp.vn',
            'building_id' => $this->buildingB->id,
            'unit_id' => $this->unitB->id,
        ]);

        // Chốt Lead A thành Tenant
        $tenantA = $this->leadService->convertToTenant($leadA, [
            'tax_code' => '0318889999',
            'company_name' => 'CÔNG TY CỔ PHẦN ALPHA',
            'representative_name' => 'Trần Văn Alpha',
            'login_email' => 'admin@alphacorp.vn',
            'contact_phone' => '0911223344',
        ]);

        $this->assertEquals(LeadStatus::WON, $leadA->fresh()->status);
        $this->assertEquals($tenantA->id, $leadA->fresh()->converted_tenant_id);
        $this->assertEquals(1, Tenant::count());

        // Chốt Lead B với CÙNG Mã số thuế 0318889999
        $tenantB = $this->leadService->convertToTenant($leadB, [
            'tax_code' => '0318889999',
            'company_name' => 'CÔNG TY CỔ PHẦN ALPHA',
            'representative_name' => 'Trần Văn Alpha',
            'login_email' => 'admin@alphacorp.vn', // Trùng email nhưng vì cùng MST nên không bị lỗi
            'contact_phone' => '0911223344',
        ]);

        // Assert: Không tạo thêm Tenant mới, tái sử dụng Tenant A
        $this->assertEquals($tenantA->id, $tenantB->id);
        $this->assertEquals(1, Tenant::count());

        // Assert: Lead B được chuyển sang WON và liên kết đúng tenantA
        $this->assertEquals(LeadStatus::WON, $leadB->fresh()->status);
        $this->assertEquals($tenantA->id, $leadB->fresh()->converted_tenant_id);
        $this->assertNotNull($leadB->fresh()->converted_at);

        // Assert: Activity ghi nhận mở rộng
        $this->assertDatabaseHas('lead_activities', [
            'lead_id' => $leadB->id,
            'title' => 'Chốt hợp đồng - Khách thuê mở rộng',
        ]);
    }

    /**
     * 6. Test nhập MST mới nhưng trùng email của Tenant khác -> ném BusinessException đúng thông báo.
     */
    public function test_new_tax_code_with_existing_email_throws_short_error(): void
    {
        // Tạo sẵn Tenant 1 với email 'used@domain.vn'
        Tenant::create([
            'tenant_code' => 'TN-OLD-01',
            'company_name' => 'CÔNG TY CŨ',
            'tax_code' => '0311111111',
            'representative_name' => 'Nguyễn Văn Cũ',
            'representative_position' => 'Giám đốc',
            'headquarter_address' => 'Quận 1, TP.HCM',
            'business_license_private_path' => 'licenses/old.pdf',
            'login_email' => 'used@domain.vn',
            'billing_email' => 'used@domain.vn',
            'contact_phone' => '0900000001',
            'password' => Hash::make('123456Aa@'),
            'status' => 'ACTIVE',
        ]);

        $leadNew = $this->leadService->storePortalLead([
            'contact_full_name' => 'Công ty Mới Khác',
            'phone' => '0900000002',
            'email' => 'other@domain.vn',
            'building_id' => $this->buildingA->id,
        ]);

        $this->expectException(BusinessException::class);
        $this->expectExceptionMessage('Email đã được sử dụng, vui lòng dùng email khác.');

        // Cố tình chuyển đổi với MST mới nhưng email trùng 'used@domain.vn'
        $this->leadService->convertToTenant($leadNew, [
            'tax_code' => '0322222222', // MST mới khác hoàn toàn
            'company_name' => 'CÔNG TY MỚI',
            'login_email' => 'used@domain.vn', // Trùng email đã có
            'contact_phone' => '0900000002',
        ]);
    }
}
