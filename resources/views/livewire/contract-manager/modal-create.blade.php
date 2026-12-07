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

