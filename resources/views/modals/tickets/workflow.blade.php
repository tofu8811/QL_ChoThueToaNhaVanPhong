    <!-- MODAL 62: TIẾP NHẬN & PHÂN CÔNG NHÂN VIÊN KỸ THUẬT (PM / ADMIN) -->
    <div id="ticket-assign-modal" class="mo-modal">
      <div class="mo-modal-box mo-modal-box--500">
        <div class="mo-modal-head">
          <h3 class="mo-modal-head-title-sm"><i class="fa-solid fa-user-gear mo-icon-primary"></i> Phân Công Nhân Viên Kỹ Thuật (PM)</h3>
          <i class="fa-solid fa-xmark mo-modal-close-icon" onclick="closeTicketAssignModal()"></i>
        </div>
        <div class="mo-modal-body">
          <form onsubmit="handleAssignTicketSubmit(event)">
            <input type="hidden" id="assign-ticket-id">
            <div class="mo-form-group--md">
              <label class="mo-form-label--13-bold">Chọn Kỹ sư / Quản lý phụ trách *</label>
              <select id="assign-pm-id" required class="mo-input-padded-lg">
                <option value="0192e220-0003-7000-8000-000000000001">Đỗ Minh Quang (NV-BQL-001 - Kỹ sư Trưởng)</option>
                <option value="0192e220-0003-7000-8000-000000000002">Ngô Văn Minh (NV-BQL-002 - Kỹ thuật Điện lạnh)</option>
                <option value="0192e220-0003-7000-8000-000000000003">Bùi Tiến Dũng (NV-BQL-003 - Kỹ thuật Tòa nhà)</option>
              </select>
            </div>
            <div class="mo-form-group--md">
              <label class="mo-form-label--13-bold">Thời gian dự kiến hoàn tất</label>
              <input type="datetime-local" id="assign-expected-date" class="mo-input-padded">
            </div>
            <div class="mo-form-group--lg">
              <label class="mo-form-label--13-bold">Ghi chú điều phối</label>
              <textarea id="assign-note" rows="2" placeholder="Ghi chú phân công công việc, thiết bị cần mang..." class="mo-input-padded">Ban quản lý tiếp nhận yêu cầu và điều phối kỹ thuật viên kiểm tra xử lý.</textarea>
            </div>
            <button type="submit" id="btn-submit-assign" class="btn-mo-primary mo-btn-full-blue">
              <i class="fa-solid fa-check"></i> Xác Nhận Phân Công & Bắt Đầu Xử Lý (IN_PROGRESS)
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- MODAL 63: CẬP NHẬT TIẾN ĐỘ SỬA CHỮA (ON_HOLD / RESOLVED) -->
    <div id="ticket-status-modal" class="mo-modal">
      <div class="mo-modal-box mo-modal-box--520">
        <div class="mo-modal-head">
          <h3 class="mo-modal-head-title-sm"><i class="fa-solid fa-list-check mo-icon-emerald"></i> Cập Nhật Tiến Độ Xử Lý Ticket</h3>
          <i class="fa-solid fa-xmark mo-modal-close-icon" onclick="closeTicketStatusModal()"></i>
        </div>
        <div class="mo-modal-body">
          <form onsubmit="handleUpdateTicketStatusSubmit(event)">
            <input type="hidden" id="status-ticket-id">
            <div class="mo-form-group--md">
              <label class="mo-form-label--13-bold">Chọn trạng thái cập nhật *</label>
              <select id="status-new-value" required onchange="handleStatusSelectionChange(this.value)" class="mo-input-padded-bold">
                <option value="RESOLVED" selected>RESOLVED - Đã khắc phục xong (Chờ khách nghiệm thu)</option>
                <option value="ON_HOLD">ON_HOLD - Tạm hoãn (Chờ phụ tùng / vật tư)</option>
                <option value="IN_PROGRESS">IN_PROGRESS - Đang tiếp tục xử lý</option>
              </select>
            </div>

            <!-- Trường dành cho RESOLVED -->
            <div id="status-resolved-group" class="mo-form-group--md">
              <label class="mo-form-label--13-bold ticket-status-label--green">Tóm tắt cách khắc phục & sửa chữa *</label>
              <textarea id="status-resolution-summary" rows="3" placeholder="Mô tả các bước kỹ thuật đã làm, linh kiện thay thế..." class="mo-input-padded">Đã hoàn thành kiểm tra và xử lý triệt để sự cố. Thiết bị hoạt động ổn định bình thường.</textarea>
            </div>

            <!-- Trường dành cho ON_HOLD -->
            <div id="status-hold-group" class="mo-form-group--md" style="display:none;">
              <label class="mo-form-label--13-bold ticket-status-label--purple">Lý do tạm hoãn *</label>
              <input type="text" id="status-hold-reason" placeholder="VD: Đang đặt hàng bo mạch chính hãng từ nhà máy..." class="mo-input-padded">
            </div>

            <div class="mo-form-group--lg">
              <label class="mo-form-label--13-bold">Ghi chú gửi kèm</label>
              <input type="text" id="status-note" placeholder="Thông điệp ghi nhận vào lịch sử tiến trình..." class="mo-input-padded">
            </div>

            <button type="submit" id="btn-submit-status" class="btn-mo-primary mo-btn-full-emerald">
              <i class="fa-solid fa-floppy-disk"></i> Lưu Cập Nhật Tiến Độ
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- MODAL 64: TẢI ẢNH BẰNG CHỨNG (BEFORE / AFTER) -->
    <div id="ticket-upload-proof-modal" class="mo-modal">
      <div class="mo-modal-box mo-modal-box--500">
        <div class="mo-modal-head">
          <h3 class="mo-modal-head-title-sm"><i class="fa-solid fa-cloud-arrow-up mo-icon-primary"></i> Tải Lên Ảnh Bằng Chứng Sự Cố</h3>
          <i class="fa-solid fa-xmark mo-modal-close-icon" onclick="closeUploadProofModal()"></i>
        </div>
        <div class="mo-modal-body">
          <form onsubmit="handleUploadProofSubmit(event)">
            <input type="hidden" id="proof-ticket-id">
            <div class="mo-form-group--md">
              <label class="mo-form-label--13-bold">Loại bằng chứng *</label>
              <select id="proof-type" required class="mo-input-padded-bold">
                <option value="BEFORE">BEFORE - Hiện trạng hư hỏng ban đầu</option>
                <option value="AFTER" selected>AFTER - Kết quả sau khi đã sửa chữa xong</option>
                <option value="LOG_ATTACHMENT">LOG_ATTACHMENT - Biên bản kiểm tra / Hóa đơn phụ tùng</option>
              </select>
            </div>
            <div class="mo-form-group--md">
              <label class="mo-form-label--13-bold">Đường dẫn ảnh trực tuyến (Image URL)</label>
              <input type="url" id="proof-url" placeholder="https://images.unsplash.com/... hoặc link ảnh cloud" class="mo-input-padded">
            </div>
            <div class="mo-form-group--md">
              <label class="mo-form-label--13-bold">Hoặc chọn ảnh từ thiết bị</label>
              <input type="file" id="proof-file" accept="image/*" class="mo-input-file-sm">
            </div>
            <div class="mo-form-group--lg">
              <label class="mo-form-label--13-bold">Ghi chú / Chú thích ảnh</label>
              <input type="text" id="proof-caption" placeholder="VD: Ảnh chụp dàn lạnh đã thay phin lọc..." class="mo-input-padded">
            </div>
            <button type="submit" id="btn-submit-proof" class="btn-mo-orange mo-btn-full-orange">
              <i class="fa-solid fa-upload"></i> Tải Ảnh Lên Hệ Thống
            </button>
          </form>
        </div>
      </div>
    </div>

