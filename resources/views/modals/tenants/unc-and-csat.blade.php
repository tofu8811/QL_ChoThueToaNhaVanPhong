<!-- MODAL 6: TẢI LÊN ỦY NHIỆM CHI (UNC) ĐỐI SOÁT CÔNG NỢ (ROLE 2: TENANT -> ROLE 4: BQL) -->
<div id="modal-upload-unc" class="mo-modal mo-modal-overlay mo-modal-overlay--blur mo-modal-overlay--padded" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--500">
    <div class="mo-modal-head mo-modal-head--gradient-emerald">
      <h3 class="mo-modal-title"><i class="fa-solid fa-file-invoice-dollar"></i> Tải Lên Ủy Nhiệm Chi (UNC) Đối Soát</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeModal('modal-upload-unc')">&times;</button>
    </div>
    <form onsubmit="handleSubmitUnc(event)" class="mo-modal-body--20">
      <div class="mo-form-group">
        <label class="mo-form-label--upper-block">HÓA ĐƠN / KỲ CƯỚC THANH TOÁN</label>
        <input type="text" id="unc-debit-code" class="filament-input mo-input-readonly" value="DN-202611-001 (Kỳ 11/2026 - 427.587.875 đ)" readonly>
      </div>
      <div class="mo-form-grid-2">
        <div>
          <label class="mo-form-label--upper-block">NGÂN HÀNG CHUYỂN <span class="mo-req">*</span></label>
          <input type="text" id="unc-bank-name" class="filament-input mo-input-full" required value="Vietcombank" placeholder="Vietcombank / Techcombank">
        </div>
        <div>
          <label class="mo-form-label--upper-block">MÃ GIAO DỊCH (FT CODE) <span class="mo-req">*</span></label>
          <input type="text" id="unc-ref-code" class="filament-input mo-input-full mo-input-mono" required placeholder="FT261117894562">
        </div>
      </div>
      <div class="mo-form-group--lg">
        <label class="mo-form-label--upper-block">ẢNH CHỤP ỦY NHIỆM CHI / BIÊN LAI CHUYỂN KHOẢN <span class="mo-req">*</span></label>
        <div class="unc-dropzone">
          <i class="fa-solid fa-cloud-arrow-up unc-dropzone-icon"></i>
          <span class="unc-dropzone-name" id="unc-preview-name">Chọn ảnh chụp UNC (.png, .jpg, .pdf)</span>
          <label class="btn-mo-primary unc-dropzone-btn">
            <i class="fa-solid fa-image"></i> Chọn tập tin
            <input type="file" accept="image/*,.pdf" style="display:none;" onchange="handleSelectUncFile(this)" required>
          </label>
        </div>
      </div>
      <div class="mo-modal-foot--10">
        <button type="button" class="btn-mo-outline" onclick="closeModal('modal-upload-unc')">Đóng</button>
        <button type="submit" class="btn-mo-primary unc-submit-btn"><i class="fa-solid fa-check"></i> Gửi Kế Toán Đối Soát</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL 7: ĐÁNH GIÁ CHẤT LƯỢNG CSAT DỊCH VỤ BQL (ROLE 2: TENANT -> CSAT RATING) -->
<div id="modal-tenant-csat" class="mo-modal mo-modal-overlay mo-modal-overlay--blur mo-modal-overlay--padded" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--md">
    <div class="mo-modal-head--purple">
      <h3 class="mo-modal-title"><i class="fa-solid fa-star"></i> Đánh Giá Chất Lượng Dịch Vụ (CSAT)</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeModal('modal-tenant-csat')">&times;</button>
    </div>
    <form onsubmit="handleSubmitCsat(event)" class="mo-modal-body--20">
      <p class="lead-modal-desc--lg">
        Nghiệm thu Ticket: <strong id="csat-ticket-code" class="csat-code">TK-202611-0001</strong>
      </p>
      <div class="csat-stars-wrap">
        <label class="csat-stars-label">MỨC ĐỘ HÀI LÒNG CỦA BẠN</label>
        <div class="csat-stars-row" id="csat-stars-container">
          <i class="fa-solid fa-star csat-star" data-val="1" onclick="setCsatRating(1)"></i>
          <i class="fa-solid fa-star csat-star" data-val="2" onclick="setCsatRating(2)"></i>
          <i class="fa-solid fa-star csat-star" data-val="3" onclick="setCsatRating(3)"></i>
          <i class="fa-solid fa-star csat-star" data-val="4" onclick="setCsatRating(4)"></i>
          <i class="fa-solid fa-star csat-star" data-val="5" onclick="setCsatRating(5)"></i>
        </div>
        <span class="csat-rating-text" id="csat-rating-text">5 sao - Rất hài lòng</span>
      </div>
      <div class="mo-form-group--lg">
        <label class="mo-form-label--upper-block">GÓP Ý CHO ĐỘI NGŨ KỸ THUẬT / BQL</label>
        <textarea id="csat-feedback" class="filament-input mo-input-full" rows="3" placeholder="Kỹ thuật viên có mặt đúng hẹn, xử lý chuyên nghiệp và dọn dẹp sạch sẽ sau sửa chữa."></textarea>
      </div>
      <div class="mo-modal-foot--10">
        <button type="button" class="btn-mo-outline" onclick="closeModal('modal-tenant-csat')">Bỏ qua</button>
        <button type="submit" class="btn-mo-primary csat-submit-btn"><i class="fa-solid fa-paper-plane"></i> Gửi Đánh Giá</button>
      </div>
    </form>
  </div>
</div>
