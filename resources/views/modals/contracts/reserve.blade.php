<!-- MODAL 2: GIỮ CHỖ SÀN (POST /api/v1/admin/contracts/reserve) -->
<div id="modal-reserve-contract" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--520">
    <div class="mo-modal-head mo-modal-head--compact mo-modal-head--amber-solid">
      <h3 class="mo-modal-title--sm"><i class="fa-solid fa-hourglass-half"></i> Đặt Cọc Giữ Chỗ Sàn Văn Phòng</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeReserveContractModal()">&times;</button>
    </div>
    <form id="form-reserve-contract" onsubmit="submitReserveContract(event)" class="mo-modal-body--18">
      <div class="form-field mo-form-group">
        <label class="mo-form-label--plain">Khách Hàng Đặt Cọc Giữ Chỗ <span class="mo-req">*</span></label>
        <select id="reserve-tenant-select" class="filament-input-sm" required></select>
      </div>
      <div class="form-field mo-form-group">
        <label class="mo-form-label--plain">Tòa Nhà Văn Phòng <span class="mo-req">*</span></label>
        <select id="reserve-building-select" class="filament-input-sm" required></select>
      </div>
      <div class="mo-form-grid-2">
        <div class="form-field">
          <label class="mo-form-label--plain">Số Tiền Đặt Cọc Giữ Chỗ ($)</label>
          <input type="number" step="0.01" id="reserve-deposit" class="filament-input-sm" placeholder="VD: 5000">
        </div>
        <div class="form-field">
          <label class="mo-form-label--plain">Hạn Chót Giữ Chỗ <span class="mo-req">*</span></label>
          <input type="date" id="reserve-expiry-date" class="filament-input-sm" required>
        </div>
      </div>
      <div class="form-field mo-form-group--lg">
        <label class="mo-form-label--plain">Ghi Chú Giữ Chỗ</label>
        <textarea id="reserve-notes" rows="3" class="filament-input-sm contract-textarea-resize" placeholder="Ghi chú mặt bằng giữ, thỏa thuận..."></textarea>
      </div>
      <div class="mo-modal-foot">
        <button type="button" class="btn-mo-outline" onclick="closeReserveContractModal()">Hủy</button>
        <button type="submit" id="btn-submit-reserve-contract" class="btn-mo-primary contract-btn-amber"><i class="fa-solid fa-check"></i> Tạo Giữ Chỗ (RESERVED)</button>
      </div>
    </form>
  </div>
</div>

