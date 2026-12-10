        <!-- TAB 1: VĂN PHÒNG CỦA TÔI -->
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

