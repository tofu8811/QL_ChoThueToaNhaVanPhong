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
