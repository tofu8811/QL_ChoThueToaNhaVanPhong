<?php

namespace Tests\Feature;

use App\Enums\ContractStatus;
use App\Enums\LeadStatus;
use App\Enums\UnitStatus;
use App\Models\Building;
use App\Models\Contract;
use App\Models\Lead;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\Unit;
use App\Services\ContractService;
use App\Services\LeadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ExistingTenantLeadAndContractTest extends TestCase
{
    use RefreshDatabase;

    private Building $building;
    private Unit $unit;
    private Sale $sales;
    private Tenant $existingTenant;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        if (config('filesystems.disks.supabase_private.key')) {
            Storage::fake('supabase_private');
        }

        $this->building = Building::create([
            'building_code' => 'BLD-EXIST-TEST',
            'name' => 'Existing Test Tower',
            'slug' => 'existing-test-tower',
            'total_floors' => 10,
            'total_leasable_area_sqm' => 5000.00,
            'address' => '100 Nguyễn Thị Minh Khai',
            'province' => 'Hồ Chí Minh',
            'district' => 'Quận 3',
            'ward' => 'Phường 6',
            'status' => 'ACTIVE',
            'is_published' => true,
        ]);

        $this->unit = Unit::create([
            'building_id' => $this->building->id,
            'unit_code' => 'ET-0501',
            'name' => 'Phòng 501',
            'floor_number' => 5,
            'area_sqm' => 150.00,
            'base_rental_price' => 300000.00,
            'service_fee_per_sqm' => 50000.00,
            'status' => UnitStatus::AVAILABLE->value,
            'is_active' => true,
        ]);

        $this->sales = Sale::create([
            'employee_code' => 'SALES-ET-01',
            'full_name' => 'Nguyễn Sales Test',
            'email' => 'sales.et@test.vn',
            'phone' => '0911223344',
            'password' => bcrypt('Password123@'),
            'status' => 'ACTIVE',
            'max_concurrent_leads' => 10,
        ]);

        $this->building->sales()->attach($this->sales->id, [
            'is_active' => true,
            'assigned_at' => now(),
        ]);

        $this->existingTenant = Tenant::create([
            'tenant_code' => 'TN-2026-999',
            'company_name' => 'Công Ty CP Công Nghệ Hiện Hữu',
            'tax_code' => '0312999888',
            'business_license_private_path' => 'licenses/test.pdf',
            'representative_name' => 'Trần Văn Hiện Hữu',
            'representative_position' => 'Giám đốc điều hành',
            'headquarter_address' => 'TP.HCM',
            'login_email' => 'existing.tenant@test.vn',
            'billing_email' => 'billing.existing@test.vn',
            'contact_phone' => '0988776655',
            'password' => bcrypt('Password123@'),
            'must_change_password' => false,
            'status' => 'ACTIVE',
            'created_by_sales_id' => $this->sales->id,
        ]);
    }

    /**
     * Test 1: Khách thuê đã đăng nhập gửi form báo giá -> converted_tenant_id được gán thẳng.
     */
    public function test_tenant_submitting_lead_with_tenant_id_links_converted_tenant_id(): void
    {
        $leadService = app(LeadService::class);

        $lead = $leadService->storePortalLead([
            'contact_full_name' => $this->existingTenant->representative_name,
            'company_name' => $this->existingTenant->company_name,
            'phone' => $this->existingTenant->contact_phone,
            'email' => $this->existingTenant->login_email,
            'building_id' => $this->building->id,
            'unit_id' => $this->unit->id,
            'desired_area_sqm' => 150.00,
            'customer_note' => 'Cần thuê thêm sàn tầng 5',
            'tenant_id' => $this->existingTenant->id,
        ]);

        $this->assertNotNull($lead->id);
        $this->assertEquals($this->existingTenant->id, $lead->converted_tenant_id);
        $this->assertEquals($this->sales->id, $lead->assigned_sales_id);

        // Kiểm tra Activity được ghi nhận tự động
        $this->assertDatabaseHas('lead_activities', [
            'lead_id' => $lead->id,
            'title' => 'Đối tác gửi yêu cầu thuê thêm',
        ]);
    }

    /**
     * Test 2: Khách vãng lai gửi email/phone trùng với Tenant hiện hữu -> tự động nhận diện và gán converted_tenant_id.
     */
    public function test_public_visitor_matching_existing_tenant_automatically_links_tenant_id(): void
    {
        $leadService = app(LeadService::class);

        $lead = $leadService->storePortalLead([
            'contact_full_name' => 'Người đại diện mới',
            'company_name' => 'Công Ty CP Công Nghệ Hiện Hữu',
            'phone' => '0988776655', // Khớp contact_phone của existingTenant
            'email' => 'existing.tenant@test.vn', // Khớp login_email
            'building_id' => $this->building->id,
            'desired_area_sqm' => 200.00,
            'customer_note' => 'Tôi muốn mở rộng diện tích văn phòng',
        ]);

        $this->assertNotNull($lead->id);
        $this->assertEquals($this->existingTenant->id, $lead->converted_tenant_id);
    }

    /**
     * Test 3: Lead đã có converted_tenant_id được phép chuyển sang WON mà không cần tạo Tenant mới.
     */
    public function test_existing_tenant_lead_can_transition_to_won_directly(): void
    {
        $leadService = app(LeadService::class);

        $lead = $leadService->storePortalLead([
            'contact_full_name' => $this->existingTenant->representative_name,
            'phone' => $this->existingTenant->contact_phone,
            'email' => $this->existingTenant->login_email,
            'building_id' => $this->building->id,
            'tenant_id' => $this->existingTenant->id,
        ]);

        $updatedLead = $leadService->updateLeadStatus($lead, LeadStatus::WON);

        $this->assertEquals(LeadStatus::WON, $updatedLead->status);
        $this->assertNotNull($updatedLead->converted_at);
        $this->assertEquals($this->existingTenant->id, $updatedLead->converted_tenant_id);
    }

    /**
     * Test 4: Khi tạo Hợp đồng kèm lead_id, Lead tự động chuyển sang trạng thái WON.
     */
    public function test_creating_draft_contract_with_lead_id_automatically_marks_lead_as_won(): void
    {
        $leadService = app(LeadService::class);

        $lead = $leadService->storePortalLead([
            'contact_full_name' => $this->existingTenant->representative_name,
            'phone' => $this->existingTenant->contact_phone,
            'email' => $this->existingTenant->login_email,
            'building_id' => $this->building->id,
            'unit_id' => $this->unit->id,
            'tenant_id' => $this->existingTenant->id,
        ]);

        $this->assertEquals(LeadStatus::NEW, $lead->status);

        // Giả lập gọi API ContractApiController::store với lead_id
        $contractPayload = [
            'lead_id' => $lead->id,
            'tenant_id' => $this->existingTenant->id,
            'building_id' => $this->building->id,
            'start_date' => now()->addDays(7)->toDateString(),
            'end_date' => now()->addDays(7)->addYears(2)->toDateString(),
            'deposit_amount' => 105000000.00,
            'payment_cycle_months' => 3,
            'payment_due_day' => 5,
            'units' => [
                [
                    'unit_id' => $this->unit->id,
                    'leased_area_sqm' => 150.00,
                    'agreed_rental_price_per_sqm' => 300000.00,
                    'agreed_service_fee_per_sqm' => 50000.00,
                ],
            ],
        ];

        Sanctum::actingAs($this->sales, ['*']);
        $response = $this->postJson('/api/v1/admin/contracts', $contractPayload);

        $response->assertStatus(201);

        // Kiểm tra Hợp đồng được tạo
        $this->assertDatabaseHas('contracts', [
            'tenant_id' => $this->existingTenant->id,
            'building_id' => $this->building->id,
            'status' => ContractStatus::DRAFT->value,
        ]);

        // Kiểm tra Lead tự động chuyển sang WON
        $lead->refresh();
        $this->assertEquals(LeadStatus::WON, $lead->status);
        $this->assertNotNull($lead->converted_at);
    }
}
