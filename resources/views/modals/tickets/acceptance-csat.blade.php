    <!-- MODAL 65: KHÁCH THUÊ XÁC NHẬN NGHIỆM THU -->
    <div id="ticket-confirm-modal" class="mo-modal">
      <div class="mo-modal-box mo-modal-box--500">
        <div class="mo-modal-head">
          <h3 class="mo-modal-head-title-sm"><i class="fa-solid fa-stamp mo-icon-emerald"></i> Xác Nhận Nghiệm Thu Kết Quả Sửa Chữa</h3>
          <i class="fa-solid fa-xmark mo-modal-close-icon" onclick="closeTicketConfirmModal()"></i>
        </div>
        <div class="mo-modal-body">
          <p class="ticket-confirm-desc">Vui lòng kiểm tra thực tế hiện trường. Nếu sự cố đã được khắc phục hoàn hảo, bạn bấm <strong>Đồng Ý Nghiệm Thu</strong>. Nếu chưa đạt, bạn có thể <strong>Yêu Cầu Sửa Lại</strong>.</p>
          <input type="hidden" id="confirm-ticket-id">
          <div class="mo-form-group--lg">
            <label class="mo-form-label--13-bold">Ý kiến phản hồi / Ghi nhận hiện trường:</label>
            <textarea id="confirm-feedback" rows="3" placeholder="Nhập nhận xét hoặc lý do nếu cần sửa lại..." class="mo-input-padded">Đã nghiệm thu hiện trường, kỹ thuật xử lý tốt.</textarea>
          </div>
          <div class="ticket-confirm-actions">
            <button type="button" id="btn-confirm-ticket-accept" class="btn-mo-primary ticket-confirm-accept" onclick="submitTicketConfirm(true)">
              <i class="fa-solid fa-circle-check"></i> Đồng Ý Nghiệm Thu (COMPLETED)
            </button>
            <button type="button" id="btn-confirm-ticket-reject" class="btn-mo-outline ticket-confirm-reject" onclick="submitTicketConfirm(false)">
              <i class="fa-solid fa-rotate-left"></i> Yêu Cầu Sửa Lại
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- MODAL 66: ĐÁNH GIÁ CHẤT LƯỢNG CSAT -->
    <div id="ticket-rate-modal" class="mo-modal">
      <div class="mo-modal-box mo-modal-box--480">
        <div class="mo-modal-head ticket-rate-head">
          <h3 class="ticket-rate-title"><i class="fa-solid fa-star mo-icon-amber"></i> Đánh Giá Dịch Vụ Ban Quản Lý</h3>
          <i class="fa-solid fa-xmark ticket-rate-close" onclick="closeTicketRateModal()"></i>
        </div>
        <div class="mo-modal-body mo-modal-body--22">
          <p class="ticket-rate-desc">Bạn hài lòng với tốc độ và chất lượng phục vụ của đội ngũ kỹ thuật chứ?</p>
          <input type="hidden" id="rate-ticket-id">
          
          <!-- 5 Stars Interactor -->
          <div class="star-rating-box ticket-rate-stars" id="rate-stars-input">
            <i class="fa-solid fa-star active" data-star="1" onclick="setCsatStar(1)"></i>
            <i class="fa-solid fa-star active" data-star="2" onclick="setCsatStar(2)"></i>
            <i class="fa-solid fa-star active" data-star="3" onclick="setCsatStar(3)"></i>
            <i class="fa-solid fa-star active" data-star="4" onclick="setCsatStar(4)"></i>
            <i class="fa-solid fa-star active" data-star="5" onclick="setCsatStar(5)"></i>
          </div>
          <div id="rate-star-label" class="ticket-rate-label">5 sao - Rất hài lòng</div>

          <div class="ticket-rate-feedback-wrap">
            <label class="mo-form-label--13-bold">Ý kiến đóng góp thêm:</label>
            <textarea id="rate-feedback" rows="3" placeholder="Đóng góp ý kiến để BQL nâng cao chất lượng phục vụ hơn nữa..." class="mo-input-padded-lg">Ban quản lý xử lý rất nhanh và tận tâm!</textarea>
          </div>

          <button type="button" id="btn-submit-rate" class="btn-mo-orange mo-btn-full-orange-lg" onclick="submitCsatRating()">
            <i class="fa-solid fa-paper-plane"></i> Gửi Đánh Giá Dịch Vụ
          </button>
        </div>
      </div>
    </div>

