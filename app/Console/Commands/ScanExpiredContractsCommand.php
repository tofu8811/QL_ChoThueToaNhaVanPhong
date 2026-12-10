<?php

namespace App\Console\Commands;

use App\Enums\ContractStatus;
use App\Models\Contract;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Cron Job 2: Quét các hợp đồng ACTIVE / EXPIRING_SOON đã quá ngày kết thúc (end_date < today),
 * chuyển sang EXPIRED và nhắc PM vào thực hiện thủ tục Thanh lý & Bàn giao trả phòng.
 * Không tự động giải phóng mặt bằng (giữ LEASED/EXPIRING_SOON) cho tới khi PM thanh lý.
 */
class ScanExpiredContractsCommand extends Command
{
    protected $signature = 'contracts:mark-expired';

    protected $description = 'Đánh dấu EXPIRED cho hợp đồng quá hạn và nhắc PM làm thủ tục thanh lý trả phòng';

    public function handle(NotificationService $notificationService): int
    {
        $today = Carbon::today()->toDateString();

        $contracts = Contract::query()
            ->with(['tenant', 'building'])
            ->whereIn('status', [ContractStatus::ACTIVE, ContractStatus::EXPIRING_SOON])
            ->whereDate('end_date', '<', $today)
            ->get();

        $processedCount = 0;

        foreach ($contracts as $contract) {
            DB::transaction(function () use ($contract) {
                $contract->update([
                    'status' => ContractStatus::EXPIRED,
                ]);
            });

            $code = $contract->contract_number ?? 'HĐ';
            $endFormatted = $contract->end_date?->format('d/m/Y') ?? '';
            $tenantName = $contract->tenant?->company_name ?? 'Khách thuê';
            $buildingId = (string) $contract->building_id;

            $notificationService->notifyBuildingManagers(
                $buildingId,
                'contract',
                'warning',
                'Chờ thanh lý',
                "Hợp đồng {$code} đã hết hạn ({$endFormatted})",
                "Vui lòng kiểm tra hiện trạng mặt bằng của {$tenantName} và thực hiện Thanh lý hoàn cọc để giải phóng phòng.",
                '/pm/contracts'
            );

            $processedCount++;
        }

        $this->info("Đã chuyển {$processedCount} hợp đồng quá hạn sang EXPIRED và gửi thông báo nhắc PM thanh lý.");

        return self::SUCCESS;
    }
}
