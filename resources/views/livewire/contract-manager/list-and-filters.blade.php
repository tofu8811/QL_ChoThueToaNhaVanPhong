    <!-- Header & Action Bar -->
    <div class="filament-page-header lw-tm-header">
        <div>
            <div class="filament-breadcrumbs lw-tm-breadcrumbs">
                Ban Quản Lý & Pháp Lý / Quản Lý Hợp Đồng Thuê
            </div>
            <h1 class="filament-page-title lw-tm-title">
                <i class="fa-solid fa-file-contract"></i> Quản Lý Hợp Đồng & Chống Trùng Lịch Sàn
            </h1>
        </div>
        <div class="lw-cm-header-actions">
            <button wire:click="openCreateModal" class="btn-mo-orange lw-tm-add-btn">
                <i class="fa-solid fa-file-circle-plus"></i> Lập Hợp Đồng Mới
            </button>
        </div>
    </div>

    <!-- Flash Alert -->
    @if ($flashMessage)
        @php
            $flashVariant = $flashType === 'success' ? 'lw-tm-flash--success' : ($flashType === 'warning' ? 'lw-tm-flash--warning' : 'lw-tm-flash--error');
        @endphp
        <div class="lw-tm-flash {{ $flashVariant }}">
            <div class="lw-tm-flash-body">
                <i class="fa-solid {{ $flashType === 'success' ? 'fa-circle-check' : ($flashType === 'warning' ? 'fa-triangle-exclamation' : 'fa-circle-exclamation') }}"></i>
                <span>{{ $flashMessage }}</span>
            </div>
            <button wire:click="$set('flashMessage', null)" class="lw-tm-flash-close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    <!-- Filter Bar -->
    <div class="filament-card lw-tm-filter-card">
        <div class="lw-cm-filter-grid">
            <!-- Search Keyword -->
            <div>
                <label class="lw-tm-filter-label">Tìm kiếm (Số HĐ, Công ty, MST):</label>
                <div class="lw-tm-search-row">
                    <div class="lw-tm-search-box">
                        <i class="fa-solid fa-magnifying-glass lw-tm-search-icon"></i>
                        <input type="text" wire:model="searchKeyword" wire:keydown.enter="$refresh" placeholder="Nhập từ khóa tra cứu..." class="lw-tm-search-input">
                        @if(!empty($searchKeyword))
                            <button type="button" wire:click="$set('searchKeyword', '')" class="lw-tm-search-clear" title="Xóa tìm kiếm">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        @endif
                    </div>
                    <button type="button" wire:click="$refresh" class="lw-tm-search-btn">
                        <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
                    </button>
                </div>
            </div>

            <!-- Filter Building -->
            <div>
                <label class="lw-tm-filter-label">Tòa nhà:</label>
                <select wire:model.live="selectedBuildingId" class="lw-tm-select">
                    <option value="all">Tất cả tòa nhà</option>
                    @foreach($buildings as $b)
                        <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->building_code }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Tenant -->
            <div>
                <label class="lw-tm-filter-label">Khách thuê:</label>
                <select wire:model.live="selectedTenantId" class="lw-tm-select">
                    <option value="all">Tất cả khách thuê</option>
                    @foreach($tenants as $t)
                        <option value="{{ $t->id }}">{{ $t->company_name }} ({{ $t->tax_code }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status -->
            <div>
                <label class="lw-tm-filter-label">Trạng thái:</label>
                <select wire:model.live="selectedStatus" class="lw-tm-select">
                    <option value="all">Tất cả trạng thái</option>
                    <option value="DRAFT">Dự thảo</option>
                    <option value="RESERVED">RESERVED (Giữ chỗ)</option>
                    <option value="ACTIVE">ACTIVE (Đang hiệu lực)</option>
                    <option value="EXPIRING_SOON">EXPIRING_SOON (Sắp hết hạn)</option>
                    <option value="EXPIRED">EXPIRED (Hết hạn)</option>
                    <option value="TERMINATED">TERMINATED (Đã thanh lý)</option>
                    <option value="RENEWED">RENEWED (Đã gia hạn)</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Contracts Table -->
    <div class="filament-card lw-tm-table-card">
        <div class="lw-tm-table-scroll">
            <table class="mo-table lw-tm-table">
                <thead>
                    <tr class="lw-tm-thead-tr">
                        <th class="lw-tm-th">Số Hợp Đồng</th>
                        <th class="lw-tm-th">Khách Hàng (Bên Thuê)</th>
                        <th class="lw-tm-th">Tòa Nhà & Sàn Thuê</th>
                        <th class="lw-tm-th">Diện Tích</th>
                        <th class="lw-tm-th">Tiền Cọc (Ký Quỹ)</th>
                        <th class="lw-tm-th">Thời Hạn Thuê</th>
                        <th class="lw-tm-th">Trạng Thái</th>
                        <th class="lw-tm-th lw-tm-th--right">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contracts as $c)
                        @php
                            $stVal = is_object($c->status) ? ($c->status->value ?? 'DRAFT') : $c->status;
                            $stLabel = \App\Enums\ContractStatus::tryFrom((string) $stVal)?->label() ?? $stVal;
                            $badgeClass = match($stVal) {
                                'ACTIVE' => 'success',
                                'RESERVED' => 'info',
                                'EXPIRING_SOON' => 'warning',
                                'TERMINATED' => 'danger',
                                'RENEWED' => 'info',
                                default => 'warning',
                            };
                        @endphp
                        <tr class="lw-tm-tr">
                            <td class="lw-tm-td">
                                <strong class="lw-tm-code">{{ $c->contract_number }}</strong>
                                @if($c->parent_contract_id)
                                    <div class="lw-cm-sub">
                                        <i class="fa-solid fa-arrows-split-up-and-left"></i> Phụ lục gia hạn
                                    </div>
                                @endif
                            </td>
                            <td class="lw-tm-td">
                                <div class="lw-cm-tenant-name">{{ $c->tenant?->company_name ?? 'Khách thuê doanh nghiệp' }}</div>
                                <div class="lw-tm-sub">MST: {{ $c->tenant?->tax_code ?? 'N/A' }}</div>
                            </td>
                            <td class="lw-tm-td">
                                <div class="lw-cm-bld-name">{{ $c->building?->name ?? 'Tòa nhà' }}</div>
                                <div class="lw-tm-sub">
                                    @php
                                        $unitNames = $c->units->pluck('unit_code')->toArray();
                                    @endphp
                                    {{ !empty($unitNames) ? implode(', ', $unitNames) : 'Chưa gán phòng' }}
                                </div>
                            </td>
                            <td class="lw-tm-td">
                                <strong>{{ number_format($c->total_leased_area_sqm ?? 0, 0, ',', '.') }}</strong> m²
                            </td>
                            <td class="lw-tm-td">
                                <strong class="lw-cm-deposit-val">{{ number_format($c->deposit_amount ?? 0, 0, ',', '.') }} đ</strong>
                            </td>
                            <td class="lw-tm-td lw-cm-period-td">
                                <div>{{ $c->start_date ? \Carbon\Carbon::parse($c->start_date)->format('d/m/Y') : '-' }}</div>
                                <div class="lw-cm-period-end">đến {{ $c->end_date ? \Carbon\Carbon::parse($c->end_date)->format('d/m/Y') : '-' }}</div>
                            </td>
                            <td class="lw-tm-td">
                                <span class="badge-filament {{ $badgeClass }} lw-tm-status-badge">
                                    {{ $stLabel }}
                                </span>
                            </td>
                            <td class="lw-tm-td lw-tm-td--right">
                                <div class="lw-tm-actions">
                                    <!-- Xuất PDF hợp đồng chuẩn -->
                                    <a href="{{ route('contracts.print', $c->id) }}" target="_blank" class="btn-mo-outline lw-cm-pdf-btn" title="Xuất PDF Hợp Đồng">
                                        <i class="fa-solid fa-file-pdf"></i> Xuất PDF
                                    </a>

                                    <!-- Xem chi tiết -->
                                    <button wire:click="openDetailModal('{{ $c->id }}')" class="btn-mo-outline lw-tm-act-btn" title="Xem chi tiết">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>

                                    <!-- Ký duyệt (Nếu là DRAFT hoặc RESERVED) -->
                                    @if(in_array($stVal, ['DRAFT', 'RESERVED']))
                                        <button wire:click="signContract('{{ $c->id }}')" 
                                            wire:confirm="Bạn có chắc chắn muốn KÝ DUYỆT và KÍCH HOẠT hợp đồng này? Mặt bằng sẽ chuyển sang trạng thái ĐÃ THUÊ."
                                            wire:loading.attr="disabled"
                                            wire:target="signContract('{{ $c->id }}')"
                                            class="btn-mo-primary lw-cm-sign-btn" title="Ký duyệt Hợp đồng">
                                            <span wire:loading.remove wire:target="signContract('{{ $c->id }}')">
                                                <i class="fa-solid fa-signature"></i> Ký
                                            </span>
                                            <span wire:loading wire:target="signContract('{{ $c->id }}')">
                                                <i class="fa-solid fa-spinner fa-spin"></i> Đang ký...
                                            </span>
                                        </button>
                                    @endif

                                    <!-- Gia hạn (Nếu là ACTIVE hoặc EXPIRING_SOON) -->
                                    @if(in_array($stVal, ['ACTIVE', 'EXPIRING_SOON']))
                                        <button wire:click="openRenewModal('{{ $c->id }}')" class="btn-mo-outline lw-tm-act-btn lw-tm-act-btn--edit" title="Gia hạn hợp đồng">
                                            <i class="fa-solid fa-arrows-rotate"></i>
                                        </button>
                                        <button wire:click="openTerminateModal('{{ $c->id }}')" class="btn-mo-outline lw-tm-act-btn lw-tm-act-btn--lock" title="Thanh lý hợp đồng">
                                            <i class="fa-solid fa-file-excel"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="lw-tm-empty-td">
                                <i class="fa-solid fa-file-circle-xmark lw-tm-empty-icon"></i>
                                <span class="lw-tm-empty-text">Không tìm thấy hợp đồng nào phù hợp bộ lọc.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($contracts->hasPages())
            <div class="lw-tm-pagination">
                {{ $contracts->links() }}
            </div>
        @endif
    </div>

