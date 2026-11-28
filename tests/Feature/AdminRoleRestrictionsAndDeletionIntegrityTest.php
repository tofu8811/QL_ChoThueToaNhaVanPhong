<?php

namespace Tests\Feature;

use App\Enums\ContractStatus;
use App\Enums\LeadStatus;
use App\Enums\UnitStatus;
use App\Models\Admin;
use App\Models\Building;
use App\Models\Contract;
use App\Models\Lead;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRoleRestrictionsAndDeletionIntegrityTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $regularAdmin;
    protected string $adminToken;

    protected Sale $sale1;
    protected Sale $sale2;
    protected string $saleToken;

    protected Building $building;
    protected Unit $unit;
    protected Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Quản trị viên thường (Regular Admin: is_super_admin = false)
        $this->regularAdmin = Admin::create([
            'employee_code'  => 'ADM-001',
            'full_name'      => 'Quản Trị Viên Vận Hành',
            'email'          => 'admin.ops@nexus.vn',
            'phone'          => '0901000001',
            'password'       => bcrypt('Password123!'),
            'is_super_admin' => false,
            'status'         => 'ACTIVE',
        ]);
        $this->adminToken = $this->regularAdmin->createToken('admin_token', ['admin'])->plainTextToken;

        // 2. Chuyên viên Sales
        $this->sale1 = Sale::create([
            'employee_code' => 'NV-SALE-001',
            'full_name'     => 'Nguyễn Văn Sales 1',
            'email'         => 'sales1@nexus.vn',
            'phone'         => '0902000001',
            'password'      => bcrypt('Password123!'),
            'status'        => 'ACTIVE',
        ]);
        $this->saleToken = $this->sale1->createToken('sale1_token', ['sales'])->plainTextToken;

        $this->sale2 = Sale::create([
            'employee_code' => 'NV-SALE-002',
            'full_name'     => 'Trần Thị Sales 2',
            'email'         => 'sales2@nexus.vn',
            'phone'         => '0902000002',
            'password'      => bcrypt('Password123!'),
            'status'        => 'ACTIVE',
        ]);

        // 3. Tòa nhà & Mặt bằng
        $this->building = Building::create([
            'building_code'           => 'BLD-TEST-01',
            'name'                    => 'Nexus Tower Test',
            'slug'                    => 'nexus-tower-test',
            'total_floors'            => 10,
            'total_leasable_area_sqm' => 5000,
            'address'                 => '123 Phố Tài Chính',
            'district'                => 'Quận 1',
            'ward'                    => 'Bến Nghé',
            'province'                => 'Hồ Chí Minh',
            'grade'                   => 'A',
            'is_published'            => true,
        ]);

        $this->unit = Unit::create([
            'building_id'        => $this->building->id,
            'unit_code'          => 'P.501',
            'name'               => 'Văn phòng 501',
            'floor_number'       => 5,
            'area_sqm'           => 120.0,
            'base_rental_price'  => 500000,
            'handover_condition' => 'BASIC',
            'status'             => UnitStatus::AVAILABLE,
        ]);

        // 4. Khách thuê mẫu
        $this->tenant = Tenant::create([
            'tenant_code'                   => 'TNT-2026-9001',
            'company_name'                  => 'Công ty Cổ phần Alpha Global',
            'tax_code'                      => '0319998881',
            'business_license_private_path' => 'licenses/alpha.pdf',
            'representative_name'           => 'Lê Văn Alpha',
            'representative_position'       => 'Giám Đốc Điều Hành',
            'headquarter_address'           => '123 Phố Tài Chính, Q1',
            'login_email'                   => 'contact@alphaglobal.vn',
            'billing_email'                 => 'billing@alphaglobal.vn',
            'contact_phone'                 => '0903000001',
            'password'                      => bcrypt('Password123!'),
            'status'                        => 'ACTIVE',
        ]);
    }

    /**
     * 1. Test Admin không được trực tiếp tạo Lead CRM -> 403 Forbidden.
     */
    public function test_admin_cannot_create_lead_returns_403(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->postJson('/api/v1/crm/leads', [
                'contact_name'    => 'Khách Thử Nghiệm',
                'contact_phone'   => '0904123456',
                'contact_email'   => 'lead.test@gmail.com',
                'building_id'     => $this->building->id,
                'expected_area'   => 100,
            ]);

        $response->assertStatus(403)
            ->assertJsonPath('status', 'error');
    }

    /**
     * 2. Test Admin không được trực tiếp chuyển đổi Lead sang Khách thuê -> 403 Forbidden.
     */
    public function test_admin_cannot_convert_lead_to_tenant_returns_403(): void
    {
        $lead = Lead::create([
            'contact_full_name' => 'Trần Văn Lead',
            'phone'             => '0905555555',
            'email'             => 'lead55@gmail.com',
            'building_id'       => $this->building->id,
            'assigned_sales_id' => $this->sale1->id,
            'status'            => LeadStatus::NEGOTIATING,
            'lead_source'       => 'WEBSITE',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->postJson("/api/v1/crm/leads/{$lead->id}/convert-to-tenant", [
                'tax_code'     => '0315555555',
                'company_name' => 'Doanh Nghiệp Lead 55',
            ]);

        $response->assertStatus(403)
            ->assertJsonPath('status', 'error');
    }

    /**
     * 3. Test Admin không được tạo hoặc sửa trực tiếp thông tin Khách thuê -> 403 Forbidden.
     */
    public function test_admin_cannot_create_or_update_tenant_returns_403(): void
    {
        // 3a. Thử tạo mới
        $createRes = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->postJson('/api/v1/admin/tenants', [
                'company_name'        => 'Doanh Nghiệp Mới',
                'tax_code'            => '0318889999',
                'representative_name' => 'Phạm Văn Mới',
                'headquarter_address' => '456 Lê Lợi, Q1',
                'login_email'         => 'admin_create@test.vn',
                'contact_phone'       => '0906666666',
            ]);

        $createRes->assertStatus(403)
            ->assertJsonPath('status', 'error');

        // 3b. Thử cập nhật
        $updateRes = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->putJson("/api/v1/admin/tenants/{$this->tenant->id}", [
                'company_name' => 'Tên Mới Sau Cập Nhật',
            ]);

        $updateRes->assertStatus(403)
            ->assertJsonPath('status', 'error');
    }

    /**
     * 4. Test Ràng buộc Khách thuê: Không được xóa khách thuê đang có hợp đồng DRAFT, RESERVED, ACTIVE.
     */
    public function test_cannot_deactivate_tenant_with_unexpired_or_draft_contracts(): void
    {
        // 4a. Khách thuê có hợp đồng DRAFT (Nháp) -> Chặn xóa 422
        $draftContract = Contract::create([
            'contract_number'       => 'HD-2026/01-DRAFT',
            'tenant_id'             => $this->tenant->id,
            'building_id'           => $this->building->id,
            'start_date'            => now()->toDateString(),
            'end_date'              => now()->addYear()->toDateString(),
            'total_leased_area_sqm' => 120.0,
            'deposit_amount'        => 150000000,
            'status'                => ContractStatus::DRAFT,
            'payment_cycle_months'  => 3,
        ]);

        $resDraft = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->deleteJson("/api/v1/admin/tenants/{$this->tenant->id}");

        $resDraft->assertStatus(422)
            ->assertJsonPath('status', 'error');

        // 4b. Khách thuê có hợp đồng RESERVED (Booking) -> Chặn xóa 422
        $draftContract->update(['status' => ContractStatus::RESERVED]);

        $resReserved = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->deleteJson("/api/v1/admin/tenants/{$this->tenant->id}");

        $resReserved->assertStatus(422);

        // 4c. Khách thuê có hợp đồng ACTIVE (Đang hiệu lực) -> Chặn xóa 422
        $draftContract->update(['status' => ContractStatus::ACTIVE]);

        $resActive = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->deleteJson("/api/v1/admin/tenants/{$this->tenant->id}");

        $resActive->assertStatus(422);

        // 4d. Khi hợp đồng đã TERMINATED (Đã thanh lý) -> Cho phép vô hiệu hóa thành công
        $draftContract->update(['status' => ContractStatus::TERMINATED]);

        $resTerminated = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->deleteJson("/api/v1/admin/tenants/{$this->tenant->id}");

        $resTerminated->assertStatus(200)
            ->assertJsonPath('status', 'success');
        $this->assertDatabaseHas('tenants', ['id' => $this->tenant->id, 'status' => 'LOCKED']);
    }

    /**
     * 5. Test Ràng buộc Sales: Không được xóa tài khoản Sales có Lead trạng thái khác WON và khác LOST.
     * Trạng thái LOST và WON đều cho phép xóa.
     */
    public function test_cannot_delete_sale_with_unresolved_leads_but_allows_won_or_lost(): void
    {
        // 5a. Gán 1 Lead đang xử lý (NEW) -> Chặn xóa nếu không re-assign
        $lead = Lead::create([
            'contact_full_name' => 'Khách Hàng Chưa Chốt',
            'phone'             => '0907777777',
            'email'             => 'lead.unresolved@test.vn',
            'building_id'       => $this->building->id,
            'assigned_sales_id' => $this->sale1->id,
            'status'            => LeadStatus::NEW,
            'lead_source'       => 'WEBSITE',
        ]);

        $resFail = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->deleteJson("/api/v1/admin/users/sales/{$this->sale1->id}");

        $resFail->assertStatus(422)
            ->assertJsonPath('status', 'error');
        $this->assertNotSoftDeleted('sales', ['id' => $this->sale1->id]);

        // 5b. Nếu chuyển Lead sang LOST (Thất bại) -> Cho phép xóa thành công!
        $lead->update(['status' => LeadStatus::LOST]);

        $resLost = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->deleteJson("/api/v1/admin/users/sales/{$this->sale1->id}");

        $resLost->assertStatus(200)
            ->assertJsonPath('status', 'success');
        $this->assertSoftDeleted('sales', ['id' => $this->sale1->id]);

        // 5c. Test với Sale 2 có Lead WON (Chốt thành công) -> Cho phép xóa thành công!
        Lead::create([
            'contact_full_name' => 'Khách Hàng Đã Chốt',
            'phone'             => '0908888888',
            'email'             => 'lead.won@test.vn',
            'building_id'       => $this->building->id,
            'assigned_sales_id' => $this->sale2->id,
            'status'            => LeadStatus::WON,
            'lead_source'       => 'WEBSITE',
        ]);

        $resWon = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->deleteJson("/api/v1/admin/users/sales/{$this->sale2->id}");

        $resWon->assertStatus(200)
            ->assertJsonPath('status', 'success');
        $this->assertSoftDeleted('sales', ['id' => $this->sale2->id]);
    }

    /**
     * 6. Test Giao diện Web Admin: Xác minh các nút đã bị ẩn hoàn toàn khỏi HTML.
     */
    public function test_admin_web_views_do_not_contain_restricted_buttons(): void
    {
        // 6a. Trang Admin Leads (/admin/leads) không có nút "Tạo Lead mới"
        $leadPage = $this->actingAs($this->regularAdmin, 'web')->get(route('admin.leads'));
        $leadPage->assertStatus(200);
        $leadPage->assertDontSee('Tạo Lead mới');

        // 6b. Trang Admin Khách thuê (/admin/tenants) không có nút "Thêm khách thuê mới"
        $tenantPage = $this->actingAs($this->regularAdmin, 'web')->get(route('admin.tenants'));
        $tenantPage->assertStatus(200);
        $tenantPage->assertDontSee('Thêm khách thuê mới');
    }
}
