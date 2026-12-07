<div>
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

    <!-- MODAL 1: LẬP HỢP ĐỒNG MỚI (DRAFT / BOOKING) KÈM REALTIME OVERLAP CHECK -->
    @if($showCreateModal)
        <div class="lw-tm-modal-backdrop">
            <div class="lw-tm-modal-box lw-cm-modal-box--xl">
                <!-- Modal Header -->
                <div class="lw-tm-modal-head">
                    <h3 class="lw-tm-modal-title">
                        <i class="fa-solid fa-file-signature"></i> Khởi Tạo Hợp Đồng Thuê Văn Phòng
                    </h3>
                    <button wire:click="closeCreateModal" class="lw-tm-modal-close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="lw-tm-modal-body">
                    <!-- Overlap Warning Banner -->
                    @if($overlapWarning)
                        <div class="lw-cm-overlap-alert">
                            <i class="fa-solid fa-triangle-exclamation lw-cm-overlap-icon"></i>
                            <div><strong>Cảnh báo vi phạm:</strong> {{ $overlapWarning }}</div>
                        </div>
                    @endif

                    <div class="lw-cm-form-grid-2">
                        <!-- Loại Hợp Đồng -->
                        <div>
                            <label class="lw-tm-label">Loại Hợp Đồng:</label>
                            <select wire:model.live="createType" class="lw-tm-input">
                                <option value="DRAFT">Hợp Đồng Thuê Dự Thảo</option>
                                <option value="BOOKING">Hợp Đồng Đặt Cọc Giữ Chỗ (BOOKING / RESERVED)</option>
                            </select>
                        </div>

                        <!-- Số Hợp Đồng -->
                        <div>
                            <label class="lw-tm-label">Số Hợp Đồng (Mã Số):</label>
                            <input type="text" wire:model="contract_number" placeholder="Tự động sinh theo tòa nhà..." class="lw-tm-input">
                        </div>
                    </div>

                    <div class="lw-cm-form-grid-2">
                        <!-- Tòa Nhà -->
                        <div>
                            <label class="lw-tm-label">Tòa Nhà Văn Phòng: <span class="lw-tm-star">*</span></label>
                            <select wire:model.live="building_id" class="lw-tm-input">
                                <option value="">-- Chọn tòa nhà --</option>
                                @foreach($buildings as $b)
                                    <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->building_code }})</option>
                                @endforeach
                            </select>
                            @error('building_id') <span class="lw-tm-err">{{ $message }}</span> @enderror
                        </div>

                        <!-- Khách Thuê -->
                        <div>
                            <label class="lw-tm-label">Doanh Nghiệp Thuê: <span class="lw-tm-star">*</span></label>
                            <select wire:model="tenant_id" class="lw-tm-input">
                                <option value="">-- Chọn khách thuê --</option>
                                @foreach($tenants as $t)
                                    <option value="{{ $t->id }}">{{ $t->company_name }} ({{ $t->tax_code }})</option>
                                @endforeach
                            </select>
                            @error('tenant_id') <span class="lw-tm-err">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="lw-cm-form-grid-2">
                        <!-- Ngày bắt đầu -->
                        <div>
                            <label class="lw-tm-label">Ngày Bắt Đầu Thuê: <span class="lw-tm-star">*</span></label>
                            <input type="date" wire:model="start_date" class="lw-tm-input">
                            @error('start_date') <span class="lw-tm-err">{{ $message }}</span> @enderror
                        </div>

                        <!-- Ngày kết thúc -->
                        <div>
                            <label class="lw-tm-label">Ngày Kết Thúc Thuê: <span class="lw-tm-star">*</span></label>
                            <input type="date" wire:model="end_date" class="lw-tm-input">
                            @error('end_date') <span class="lw-tm-err">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Gán Mặt Bằng & Chống Trùng Lịch -->
                    <div class="lw-cm-units-box">
                        <div class="lw-cm-units-title">
                            <i class="fa-solid fa-layer-group lw-cm-units-title-icon"></i> Chọn Mặt Bằng & Kiểm Tra Trùng Lịch
                        </div>

                        @if(!$building_id)
                            <div class="lw-cm-units-hint">Vui lòng chọn Tòa nhà phía trên để tải danh sách các mặt bằng còn trống.</div>
                        @else
                            <div class="lw-cm-units-add-row">
                                <select wire:model="selectedUnitToAdd" class="lw-cm-units-select">
                                    <option value="">-- Chọn mặt bằng còn trống --</option>
                                    @foreach($availableUnitsInBuilding as $u)
                                        <option value="{{ $u->id }}">
                                            Tầng {{ $u->floor_number }} - {{ $u->unit_code }} ({{ $u->area_sqm }} m² - {{ number_format($u->base_rental_price ?: 0, 0, ',', '.') }} đ/m²)
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" wire:click="addUnit" class="btn-mo-primary lw-cm-units-add-btn">
                                    <i class="fa-solid fa-plus"></i> Thêm Vào HĐ
                                </button>
                            </div>
                        @endif

                        <!-- Bảng các mặt bằng đã chọn -->
                        @if(!empty($selectedUnits))
                            <table class="lw-cm-units-table">
                                <thead>
                                    <tr class="lw-tm-contracts-thead-tr">
                                        <th class="lw-tm-contracts-cell">Mã Sàn</th>
                                        <th class="lw-tm-contracts-cell">Tầng</th>
                                        <th class="lw-tm-contracts-cell">Diện Tích</th>
                                        <th class="lw-tm-contracts-cell">Đơn Giá Thuê (VNĐ/m²)</th>
                                        <th class="lw-tm-contracts-cell lw-tm-th--right">Xóa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($selectedUnits as $idx => $su)
                                        <tr class="lw-tm-contracts-tr">
                                            <td class="lw-tm-contracts-cell"><strong>{{ $su['unit_code'] }}</strong></td>
                                            <td class="lw-tm-contracts-cell">Tầng {{ $su['floor_number'] }}</td>
                                            <td class="lw-tm-contracts-cell">{{ $su['leased_area_sqm'] }} m²</td>
                                            <td class="lw-tm-contracts-cell">{{ number_format($su['agreed_rental_price_per_sqm'], 0, ',', '.') }} đ</td>
                                            <td class="lw-tm-contracts-cell lw-tm-td--right">
                                                <button type="button" wire:click="removeUnit({{ $idx }})" class="lw-cm-units-remove-btn">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                        @error('selectedUnits') <div class="lw-cm-units-err">{{ $message }}</div> @enderror
                    </div>

                    <!-- Tiền Cọc & Điều Khoản Thanh Toán -->
                    <div class="lw-cm-form-grid-3">
                        <div>
                            <label class="lw-tm-label">Tiền Cọc Thuê (VNĐ):</label>
                            <input type="number" wire:model="deposit_amount" class="lw-tm-input">
                        </div>
                        @if($createType === 'BOOKING')
                            <div>
                                <label class="lw-tm-label">Tiền Cọc Giữ Chỗ (VNĐ):</label>
                                <input type="number" wire:model="booking_deposit_amount" class="lw-tm-input">
                            </div>
                            <div>
                                <label class="lw-tm-label">Hạn Giữ Chỗ Đến:</label>
                                <input type="datetime-local" wire:model="reservation_expires_at" class="lw-tm-input">
                            </div>
                        @else
                            <div>
                                <label class="lw-tm-label">Kỳ Hạn Thanh Toán (Tháng):</label>
                                <input type="number" wire:model="payment_cycle_months" class="lw-tm-input">
                            </div>
                            <div>
                                <label class="lw-tm-label">Ngày Hạn Đóng Tiền Hàng Tháng:</label>
                                <input type="number" wire:model="payment_due_day" min="1" max="28" class="lw-tm-input">
                            </div>
                        @endif
                    </div>

                    <!-- Đính kèm file scan hợp đồng / ảnh hợp đồng (Supabase Private Storage) -->
                    <div class="lw-cm-upload-card">
                        <label class="lw-cm-upload-title">
                            <i class="fa-solid fa-file-shield lw-cm-sky-icon"></i> Đính Kèm File Scan / Ảnh Hợp Đồng (Private Bucket):
                        </label>
                        <input type="file" wire:model="newContractFiles" multiple accept="image/*,application/pdf" class="lw-cm-upload-input">
                        <div wire:loading wire:target="newContractFiles" class="lw-cm-upload-loading">
                            <i class="fa-solid fa-spinner fa-spin"></i> Đang tải tệp lên tạm thời...
                        </div>
                        <div class="lw-cm-upload-hint">
                            Hỗ trợ PDF, PNG, JPG. Tệp được mã hóa và bảo mật tại <strong>Supabase Private Storage</strong>, chỉ xem được qua Signed URL có thời hạn.
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="lw-tm-modal-foot">
                    <button wire:click="closeCreateModal" type="button" class="btn-mo-outline lw-tm-modal-btn">Hủy Bỏ</button>
                    <button wire:click="saveContract" wire:loading.attr="disabled" type="button" class="btn-mo-orange lw-tm-modal-btn--save">
                        <span wire:loading.remove wire:target="saveContract">
                            <i class="fa-solid fa-floppy-disk"></i> Lưu Hợp Đồng
                        </span>
                        <span wire:loading wire:target="saveContract">
                            <i class="fa-solid fa-spinner fa-spin"></i> Đang lưu...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 2: CHI TIẾT HỢP ĐỒNG -->
    @if($showDetailModal && $contractDetail)
        <div class="lw-tm-modal-backdrop">
            <div class="lw-tm-modal-box lw-tm-modal-box--lg">
                <div class="lw-tm-modal-head">
                    <div>
                        <h3 class="lw-tm-modal-title">
                            Chi Tiết Hợp Đồng: {{ $contractDetail->contract_number }}
                        </h3>
                        <div class="lw-tm-modal-sub">
                            Tòa nhà: {{ $contractDetail->building?->name }} | Bên thuê: {{ $contractDetail->tenant?->company_name }}
                        </div>
                    </div>
                    <div class="lw-cm-detail-head-actions">
                        <a href="{{ route('contracts.print', $contractDetail->id) }}" target="_blank" class="btn-mo-orange lw-cm-detail-pdf-btn" title="Mở trang in và Xuất PDF khổ A4">
                            <i class="fa-solid fa-file-pdf"></i> Xuất PDF
                        </a>
                        <button wire:click="closeDetailModal" class="lw-tm-modal-close">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>

                <div class="lw-tm-modal-body">
                    <!-- Overview Grid -->
                    <div class="lw-cm-overview-grid">
                        <div class="lw-cm-overview-box">
                            <div><strong>Đại diện pháp luật:</strong> {{ $contractDetail->tenant?->representative_name }}</div>
                            <div class="lw-cm-overview-row"><strong>Mã số thuế:</strong> {{ $contractDetail->tenant?->tax_code }}</div>
                            <div class="lw-cm-overview-row"><strong>Email nhận hóa đơn:</strong> {{ $contractDetail->tenant?->billing_email }}</div>
                            <div class="lw-cm-overview-row"><strong>Số điện thoại:</strong> {{ $contractDetail->tenant?->contact_phone }}</div>
                        </div>
                        <div class="lw-cm-overview-box">
                            <div><strong>Thời hạn thuê:</strong> {{ \Carbon\Carbon::parse($contractDetail->start_date)->format('d/m/Y') }} đến {{ \Carbon\Carbon::parse($contractDetail->end_date)->format('d/m/Y') }}</div>
                            <div class="lw-cm-overview-row"><strong>Tiền cọc thuê:</strong> <span class="lw-cm-overview-dep">{{ number_format($contractDetail->deposit_amount, 0, ',', '.') }} VNĐ</span></div>
                            <div class="lw-cm-overview-row"><strong>Kỳ thanh toán:</strong> {{ $contractDetail->payment_cycle_months }} tháng / lần (Hạn ngày {{ $contractDetail->payment_due_day }})</div>
                            <div class="lw-cm-overview-row"><strong>Trạng thái:</strong> <span class="badge-filament info">{{ $contractDetail->status }}</span></div>
                        </div>
                    </div>

                    <!-- Leased Units Table -->
                    <h4 class="lw-cm-sec-h4">Danh Sách Mặt Bằng Thuê (Sàn Văn Phòng):</h4>
                    <table class="lw-cm-detail-table">
                        <thead>
                            <tr class="lw-tm-contracts-thead-tr">
                                <th class="lw-tm-contracts-cell">Mã Sàn</th>
                                <th class="lw-tm-contracts-cell">Tên Sàn</th>
                                <th class="lw-tm-contracts-cell">Diện Tích</th>
                                <th class="lw-tm-contracts-cell">Giá Thuê Đã Chốt</th>
                                <th class="lw-tm-contracts-cell">Phí Quản Lý DV</th>
                                <th class="lw-tm-contracts-cell lw-tm-td--center">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($contractDetail->contractUnits as $cu)
                                <tr class="lw-tm-contracts-tr">
                                    <td class="lw-tm-contracts-cell"><strong>{{ $cu->unit?->unit_code }}</strong></td>
                                    <td class="lw-tm-contracts-cell">{{ $cu->unit?->name }} (Tầng {{ $cu->unit?->floor_number }})</td>
                                    <td class="lw-tm-contracts-cell">{{ number_format($cu->leased_area_sqm, 0) }} m²</td>
                                    <td class="lw-tm-contracts-cell">{{ number_format($cu->agreed_rental_price_per_sqm, 0, ',', '.') }} đ/m²</td>
                                    <td class="lw-tm-contracts-cell">{{ number_format($cu->agreed_service_fee_per_sqm, 0, ',', '.') }} đ/m²</td>
                                    <td class="lw-tm-contracts-cell lw-tm-td--center">
                                        @if($cu->unit_id)
                                            <button wire:click="viewUnitDetail('{{ $cu->unit_id }}')" type="button" class="btn-mo-outline lw-cm-unit-view-btn">
                                                <i class="fa-solid fa-eye"></i> Xem Mặt Bằng
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="lw-tm-contracts-empty">Không có mặt bằng nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Tài liệu & File scan hợp đồng (Supabase Private Storage) -->
                    <div class="lw-cm-scans-card">
                        <h4 class="lw-cm-scans-h4">
                            <i class="fa-solid fa-folder-closed lw-cm-sky-icon"></i> Tài Liệu & Bản Scan Hợp Đồng (Bảo Mật Private Bucket):
                        </h4>

                        <!-- Danh sách tệp đã tải lên -->
                        @if($contractDetail->images && $contractDetail->images->count() > 0)
                            <div class="lw-cm-scans-list">
                                @foreach($contractDetail->images as $img)
                                    <div class="lw-cm-scan-row">
                                        <div class="lw-cm-scan-left">
                                            <i class="fa-solid fa-file-pdf lw-cm-scan-pdf-icon"></i>
                                            <div>
                                                <div class="lw-cm-scan-name">
                                                    {{ $img->file_name ?? basename($img->image_url) }}
                                                </div>
                                                <div class="lw-cm-scan-meta">
                                                    Loại: <span class="badge-filament info lw-cm-scan-badge">{{ $img->document_type }}</span>
                                                    &bull; Đường dẫn: <code class="lw-cm-scan-path">{{ $img->image_url }}</code>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            @if(!empty($generatedSignedUrls[$img->id]))
                                                <a href="{{ $generatedSignedUrls[$img->id] }}" target="_blank" class="btn-mo-orange lw-cm-scan-link-btn">
                                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Mở File (10 phút)
                                                </a>
                                            @else
                                                <button type="button" wire:click="generateDownloadUrl({{ $img->id }})" class="btn-mo-primary lw-cm-scan-get-btn">
                                                    <i class="fa-solid fa-key"></i> Lấy Link Tải
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="lw-cm-scans-empty">
                                <i class="fa-regular fa-folder-open lw-cm-scans-empty-icon"></i>
                                Chưa có tệp scan hoặc ảnh hợp đồng nào được tải lên.
                            </div>
                        @endif

                        <!-- Form tải thêm tệp scan -->
                        <div class="lw-cm-scan-upload-bar">
                            <div class="lw-cm-scan-upload-file">
                                <label class="lw-cm-scan-upload-lbl">Thêm File Scan / Ảnh Mới:</label>
                                <input type="file" wire:model="uploadContractScans" multiple accept="image/*,application/pdf" class="lw-cm-scan-upload-input">
                            </div>
                            <div class="lw-cm-scan-upload-type">
                                <label class="lw-cm-scan-upload-lbl">Phân Loại Tài Liệu:</label>
                                <select wire:model="documentType" class="lw-cm-scan-upload-select">
                                    <option value="SIGNED_CONTRACT_SCAN">Bản Scan Hợp Đồng</option>
                                    <option value="HANDOVER_MINUTES">Biên Bản Bàn Giao</option>
                                    <option value="ANNEX">Phụ Lục Hợp Đồng</option>
                                </select>
                            </div>
                            <div>
                                <button type="button" wire:click="uploadScans" class="btn-mo-orange lw-cm-scan-upload-btn">
                                    <i class="fa-solid fa-cloud-arrow-up"></i> Tải Lên Supabase
                                </button>
                            </div>
                        </div>
                        <div wire:loading wire:target="uploadContractScans" class="lw-cm-scan-upload-loading">
                            <i class="fa-solid fa-spinner fa-spin"></i> Đang tải tệp lên... Vui lòng đợi!
                        </div>
                    </div>
                </div>

                <div class="lw-tm-modal-foot">
                    <button wire:click="closeDetailModal" class="btn-mo-outline lw-tm-modal-btn">Đóng</button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL XEM CHI TIẾT SÀN / ẢNH MẶT BẰNG TRONG HỢP ĐỒNG -->
    @if($showUnitDetailModal && $selectedUnitDetail)
        <div class="lw-tm-modal-backdrop lw-cm-modal-backdrop--unit">
            <div class="lw-tm-modal-box lw-cm-modal-box--unit">
                <div class="lw-cm-unit-head">
                    <h3 class="lw-cm-unit-title">
                        <i class="fa-solid fa-layer-group"></i> Chi Tiết Mặt Bằng: {{ $selectedUnitDetail->unit_code }} (Tầng {{ $selectedUnitDetail->floor_number }})
                    </h3>
                    <button wire:click="closeUnitDetailModal" type="button" class="lw-cm-unit-close">&times;</button>
                </div>
                <div class="lw-cm-unit-body">
                    <div class="lw-fv-modal-grid">
                        <div class="lw-fv-info-card">
                            <div class="lw-fv-info-lbl">Tòa nhà:</div>
                            <div class="lw-fv-info-bld">{{ $selectedUnitDetail->building?->name ?? 'Tòa nhà văn phòng' }}</div>
                            <div class="lw-fv-info-lbl lw-fv-info-lbl--mt">Diện tích thông thủy:</div>
                            <div class="lw-fv-info-area">{{ number_format($selectedUnitDetail->area_sqm, 1) }} m²</div>
                        </div>
                        <div class="lw-fv-info-card">
                            <div class="lw-fv-info-lbl">Giá niêm yết gốc:</div>
                            <div class="lw-fv-info-price">{{ number_format($selectedUnitDetail->base_rental_price ?: 0, 0, ',', '.') }} đ/m²</div>
                            <div class="lw-fv-info-lbl lw-fv-info-lbl--mt">Hiện trạng bàn giao:</div>
                            <div class="lw-fv-info-cond">
                                @if($selectedUnitDetail->handover_condition === 'RAW') Trần sàn thô
                                @elseif($selectedUnitDetail->handover_condition === 'BASIC') Hoàn thiện cơ bản
                                @elseif($selectedUnitDetail->handover_condition === 'FULL_FURNISHED') Đầy đủ nội thất cao cấp
                                @else {{ $selectedUnitDetail->handover_condition ?: 'Hoàn thiện tiêu chuẩn' }}
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Album ảnh & Sơ đồ mặt bằng -->
                    <div class="lw-fv-album-wrap">
                        <div class="lw-fv-album-title">
                            <i class="fa-solid fa-images"></i> Album Ảnh Thực Tế & Sơ Đồ Thiết Kế Mặt Bằng:
                        </div>
                        @if($selectedUnitDetail->images && $selectedUnitDetail->images->count() > 0)
                            <div class="lw-fv-album-grid">
                                @foreach($selectedUnitDetail->images as $img)
                                    <div class="lw-fv-album-card">
                                        <img src="{{ $img->image_url }}" alt="Ảnh mặt bằng {{ $selectedUnitDetail->unit_code }}" class="lw-fv-album-img">
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="lw-fv-album-empty">
                                <i class="fa-regular fa-image lw-fv-album-empty-icon"></i>
                                Chưa có ảnh thực tế hoặc bản vẽ sơ đồ được tải lên cho mặt bằng này.
                            </div>
                        @endif
                    </div>
                </div>
                <div class="lw-cm-unit-foot">
                    <button wire:click="closeUnitDetailModal" type="button" class="btn-mo-outline lw-cm-unit-close-btn">Đóng</button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 3: GIA HẠN HỢP ĐỒNG (RENEW) -->
    @if($showRenewModal && $renewContract)
        <div class="lw-tm-modal-backdrop">
            <div class="lw-tm-modal-box lw-cm-modal-box--sm">
                <div class="lw-tm-modal-head">
                    <h3 class="lw-cm-sm-title">
                        <i class="fa-solid fa-arrows-rotate"></i> Lập Phụ Lục Gia Hạn Hợp Đồng
                    </h3>
                    <button wire:click="closeRenewModal" class="lw-tm-modal-close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="lw-cm-sm-body">
                    <p class="lw-cm-sm-desc">
                        Gia hạn hợp đồng số <strong>{{ $renewContract->contract_number }}</strong> của đối tác <strong>{{ $renewContract->tenant?->company_name }}</strong>.
                    </p>

                    <div class="lw-tm-form-row">
                        <label class="lw-tm-label">Số HĐ Phụ Lục Mới:</label>
                        <input type="text" wire:model="renew_contract_number" class="lw-tm-input">
                    </div>

                    <div class="lw-tm-form-row">
                        <label class="lw-tm-label">Ngày Hết Hạn Chu Kỳ Mới: <span class="lw-tm-star">*</span></label>
                        <input type="date" wire:model="new_end_date" class="lw-tm-input">
                        @error('new_end_date') <span class="lw-tm-err">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="lw-cm-sm-foot">
                    <button wire:click="closeRenewModal" class="btn-mo-outline lw-cm-sm-btn">Hủy</button>
                    <button wire:click="confirmRenew" wire:loading.attr="disabled" class="btn-mo-primary lw-cm-sm-btn--save">
                        <span wire:loading.remove wire:target="confirmRenew">
                            <i class="fa-solid fa-check"></i> Xác Nhận Gia Hạn
                        </span>
                        <span wire:loading wire:target="confirmRenew">
                            <i class="fa-solid fa-spinner fa-spin"></i> Đang xử lý...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 4: THANH LÝ HỢP ĐỒNG (TERMINATE) -->
    @if($showTerminateModal && $terminateContract)
        <div class="lw-tm-modal-backdrop">
            <div class="lw-tm-modal-box lw-cm-modal-box--md">
                <div class="lw-tm-modal-head">
                    <h3 class="lw-cm-sm-title lw-cm-sm-title--danger">
                        <i class="fa-solid fa-file-excel"></i> Thanh Lý Hợp Đồng & Hoàn Trả Mặt Bằng
                    </h3>
                    <button wire:click="closeTerminateModal" class="lw-tm-modal-close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="lw-cm-sm-body">
                    <div class="lw-cm-term-warn">
                        Hợp đồng: <strong>{{ $terminateContract->contract_number }}</strong>. Tổng cọc ban đầu: <strong>{{ number_format($maxDepositAllowed, 0, ',', '.') }} VNĐ</strong>.
                        Sau khi hoàn tất thanh lý, toàn bộ mặt bằng thuê sẽ được tự động giải phóng về trạng thái <strong>TRỐNG (AVAILABLE)</strong>.
                    </div>

                    <div class="lw-tm-form-row">
                        <label class="lw-tm-label">Ngày Thanh Lý Nghiệm Thu: <span class="lw-tm-star">*</span></label>
                        <input type="date" wire:model="terminated_at" class="lw-tm-input">
                    </div>

                    <div class="lw-cm-term-grid">
                        <div>
                            <label class="lw-tm-label">Tiền Cọc Hoàn Trả (VNĐ):</label>
                            <input type="number" wire:model="refund_deposit_amount" class="lw-tm-input">
                        </div>
                        <div>
                            <label class="lw-tm-label">Tiền Phạt / Khấu Trừ (VNĐ):</label>
                            <input type="number" wire:model="penalty_deposit_amount" class="lw-tm-input">
                        </div>
                    </div>

                    <div class="lw-tm-form-row">
                        <label class="lw-tm-label">Lý Do Thanh Lý & Ghi Chú: <span class="lw-tm-star">*</span></label>
                        <textarea wire:model="termination_note" rows="3" placeholder="Nhập lý do thanh lý, tình trạng bàn giao mặt bằng..." class="lw-tm-input"></textarea>
                        @error('termination_note') <span class="lw-tm-err">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="lw-cm-sm-foot">
                    <button wire:click="closeTerminateModal" class="btn-mo-outline lw-cm-sm-btn">Hủy</button>
                    <button wire:click="confirmTerminate" wire:loading.attr="disabled" class="btn-mo-primary lw-cm-sm-btn--danger">
                        <span wire:loading.remove wire:target="confirmTerminate">
                            <i class="fa-solid fa-triangle-exclamation"></i> Xác Nhận Thanh Lý
                        </span>
                        <span wire:loading wire:target="confirmTerminate">
                            <i class="fa-solid fa-spinner fa-spin"></i> Đang xử lý...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL BÀN GIAO TÀI KHOẢN KHÁCH THUÊ LẦN ĐẦU (ONE-TIME CREDENTIAL REVEAL) --}}
    @if($showCredentialModal && !empty($issuedCredentials))
        <div class="lw-tm-modal-backdrop lw-cm-modal-backdrop--cred">
            <div class="lw-tm-modal-box lw-cm-modal-box--cred"
                 x-data="{
                    copied: false,
                    copiedPass: false,
                    copyTemplate() {
                        const text = `Kính gửi Quý Doanh nghiệp {{ $issuedCredentials['company_name'] ?? '' }},\n\nHợp đồng thuê văn phòng số {{ $issuedCredentials['contract_number'] ?? '' }} tại {{ $issuedCredentials['building_name'] ?? 'Tòa nhà' }} đã được ký duyệt chính thức.\n\nThông tin tài khoản Cổng Khách Thuê (Tenant Portal):\n- Đường dẫn đăng nhập: {{ route('tenant-portal.page') }}\n- Email đăng nhập: {{ $issuedCredentials['login_email'] ?? '' }}\n- Mã khách thuê: {{ $issuedCredentials['tenant_code'] ?? '' }}\n- Mật khẩu khởi tạo: {{ $issuedCredentials['password'] ?? '' }}\n\n(Lưu ý bảo mật: Quý khách vui lòng đổi mật khẩu mới ngay trong lần đầu tiên đăng nhập).\n\nTrân trọng,\nBan Quản Lý Tòa Nhà`;
                        navigator.clipboard.writeText(text).then(() => {
                            this.copied = true;
                            setTimeout(() => this.copied = false, 3000);
                        });
                    },
                    copyPasswordOnly() {
                        navigator.clipboard.writeText('{{ $issuedCredentials['password'] ?? '' }}').then(() => {
                            this.copiedPass = true;
                            setTimeout(() => this.copiedPass = false, 2500);
                        });
                    }
                 }">
                <div class="lw-cm-cred-head">
                    <div class="lw-tm-reset-head-left">
                        <span class="lw-cm-cred-icon">
                            <i class="fa-solid fa-key"></i>
                        </span>
                        <div>
                            <h3 class="lw-cm-cred-title">Hợp Đồng Đã Ký & Kích Hoạt Tài Khoản Khách Thuê</h3>
                            <p class="lw-crm-cred-sub">Bàn giao tài khoản Cổng Khách Thuê (Tenant Portal)</p>
                        </div>
                    </div>
                    <button wire:click="closeCredentialModal" class="lw-tm-reset-close">&times;</button>
                </div>

                <div class="lw-cm-cred-body">
                    <div class="lw-cm-cred-queue-box">
                        <i class="fa-solid fa-paper-plane lw-cm-cred-plane-icon"></i>
                        <div class="lw-cm-cred-queue-text">
                            Hệ thống đã tự động đẩy tác vụ gửi email bàn giao tài khoản vào <strong>Laravel Queue</strong> tới hòm thư:
                            <strong>{{ $issuedCredentials['login_email'] ?? '' }}</strong>
                            @if(!empty($issuedCredentials['billing_email']) && $issuedCredentials['billing_email'] !== $issuedCredentials['login_email'])
                                và CC: <strong>{{ $issuedCredentials['billing_email'] }}</strong>
                            @endif
                        </div>
                    </div>

                    <div class="lw-tm-reset-pwd-card">
                        <div class="lw-cm-cred-row">
                            <span class="lw-crm-cred-lbl">Doanh nghiệp:</span>
                            <span class="lw-crm-cred-val">{{ $issuedCredentials['company_name'] ?? '---' }}</span>
                        </div>

                        <div class="lw-cm-cred-row">
                            <span class="lw-crm-cred-lbl">Mã khách thuê:</span>
                            <span class="lw-cm-cred-code-pill">
                                {{ $issuedCredentials['tenant_code'] ?? '---' }}
                            </span>
                        </div>

                        <div class="lw-cm-cred-row">
                            <span class="lw-crm-cred-lbl">Email đăng nhập:</span>
                            <span class="lw-cm-cred-email">{{ $issuedCredentials['login_email'] ?? '---' }}</span>
                        </div>

                        <div class="lw-cm-cred-row lw-cm-cred-row--pwd">
                            <span class="lw-crm-cred-pwd-lbl">Mật khẩu cấp lần đầu:</span>
                            <div class="lw-cm-cred-pwd-row">
                                <span class="lw-cm-cred-pwd-val">
                                    {{ $issuedCredentials['password'] ?? '---' }}
                                </span>
                                <button type="button" @click="copyPasswordOnly()" class="lw-cm-cred-copy-pwd">
                                    <i :class="copiedPass ? 'fa-solid fa-check text-green-600' : 'fa-regular fa-copy'"></i>
                                    <span x-text="copiedPass ? 'Đã sao chép!' : 'Chép mật khẩu'"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="lw-crm-cred-warn">
                        <i class="fa-solid fa-shield-halved"></i> <strong>Lưu ý an ninh:</strong> Mật khẩu này <strong>chỉ hiển thị 1 lần duy nhất</strong> tại màn hình này và đã được băm bảo mật trong CSDL. Khách thuê sẽ được hệ thống yêu cầu đổi mật khẩu mới ngay trong lần đầu đăng nhập.
                    </div>
                </div>

                <div class="lw-cm-cred-foot">
                    <button type="button" @click="copyTemplate()" class="btn-mo-outline lw-cm-cred-copy-tpl">
                        <i :class="copied ? 'fa-solid fa-check text-green-600' : 'fa-solid fa-clipboard-list'"></i>
                        <span x-text="copied ? '✓ Đã sao chép mẫu bàn giao Zalo/Email!' : '📋 Sao Chép Tin Nhắn Bàn Giao Mẫu'"></span>
                    </button>

                    <button type="button" wire:click="closeCredentialModal" class="btn-mo-primary lw-cm-cred-done-btn">
                        <i class="fa-solid fa-check"></i> Đã Lưu & Đóng Cửa Sổ
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
