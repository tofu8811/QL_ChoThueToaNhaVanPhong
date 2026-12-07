<!-- MODAL 8: BIÊN BẢN BÀN GIAO MẶT BẰNG (ROLE 4: BQL) -->
<div id="modal-contract-handover" class="mo-modal mo-modal-overlay mo-modal-overlay--blur mo-modal-overlay--padded" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--540">
    <div class="mo-modal-head--gradient-slate-blue">
      <h3 class="mo-modal-title"><i class="fa-solid fa-clipboard-check"></i> Biên Bản Bàn Giao Mặt Bằng Văn Phòng</h3>
      <button type="button" class="mo-modal-close-btn mo-modal-close-btn--22" onclick="closeModal('modal-contract-handover')">&times;</button>
    </div>
    <form onsubmit="handleSaveHandover(event)" class="mo-modal-body--20">
      <input type="hidden" id="handover-contract-id">
      <div class="mo-form-group">
        <label class="mo-form-label--upper-block">HỢP ĐỒNG THUÊ</label>
        <input type="text" id="handover-contract-code" class="filament-input mo-input-readonly" readonly>
      </div>
      <div class="mo-form-grid-2">
        <div>
          <label class="mo-form-label--upper-block">NGÀY BÀN GIAO THỰC TẾ <span class="mo-req">*</span></label>
          <input type="date" id="handover-actual-date" class="filament-input mo-input-full" required value="2026-11-18">
        </div>
        <div>
          <label class="mo-form-label--upper-block">TIÊU CHUẨN BÀN GIAO</label>
          <select id="handover-standard" class="filament-input mo-input-full">
            <option value="BASIC">Hoàn thiện cơ bản (Trần, sàn, điều hòa)</option>
            <option value="RAW">Bàn giao thô (Sàn bê tông)</option>
            <option value="FULL">Đầy đủ nội thất văn phòng</option>
          </select>
        </div>
      </div>
      <div class="mo-form-group">
        <label class="mo-form-label--upper-block">HIỆN TRẠNG KỸ THUẬT KHI BÀN GIAO</label>
        <textarea id="handover-notes" class="filament-input mo-input-full" rows="2">Hệ thống điều hòa Daikin hoạt động tốt, đồng hồ điện số 12450 kWh, 2 van nước khóa an toàn, 4 bình chữa cháy CO2 kiểm định đạt chuẩn.</textarea>
      </div>
      <div class="mo-form-group--lg">
        <label class="mo-form-label--upper-block">TẢI LÊN BẢN QUÉT BIÊN BẢN KÝ TAY (.PDF / .JPG)</label>
        <input type="file" id="handover-file-input" accept=".pdf,image/*" class="filament-input mo-input-full">
      </div>
      <div class="mo-modal-foot--10">
        <button type="button" class="btn-mo-outline" onclick="closeModal('modal-contract-handover')">Hủy</button>
        <button type="submit" class="btn-mo-primary"><i class="fa-solid fa-floppy-disk"></i> Lưu & Ký Bàn Giao</button>
      </div>
    </form>
  </div>
</div>

