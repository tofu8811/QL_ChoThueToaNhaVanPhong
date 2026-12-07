<!-- MODAL 5: GIA HẠN HỢP ĐỒNG (POST /api/v1/admin/contracts/{id}/renew) -->
<div id="modal-renew-contract" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--md">
    <div class="mo-modal-head mo-modal-head--compact mo-modal-head--sky-solid">
      <h3 class="mo-modal-title--sm"><i class="fa-solid fa-calendar-plus"></i> Lập Phụ Lục Gia Hạn Hợp Đồng</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeRenewContractModal()">&times;</button>
    </div>
    <div class="mo-modal-body--18">
      <p class="lead-modal-desc">
        Hợp đồng <strong id="renew-contract-code" class="lead-modal-strong"></strong> hiện hết hạn ngày: <span id="renew-current-end-date" class="contract-renew-date"></span>
      </p>
      <div class="form-field mo-form-group">
        <label class="mo-form-label--plain">Ngày Kết Thúc Thuê Mới <span class="mo-req">*</span></label>
        <input type="date" id="renew-new-end-date" class="filament-input-sm" required>
      </div>
      <div class="form-field mo-form-group">
        <label class="mo-form-label--plain">Đơn Giá Thuê Mới Điều Chỉnh ($/tháng - Bỏ trống nếu giữ nguyên)</label>
        <input type="number" step="0.01" id="renew-new-rent" class="filament-input-sm" placeholder="VD: 4800">
      </div>
      <div class="form-field mo-form-group--lg">
        <label class="mo-form-label--plain">Lý Do / Ghi Chú Phụ Lục Gia Hạn</label>
        <textarea id="renew-notes" rows="3" class="filament-input-sm contract-textarea-resize" placeholder="Gia hạn thêm 2 năm theo thỏa thuận..."></textarea>
      </div>
      <div class="mo-modal-foot">
        <button type="button" class="btn-mo-outline" onclick="closeRenewContractModal()">Hủy</button>
        <button type="button" id="btn-submit-renew-contract" class="btn-mo-primary contract-btn-sky" onclick="submitRenewContract()"><i class="fa-solid fa-check"></i> Xác Nhận Gia Hạn</button>
      </div>
    </div>
  </div>
</div>

