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

