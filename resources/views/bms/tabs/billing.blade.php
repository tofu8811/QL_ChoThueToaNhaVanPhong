<!-- ==========================================================================
     TAB KẾ TOÁN & CÔNG NỢ TÒA NHÀ (ROLE 4: BQL & KẾ TOÁN)
     ĐÁP ỨNG NGHIỆP VỤ: NHẬP CHỈ SỐ ĐIỆN, NƯỚC, GỬI XE, XUẤT THÔNG BÁO CƯỚC,
     KIỂM TRA ỦY NHIỆM CHI (UNC) VÀ XÁC NHẬN TRẠNG THÁI THANH TOÁN
     ========================================================================== -->
<div id="tab-admin-billing" class="filament-tab-pane" style="display:none;">
  <div class="filament-page-header bms-page-header">
    <div>
      <h1 class="filament-page-title bms-page-title">Kế Toán, Nhập Chỉ Số Tiêu Thụ & Quản Lý Công Nợ Tòa Nhà</h1>
      <p class="bms-page-subtitle">Nhập chỉ số điện, nước, gửi xe hàng tháng để hệ thống tự động xuất thông báo phí (Debit Note); kiểm tra Ủy nhiệm chi và xác nhận thanh toán.</p>
    </div>
    <div class="bms-header-actions">
      <button class="btn-mo-outline bms-btn-white" onclick="window.location.reload()">
        <i class="fa-solid fa-arrows-rotate"></i> Làm mới
      </button>
      <button class="btn-mo-primary bms-btn-emerald" onclick="openRecordUtilitiesModal()">
        <i class="fa-solid fa-calculator"></i> Nhập chỉ số điện, nước & gửi xe
      </button>
    </div>
  </div>

  <!-- 4 KPI Cards Công nợ vận hành -->
  <div class="bms-kpi-grid">
    <div class="bms-kpi-card">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title">TỔNG PHẢI THU KỲ HIỆN TẠI</div>
          <div class="bms-kpi-icon bms-kpi-icon--blue"><i class="fa-solid fa-file-invoice-dollar"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number bms-kpi-number--slate">{{ number_format(($stats['billing_total'] ?? 0) / 1000000, 1, ',', '.') }} Tr</span>
          <span class="bms-kpi-pill bms-kpi-pill--blue">Kỳ hiện tại</span>
        </div>
      </div>
      <div class="bms-kpi-foot"><span>Tổng số thông báo phí:</span><strong>{{ count($recentDebitNotes ?? []) }} hóa đơn</strong></div>
    </div>

    <div class="bms-kpi-card">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title">ĐÃ THU & KHỚP ỦY NHIỆM CHI</div>
          <div class="bms-kpi-icon bms-kpi-icon--emerald"><i class="fa-solid fa-circle-check"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number bms-kpi-number--emerald">{{ number_format(($stats['billing_paid'] ?? 0) / 1000000, 1, ',', '.') }} Tr</span>
          <span class="bms-kpi-pill bms-kpi-pill--emerald">{{ $stats['billing_paid_count'] ?? 0 }} hóa đơn đã nộp</span>
        </div>
      </div>
      <div class="bms-kpi-foot"><span>Tỷ lệ thu hồi:</span><strong>{{ $stats['billing_paid_pct'] ?? 0 }}% tổng doanh thu</strong></div>
    </div>

    <div class="bms-kpi-card">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title">CÔNG NỢ CHỜ ĐỐI SOÁT</div>
          <div class="bms-kpi-icon bms-kpi-icon--amber"><i class="fa-solid fa-clock-rotate-left"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number bms-kpi-number--amber">{{ number_format(($stats['billing_pending'] ?? 0) / 1000000, 1, ',', '.') }} Tr</span>
          <span class="bms-kpi-pill bms-kpi-pill--amber">Chờ thanh toán / xác nhận</span>
        </div>
      </div>
      <div class="bms-kpi-foot"><span>Theo dõi kỳ thu:</span><strong>Hàng tháng</strong></div>
    </div>

    <div class="bms-kpi-card">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title">CÔNG NỢ QUÁ HẠN</div>
          <div class="bms-kpi-icon bms-kpi-icon--danger"><i class="fa-solid fa-triangle-exclamation"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number bms-kpi-number--danger">{{ number_format(($stats['billing_overdue'] ?? 0) / 1000000, 1, ',', '.') }} Tr</span>
          <span class="bms-kpi-pill bms-kpi-pill--danger">{{ $stats['billing_overdue_count'] ?? 0 }} hóa đơn trễ</span>
        </div>
      </div>
      <div class="bms-kpi-foot"><span>Cảnh báo kế toán:</span><strong>Cần đôn đốc thanh toán</strong></div>
    </div>
  </div>

  <!-- Bảng Thông Báo Phí & Danh Sách Đối Soát UNC -->
  <div class="filament-card bms-card-mt20">
    <div class="bms-card-head">
      <div>
        <h3 class="bms-card-title-row">
          <i class="fa-solid fa-receipt mo-icon-emerald"></i> Danh Sách Thông Báo Phí Hàng Tháng & Chứng Từ UNC Đối Soát
        </h3>
        <p class="bms-card-sub-row">Kiểm tra ảnh chụp Ủy nhiệm chi khách hàng tải lên và cập nhật trạng thái thanh toán.</p>
      </div>
    </div>

    <div class="table-responsive">
    <table class="mo-table">
      <thead>
        <tr>
          <th>Mã Thông Báo Phí</th>
          <th>Doanh Nghiệp & Tòa Nhà</th>
          <th>Kỳ Cước</th>
          <th>Tiền Thuê & Dịch Vụ</th>
          <th>Điện + Nước + Xe</th>
          <th>Tổng Phải Thu (VAT)</th>
          <th>Ủy Nhiệm Chi (UNC)</th>
          <th>Trạng Thái Thanh Toán</th>
          <th class="bms-th-right">Thao Tác</th>
        </tr>
      </thead>
      <tbody id="tbody-admin-billing">
        @forelse($recentDebitNotes ?? [] as $dn)
          @php
            $stRaw = $dn->status?->value ?? (string) $dn->status;
            $stBadge = 'warning';
            $stLabel = 'Chờ thanh toán';
            if ($stRaw === 'PAID') { $stBadge = 'success'; $stLabel = 'Đã thanh toán'; }
            elseif ($stRaw === 'PARTIALLY_PAID') { $stBadge = 'purple'; $stLabel = 'Thanh toán một phần'; }
            elseif ($stRaw === 'OVERDUE') { $stBadge = 'danger'; $stLabel = 'Quá hạn'; }
            elseif ($stRaw === 'CANCELLED') { $stBadge = 'secondary'; $stLabel = 'Đã hủy'; }

            $tenantName = $dn->tenant->company_name ?? 'Khách thuê';
            $bldName = $dn->building->name ?? 'Tòa nhà';
            $period = $dn->billing_period ?? ($dn->created_at ? $dn->created_at->format('m/Y') : '11/2026');
            $rentAmount = $dn->rent_amount ?? ($dn->total_amount * 0.9);
            $utilAmount = $dn->service_fee ?? ($dn->total_amount - $rentAmount);
            $totalAmount = (float) ($dn->total_amount ?? 0);
            $uncFile = $dn->proof_payment_url ? basename($dn->proof_payment_url) : ($stRaw === 'PAID' ? 'UNC_XacNhan.pdf' : null);
          @endphp
          <tr>
            <td><strong class="billing-dn-code">{{ $dn->debit_note_code }}</strong></td>
            <td>
              <strong>{{ $tenantName }}</strong>
              <div class="bms-sub-text">{{ $bldName }}</div>
            </td>
            <td><span class="badge-filament info">{{ $period }}</span></td>
            <td>{{ number_format($rentAmount, 0, ',', '.') }} đ</td>
            <td>{{ number_format($utilAmount, 0, ',', '.') }} đ</td>
            <td><strong class="billing-dn-total {{ $stRaw === 'PAID' ? 'billing-dn-total--paid' : '' }}">{{ number_format($totalAmount, 0, ',', '.') }} đ</strong></td>
            <td>
              @if($uncFile)
                <button class="btn-mo-outline billing-unc-btn" onclick="openReconcileUncModal('{{ $dn->debit_note_code }}', '{{ addslashes($tenantName) }}', '{{ number_format($totalAmount, 0, ',', '.') }} đ', '{{ $uncFile }}', '{{ $stRaw }}')">
                  <i class="fa-solid fa-paperclip"></i> {{ $uncFile }}
                </button>
              @else
                <span class="billing-unc-none"><em>Chưa có UNC</em></span>
              @endif
            </td>
            <td>
              <span class="badge-filament {{ $stBadge }}" id="badge-dn-status-{{ $dn->debit_note_code }}">{{ $stLabel }}</span>
            </td>
            <td class="bms-td-right">
              @if($stRaw !== 'PAID')
                <button class="btn-mo-primary billing-reconcile-btn" onclick="openReconcileUncModal('{{ $dn->debit_note_code }}', '{{ addslashes($tenantName) }}', '{{ number_format($totalAmount, 0, ',', '.') }} đ', '{{ $uncFile ?? 'UNC_' . $dn->debit_note_code . '.png' }}', '{{ $stRaw }}')">
                  <i class="fa-solid fa-check-double"></i> Đối soát UNC
                </button>
              @else
                <span class="badge-filament success"><i class="fa-solid fa-check"></i> Đã hoàn tất</span>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="9" class="bms-empty-cell">
              <i class="fa-solid fa-file-invoice bms-empty-icon"></i>
              Chưa có thông báo phí nào trong hệ thống.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
    </div>
  </div>
</div>

<!-- MODAL NHẬP CHỈ SỐ ĐIỆN, NƯỚC, GỬI XE (ROLE 4: BQL KẾ TOÁN) -->
<div id="modal-record-utilities" class="mo-modal mo-modal-overlay mo-modal-overlay--blur mo-modal-overlay--padded" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--620">
    <div class="mo-modal-head mo-modal-head--gradient-emerald">
      <h3 class="mo-modal-title"><i class="fa-solid fa-bolt"></i> Nhập Chỉ Số Điện, Nước & Gửi Xe Để Xuất Thông Báo Phí</h3>
      <button type="button" class="mo-modal-close-btn mo-modal-close-btn--22" onclick="closeModal('modal-record-utilities')">&times;</button>
    </div>
    <form id="form-record-utilities" onsubmit="handleCalculateUtilities(event)" class="mo-modal-body--20">
      <div class="billing-util-grid-top">
        <div class="form-field">
          <label class="mo-form-label--upper-block">KHÁCH THUÊ DOANH NGHIỆP <span class="mo-req">*</span></label>
          <select id="util-tenant" class="filament-input mo-input-full" onchange="moClearFieldError('util-tenant', 'err-util-tenant')">
            <option value="">-- Chọn khách thuê xuất cước --</option>
            @forelse($recentContracts ?? [] as $c)
              <option value="{{ $c->tenant?->company_name }}">{{ $c->tenant?->company_name ?? 'Khách thuê' }} - {{ $c->building?->name ?? 'Tòa nhà' }}</option>
            @empty
              <option value="">Chưa có khách thuê nào có hợp đồng trong hệ thống</option>
            @endforelse
          </select>
          <div class="field-error-slot" id="err-util-tenant"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label--upper-block">KỲ TÍNH CƯỚC (MM/YYYY) <span class="mo-req">*</span></label>
          <input type="text" id="util-month" class="filament-input mo-input-full" value="11/2026" placeholder="VD: 11/2026" oninput="moClearFieldError('util-month', 'err-util-month')">
          <div class="field-error-slot" id="err-util-month"></div>
        </div>
      </div>

      <!-- Chỉ số điện -->
      <div class="billing-util-box">
        <strong class="billing-util-box-title"><i class="fa-solid fa-plug mo-icon-primary"></i> 1. Tiêu Thụ Điện Năng (Đơn giá: 3.500 đ / kWh)</strong>
        <div class="billing-util-grid-3">
          <div class="form-field">
            <label class="billing-util-sublabel">Số đầu kỳ (kWh) <span class="mo-req">*</span></label>
            <input type="number" id="elec-start" class="filament-input" value="12450" min="0" oninput="moClearFieldError('elec-start', 'err-elec-start'); recalcUtilPreview()">
            <div class="field-error-slot" id="err-elec-start"></div>
          </div>
          <div class="form-field">
            <label class="billing-util-sublabel">Số cuối kỳ (kWh) <span class="mo-req">*</span></label>
            <input type="number" id="elec-end" class="filament-input" value="15700" min="0" oninput="moClearFieldError('elec-end', 'err-elec-end'); recalcUtilPreview()">
            <div class="field-error-slot" id="err-elec-end"></div>
          </div>
          <div class="form-field">
            <label class="billing-util-sublabel">Thành tiền điện (đ)</label>
            <input type="text" id="elec-total" class="filament-input billing-util-readonly" value="11.375.000 đ" readonly>
          </div>
        </div>
      </div>

      <!-- Chỉ số nước -->
      <div class="billing-util-box">
        <strong class="billing-util-box-title"><i class="fa-solid fa-droplet mo-icon-sky"></i> 2. Tiêu Thụ Nước Sinh Hoạt (Đơn giá: 18.000 đ / m³)</strong>
        <div class="billing-util-grid-3">
          <div class="form-field">
            <label class="billing-util-sublabel">Số khối đầu kỳ (m³) <span class="mo-req">*</span></label>
            <input type="number" id="water-start" class="filament-input" value="420" min="0" oninput="moClearFieldError('water-start', 'err-water-start'); recalcUtilPreview()">
            <div class="field-error-slot" id="err-water-start"></div>
          </div>
          <div class="form-field">
            <label class="billing-util-sublabel">Số khối cuối kỳ (m³) <span class="mo-req">*</span></label>
            <input type="number" id="water-end" class="filament-input" value="465" min="0" oninput="moClearFieldError('water-end', 'err-water-end'); recalcUtilPreview()">
            <div class="field-error-slot" id="err-water-end"></div>
          </div>
          <div class="form-field">
            <label class="billing-util-sublabel">Thành tiền nước (đ)</label>
            <input type="text" id="water-total" class="filament-input billing-util-readonly" value="810.000 đ" readonly>
          </div>
        </div>
      </div>

      <!-- Vé gửi xe -->
      <div class="billing-util-box billing-util-box--last">
        <strong class="billing-util-box-title"><i class="fa-solid fa-motorcycle mo-icon-amber-dark"></i> 3. Phí Trông Giữ Xe Hàng Tháng</strong>
        <div class="billing-util-grid-park">
          <div class="form-field">
            <label class="billing-util-sublabel">Số lượng Ô tô (2.2Tr/xe)</label>
            <input type="number" id="park-cars" class="filament-input" value="2" min="0" oninput="moClearFieldError('park-cars', 'err-park-cars'); recalcUtilPreview()">
            <div class="field-error-slot" id="err-park-cars"></div>
          </div>
          <div class="form-field">
            <label class="billing-util-sublabel">Số lượng Xe máy (180k/xe)</label>
            <input type="number" id="park-motos" class="filament-input" value="25" min="0" oninput="moClearFieldError('park-motos', 'err-park-motos'); recalcUtilPreview()">
            <div class="field-error-slot" id="err-park-motos"></div>
          </div>
          <div class="form-field">
            <label class="billing-util-sublabel">Tổng tiền gửi xe (đ)</label>
            <input type="text" id="park-total" class="filament-input billing-util-readonly" value="8.900.000 đ" readonly>
          </div>
        </div>
      </div>

      <div class="mo-modal-foot--10">
        <button type="button" class="btn-mo-outline" onclick="closeModal('modal-record-utilities')">Hủy</button>
        <button type="submit" id="btn-submit-util" class="btn-mo-primary bms-btn-emerald"><i class="fa-solid fa-paper-plane"></i> Tự Động Xuất Thông Báo Phí (Debit Note)</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL ĐỐI SOÁT ỦY NHIỆM CHI & DUYỆT THANH TOÁN (ROLE 4: BQL KẾ TOÁN) -->
<div id="modal-reconcile-unc" class="mo-modal mo-modal-overlay mo-modal-overlay--blur mo-modal-overlay--padded" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--560-border">
    <div class="mo-modal-head mo-modal-head--gradient-emerald-bright">
      <h3 class="mo-modal-title"><i class="fa-solid fa-stamp"></i> Đối Soát Ủy Nhiệm Chi & Cập Nhật Trạng Thái</h3>
      <button type="button" class="mo-modal-close-btn mo-modal-close-btn--22" onclick="closeModal('modal-reconcile-unc')">&times;</button>
    </div>
    <form onsubmit="handleSaveReconcileStatus(event)" class="mo-modal-body--20">
      <div class="mo-form-grid-2">
        <div>
          <label class="mo-form-label--upper-block">MÃ HÓA ĐƠN</label>
          <input type="text" id="rec-code" class="filament-input mo-input-readonly" readonly>
        </div>
        <div>
          <label class="mo-form-label--upper-block">SỐ TIỀN CẦN THANH TOÁN</label>
          <input type="text" id="rec-amount" class="filament-input billing-rec-amount" readonly>
        </div>
      </div>

      <div class="mo-form-group">
        <label class="mo-form-label--upper-block">DOANH NGHIỆP NỘP TIỀN</label>
        <input type="text" id="rec-company" class="filament-input billing-rec-company" readonly>
      </div>

      <!-- Ảnh xem thử UNC -->
      <div class="mo-form-group--md">
        <label class="mo-form-label--upper-block">ẢNH CHỨNG TỪ ỦY NHIỆM CHI (UNC) ĐÃ TẢI LÊN</label>
        <div class="billing-rec-preview">
          <div class="billing-rec-preview-left">
            <i class="fa-solid fa-file-image billing-rec-preview-icon"></i>
            <div>
              <strong class="billing-rec-file-name" id="rec-file-name">UNC_VNG_Nov2026.png</strong>
              <div class="billing-rec-file-meta">Ngân hàng chuyển: Vietcombank • Mã FT261117894562</div>
            </div>
          </div>
          <button type="button" class="btn-mo-outline billing-rec-zoom-btn" onclick="moNotify.info('Đang hiển thị bản phóng to hình ảnh Ủy Nhiệm Chi hợp lệ!', 'Chứng từ UNC')">Xem ảnh lớn</button>
        </div>
      </div>

      <!-- Lựa chọn trạng thái xác nhận theo yêu cầu -->
      <div class="mo-form-group--lg">
        <label class="billing-rec-label-block">XÁC NHẬN TRẠNG THÁI THANH TOÁN (ROLE 4)</label>
        <div class="billing-rec-radios">
          <label class="billing-rec-radio-item">
            <input type="radio" name="reconcile_status" value="PENDING" id="rad-status-pending">
            <span class="badge-filament warning">Chờ thanh toán</span> - Chưa khớp lệnh hoặc số dư chưa nổi
          </label>
          <label class="billing-rec-radio-item">
            <input type="radio" name="reconcile_status" value="PARTIAL" id="rad-status-partial">
            <span class="badge-filament purple badge-filament--purple">Thanh toán một phần</span> - Khách đã tạm ứng 50%
          </label>
          <label class="billing-rec-radio-item">
            <input type="radio" name="reconcile_status" value="PAID" id="rad-status-paid" checked>
            <span class="badge-filament success">Hoàn tất</span> - Đã khớp toàn bộ cước phí và xuất hóa đơn GTGT
          </label>
        </div>
      </div>

      <div class="mo-modal-foot--10">
        <button type="button" class="btn-mo-outline" onclick="closeModal('modal-reconcile-unc')">Đóng</button>
        <button type="submit" class="btn-mo-primary bms-btn-emerald"><i class="fa-solid fa-floppy-disk"></i> Lưu Xác Nhận Đối Soát</button>
      </div>
    </form>
  </div>
</div>
