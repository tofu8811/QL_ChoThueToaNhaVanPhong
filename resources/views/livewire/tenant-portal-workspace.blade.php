<div>
    @if(isset($rentedBuildings) && $rentedBuildings->isNotEmpty())
    <script>
      window.TENANT_RENTED_BUILDINGS = [
        @foreach($rentedBuildings as $bld)
          { id: "{{ $bld->id }}", name: "{{ $bld->name }}", district: "{{ $bld->district ?? 'TP.HCM' }}" },
        @endforeach
      ];
      if (typeof updateTenantBuildingDropdowns === 'function') {
        updateTenantBuildingDropdowns();
      }
    </script>
    @endif

    <!-- Tenant Portal Sub-Navigation Tabs -->
    <div class="lw-tp-nav-bar">
        <div class="lw-tp-nav-tabs">
            <button wire:click="switchTab('workspace')" 
                class="lw-tp-tab-btn {{ $activeTab === 'workspace' ? 'is-active' : '' }}">
                <i class="fa-solid fa-building-user"></i> Văn Phòng Của Tôi
            </button>
            <button wire:click="switchTab('bills')" 
                class="lw-tp-tab-btn {{ $activeTab === 'bills' ? 'is-active' : '' }}">
                <i class="fa-solid fa-file-invoice-dollar"></i> Hóa Đơn & Đóng Phí
                @php
                    $pendingCount = $recentDebitNotes->filter(function($item) {
                        $st = is_object($item->status) ? ($item->status->value ?? 'ISSUED') : $item->status;
                        return in_array($st, ['ISSUED', 'PENDING', 'OVERDUE']);
                    })->count();
                @endphp
                @if($pendingCount > 0)
                    <span class="lw-tp-badge-count lw-tp-badge-count--red">
                        {{ $pendingCount }}
                    </span>
                @endif
            </button>
            <button wire:click="switchTab('tickets')" 
                class="lw-tp-tab-btn {{ $activeTab === 'tickets' ? 'is-active' : '' }}">
                <i class="fa-solid fa-screwdriver-wrench"></i> Yêu Cầu Hỗ Trợ & Thi Công
                @if($openTicketsCount > 0)
                    <span class="lw-tp-badge-count lw-tp-badge-count--purple">
                        {{ $openTicketsCount }}
                    </span>
                @endif
            </button>
        </div>

        <div>
            <span class="lw-tp-account-info">
                Tài khoản: <strong class="lw-tp-account-name">{{ $tenant?->company_name ?? 'Khách thuê Doanh nghiệp' }}</strong>
            </span>
        </div>
    </div>

    @if(!$tenant)
        <div class="filament-card lw-tp-no-tenant">
            <i class="fa-solid fa-building-circle-exclamation lw-tp-no-tenant-icon"></i>
            Chưa có thông tin doanh nghiệp thuê được liên kết. Vui lòng đăng nhập vào Cổng Khách Thuê.
        </div>
    @else
        <!-- TAB 1: VĂN PHÒNG CỦA TÔI -->
        @if($activeTab === 'workspace')
            <div class="filament-page-header lw-tp-page-head">
                <div>
                    <div class="filament-breadcrumbs lw-tm-breadcrumbs">Cổng khách thuê / Tổng quan văn phòng</div>
                    <h1 class="filament-page-title lw-tm-title">
                        Chào Mừng, {{ $tenant->company_name }}
                    </h1>
                </div>
                @if($activeContractsCount > 1)
                    <span class="badge-filament success lw-tp-status-badge">
                        <i class="fa-solid fa-circle-check"></i> Đang có {{ $activeContractsCount }} Hợp Đồng Hiệu Lực
                    </span>
                @elseif($activeContractsCount === 1 || $activeContract)
                    <span class="badge-filament success lw-tp-status-badge">
                        <i class="fa-solid fa-circle-check"></i> Hợp Đồng Đang Có Hiệu Lực
                    </span>
                @else
                    <span class="badge-filament warning lw-tp-status-badge">
                        Chưa có hợp đồng hiệu lực
                    </span>
                @endif
            </div>

            <!-- Tenant Quick Stats -->
            <div class="filament-widgets-grid lw-tp-stats-grid">
                <!-- Stat 1: Vị trí -->
                <div class="filament-stat-card lw-tp-stat-card">
                    <div class="filament-stat-label lw-tp-stat-label">Vị trí mặt bằng</div>
                    <div class="filament-stat-value lw-tp-stat-value">
                        @php
                            $allUnitCodes = ($allActiveUnits ?? collect())->pluck('unit_code')->filter()->unique()->values()->toArray();
                            if (empty($allUnitCodes)) {
                                $allUnitCodes = $activeContract?->contractUnits->map(fn($cu) => $cu->unit?->unit_code)->filter()->toArray() ?? [];
                            }
                        @endphp
                        {{ !empty($allUnitCodes) ? implode(', ', $allUnitCodes) : 'Tầng văn phòng' }}
                    </div>
                    <div class="lw-tp-stat-sub">
                        <i class="fa-solid fa-building lw-tp-stat-bld-icon"></i>
                        @if(($activeBuildingsCount ?? 0) > 1)
                            {{ $activeBuildingsCount }} tòa nhà · {{ $activeContractsCount }} hợp đồng
                        @else
                            {{ $activeContract?->building?->name ?? 'Tòa nhà văn phòng' }}
                        @endif
                    </div>
                    @if(($allActiveUnits ?? collect())->isNotEmpty())
                        <div class="lw-tp-unit-chips">
                            @foreach($allActiveUnits as $uItem)
                                @if(!empty($uItem['unit_id']))
                                    <button wire:click="viewUnitDetail('{{ $uItem['unit_id'] }}')" type="button" class="btn-mo-outline lw-tp-unit-chip-btn" title="{{ $uItem['building_name'] ?? '' }}">
                                        <i class="fa-solid fa-map-location-dot"></i> Sơ đồ {{ $uItem['unit_code'] }}
                                    </button>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Stat 2: Diện tích -->
                <div class="filament-stat-card lw-tp-stat-card">
                    <div class="filament-stat-label lw-tp-stat-label">Tổng diện tích đang thuê</div>
                    <div class="filament-stat-value lw-tp-stat-value">
                        {{ number_format($totalLeasedArea ?? ($activeContract?->total_leased_area_sqm ?? 0), 0, ',', '.') }} <span class="lw-tp-stat-unit">m²</span>
                    </div>
                    <div class="lw-tp-stat-sub lw-tp-stat-sub--emerald">
                        <i class="fa-solid fa-users"></i>
                        @if(($activeContractsCount ?? 0) > 1)
                            Trên {{ $activeContractsCount }} hợp đồng hiệu lực
                        @else
                            Đang hoạt động
                        @endif
                    </div>
                </div>

                <!-- Stat 3: Thời hạn -->
                <div class="filament-stat-card lw-tp-stat-card">
                    <div class="filament-stat-label lw-tp-stat-label">Thời hạn hợp đồng đang xem</div>
                    <div class="filament-stat-value lw-tp-stat-value">
                        {{ $activeContract?->end_date ? max(0, (int) round(abs(\Carbon\Carbon::parse($activeContract->end_date)->diffInMonths(now())))) : 0 }} <span class="lw-tp-stat-unit">tháng còn lại</span>
                    </div>
                    <div class="lw-tp-stat-sub">
                        {{ $activeContract?->contract_number ?? '---' }} · Hết hạn: {{ $activeContract?->end_date ? \Carbon\Carbon::parse($activeContract->end_date)->format('d/m/Y') : '-' }}
                    </div>
                </div>

                <!-- Stat 4: Cước phí gần nhất -->
                <div class="filament-stat-card lw-tp-stat-card">
                    <div class="filament-stat-label lw-tp-stat-label">
                        Cước phí kỳ gần nhất (T{{ $latestDebitNote?->billing_month ?? now()->month }}/{{ $latestDebitNote?->billing_year ?? now()->year }})
                    </div>
                    <div class="filament-stat-value lw-tp-stat-value lw-tp-stat-value--orange">
                        {{ $latestDebitNote ? number_format($latestDebitNote->total_amount, 0, ',', '.') . ' đ' : 'Chưa có cước' }}
                    </div>
                    <div class="lw-tp-stat-sub {{ $latestDebitNote?->status === 'PAID' ? 'lw-tp-stat-sub--emerald' : 'lw-tp-stat-sub--amber' }}">
                        <i class="fa-solid fa-clock"></i> {{ $latestDebitNote?->status === 'PAID' ? 'Đã thanh toán' : 'Hạn nộp: ' . ($latestDebitNote?->due_date ? \Carbon\Carbon::parse($latestDebitNote->due_date)->format('d/m/Y') : '15 hàng tháng') }}
                    </div>
                </div>

                <!-- Stat 5: Yêu cầu & Ticket hỗ trợ -->
                <div class="filament-stat-card lw-tp-stat-card lw-tp-stat-card--clickable" wire:click="switchTab('tickets')" title="Bấm để xem danh sách Ticket">
                    <div class="filament-stat-label lw-tp-stat-label">Yêu cầu hỗ trợ kỹ thuật</div>
                    <div class="filament-stat-value lw-tp-stat-value lw-tp-stat-value--purple">
                        {{ sprintf('%02d', $openTicketsCount) }} <span class="lw-tp-stat-unit--sm">việc đang xử lý</span>
                    </div>
                    <div class="lw-tp-stat-sub--violet">
                        <i class="fa-solid fa-headset"></i> Cam kết SLA: Phản hồi &lt; 30p
                    </div>
                </div>
            </div>

            <!-- Danh sách tất cả Hợp đồng của Khách thuê -->
            @if(($allContracts ?? collect())->isNotEmpty())
                <div class="filament-card lw-tp-card lw-tp-card--mb20">
                    <div class="lw-tp-card-head">
                        <h3 class="lw-tp-card-h3">
                            <i class="fa-solid fa-folder-open"></i> Danh Sách Hợp Đồng Thuê Của Doanh Nghiệp ({{ $allContracts->count() }})
                        </h3>
                        <span class="lw-tp-card-hint">Chọn hợp đồng bên dưới để xem chi tiết từng mặt bằng &amp; điều khoản thanh toán</span>
                    </div>
                    <div class="lw-tm-table-scroll">
                        <table class="mo-table lw-tp-contracts-table">
                            <thead>
                                <tr class="lw-tm-thead-tr">
                                    <th class="lw-tp-th-sm">Mã Hợp Đồng</th>
                                    <th class="lw-tp-th-sm">Tòa Nhà</th>
                                    <th class="lw-tp-th-sm">Mặt Bằng &amp; Diện Tích</th>
                                    <th class="lw-tp-th-sm">Thời Hạn</th>
                                    <th class="lw-tp-th-sm">Giá Thuê / Tháng</th>
                                    <th class="lw-tp-th-sm">Trạng Thái</th>
                                    <th class="lw-tp-th-sm lw-tp-th-sm--right">Thao Tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($allContracts as $ct)
                                    @php
                                        $ctStatus = $ct->status instanceof \BackedEnum ? $ct->status->value : (string) $ct->status;
                                        $ctBadge = match($ctStatus) {
                                            'ACTIVE' => 'success',
                                            'EXPIRING_SOON' => 'warning',
                                            'DRAFT', 'RESERVED' => 'info',
                                            default => 'secondary',
                                        };
                                        $ctStatusLabel = match($ctStatus) {
                                            'ACTIVE' => 'Có Hiệu Lực',
                                            'EXPIRING_SOON' => 'Sắp Hết Hạn',
                                            'DRAFT' => 'Dự Thảo',
                                            'RESERVED' => 'Giữ Chỗ',
                                            'EXPIRED' => 'Đã Hết Hạn',
                                            'TERMINATED' => 'Đã Thanh Lý',
                                            default => $ctStatus,
                                        };
                                        $ctUnits = $ct->contractUnits->map(fn($cu) => $cu->unit?->unit_code)->filter()->values()->toArray();
                                        $isSelected = $activeContract && $ct->id === $activeContract->id;
                                    @endphp
                                    <tr wire:key="tenant-contract-row-{{ $ct->id }}" class="lw-tp-contract-row {{ $isSelected ? 'is-selected' : '' }}">
                                        <td class="lw-tp-td-sm">
                                            <strong class="lw-tm-code">{{ $ct->contract_number }}</strong>
                                        </td>
                                        <td class="lw-tp-td-sm lw-tp-td-sm--bld">
                                            {{ $ct->building?->name ?? '---' }}
                                        </td>
                                        <td class="lw-tp-td-sm">
                                            <div class="lw-tp-unit-codes">{{ !empty($ctUnits) ? implode(', ', $ctUnits) : '---' }}</div>
                                            <div class="lw-tm-sub">{{ number_format((float) ($ct->total_leased_area_sqm ?? 0), 0, ',', '.') }} m²</div>
                                        </td>
                                        <td class="lw-tp-td-sm lw-tp-td-sm--period">
                                            {{ $ct->formatted_period }}
                                        </td>
                                        <td class="lw-tp-td-sm lw-tp-td-sm--rent">
                                            {{ $ct->formatted_monthly_rent }}
                                        </td>
                                        <td class="lw-tp-td-sm">
                                            <span class="badge-filament {{ $ctBadge }}">{{ $ctStatusLabel }}</span>
                                        </td>
                                        <td class="lw-tp-td-sm lw-tp-td-sm--actions">
                                            <button type="button" wire:click="selectContract('{{ $ct->id }}')"
                                                class="{{ $isSelected ? 'btn-mo-primary' : 'btn-mo-outline' }} lw-tp-ct-btn">
                                                <i class="fa-solid fa-eye"></i> {{ $isSelected ? 'Đang xem' : 'Xem chi tiết' }}
                                            </button>
                                            <a href="{{ route('tenant.contracts.print', $ct->id) }}" target="_blank" class="btn-mo-outline lw-tp-ct-pdf-btn">
                                                <i class="fa-solid fa-file-pdf"></i> Tải / In HĐ
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- Two Columns Section -->
            <div class="lw-tp-two-cols">
                <!-- Current Contract Box -->
                <div class="filament-card lw-tp-card">
                    <div class="lw-tp-card-head lw-tp-card-head--nowrap">
                        <h3 class="lw-tp-card-h3">
                            <i class="fa-solid fa-file-contract"></i> Chi Tiết Hợp Đồng: {{ $activeContract?->contract_number ?? 'Chưa có' }}
                        </h3>
                        @if($activeContract)
                            <a href="{{ route('tenant.contracts.print', $activeContract->id) }}" target="_blank" class="btn-mo-outline lw-tp-dl-pdf-btn">
                                <i class="fa-solid fa-file-pdf"></i> Tải File HĐ
                            </a>
                        @endif
                    </div>
                    <div class="lw-tp-card-body">
                        <table class="lw-tp-kv-table">
                            <tr class="lw-tp-kv-row">
                                <td class="lw-tp-kv-lbl">Mã Hợp Đồng:</td>
                                <td class="lw-tp-kv-val"><strong class="lw-tm-code">{{ $activeContract?->contract_number ?? 'Chưa có' }}</strong></td>
                            </tr>
                            <tr class="lw-tp-kv-row">
                                <td class="lw-tp-kv-lbl">Tòa Nhà Văn Phòng:</td>
                                <td class="lw-tp-kv-val"><strong class="lw-tp-kv-bld">{{ $activeContract?->building?->name ?? '---' }}</strong></td>
                            </tr>
                            <tr class="lw-tp-kv-row">
                                <td class="lw-tp-kv-lbl">Mặt Bằng Đang Thuê:</td>
                                <td class="lw-tp-kv-val">
                                    @if($activeContract?->contractUnits && $activeContract->contractUnits->isNotEmpty())
                                        <div class="lw-tp-kv-units-wrap">
                                            @foreach($activeContract->contractUnits as $cu)
                                                <span class="lw-tp-kv-unit-code">{{ $cu->unit?->unit_code }} ({{ number_format($cu->leased_area_sqm, 0) }} m²)</span>
                                                @if($cu->unit_id)
                                                    <button wire:click="viewUnitDetail('{{ $cu->unit_id }}')" type="button" class="btn-mo-outline lw-tp-kv-unit-btn">
                                                        <i class="fa-solid fa-eye"></i> Xem sơ đồ & ảnh
                                                    </button>
                                                @endif
                                            @endforeach
                                        </div>
                                    @else
                                        <span>-</span>
                                    @endif
                                </td>
                            </tr>
                            <tr class="lw-tp-kv-row">
                                <td class="lw-tp-kv-lbl">Tổng Diện Tích Thuê:</td>
                                <td class="lw-tp-kv-val"><strong>{{ number_format((float) ($activeContract?->total_leased_area_sqm ?? 0), 0, ',', '.') }} m²</strong></td>
                            </tr>
                            <tr class="lw-tp-kv-row">
                                <td class="lw-tp-kv-lbl">Giá Thuê Hàng Tháng:</td>
                                <td class="lw-tp-kv-val"><strong class="lw-tp-kv-rent">{{ $activeContract?->formatted_monthly_rent ?? '---' }}</strong></td>
                            </tr>
                            <tr class="lw-tp-kv-row">
                                <td class="lw-tp-kv-lbl">Đại diện ký kết:</td>
                                <td class="lw-tp-kv-val">{{ $tenant->representative_name }} ({{ $tenant->representative_position }})</td>
                            </tr>
                            <tr class="lw-tp-kv-row">
                                <td class="lw-tp-kv-lbl">Thời hạn thuê:</td>
                                <td class="lw-tp-kv-val">
                                    {{ $activeContract?->start_date ? \Carbon\Carbon::parse($activeContract->start_date)->format('d/m/Y') : '-' }} đến {{ $activeContract?->end_date ? \Carbon\Carbon::parse($activeContract->end_date)->format('d/m/Y') : '-' }}
                                </td>
                            </tr>
                            <tr class="lw-tp-kv-row">
                                <td class="lw-tp-kv-lbl">Tiền cọc thuê (Ký quỹ):</td>
                                <td class="lw-tp-kv-val">
                                    <strong class="lw-tp-kv-dep">{{ number_format($activeContract?->deposit_amount ?? 0, 0, ',', '.') }} VNĐ</strong> (Đã ký quỹ bảo đảm)
                                </td>
                            </tr>
                            <tr>
                                <td class="lw-tp-kv-lbl">Kỳ hạn thanh toán:</td>
                                <td class="lw-tp-kv-val">{{ $activeContract?->payment_cycle_months ?? 1 }} tháng / lần (Hạn đóng cước ngày {{ $activeContract?->payment_due_day ?? 5 }} hàng tháng)</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Support Ticket & Notice Card -->
                <div class="filament-card lw-tp-card">
                    <div class="lw-tp-card-head lw-tp-card-head--nowrap">
                        <h3 class="lw-tp-card-h3">
                            <i class="fa-solid fa-headset"></i> Kênh Hỗ Trợ Ban Quản Lý
                        </h3>
                    </div>
                    <div class="lw-tp-card-body lw-tp-card-body--sm">
                        <div class="lw-tp-hotline-box">
                            <div class="lw-tp-hotline-title"><i class="fa-solid fa-phone lw-tp-hotline-icon"></i> Hotline Kỹ Thuật 24/7:</div>
                            <div class="lw-tp-hotline-num">1900 6868 - Nhánh 2 (BQL Tòa Nhà)</div>
                        </div>

                        <div class="lw-tp-rules-wrap">
                            <div class="lw-tp-rules-title">Quy định vận hành & đăng ký:</div>
                            <ul class="lw-tp-rules-list">
                                <li>Thi công ngoài giờ: Cần gửi yêu cầu trước 24 giờ.</li>
                                <li>Vận chuyển hàng hóa cồng kềnh: Khung giờ sau 18:00 các ngày trong tuần.</li>
                                <li>Hóa đơn cước sẽ được gửi tự động qua email <strong>{{ $tenant->billing_email }}</strong> vào ngày 01 đầu tháng.</li>
                            </ul>
                        </div>

                        <div class="lw-tp-support-actions">
                            <button type="button" class="btn-mo-primary lw-tp-btn-ticket" onclick="openTenantTicketModal()">
                                <i class="fa-solid fa-plus"></i> Tạo Ticket kỹ thuật
                            </button>
                            <button type="button" class="btn-mo-outline lw-tp-btn-afterhours" onclick="openTenantAfterHoursModal()">
                                <i class="fa-solid fa-clock"></i> Đăng ký thi công ngoài giờ
                            </button>
                            <button type="button" class="btn-mo-outline lw-tp-btn-list" wire:click="switchTab('tickets')">
                                <i class="fa-solid fa-list-check"></i> Xem danh sách ticket ({{ $totalTicketsCount }})
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        <!-- TAB 2: THÔNG BÁO CƯỚC & ĐÓNG PHÍ -->
        @elseif($activeTab === 'bills')
            <div class="filament-page-header lw-tp-page-head">
                <div>
                    <div class="filament-breadcrumbs lw-tm-breadcrumbs">Cổng khách thuê / Tài chính</div>
                    <h1 class="filament-page-title lw-tm-title">
                        <i class="fa-solid fa-file-invoice-dollar"></i> Lịch Sử Thông Báo Phí & Công Nợ
                    </h1>
                </div>
            </div>

            <div class="filament-card lw-tp-card">
                <div class="lw-tm-table-scroll">
                    <table class="mo-table lw-tm-table">
                        <thead>
                            <tr class="lw-tm-thead-tr">
                                <th class="lw-tm-th">Mã Phiếu Cước</th>
                                <th class="lw-tm-th">Kỳ Cước</th>
                                <th class="lw-tm-th">Tòa Nhà</th>
                                <th class="lw-tm-th">Tổng Tiền (VNĐ)</th>
                                <th class="lw-tm-th">Hạn Nộp</th>
                                <th class="lw-tm-th">Trạng Thái</th>
                                <th class="lw-tm-th lw-tm-th--right">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentDebitNotes as $dn)
                                @php
                                    $st = is_object($dn->status) ? ($dn->status->value ?? 'PENDING') : $dn->status;
                                    $badge = match($st) {
                                        'PAID' => 'success',
                                        'OVERDUE' => 'danger',
                                        default => 'warning',
                                    };
                                @endphp
                                <tr class="lw-tm-tr">
                                    <td class="lw-tm-td">
                                        <strong class="lw-tm-code">{{ $dn->debit_note_code }}</strong>
                                    </td>
                                    <td class="lw-tm-td">
                                        <strong>Tháng {{ $dn->billing_month }}/{{ $dn->billing_year }}</strong>
                                    </td>
                                    <td class="lw-tm-td">
                                        {{ $dn->building?->name }}
                                    </td>
                                    <td class="lw-tm-td">
                                        <strong class="lw-tp-bill-amt">{{ number_format($dn->total_amount, 0, ',', '.') }} đ</strong>
                                    </td>
                                    <td class="lw-tm-td">
                                        {{ $dn->due_date ? \Carbon\Carbon::parse($dn->due_date)->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="lw-tm-td">
                                        <span class="badge-filament {{ $badge }}">
                                            {{ $st === 'PAID' ? 'Đã thanh toán' : ($st === 'OVERDUE' ? 'Quá hạn' : 'Chờ thanh toán') }}
                                        </span>
                                    </td>
                                    <td class="lw-tm-td lw-tm-td--right">
                                        <button wire:click="openDebitModal('{{ $dn->id }}')" class="btn-mo-orange lw-tp-bill-btn">
                                            <i class="fa-solid fa-list-check"></i> Chi Tiết
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="lw-tm-empty-td">
                                        <i class="fa-solid fa-file-invoice lw-tm-empty-icon"></i>
                                        Chưa có thông báo cước nào phát hành cho doanh nghiệp.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        <!-- TAB 3: YÊU CẦU HỖ TRỢ KỸ THUẬT & ĐĂNG KÝ THI CÔNG NGOÀI GIỜ -->
        @elseif($activeTab === 'tickets')
            <div class="filament-page-header lw-tp-page-head lw-tp-page-head--wrap">
                <div>
                    <div class="filament-breadcrumbs lw-tm-breadcrumbs">Cổng khách thuê / Dịch vụ & CSKH</div>
                    <h1 class="filament-page-title lw-tm-title">
                        <i class="fa-solid fa-headset"></i> Yêu Cầu Hỗ Trợ, Sửa Chữa & Đăng Ký Thi Công
                    </h1>
                    <p class="lw-tp-tk-sub">
                        Báo cáo sự cố kỹ thuật (điện, nước, điều hòa, vệ sinh) hoặc nộp đơn xin đăng ký thi công nội thất ngoài giờ; theo dõi tiến độ xử lý và đánh giá chất lượng dịch vụ CSAT.
                    </p>
                </div>
                <div class="lw-tp-tk-head-actions">
                    <button wire:click="$refresh" type="button" class="btn-mo-outline lw-tp-tk-btn-refresh">
                        <i class="fa-solid fa-arrows-rotate"></i> Làm mới
                    </button>
                    <button type="button" class="btn-mo-outline lw-tp-tk-btn-afterhours" onclick="openTenantAfterHoursModal()">
                        <i class="fa-solid fa-clock"></i> Đăng ký thi công ngoài giờ
                    </button>
                    <button type="button" class="btn-mo-primary lw-tp-tk-btn-create" onclick="openTenantTicketModal()">
                        <i class="fa-solid fa-plus"></i> Tạo Ticket kỹ thuật
                    </button>
                </div>
            </div>

            <!-- 4 Thẻ KPI thống kê Ticket -->
            <div class="filament-widgets-grid lw-tp-stats-grid lw-tp-stats-grid--tickets">
                <div class="filament-stat-card lw-tp-stat-card lw-tp-stat-card--sm">
                    <div class="lw-tp-stat-label">Tổng số yêu cầu</div>
                    <div class="lw-tp-kpi-val">{{ $totalTicketsCount }} <span class="lw-tp-kpi-unit">phiếu</span></div>
                    <div class="lw-tp-kpi-foot"><i class="fa-solid fa-receipt"></i> Tất cả các kỳ</div>
                </div>

                <div class="filament-stat-card lw-tp-stat-card lw-tp-stat-card--sm">
                    <div class="lw-tp-stat-label">Sự cố kỹ thuật</div>
                    @php
                        $maintCount = $tenantTickets->filter(function($t) {
                            $c = is_object($t->category) ? ($t->category->value ?? $t->category) : $t->category;
                            return in_array($c, ['MAINTENANCE', 'REPAIR', 'SECURITY_CLEANING']);
                        })->count();
                    @endphp
                    <div class="lw-tp-kpi-val lw-tp-kpi-val--blue">{{ $maintCount }} <span class="lw-tp-kpi-unit">sự cố</span></div>
                    <div class="lw-tp-kpi-foot lw-tp-kpi-foot--blue"><i class="fa-solid fa-wrench"></i> Điện, nước, HVAC</div>
                </div>

                <div class="filament-stat-card lw-tp-stat-card lw-tp-stat-card--sm">
                    <div class="lw-tp-stat-label">Đăng ký thi công</div>
                    @php
                        $constCount = $tenantTickets->filter(function($t) {
                            $c = is_object($t->category) ? ($t->category->value ?? $t->category) : $t->category;
                            return in_array($c, ['OVERTIME_CONSTRUCTION', 'CONSTRUCTION']);
                        })->count();
                    @endphp
                    <div class="lw-tp-kpi-val lw-tp-kpi-val--amber">{{ $constCount }} <span class="lw-tp-kpi-unit">đơn</span></div>
                    <div class="lw-tp-kpi-foot lw-tp-kpi-foot--amber"><i class="fa-solid fa-hammer"></i> Ngoài giờ & Nội thất</div>
                </div>

                <div class="filament-stat-card lw-tp-stat-card lw-tp-stat-card--sm">
                    <div class="lw-tp-stat-label">Đang xử lý / Chờ nghiệm thu</div>
                    <div class="lw-tp-kpi-val lw-tp-kpi-val--purple">{{ $openTicketsCount }} <span class="lw-tp-kpi-unit">phiếu</span></div>
                    <div class="lw-tp-kpi-foot lw-tp-kpi-foot--purple"><i class="fa-solid fa-clock-rotate-left"></i> BQL đang giải quyết</div>
                </div>
            </div>

            <!-- Bộ lọc & Tìm kiếm Ticket với nút X bo tròn -->
            <div class="filament-card lw-tm-filter-card">
                <div class="lw-tp-tk-filter-row">
                    <div class="lw-tp-tk-search-group">
                        <div class="lw-tp-tk-search-box">
                            <i class="fa-solid fa-magnifying-glass lw-tm-search-icon"></i>
                            <input type="text" wire:model="ticketSearchKeyword" wire:keydown.enter="$refresh" placeholder="Tìm theo mã ticket, tiêu đề, mô tả sự cố..." class="lw-tm-search-input">
                            @if(!empty($ticketSearchKeyword))
                                <button type="button" wire:click="clearTicketSearch" class="lw-tm-search-clear" title="Xóa tìm kiếm">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            @endif
                        </div>
                        <button type="button" wire:click="$refresh" class="lw-tm-search-btn">
                            <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
                        </button>
                    </div>

                    <div class="lw-tp-tk-selects">
                        <select wire:model.live="ticketCategory" class="lw-tp-tk-select">
                            <option value="ALL">Tất cả Phân Loại</option>
                            <option value="MAINTENANCE">Sự cố kỹ thuật / Bảo trì</option>
                            <option value="OVERTIME_CONSTRUCTION">Đăng ký thi công ngoài giờ</option>
                            <option value="SECURITY_CLEANING">An ninh / Vệ sinh</option>
                            <option value="SERVICE_COMPLAINT">Khiếu nại dịch vụ</option>
                        </select>

                        <select wire:model.live="ticketStatus" class="lw-tp-tk-select">
                            <option value="ALL">Tất cả Trạng Thái</option>
                            <option value="NEW">Mới tiếp nhận</option>
                            <option value="OPEN">BQL đã mở phiếu</option>
                            <option value="IN_PROGRESS">Đang xử lý</option>
                            <option value="WAITING_CONFIRMATION">Chờ nghiệm thu</option>
                            <option value="RESOLVED">Đã khắc phục</option>
                            <option value="COMPLETED">Khách đã nghiệm thu</option>
                            <option value="CLOSED">Hoàn tất / Đã đóng</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Bảng danh sách Ticket -->
            <div class="filament-card lw-tp-card">
                <div class="lw-tm-table-scroll">
                    <table class="mo-table lw-tm-table">
                        <thead>
                            <tr class="lw-tm-thead-tr">
                                <th class="lw-tm-th">Mã Ticket</th>
                                <th class="lw-tm-th">Phân Loại</th>
                                <th class="lw-tm-th">Tiêu Đề / Nội Dung</th>
                                <th class="lw-tm-th">Vị Trí & Tòa Nhà</th>
                                <th class="lw-tm-th">Thời Gian Gửi</th>
                                <th class="lw-tm-th">Mức Ưu Tiên</th>
                                <th class="lw-tm-th">Tiến Độ Xử Lý</th>
                                <th class="lw-tm-th lw-tm-th--right">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tenantTickets as $tk)
                                @php
                                    $stRaw = is_object($tk->status) ? ($tk->status->value ?? 'NEW') : $tk->status;
                                    $catRaw = is_object($tk->category) ? ($tk->category->value ?? 'MAINTENANCE') : $tk->category;
                                    $priRaw = is_object($tk->priority) ? ($tk->priority->value ?? 'NORMAL') : $tk->priority;

                                    $catName = match($catRaw) {
                                        'OVERTIME_CONSTRUCTION' => 'Thi công ngoài giờ',
                                        'SECURITY_CLEANING' => 'An ninh & Vệ sinh',
                                        'SERVICE_COMPLAINT' => 'Khiếu nại dịch vụ',
                                        default => 'Sự cố kỹ thuật',
                                    };

                                    $catBadge = match($catRaw) {
                                        'OVERTIME_CONSTRUCTION' => 'warning',
                                        'SECURITY_CLEANING' => 'info',
                                        'SERVICE_COMPLAINT' => 'danger',
                                        default => 'primary',
                                    };

                                    $stName = match($stRaw) {
                                        'NEW' => 'Mới tiếp nhận',
                                        'OPEN' => 'BQL đã mở',
                                        'IN_PROGRESS' => 'Đang xử lý',
                                        'ON_HOLD' => 'Tạm hoãn',
                                        'WAITING_CONFIRMATION', 'RESOLVED' => 'Chờ nghiệm thu',
                                        'COMPLETED' => 'Đã nghiệm thu',
                                        'CLOSED' => 'Đã đóng',
                                        default => $stRaw,
                                    };

                                    $stBadge = match($stRaw) {
                                        'NEW' => 'badge-filament info',
                                        'OPEN', 'IN_PROGRESS' => 'badge-filament warning',
                                        'WAITING_CONFIRMATION', 'RESOLVED' => 'badge-filament purple',
                                        'COMPLETED', 'CLOSED' => 'badge-filament success',
                                        default => 'badge-filament secondary',
                                    };

                                    $priClass = match($priRaw) {
                                        'URGENT' => 'lw-tp-pri-badge--urgent',
                                        'HIGH' => 'lw-tp-pri-badge--high',
                                        default => 'lw-tp-pri-badge--default',
                                    };
                                @endphp
                                <tr class="lw-tm-tr">
                                    <td class="lw-tm-td">
                                        <strong class="lw-tp-tk-code" onclick="openTicketDetail('{{ $tk->id }}')">
                                            {{ $tk->ticket_code ?: '#TK-' . substr($tk->id, 0, 8) }}
                                        </strong>
                                    </td>
                                    <td class="lw-tm-td">
                                        <span class="badge-filament {{ $catBadge }}">{{ $catName }}</span>
                                    </td>
                                    <td class="lw-tm-td lw-tp-tk-title-td">
                                        <div class="lw-tp-tk-title" title="{{ $tk->title }}">
                                            {{ $tk->title }}
                                        </div>
                                        <div class="lw-tp-tk-desc">
                                            {{ $tk->description }}
                                        </div>
                                    </td>
                                    <td class="lw-tm-td lw-tp-tk-loc-td">
                                        <div><i class="fa-solid fa-building lw-tp-tk-loc-icon"></i> {{ $tk->building?->name ?? 'Tòa nhà văn phòng' }}</div>
                                        @if($tk->unit)
                                            <div class="lw-tm-sub">Mặt bằng: <strong>{{ $tk->unit->unit_code }}</strong> (Tầng {{ $tk->unit->floor_number }})</div>
                                        @endif
                                    </td>
                                    <td class="lw-tm-td lw-tp-tk-time-td">
                                        {{ $tk->created_at ? $tk->created_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') : 'Vừa xong' }}
                                    </td>
                                    <td class="lw-tm-td">
                                        <span class="lw-tp-pri-badge {{ $priClass }}">
                                            {{ $priRaw }}
                                        </span>
                                    </td>
                                    <td class="lw-tm-td">
                                        <span class="{{ $stBadge }} lw-tp-tk-status-badge">{{ $stName }}</span>
                                    </td>
                                    <td class="lw-tm-td lw-tp-tk-actions-td">
                                        <button type="button" class="btn-mo-primary lw-tp-tk-act-btn" onclick="openTicketDetail('{{ $tk->id }}')">
                                            <i class="fa-solid fa-eye"></i> Chi tiết
                                        </button>
                                        @if(in_array($stRaw, ['WAITING_CONFIRMATION', 'RESOLVED']))
                                            <button type="button" class="btn-mo-orange lw-tp-tk-act-btn lw-tp-tk-act-btn--ml" onclick="openConfirmTicketModal('{{ $tk->id }}')">
                                                <i class="fa-solid fa-check"></i> Nghiệm thu
                                            </button>
                                        @endif
                                        @if(in_array($stRaw, ['COMPLETED', 'CLOSED']))
                                            <button type="button" class="btn-mo-outline lw-tp-tk-act-btn lw-tp-tk-act-btn--ml lw-tp-tk-act-btn--rate" onclick="openRateTicketModal('{{ $tk->id }}')">
                                                <i class="fa-solid fa-star"></i> Đánh giá CSAT
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="lw-tp-tk-empty-td">
                                        <div class="lw-tp-tk-empty-circle">
                                            <i class="fa-solid fa-circle-check"></i>
                                        </div>
                                        <div class="lw-tp-tk-empty-title">Hiện tại không có yêu cầu sự cố nào!</div>
                                        <p class="lw-tp-tk-empty-desc">Văn phòng của bạn đang vận hành ổn định. Nếu gặp bất kỳ sự cố kỹ thuật hoặc cần đăng ký thi công, hãy gửi yêu cầu ngay.</p>
                                        <div class="lw-tp-tk-empty-actions">
                                            <button type="button" class="btn-mo-primary lw-tp-tk-empty-btn-create" onclick="openTenantTicketModal()">
                                                <i class="fa-solid fa-plus"></i> Tạo Ticket kỹ thuật
                                            </button>
                                            <button type="button" class="btn-mo-outline lw-tp-tk-empty-btn-after" onclick="openTenantAfterHoursModal()">
                                                <i class="fa-solid fa-clock"></i> Đăng ký thi công ngoài giờ
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endif

    <!-- MODAL: CHI TIẾT BẢNG KÊ PHIẾU CƯỚC -->
    @if($showDebitModal && $selectedDebitNote)
        <div class="lw-tm-modal-backdrop">
            <div class="lw-tm-modal-box lw-tp-modal-box--debit">
                <div class="lw-tm-modal-head">
                    <div>
                        <h3 class="lw-cm-sm-title">
                            Chi Tiết Phiếu Cước: {{ $selectedDebitNote->debit_note_code }}
                        </h3>
                        <div class="lw-tm-modal-sub">
                            Kỳ cước: Tháng {{ $selectedDebitNote->billing_month }}/{{ $selectedDebitNote->billing_year }} - Tòa nhà: {{ $selectedDebitNote->building?->name }}
                        </div>
                    </div>
                    <button wire:click="closeDebitModal" class="lw-tm-modal-close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="lw-tm-modal-body">
                    <table class="lw-cm-detail-table">
                        <thead>
                            <tr class="lw-tm-contracts-thead-tr">
                                <th class="lw-tm-contracts-cell">Khoản Mục</th>
                                <th class="lw-tm-contracts-cell">Mô Tả / Mặt Bằng</th>
                                <th class="lw-tm-contracts-cell lw-tm-th--right">Số Lượng</th>
                                <th class="lw-tm-contracts-cell lw-tm-th--right">Đơn Giá</th>
                                <th class="lw-tm-contracts-cell lw-tm-th--right">Thành Tiền (VNĐ)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($selectedDebitNote->details as $d)
                                <tr class="lw-tm-contracts-tr">
                                    <td class="lw-tm-contracts-cell"><strong>{{ $d->item_category }}</strong></td>
                                    <td class="lw-tm-contracts-cell">{{ $d->description }}</td>
                                    <td class="lw-tm-contracts-cell lw-tm-td--right">{{ number_format($d->quantity, 1) }} {{ $d->unit_name }}</td>
                                    <td class="lw-tm-contracts-cell lw-tm-td--right">{{ number_format($d->unit_price, 0, ',', '.') }} đ</td>
                                    <td class="lw-tm-contracts-cell lw-tm-td--right"><strong>{{ number_format($d->line_amount, 0, ',', '.') }} đ</strong></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="lw-tm-contracts-empty">Không có chi tiết khoản mục.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="lw-tp-dn-summary-wrap">
                        <div class="lw-tp-dn-summary-box">
                            <div class="lw-tp-dn-summary-row">
                                <span class="lw-tp-dn-summary-lbl">Tổng tiền trước thuế:</span>
                                <strong>{{ number_format($selectedDebitNote->sub_total_amount, 0, ',', '.') }} đ</strong>
                            </div>
                            <div class="lw-tp-dn-summary-row">
                                <span class="lw-tp-dn-summary-lbl">Thuế GTGT (VAT {{ $selectedDebitNote->vat_percent }}%):</span>
                                <strong>{{ number_format($selectedDebitNote->sub_total_amount * ($selectedDebitNote->vat_percent / 100), 0, ',', '.') }} đ</strong>
                            </div>
                            @if($selectedDebitNote->previous_debt_amount > 0)
                                <div class="lw-tp-dn-summary-row lw-tp-dn-summary-row--debt">
                                    <span>Nợ kỳ trước chuyển sang:</span>
                                    <strong>+{{ number_format($selectedDebitNote->previous_debt_amount, 0, ',', '.') }} đ</strong>
                                </div>
                            @endif
                            <div class="lw-tp-dn-summary-total">
                                <strong>Tổng Cộng Thanh Toán:</strong>
                                <strong>{{ number_format($selectedDebitNote->total_amount, 0, ',', '.') }} đ</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lw-tm-modal-foot">
                    <button wire:click="closeDebitModal" class="btn-mo-outline lw-tm-modal-btn">Đóng</button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL XEM CHI TIẾT & SƠ ĐỒ MẶT BẰNG VĂN PHÒNG KHÁCH THUÊ -->
    @if($showUnitModal && $selectedUnit)
        <div class="lw-tm-modal-backdrop lw-cm-modal-backdrop--unit">
            <div class="lw-tm-modal-box lw-cm-modal-box--unit">
                <div class="lw-cm-unit-head">
                    <h3 class="lw-cm-unit-title">
                        <i class="fa-solid fa-map-location-dot"></i> Mặt Bằng Văn Phòng: {{ $selectedUnit->unit_code }} (Tầng {{ $selectedUnit->floor_number }})
                    </h3>
                    <button wire:click="closeUnitModal" type="button" class="lw-cm-unit-close">&times;</button>
                </div>
                <div class="lw-cm-unit-body">
                    <div class="lw-fv-modal-grid">
                        <div class="lw-fv-info-card">
                            <div class="lw-fv-info-lbl">Tòa nhà:</div>
                            <div class="lw-fv-info-bld">{{ $selectedUnit->building?->name ?? 'Tòa nhà văn phòng' }}</div>
                            <div class="lw-fv-info-lbl lw-fv-info-lbl--mt">Diện tích mặt bằng:</div>
                            <div class="lw-fv-info-area">{{ number_format($selectedUnit->area_sqm, 1) }} m²</div>
                        </div>
                        <div class="lw-fv-info-card">
                            <div class="lw-fv-info-lbl">Mã sàn:</div>
                            <div class="lw-tp-unit-name-val">{{ $selectedUnit->unit_code }} - Tầng {{ $selectedUnit->floor_number }}</div>
                            <div class="lw-fv-info-lbl lw-fv-info-lbl--mt">Hiện trạng bàn giao:</div>
                            <div class="lw-fv-info-cond">
                                @if($selectedUnit->handover_condition === 'RAW') Trần sàn thô
                                @elseif($selectedUnit->handover_condition === 'BASIC') Hoàn thiện cơ bản
                                @elseif($selectedUnit->handover_condition === 'FULL_FURNISHED') Đầy đủ nội thất cao cấp
                                @else {{ $selectedUnit->handover_condition ?: 'Hoàn thiện tiêu chuẩn' }}
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Album ảnh & Sơ đồ mặt bằng -->
                    <div class="lw-fv-album-wrap">
                        <div class="lw-fv-album-title">
                            <i class="fa-solid fa-images"></i> Sơ Đồ Thiết Kế & Hình Ảnh Bàn Giao Văn Phòng:
                        </div>
                        @if($selectedUnit->images && $selectedUnit->images->count() > 0)
                            <div class="lw-fv-album-grid">
                                @foreach($selectedUnit->images as $img)
                                    <div class="lw-fv-album-card">
                                        <img src="{{ $img->image_url }}" alt="Ảnh mặt bằng {{ $selectedUnit->unit_code }}" class="lw-fv-album-img">
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="lw-fv-album-empty">
                                <i class="fa-regular fa-image lw-fv-album-empty-icon"></i>
                                Chưa có bản vẽ sơ đồ hoặc ảnh mặt bằng được tải lên cho gian phòng này.
                            </div>
                        @endif
                    </div>
                </div>
                <div class="lw-cm-unit-foot">
                    <button wire:click="closeUnitModal" type="button" class="btn-mo-outline lw-cm-unit-close-btn">Đóng</button>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL BẮT BUỘC ĐỔI MẬT KHẨU LẦN ĐẦU (FIRST-TIME LOGIN SECURITY) --}}
    @if($showForceChangeModal)
        <div class="lw-tm-modal-backdrop lw-tp-pwd-backdrop">
            <div class="lw-tp-pwd-box">
                <div class="lw-tp-pwd-head">
                    <div class="lw-tm-reset-head-left">
                        <span class="lw-tm-reset-icon-circle">
                            <i class="fa-solid fa-shield-halved"></i>
                        </span>
                        <div>
                            <h3 class="lw-crm-cred-title">Đổi Mật Khẩu Khởi Tạo Lần Đầu</h3>
                            <p class="lw-tp-pwd-sub">Bảo vệ an toàn tài khoản Cổng Khách Thuê</p>
                        </div>
                    </div>
                </div>

                <form wire:submit.prevent="updateInitialPassword" class="lw-tp-pwd-form">
                    <div class="lw-tp-pwd-warn">
                        <i class="fa-solid fa-lock"></i> <strong>Lưu ý bắt buộc:</strong> Tài khoản của Quý khách đang sử dụng mật khẩu khởi tạo ban đầu do Ban Quản Lý cấp. Vui lòng thiết lập mật khẩu cá nhân mới để kích hoạt đầy đủ quyền xem hợp đồng và hóa đơn cước.
                    </div>

                    @if($passwordFlashError)
                        <div class="lw-tp-pwd-err-box">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $passwordFlashError }}
                        </div>
                    @endif

                    <div class="lw-tm-form-row">
                        <label class="lw-tm-label">Mật Khẩu Khởi Tạo Hiện Tại: <span class="lw-tm-star">*</span></label>
                        <input type="password" wire:model="current_password" placeholder="Nhập mật khẩu BQL vừa cấp" class="lw-tp-pwd-input">
                        @error('current_password') <span class="lw-tm-err">{{ $message }}</span> @enderror
                    </div>

                    <div class="lw-tm-form-row">
                        <label class="lw-tm-label">Mật Khẩu Mới: <span class="lw-tm-star">*</span></label>
                        <input type="password" wire:model="new_password" placeholder="Tối thiểu 8 ký tự (chữ hoa, số, ký hiệu)" class="lw-tp-pwd-input">
                        @error('new_password') <span class="lw-tm-err">{{ $message }}</span> @enderror
                    </div>

                    <div class="lw-crm-field-mb20">
                        <label class="lw-tm-label">Xác Nhận Mật Khẩu Mới: <span class="lw-tm-star">*</span></label>
                        <input type="password" wire:model="new_password_confirmation" placeholder="Nhập lại mật khẩu mới" class="lw-tp-pwd-input">
                    </div>

                    <div class="lw-tm-reset-foot">
                        <button type="submit" class="btn-mo-primary lw-tp-pwd-submit">
                            <i class="fa-solid fa-check"></i> Lưu & Kích Hoạt Mật Khẩu Mới
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
