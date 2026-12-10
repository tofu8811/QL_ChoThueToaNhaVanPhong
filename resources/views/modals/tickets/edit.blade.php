    <!-- MODAL 60: CẬP NHẬT NỘI DUNG TICKET (KHI CÒN OPEN) -->
    <div id="ticket-edit-modal" class="mo-modal">
      <div class="mo-modal-box mo-modal-box--540">
        <div class="mo-modal-head">
          <h3 class="mo-modal-head-title-sm"><i class="fa-solid fa-pen-to-square mo-icon-primary"></i> Chỉnh Sửa Nội Dung Phiếu Hỗ Trợ</h3>
          <i class="fa-solid fa-xmark mo-modal-close-icon" onclick="closeTicketEditModal()"></i>
        </div>
        <div class="mo-modal-body">
          <form onsubmit="handleUpdateTicketSubmit(event)">
            <input type="hidden" id="edit-ticket-id">
            <div class="mo-form-group--md">
              <label class="mo-form-label--13-bold">Tiêu đề sự cố *</label>
              <input type="text" id="edit-ticket-title" required class="mo-input-padded-lg">
            </div>
            <div class="mo-form-group--md">
              <label class="mo-form-label--13-bold">Phân loại danh mục sự cố</label>
              <select id="edit-ticket-category" class="mo-input-padded-lg">
                <option value="MAINTENANCE">Sửa chữa kỹ thuật / Điện lạnh</option>
                <option value="OVERTIME_CONSTRUCTION">Đăng ký thi công ngoài giờ</option>
                <option value="SECURITY_CLEANING">Vệ sinh & An ninh tòa nhà</option>
                <option value="SERVICE_COMPLAINT">Khiếu nại chất lượng dịch vụ</option>
              </select>
            </div>
            <div class="mo-form-group--md">
              <label class="mo-form-label--13-bold">Mức độ ưu tiên</label>
              <select id="edit-ticket-priority" class="mo-input-padded-lg">
                <option value="NORMAL">Bình thường (Xử lý trong ngày)</option>
                <option value="HIGH">Cao (Cần khắc phục sớm)</option>
                <option value="URGENT">Khẩn cấp (Sự cố mất điện, tràn nước...)</option>
                <option value="LOW">Thấp</option>
              </select>
            </div>
            <div class="mo-form-group--lg">
              <label class="mo-form-label--13-bold">Mô tả hiện trạng chi tiết *</label>
              <textarea id="edit-ticket-desc" required rows="3" class="mo-input-padded-lg"></textarea>
            </div>
            <button type="submit" id="btn-submit-edit" class="btn-mo-primary mo-btn-full-blue">
              <i class="fa-solid fa-floppy-disk"></i> Lưu Thay Đổi Thông Tin
            </button>
          </form>
        </div>
      </div>
    </div>
