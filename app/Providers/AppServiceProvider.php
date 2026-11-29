<?php

namespace App\Providers;

use App\Enums\UnitStatus;
use App\Models\Building;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Nạp cấu hình email gửi thông báo động từ file tùy chỉnh nếu có
        try {
            app(\App\Services\MailSettingService::class)->applyConfig();
        } catch (\Throwable $e) {
            // Fallback an toàn giữ nguyên cấu hình .env nếu có lỗi
        }

        // Đăng ký Listener trung tâm để mọi Domain Event tự ghi vào bảng system_notifications theo đúng Role
        Event::subscribe(\App\Listeners\RecordSystemNotificationSubscriber::class);

        // Share nationwide regional hubs data with portal views
        View::composer([
            'components.header',
            'components.footer',
            'portal.components.header',
            'portal.partials.header',
            'portal.components.footer',
            'portal.partials.footer',
            'portal.layouts.master',
            'portal.index',
            'livewire.building-search-filter'
        ], function ($view) {
            if (!Schema::hasTable('buildings')) {
                return;
            }

            try {
                $headerLocations = Cache::remember('portal_header_locations_v6', 60, function () {
                    // Truy vấn động 100% từ Database cho từng Tỉnh / Thành phố
                    $buildProvinceData = function (int $provinceCode, string $name) {
                        // Chỉ lấy tòa nhà đang công khai VÀ có mặt bằng khả dụng chào thuê (AVAILABLE hoặc EXPIRING_SOON)
                        $bQuery = Building::published()
                            ->where('province_code', $provinceCode)
                            ->whereHas('units', function ($q) {
                                $q->whereIn('status', [UnitStatus::AVAILABLE, UnitStatus::EXPIRING_SOON]);
                            });
                        $count = (clone $bQuery)->count();

                        // Top Quận / Huyện có nhiều tòa nhà khả dụng nhất (Giới hạn tối đa Top 10 để tránh vỡ giao diện)
                        $districts = (clone $bQuery)
                            ->select('district', DB::raw('count(*) as count'))
                            ->whereNotNull('district')
                            ->where('district', '!=', '')
                            ->groupBy('district')
                            ->orderByDesc('count')
                            ->take(10)
                            ->get()
                            ->map(fn ($d) => ['name' => $d->district, 'count' => (int) $d->count])
                            ->values()
                            ->all();

                        // Top Phường / Xã có nhiều tòa nhà khả dụng nhất (Giới hạn tối đa Top 15 chia đều 3 cột, mỗi cột tối đa 5 mục)
                        $wards = (clone $bQuery)
                            ->select('ward', 'district', DB::raw('count(*) as count'))
                            ->whereNotNull('ward')
                            ->where('ward', '!=', '')
                            ->groupBy('ward', 'district')
                            ->orderByDesc('count')
                            ->take(15)
                            ->get()
                            ->map(function ($w) {
                                $wName = trim($w->ward);
                                $dName = trim($w->district);
                                $displayLabel = $wName . ($dName ? " ($dName)" : "");
                                return [
                                    'ward' => $wName,
                                    'district' => $dName,
                                    'display_label' => $displayLabel,
                                    'count' => (int) $w->count,
                                ];
                            })
                            ->values()
                            ->all();

                        $totalWards = count($wards);
                        $perCol = max(1, (int) ceil($totalWards / 3));
                        $col1 = array_slice($wards, 0, $perCol);
                        $col2 = array_slice($wards, $perCol, $perCol);
                        $col3 = array_slice($wards, $perCol * 2);

                        $geo = [];

                        return [
                            'name' => $name,
                            'code' => $provinceCode,
                            'count' => $count,
                            'districts' => $districts,
                            'wards' => $wards,
                            'col1' => $col1,
                            'col2' => $col2,
                            'col3' => $col3,
                            'geo' => $geo,
                        ];
                    };

                    $hanoi = $buildProvinceData(1, 'Hà Nội');
                    $hcm = $buildProvinceData(79, 'TP. Hồ Chí Minh');
                    $danang = $buildProvinceData(48, 'Đà Nẵng');

                    // Các khu vực khác (Đồng Nai, Bình Dương, Long An, Hải Phòng...)
                    $otherProvinces = Building::published()
                        ->whereNotIn('province_code', [1, 79, 48])
                        ->select('province', 'province_code', DB::raw('count(*) as count'))
                        ->whereNotNull('province')
                        ->where('province', '!=', '')
                        ->groupBy('province', 'province_code')
                        ->orderByDesc('count')
                        ->get()
                        ->map(fn ($p) => [
                            'province' => $p->province,
                            'province_code' => $p->province_code,
                            'count' => (int) $p->count,
                        ])
                        ->values()
                        ->all();

                    $totalNationwide = Building::published()->count();
                    $gradeCounts = [
                        'A' => Building::published()->where('grade', 'A')->count(),
                        'B' => Building::published()->where('grade', 'B')->count(),
                        'C' => Building::published()->where('grade', 'C')->count(),
                    ];
                    $topDistricts = Building::published()
                        ->select('district', DB::raw('count(*) as count'))
                        ->whereNotNull('district')
                        ->where('district', '!=', '')
                        ->groupBy('district')
                        ->orderByDesc('count')
                        ->take(5)
                        ->get()
                        ->map(fn ($d) => ['name' => $d->district, 'count' => (int) $d->count])
                        ->values()
                        ->all();

                    return [
                        'total_nationwide' => $totalNationwide,
                        'grade_counts' => $gradeCounts,
                        'top_districts' => $topDistricts,
                        'hanoi' => $hanoi,
                        'hcm' => $hcm,
                        'danang' => $danang,
                        'other_provinces' => $otherProvinces,
                    ];
                });

                $view->with('headerLocations', $headerLocations);
            } catch (\Throwable $e) {
                // Graceful fallback if database is not reachable during setup
            }
        });
    }
}
