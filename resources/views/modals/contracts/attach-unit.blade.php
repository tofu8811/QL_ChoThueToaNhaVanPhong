<!-- MODAL 4: GÁN MẶT BẰNG VÀO HỢP ĐỒNG (POST /api/v1/admin/contracts/{id}/units) -->
<div id="modal-attach-unit" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--md">
    <div class="mo-modal-head mo-modal-head--compact">
      <h3 class="mo-modal-title--sm"><i class="fa-solid fa-layer-group"></i> Gán Sàn Mặt Bằng Vào Hợp Đồng</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeAttachUnitModal()">&times;</button>
    </div>
    <div class="mo-modal-body--18">
      <div class="form-field mo-form-group">
        <label class="mo-form-label--plain">Chọn Mặt Bằng Đang Trống <span class="mo-req">*</span></label>
        <select id="attach-unit-select" class="filament-input-sm mo-select-full"></select>
      </div>
      <div class="form-field mo-form-group--lg">
        <label class="mo-form-label--plain">Đơn Giá Thuê Thỏa Thuận (VNĐ/m²/tháng - Bỏ trống lấy giá niêm yết)</label>
        <input type="number" step="1000" id="attach-unit-price" class="filament-input-sm" placeholder="VD: 650000">
      </div>
      <div class="mo-modal-foot">
        <button type="button" class="btn-mo-outline" onclick="closeAttachUnitModal()">Hủy</button>
        <button type="button" class="btn-mo-primary" onclick="submitAttachUnit()"><i class="fa-solid fa-plus"></i> Gán Sàn</button>
      </div>
    </div>
  </div>
</div>

