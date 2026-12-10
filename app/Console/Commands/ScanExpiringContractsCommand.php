<?php

namespace App\Console\Commands;

use App\Enums\ContractStatus;
use App\Enums\UnitStatus;
use App\Models\Contract;
use App\Models\Unit;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Cron Job 1: Quét các hợp đồng ACTIVE sắp hết hạn (mặc định trong 30 ngày tới),
 * chuyển hợp đồng và mặt bằng sang EXPIRING_SOON và gửi thông báo cho PM & Sales.
 */
class ScanExpiringContractsCommand extends Command
{
    protected $signature = 'contracts:mark-expiring {--days=30 : Số ngày ngưỡng cảnh báo trước khi hết hạn}';

    protected $description = 'Quét hợp đồng ACTIVE sắp hết hạn và chuyển trạng thái hợp đồng + mặt bằng sang EXPIRING_SOON';

    public function handle(NotificationService $notificationService): int
    {
        $days = max(1, (int) $this->option('days'));
        $today = Carbon::today()->toDateString();
        $threshold = Carbon::today()->addDays($days)->toDateString();

        $contracts = Contract::query()
            ->with(['tenant', 'building', 'contractUnits'])
            ->where('status', ContractStatus::ACTIVE)
            ->whereNull('expiring_notified_at')
            ->whereDate('end_date', '>=', $today)
            ->whereDate('end_date', '<=', $threshold)
            ->get();

        $processedCount = 0;

        foreach ($contracts as $contract) {
            DB::transaction(function () use ($contract) {
                $now = now();
                $contract->update([
                    'status' => ContractStatus::EXPIRING_SOON,
                    'expiring_notified_at' => $now,
                ]);

                $unitIds = $contract->contractUnits->pluck('unit_id')->all();
                if (!empty($unitIds)) {
                    Unit::whereIn('id', $unitIds)
                        ->where('status', UnitStatus::LEASED)
                        ->update([
                            'status' => UnitStatus::EXPIRING_SOON,
                            'last_status_changed_at' => $now,
                        ]);
                }
            });

            $code = $contract->contract_number ?? 'HĐ';
            $endFormatted = $contract->end_date?->format('d/m/Y') ?? '';
            $tenantName = $contract->tenant?->company_name ?? 'Khách thuê';
            $buildingId = (string) $contract->building_id;

            $notificationService->notifyBuildingManagers(
                $buildingId,
                'contract',
                'warning',
                'Sắp hết hạn',
                "Hợp đồng {$code} sắp hết hạn ({$endFormatted})",
                "{$tenantName} chuẩn bị đến hạn kết thúc. Vui lòng liên hệ gia hạn hoặc chuẩn bị thanh lý bàn giao.",
                '/pm/contracts'
            );

            $notificationService->notifyBuildingSales(
                $buildingId,
                'contract',
                'info',
                'Mặt bằng sắp trống',
                "Hợp đồng {$code} sắp hết hạn ({$endFormatted})",
                "Mặt bằng của {$tenantName} đã chuyển sang Sắp trống (EXPIRING_SOON) để sẵn sàng chào thuê.",
                '/sales/available-units'
            );

            $processedCount++;
        }

        $this->info("Đã quét và chuyển {$processedCount} hợp đồng sắp hết hạn sang EXPIRING_SOON.");

        return self::SUCCESS;
    }
}
