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

