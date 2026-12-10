<?php

namespace Tests\Feature;

use App\Enums\ContractStatus;
use App\Enums\UnitStatus;
use App\Models\Admin;
use App\Models\Building;
use App\Models\Contract;
use App\Models\PropertyManager;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContractLifecycleCronAndHandoverTest extends TestCase
{
    use RefreshDatabase;

    private Building $building;
    private Unit $unitExpiring;
    private Unit $unitExpired;
    private Tenant $tenant;
    private Admin $admin;
    private PropertyManager $pm;
    private PropertyManager $otherPm;
    private Sale $sale;

    private string $adminToken;
    private string $pmToken;
    private string $otherPmToken;
    private string $saleToken;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

        $this->building = Building::create([
            'building_code' => 'BLD-CRON-01',
            'name' => 'Tòa nhà Cron Test',
            'slug' => 'toa-nha-cron-test',
            'total_floors' => 10,
            'total_leasable_area_sqm' => 3000.00,
            'address' => '123 Lê Lợi',
            'district' => 'Quận 1',
            'ward' => 'Bến Thành',
            'province' => 'Hồ Chí Minh',
            'grade' => 'A',
            'is_published' => true,
        ]);

        $this->unitExpiring = Unit::create([
            'building_id' => $this->building->id,
            'unit_code' => 'CRON-101',
            'name' => 'Phòng 101',
            'floor_number' => 1,
            'area_sqm' => 120.00,
            'base_rental_price' => 500000,
            'handover_condition' => 'BASIC',
            'status' => UnitStatus::LEASED,
        ]);

        $this->unitExpired = Unit::create([
            'building_id' => $this->building->id,
            'unit_code' => 'CRON-102',
            'name' => 'Phòng 102',
            'floor_number' => 1,
            'area_sqm' => 150.00,
            'base_rental_price' => 500000,
            'handover_condition' => 'BASIC',
            'status' => UnitStatus::LEASED,
        ]);

        $this->tenant = Tenant::create([
            'tenant_code' => 'TNT-CRON-01',
            'company_name' => 'Công ty TNHH Cron Test',
            'tax_code' => '0319998887',
            'business_license_private_path' => 'licenses/cron-test-license.pdf',
            'representative_name' => 'Nguyễn Văn A',
            'representative_position' => 'Giám đốc',
            'headquarter_address' => '123 Lê Lợi, Quận 1',
            'login_email' => 'tenant.cron@test.vn',
            'billing_email' => 'billing.cron@test.vn',
            'contact_phone' => '0909111222',
            'password' => bcrypt('Secret123!'),
            'status' => 'ACTIVE',
        ]);

        $this->admin = Admin::create([
            'full_name' => 'Admin Cron',
            'email' => 'admin.cron@test.vn',
            'password' => bcrypt('Secret123!'),
            'is_super_admin' => true,
            'status' => 'ACTIVE',
        ]);

        $this->pm = PropertyManager::create([
            'employee_code' => 'PM-CRON-01',
            'full_name' => 'PM Phụ Trách',
            'email' => 'pm.cron@test.vn',
            'phone' => '0909222333',
            'password' => bcrypt('Secret123!'),
            'status' => 'ACTIVE',
        ]);

        $this->otherPm = PropertyManager::create([
            'employee_code' => 'PM-CRON-02',
            'full_name' => 'PM Tòa Khác',
            'email' => 'otherpm.cron@test.vn',
            'phone' => '0909333444',
            'password' => bcrypt('Secret123!'),
            'status' => 'ACTIVE',
        ]);

        $this->sale = Sale::create([
            'employee_code' => 'SL-CRON-01',
            'full_name' => 'Sales Phụ Trách',
            'email' => 'sales.cron@test.vn',
            'phone' => '0909444555',
            'password' => bcrypt('Secret123!'),
            'status' => 'ACTIVE',
        ]);

        DB::table('manager_buildings')->insert([
            'pm_id' => $this->pm->id,
            'building_id' => $this->building->id,
            'assigned_at' => now(),
        ]);

        DB::table('sale_buildings')->insert([
            'sales_id' => $this->sale->id,
            'building_id' => $this->building->id,
            'is_active' => true,
            'assigned_at' => now(),
        ]);

        $this->adminToken = $this->admin->createToken('admin-tkt', ['admin'])->plainTextToken;
        $this->pmToken = $this->pm->createToken('pm-tkt', ['pm'])->plainTextToken;
        $this->otherPmToken = $this->otherPm->createToken('other-pm-tkt', ['pm'])->plainTextToken;
        $this->saleToken = $this->sale->createToken('sale-tkt', ['sales'])->plainTextToken;
    }

    public function test_cron_mark_expiring_transitions_contract_and_units_without_duplicate(): void
    {
        $contract = Contract::create([
            'contract_number' => 'HD-EXPIRING-01',
            'building_id' => $this->building->id,
            'tenant_id' => $this->tenant->id,
            'start_date' => Carbon::today()->subMonths(11)->toDateString(),
            'end_date' => Carbon::today()->addDays(15)->toDateString(),
            'total_leased_area_sqm' => 120.00,
            'deposit_amount' => 50000000,
            'status' => ContractStatus::ACTIVE,
        ]);

        $contract->contractUnits()->create([
            'building_id' => $this->building->id,
            'unit_id' => $this->unitExpiring->id,
            'leased_area_sqm' => 120.00,
            'agreed_rental_price_per_sqm' => 500000,
            'agreed_service_fee_per_sqm' => 50000,
        ]);

        Artisan::call('contracts:mark-expiring');

        $contract->refresh();
        $this->assertEquals(ContractStatus::EXPIRING_SOON, $contract->status);
        $this->assertNotNull($contract->expiring_notified_at);
        $this->assertEquals(UnitStatus::EXPIRING_SOON, $this->unitExpiring->fresh()->status);

        // Chạy lần 2 không xử lý lại (idempotent)
        $firstNotifiedAt = $contract->expiring_notified_at->toDateTimeString();
        Artisan::call('contracts:mark-expiring');
        $this->assertEquals($firstNotifiedAt, $contract->fresh()->expiring_notified_at->toDateTimeString());
    }

    public function test_cron_mark_expired_sets_expired_and_keeps_unit_leased_until_pm_terminates(): void
    {
        $expiredContract = Contract::create([
            'contract_number' => 'HD-EXPIRED-01',
            'building_id' => $this->building->id,
            'tenant_id' => $this->tenant->id,
            'start_date' => Carbon::today()->subYear()->toDateString(),
            'end_date' => Carbon::today()->subDay()->toDateString(),
            'total_leased_area_sqm' => 150.00,
            'deposit_amount' => 60000000,
            'status' => ContractStatus::EXPIRING_SOON,
        ]);

        $expiredContract->contractUnits()->create([
            'building_id' => $this->building->id,
            'unit_id' => $this->unitExpired->id,
            'leased_area_sqm' => 150.00,
            'agreed_rental_price_per_sqm' => 500000,
            'agreed_service_fee_per_sqm' => 50000,
        ]);

        // Cron 2 chuyển sang EXPIRED nhưng giữ Unit LEASED chờ PM nghiệm thu thanh lý
        Artisan::call('contracts:mark-expired');

        $this->assertEquals(ContractStatus::EXPIRED, $expiredContract->fresh()->status);
        $this->assertEquals(UnitStatus::LEASED, $this->unitExpired->fresh()->status);

        // Admin, Sales, PM tòa khác không được thanh lý (403)
        Auth::forgetGuards();
        $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->postJson("/api/v1/admin/contracts/{$expiredContract->id}/terminate", [
                'refund_deposit_amount' => 60000000,
                'penalty_deposit_amount' => 0,
                'termination_note' => 'Admin thử thanh lý',
            ])->assertStatus(403);

        Auth::forgetGuards();
        $this->withHeader('Authorization', "Bearer {$this->saleToken}")
            ->postJson("/api/v1/admin/contracts/{$expiredContract->id}/terminate", [
                'refund_deposit_amount' => 60000000,
                'penalty_deposit_amount' => 0,
                'termination_note' => 'Sales thử thanh lý',
            ])->assertStatus(403);

        Auth::forgetGuards();
        $this->withHeader('Authorization', "Bearer {$this->otherPmToken}")
            ->postJson("/api/v1/admin/contracts/{$expiredContract->id}/terminate", [
                'refund_deposit_amount' => 60000000,
                'penalty_deposit_amount' => 0,
                'termination_note' => 'PM tòa khác thử thanh lý',
            ])->assertStatus(403);

        // PM phụ trách tòa nhà thanh lý hợp đồng EXPIRED -> chuyển TERMINATED và giải phóng phòng về AVAILABLE
        Auth::forgetGuards();
        $resp = $this->withHeader('Authorization', "Bearer {$this->pmToken}")
            ->postJson("/api/v1/admin/contracts/{$expiredContract->id}/terminate", [
                'terminated_at' => Carbon::today()->toDateString(),
                'refund_deposit_amount' => 60000000,
                'penalty_deposit_amount' => 0,
                'termination_note' => 'Thanh lý đúng hạn, hoàn trả 100% tiền cọc.',
                'release_unit_status' => 'AVAILABLE',
            ]);

        $resp->assertStatus(200)
            ->assertJsonPath('data.status', 'TERMINATED');

        $this->assertEquals(UnitStatus::AVAILABLE, $this->unitExpired->fresh()->status);
    }

    public function test_pm_can_record_handover_and_upload_handover_minutes(): void
    {
        $contract = Contract::create([
            'contract_number' => 'HD-HANDOVER-01',
            'building_id' => $this->building->id,
            'tenant_id' => $this->tenant->id,
            'start_date' => Carbon::today()->subDays(5)->toDateString(),
            'end_date' => Carbon::today()->addYear()->toDateString(),
            'total_leased_area_sqm' => 120.00,
            'deposit_amount' => 50000000,
            'status' => ContractStatus::ACTIVE,
        ]);

        $file = UploadedFile::fake()->create('bien-ban-ban-giao.pdf', 150, 'application/pdf');

        $resp = $this->withHeader('Authorization', "Bearer {$this->pmToken}")
            ->post("/api/v1/admin/contracts/{$contract->id}/handover", [
                'handover_date' => Carbon::today()->toDateString(),
                'handover_condition' => 'BASIC',
                'handover_notes' => 'Bàn giao mặt bằng sạch sẽ, điều hòa hoạt động tốt.',
                'file' => $file,
            ], ['Accept' => 'application/json']);

        $resp->assertStatus(200);

        $fresh = $contract->fresh();
        $this->assertNotEmpty($fresh->handover_minutes_private_path);
        $this->assertStringContainsString('[BÀN GIAO', (string) $fresh->termination_note);
    }
}
