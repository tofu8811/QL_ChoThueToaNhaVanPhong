<!-- MODAL 6: THANH LÝ HỢP ĐỒNG (POST /api/v1/admin/contracts/{id}/terminate) -->
<div id="modal-terminate-contract" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--500">
    <div class="mo-modal-head mo-modal-head--compact mo-modal-head--danger-solid">
      <h3 class="mo-modal-title--sm"><i class="fa-solid fa-file-circle-xmark"></i> Quyết Toán & Thanh Lý Hợp Đồng Thuê</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeTerminateContractModal()">&times;</button>
    </div>
    <div class="mo-modal-body--18">
      <p class="lead-modal-desc">
        Thanh lý hợp đồng <strong id="terminate-contract-code" class="lead-modal-strong"></strong>. Toàn bộ sàn trực thuộc sẽ được giải phóng mặt bằng.
      </p>
      <div class="mo-form-grid-2">
        <div class="form-field">
          <label class="mo-form-label--plain">Ngày Bàn Giao / Trả Phòng <span class="mo-req">*</span></label>
          <input type="date" id="terminate-date" class="filament-input-sm" required>
        </div>
        <div class="form-field">
          <label class="mo-form-label--plain">Tiền Cọc Đang Giữ</label>
          <div id="terminate-deposit-held" class="contract-terminate-deposit">$0</div>
        </div>
      </div>
      <div class="mo-form-grid-2">
        <div class="form-field">
          <label class="mo-form-label--plain">Số Tiền Cọc Hoàn Trả Khách Hàng (VNĐ) <span class="mo-req">*</span></label>
          <input type="number" step="1000" min="0" id="terminate-refund-amount" class="filament-input-sm" placeholder="VD: 15000000">
        </div>
        <div class="form-field">
          <label class="mo-form-label--plain">Tiền Khấu Trừ Hư Hỏng / Vi Phạm (nếu có)</label>
          <input type="number" step="1000" min="0" value="0" id="terminate-penalty-amount" class="filament-input-sm" oninput="recalcTerminateRefundAmount()" placeholder="0">
        </div>
      </div>
      <div class="form-field mo-form-group">
        <label class="mo-form-label--plain">Trạng Thái Mặt Bằng Sau Khi Trả Phòng</label>
        <select id="terminate-release-status" class="filament-input-sm">
          <option value="AVAILABLE">Trống - Sẵn sàng cho thuê (AVAILABLE)</option>
          <option value="MAINTENANCE">Đang bảo trì / Sửa chữa (MAINTENANCE)</option>
        </select>
      </div>
      <div class="form-field mo-form-group--lg">
        <label class="mo-form-label--plain">Lý Do Thanh Lý &amp; Hiện Trạng Bàn Giao <span class="mo-req">*</span></label>
        <textarea id="terminate-reason" rows="3" class="filament-input-sm contract-textarea-resize" placeholder="Khách hết hạn hợp đồng không gia hạn, đã nghiệm thu hoàn trả hiện trạng..."></textarea>
      </div>
      <div class="mo-modal-foot">
        <button type="button" class="btn-mo-outline" onclick="closeTerminateContractModal()">Hủy</button>
        <button type="button" id="btn-submit-terminate-contract" class="btn-mo-primary contract-btn-danger" onclick="submitTerminateContract()"><i class="fa-solid fa-check"></i> Xác Nhận Thanh Lý</button>
      </div>
    </div>
  </div>
</div>

