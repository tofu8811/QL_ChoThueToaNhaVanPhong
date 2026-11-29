<?php

namespace Tests\Feature;

use App\Enums\ContractStatus;
use App\Enums\UnitStatus;
use App\Livewire\TenantPortalWorkspace;
use App\Models\Building;
use App\Models\Contract;
use App\Models\ContractUnit;
use App\Models\Tenant;
use App\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TenantPortalMultiContractTest extends TestCase
{
    use RefreshDatabase;

    private function createBuildingWithUnit(string $bCode, string $bName, string $uCode, float $area, float $price): array
    {
        $building = Building::create([
            'building_code' => $bCode,
            'name' => $bName,
            'slug' => strtolower($bCode),
            'total_floors' => 15,
            'total_leasable_area_sqm' => 10000,
            'address' => '123 Lê Lợi',
            'district' => 'Quận 1',
            'ward' => 'Bến Nghé',
            'province' => 'Hồ Chí Minh',
            'grade' => 'A',
            'is_published' => true,
        ]);

        $unit = Unit::create([
            'building_id' => $building->id,
            'unit_code' => $uCode,
            'name' => "Phòng {$uCode}",
            'floor_number' => 5,
            'area_sqm' => $area,
            'base_rental_price' => $price,
            'handover_condition' => 'BASIC',
            'status' => UnitStatus::LEASED,
        ]);

        return [$building, $unit];
    }

    private function createActiveContract(Tenant $tenant, Building $building, Unit $unit, string $contractNumber, float $area, float $rent, float $deposit): Contract
    {
        $contract = Contract::create([
            'contract_number' => $contractNumber,
            'building_id' => $building->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-12-01',
            'end_date' => '2027-11-30',
            'total_leased_area_sqm' => $area,
            'deposit_amount' => $deposit,
            'payment_cycle_months' => 1,
            'payment_due_day' => 5,
            'status' => ContractStatus::ACTIVE,
        ]);

        ContractUnit::create([
            'contract_id' => $contract->id,
            'unit_id' => $unit->id,
            'building_id' => $building->id,
            'leased_area_sqm' => $area,
            'agreed_rental_price_per_sqm' => $rent / $area,
            'agreed_service_fee_per_sqm' => 100000,
            'monthly_base_rent' => $rent,
            'monthly_service_fee' => $area * 100000,
        ]);

        return $contract;
    }

    private function createTenant(string $code, string $name, string $tax, string $email, string $phone): Tenant
    {
        return Tenant::create([
            'tenant_code' => $code,
            'company_name' => $name,
            'tax_code' => $tax,
            'business_license_private_path' => 'licenses/default.pdf',
            'representative_name' => 'Nguyễn Văn A',
            'representative_position' => 'Giám đốc',
            'headquarter_address' => 'Quận 1, TP.HCM',
            'login_email' => $email,
            'billing_email' => $email,
            'contact_phone' => $phone,
            'password' => '123456Aa@',
            'must_change_password' => false,
            'status' => 'ACTIVE',
        ]);
    }

    public function test_tenant_portal_displays_aggregated_stats_and_switches_between_multiple_contracts(): void
    {
        $tenant = $this->createTenant('TNT-MULTI-01', 'Công ty Đa Hợp Đồng', '0319000111', 'multi@example.com', '0909111222');

        [$b1, $u1] = $this->createBuildingWithUnit('BLD-MULTI-1', 'Tòa Nhà Alpha', 'AL-0501', 500, 500000000);
        [$b2, $u2] = $this->createBuildingWithUnit('BLD-MULTI-2', 'Tòa Nhà Beta', 'BT-1101', 400, 392000000);

        $c1 = $this->createActiveContract($tenant, $b1, $u1, 'HD-MULTI-0001', 500, 500000000, 1500000000);
        $this->travel(1)->seconds();
        $c2 = $this->createActiveContract($tenant, $b2, $u2, 'HD-MULTI-0002', 400, 392000000, 1356000000);

        Livewire::test(TenantPortalWorkspace::class, ['tenantId' => $tenant->id])
            ->assertStatus(200)
            ->assertSee('Đang có 2 Hợp Đồng Hiệu Lực')
            ->assertSee('900')
            ->assertSee('Trên 2 hợp đồng hiệu lực')
            ->assertSee('Danh Sách Hợp Đồng Thuê Của Doanh Nghiệp (2)')
            ->assertSee('HD-MULTI-0001')
            ->assertSee('HD-MULTI-0002')
            ->assertSee('Tòa Nhà Alpha')
            ->assertSee('Tòa Nhà Beta')
            ->assertSee('Chi Tiết Hợp Đồng: HD-MULTI-0002')
            ->call('selectContract', $c1->id)
            ->assertSet('selectedContractId', $c1->id)
            ->assertSee('Chi Tiết Hợp Đồng: HD-MULTI-0001')
            ->assertSee('500.000.000 đ/tháng');
    }

    public function test_tenant_can_print_own_contract_and_is_blocked_from_printing_other_tenant_contract(): void
    {
        $tenantA = $this->createTenant('TNT-PRINT-A', 'Công ty In HĐ A', '0319000222', 'printa@example.com', '0909333444');
        $tenantB = $this->createTenant('TNT-PRINT-B', 'Công ty In HĐ B', '0319000333', 'printb@example.com', '0909555666');

        [$b1, $u1] = $this->createBuildingWithUnit('BLD-PRN-1', 'Tòa Nhà Print A', 'PR-0101', 200, 200000000);
        [$b2, $u2] = $this->createBuildingWithUnit('BLD-PRN-2', 'Tòa Nhà Print B', 'PR-0201', 300, 300000000);

        $contractA = $this->createActiveContract($tenantA, $b1, $u1, 'HD-PRINT-A', 200, 200000000, 600000000);
        $contractB = $this->createActiveContract($tenantB, $b2, $u2, 'HD-PRINT-B', 300, 300000000, 900000000);

        $tokenA = $tenantA->createToken('test-tenant-a')->plainTextToken;

        $this->withCookie('auth_token', $tokenA)
            ->get("/tenant/contracts/{$contractA->id}/print")
            ->assertStatus(200)
            ->assertSee('HD-PRINT-A')
            ->assertSee('CÔNG TY IN HĐ A');

        $this->withCookie('auth_token', $tokenA)
            ->get("/tenant/contracts/{$contractB->id}/print")
            ->assertStatus(403);
    }
}
