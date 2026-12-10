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
