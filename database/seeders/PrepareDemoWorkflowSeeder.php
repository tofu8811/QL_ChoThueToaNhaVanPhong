<?php

namespace Database\Seeders;

use App\Enums\ContractStatus;
use App\Enums\LeadStatus;
use App\Enums\UnitStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PrepareDemoWorkflowSeeder extends Seeder
{
    /**
     * Chuẩn bị và làm sạch toàn bộ dữ liệu để phục vụ Demo luồng nghiệp vụ 11 bước trơn tru 100%.
     * Cấu hình TINH GỌN: MỖI BẢNG VAI TRÒ CHỈ CÓ ĐÚNG 1 TÀI KHOẢN DUY NHẤT.
     * Trực quan, dễ quan sát phân bổ Lead, không bị lẫn tài khoản rác khi mở danh sách.
     */
    public function run(): void
    {
        $this->command?->info('Bắt đầu tinh gọn dữ liệu: Mỗi vai trò đúng 1 tài khoản duy nhất...');

        $nexusBuildingId = '0192e220-0010-7000-8000-000000000001'; // The Nexus Tower

        $demoPassword = Hash::make('123456Aa@');

        // =========================================================================
        // 1. DUY NHẤT 1 QUẢN TRỊ VIÊN (Super Admin Demo)
        // =========================================================================
        $adminId = '0192e220-9999-7000-8000-000000000001';

        DB::table('admins')->updateOrInsert(
            ['id' => $adminId],
            [
                'full_name' => 'Trần Hoàng Quản Trị (Super Admin Demo)',
                'email' => 'admin.demo@officeleasing.vn',
                'phone' => '0909000001',
                'password' => $demoPassword,
                'is_super_admin' => true,
                'status' => 'ACTIVE',
                'updated_at' => now(),
            ]
        );

        DB::table('users')->updateOrInsert(
            ['email' => 'admin.demo@officeleasing.vn'],
            [
                'name' => 'Trần Hoàng Quản Trị (Super Admin Demo)',
                'email' => 'admin.demo@officeleasing.vn',
                'password' => $demoPassword,
                'email_verified_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Chuyển toàn bộ liên kết Admin về tài khoản duy nhất này và xóa các admin khác
        DB::table('buildings')->whereNotNull('created_by_admin_id')->update(['created_by_admin_id' => $adminId]);
        DB::table('property_managers')->update(['created_by_admin_id' => $adminId]);
        DB::table('sales')->update(['created_by_admin_id' => $adminId]);
        DB::table('accountants')->update(['created_by_admin_id' => $adminId]);
        DB::table('manager_buildings')->update(['assigned_by_admin_id' => $adminId]);
        DB::table('sale_buildings')->update(['assigned_by_admin_id' => $adminId]);
        DB::table('account_buildings')->update(['assigned_by_admin_id' => $adminId]);
        DB::table('contracts')->whereNotNull('approved_by_admin_id')->update(['approved_by_admin_id' => $adminId]);
        DB::table('contracts')->whereNotNull('terminated_by_admin_id')->update(['terminated_by_admin_id' => $adminId]);
        DB::table('tickets')->whereNotNull('creator_admin_id')->update(['creator_admin_id' => $adminId]);
        DB::table('ticket_history')->whereNotNull('admin_actor_id')->update(['admin_actor_id' => $adminId]);
        DB::table('admins')->where('id', '!=', $adminId)->delete();
        DB::table('users')->where('email', '!=', 'admin.demo@officeleasing.vn')->delete();

        // =========================================================================
        // 2. DUY NHẤT 1 BAN QUẢN LÝ (PM Demo)
        // =========================================================================
        $pmId = '0192e220-9999-7000-8000-000000000002';

        DB::table('property_managers')->updateOrInsert(
            ['id' => $pmId],
            [
                'full_name' => 'Nguyễn Vận Hành (PM Demo)',
                'email' => 'pm.demo@officeleasing.vn',
                'phone' => '0909000002',
                'password' => $demoPassword,
                'employee_code' => 'NV-BQL-DEMO',
                'department' => 'TECHNICAL',
                'status' => 'ACTIVE',
                'created_by_admin_id' => $adminId,
                'updated_at' => now(),
            ]
        );

        DB::table('contracts')->whereNotNull('approved_by_pm_id')->update(['approved_by_pm_id' => $pmId]);
        DB::table('contracts')->whereNotNull('terminated_by_pm_id')->update(['terminated_by_pm_id' => $pmId]);
        DB::table('tickets')->whereNotNull('assigned_pm_id')->update(['assigned_pm_id' => $pmId]);
        DB::table('tickets')->whereNotNull('creator_pm_id')->update(['creator_pm_id' => $pmId]);
        DB::table('ticket_history')->whereNotNull('pm_actor_id')->update(['pm_actor_id' => $pmId]);
        DB::table('units')->whereNotNull('updated_by_pm_id')->update(['updated_by_pm_id' => $pmId]);
        DB::table('utility_fee')->whereNotNull('recorded_by_pm_id')->update(['recorded_by_pm_id' => $pmId]);
        DB::table('manager_buildings')->where('pm_id', '!=', $pmId)->delete();
        DB::table('property_managers')->where('id', '!=', $pmId)->delete();

        // =========================================================================
        // 3. DUY NHẤT 1 CHUYÊN VIÊN SALES (Sales Demo)
        // =========================================================================
        $salesId = '0192e220-9999-7000-8000-000000000003';

        DB::table('sales')->updateOrInsert(
            ['id' => $salesId],
            [
                'full_name' => 'Phạm Kinh Doanh (Sales Demo)',
                'email' => 'sales.demo@officeleasing.vn',
                'phone' => '0909000003',
                'password' => $demoPassword,
                'employee_code' => 'NV-SALE-DEMO',
                'commission_rate' => 1.80,
                'max_concurrent_leads' => 25,
                'status' => 'ACTIVE',
                'created_by_admin_id' => $adminId,
                'updated_at' => now(),
            ]
        );

        DB::table('tenants')->whereNotNull('created_by_sales_id')->update(['created_by_sales_id' => $salesId]);
        DB::table('contracts')->whereNotNull('created_by_sales_id')->update(['created_by_sales_id' => $salesId]);
        DB::table('lead_activities')->whereNotNull('sales_id')->update(['sales_id' => $salesId]);
        DB::table('tickets')->whereNotNull('creator_sale_id')->update(['creator_sale_id' => $salesId]);
        DB::table('ticket_history')->whereNotNull('sales_actor_id')->update(['sales_actor_id' => $salesId]);

        // Bảo toàn bất biến: Lead PENDING_ASSIGN không được gán Sales và không có SLA
        DB::table('leads')
            ->where('status', LeadStatus::PENDING_ASSIGN->value)
            ->update([
                'assigned_sales_id' => null,
                'assigned_at' => null,
                'sla_deadline_at' => null,
                'updated_at' => now(),
            ]);

        // Các Lead đã phân công (khác PENDING_ASSIGN) chuyển về Sales duy nhất và đảm bảo có assigned_at / sla_deadline_at
        DB::table('leads')
            ->where('status', '!=', LeadStatus::PENDING_ASSIGN->value)
            ->update(['assigned_sales_id' => $salesId]);

        DB::table('leads')
            ->where('status', '!=', LeadStatus::PENDING_ASSIGN->value)
            ->whereNull('assigned_at')
            ->update(['assigned_at' => now()]);

        DB::table('leads')
            ->where('status', '!=', LeadStatus::PENDING_ASSIGN->value)
            ->whereNull('sla_deadline_at')
            ->update(['sla_deadline_at' => now()->addHours(24)]);

        DB::table('sale_buildings')->where('sales_id', '!=', $salesId)->delete();
        DB::table('sales')->where('id', '!=', $salesId)->delete();

        // =========================================================================
        // 4. DUY NHẤT 1 KẾ TOÁN TÒA NHÀ (Accountant Demo)
        // =========================================================================
        $accId = '0192e220-9999-7000-8000-000000000004';

        DB::table('accountants')->updateOrInsert(
            ['id' => $accId],
            [
                'full_name' => 'Lê Kế Toán (Accountant Demo)',
                'email' => 'acc.demo@officeleasing.vn',
                'phone' => '0909000004',
                'password' => $demoPassword,
                'employee_code' => 'NV-KT-DEMO',
                'status' => 'ACTIVE',
                'created_by_admin_id' => $adminId,
                'updated_at' => now(),
            ]
        );

        DB::table('debitnotes')->whereNotNull('created_by_accountant_id')->update(['created_by_accountant_id' => $accId]);
        DB::table('debitnotes')->whereNotNull('issued_by_accountant_id')->update(['issued_by_accountant_id' => $accId]);
        DB::table('payment_transactions')->whereNotNull('verified_by_accountant_id')->update(['verified_by_accountant_id' => $accId]);
        DB::table('account_buildings')->where('accountant_id', '!=', $accId)->delete();
        DB::table('accountants')->where('id', '!=', $accId)->delete();

        // =========================================================================
        // 5. DUY NHẤT 1 KHÁCH THUÊ CÓ SẴN (Tenant Demo: Demo Tech)
        // =========================================================================
        $demoTenantPassword = Hash::make('123456Aa@');
        $demoTenantId   = '0192e220-9999-7000-8000-000000000005';
        $demoContractId = '0192e220-9999-7000-8000-000000000006';
        $demoDebitNoteId = '0192e220-9999-7000-8000-000000000007';
        $demoTicketId   = '0192e220-9999-7000-8000-000000000008';

        DB::table('tenants')->updateOrInsert(
            ['id' => $demoTenantId],
            [
                'tenant_code' => 'TN-DEMO-2026',
                'company_name' => 'CÔNG TY CỔ PHẦN CÔNG NGHỆ DEMO TECH',
                'tax_code' => '0318889999',
                'representative_name' => 'Trần Công Nghệ',
                'representative_position' => 'Tổng Giám đốc',
                'headquarter_address' => 'Tầng 10 The Nexus Tower, Quận 1, TP.HCM',
                'login_email' => 'tenant.demo@officeleasing.vn',
                'billing_email' => 'accounting@demotech.vn',
                'contact_phone' => '02899998888',
                'password' => $demoTenantPassword,
                'must_change_password' => false,
                'status' => 'ACTIVE',
                'created_by_sales_id' => $salesId,
                'updated_at' => now(),
            ]
        );

        // Dọn sạch các hợp đồng / hóa đơn / ticket rác của các tenant khác để chỉ còn 1 tenant duy nhất
        DB::table('payment_transactions')->where('debit_note_id', '!=', $demoDebitNoteId)->delete();
        DB::table('debitnote_detail')->where('debit_note_id', '!=', $demoDebitNoteId)->delete();
        DB::table('debitnotes')->where('id', '!=', $demoDebitNoteId)->delete();
        DB::table('ticket_history')->where('ticket_id', '!=', $demoTicketId)->delete();
        DB::table('ticket_proof_images')->where('ticket_id', '!=', $demoTicketId)->delete();
        DB::table('tickets')->where('id', '!=', $demoTicketId)->delete();
        DB::table('contract_units')->where('contract_id', '!=', $demoContractId)->delete();
        DB::table('contracts')->where('id', '!=', $demoContractId)->delete();

        // Chuyển toàn bộ Lead NEW/NEGOTIATING sang WON (Active Leads = 0) và gắn về Tenant Demo hợp lệ
        DB::table('leads')
            ->where('assigned_sales_id', $salesId)
            ->whereIn('status', [LeadStatus::NEW->value, LeadStatus::NEGOTIATING->value, LeadStatus::WON->value])
            ->update([
                'status' => LeadStatus::WON->value,
                'converted_tenant_id' => $demoTenantId,
                'converted_at' => now(),
                'updated_at' => now(),
            ]);

        DB::table('leads')
            ->whereNotIn('status', [LeadStatus::WON->value])
            ->update(['converted_tenant_id' => null]);

        DB::table('tenants')->where('id', '!=', $demoTenantId)->delete();

        // Đồng bộ trạng thái Unit khớp với hợp đồng duy nhất còn lại ($demoContractId)
        $demoContractUnitIds = DB::table('contract_units')
            ->where('contract_id', $demoContractId)
            ->pluck('unit_id')
            ->all();

        if (!empty($demoContractUnitIds)) {
            DB::table('units')->whereIn('id', $demoContractUnitIds)->update([
                'status' => UnitStatus::LEASED->value,
                'updated_at' => now(),
            ]);
            DB::table('units')->whereNotIn('id', $demoContractUnitIds)->update([
                'status' => UnitStatus::AVAILABLE->value,
                'updated_at' => now(),
            ]);
        }

        // Cập nhật hợp đồng, hóa đơn và ticket của Demo Tech trỏ về đúng các nhân sự trên
        DB::table('contracts')->where('id', $demoContractId)->update([
            'tenant_id' => $demoTenantId,
            'created_by_sales_id' => $salesId,
            'approved_by_pm_id' => $pmId,
        ]);
        DB::table('debitnotes')->where('id', $demoDebitNoteId)->update([
            'tenant_id' => $demoTenantId,
            'contract_id' => $demoContractId,
            'created_by_accountant_id' => $accId,
            'issued_by_accountant_id' => $accId,
        ]);
        DB::table('tickets')->where('id', $demoTicketId)->update([
            'tenant_id' => $demoTenantId,
            'contract_id' => $demoContractId,
            'unit_id' => $demoContractUnitIds[0] ?? null,
            'creator_tenant_id' => $demoTenantId,
            'assigned_pm_id' => $pmId,
        ]);

        // =========================================================================
        // 6. PHÂN CÔNG BỘ NHÂN SỰ NÀY VÀO TOÀN BỘ TẤT CẢ TÒA NHÀ TRÊN HỆ THỐNG
        // =========================================================================
        // Giúp bạn khi demo dù khách chọn bất kỳ tòa nhà nào cũng KHÔNG BAO GIỜ bị lỗi thiếu nhân sự!
        $buildings = DB::table('buildings')->pluck('id');
        foreach ($buildings as $bId) {
            DB::table('manager_buildings')->updateOrInsert(
                ['pm_id' => $pmId, 'building_id' => $bId],
                ['is_primary' => true, 'assigned_by_admin_id' => $adminId, 'assigned_at' => now()]
            );
            DB::table('sale_buildings')->updateOrInsert(
                ['sales_id' => $salesId, 'building_id' => $bId],
                ['is_active' => true, 'assigned_by_admin_id' => $adminId, 'assigned_at' => now()]
            );
            DB::table('account_buildings')->updateOrInsert(
                ['accountant_id' => $accId, 'building_id' => $bId],
                ['assigned_by_admin_id' => $adminId, 'assigned_at' => now()]
            );
        }

        // =========================================================================
        // 7. LÀM SẠCH VÀ GIẢI PHÓNG MẶT BẰNG NEX-0501 TẠI THE NEXUS TOWER
        // =========================================================================
        $unit = DB::table('units')
            ->where('building_id', $nexusBuildingId)
            ->where('unit_code', 'NEX-0501')
            ->first();

        if ($unit) {
            DB::table('contract_units')->where('unit_id', $unit->id)->delete();
            DB::table('units')
                ->where('id', $unit->id)
                ->update([
                    'status' => UnitStatus::AVAILABLE->value,
                    'area_sqm' => 150.00,
                    'base_rental_price' => 1400000.00,
                    'updated_at' => now(),
                ]);
        }

        // Dọn sạch mọi Lead cũ có email nguyenthao281237@gmail.com hoặc SĐT 0988223344
        $targetEmail = 'nguyenthao281237@gmail.com';
        $targetPhone = '0988223344';
        DB::table('leads')
            ->where('email', $targetEmail)
            ->orWhere('phone', $targetPhone)
            ->delete();

        $this->command?->info('Đã tinh gọn thành công: Mỗi bảng đúng 1 tài khoản demo (*.demo@officeleasing.vn)! Phân bổ Lead tập trung 100% cho Sales Demo.');
    }
}
