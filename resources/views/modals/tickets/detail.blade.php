    <!-- MODAL 59: CHI TIẾT TIẾN TRÌNH TICKET & LỊCH SỬ -->
    <div id="ticket-detail-modal" class="mo-modal">
      <div class="ticket-detail-modal-box">
        <!-- Header -->
        <div class="login-modal-header ticket-detail-head">
          <div class="ticket-detail-head-row">
            <div>
              <div class="ticket-detail-badges">
                <span class="ticket-badge-pill" id="td-status-badge">TRẠNG THÁI</span>
                <span class="ticket-badge-pill" id="td-priority-badge">ƯU TIÊN</span>
                <span class="ticket-detail-code" id="td-code">#TK-XXXX</span>
              </div>
              <h3 class="login-modal-title ticket-detail-title" id="td-title">Tiêu đề sự cố</h3>
            </div>
            <div class="login-modal-close" onclick="closeTicketDetailModal()">
              <i class="fa-solid fa-xmark"></i>
            </div>
          </div>
        </div>

        <!-- Body -->
        <div class="profile-modal-body ticket-detail-body">
          <div class="ticket-grid-2col">
            <!-- Cột trái: Thông tin sự cố -->
            <div>
              <div class="ticket-section-title"><i class="fa-solid fa-circle-info mo-icon-primary"></i> Thông Tin Chi Tiết Sự Cố</div>
              <div class="ticket-info-card">
                <div class="ticket-info-grid">
                  <span class="ticket-info-label">Tòa nhà:</span>
                  <strong class="ticket-info-building" id="td-building-name">-</strong>
                  <span class="ticket-info-label">Mặt bằng / Vị trí:</span>
                  <span id="td-unit-info">-</span>
                  <span class="ticket-info-label">Khách thuê:</span>
                  <strong id="td-tenant-name">-</strong>
                  <span class="ticket-info-label">Danh mục:</span>
                  <span id="td-category-name">-</span>
                  <span class="ticket-info-label">Kỹ thuật phụ trách:</span>
                  <span id="td-pm-name" class="ticket-info-pm">Chưa phân công</span>
                  <span class="ticket-info-label">Hạn dự kiến:</span>
                  <span id="td-expected-date">-</span>
                  <span class="ticket-info-label">Thời gian tạo:</span>
                  <span id="td-created-at">-</span>
                </div>
                <div class="ticket-desc-box">
                  <strong class="ticket-desc-label">Nội dung mô tả hiện trường:</strong>
                  <p id="td-description" class="ticket-desc-text">-</p>
                </div>
                <div id="td-resolution-box" class="ticket-resolution-box" style="display:none;">
                  <strong class="ticket-resolution-label"><i class="fa-solid fa-check-double"></i> Kết quả khắc phục từ BQL:</strong>
                  <p id="td-resolution-summary" class="ticket-resolution-text">-</p>
                </div>
              </div>

              <!-- Thư viện ảnh bằng chứng Trước / Sau (Proof of work) -->
              <div class="ticket-proof-wrap">
                <div class="ticket-proof-head">
                  <div class="ticket-section-title ticket-section-title--plain"><i class="fa-solid fa-camera-retro mo-icon-amber"></i> Hình Ảnh Bằng Chứng (Before / After)</div>
                  <button type="button" class="btn-mo-outline ticket-proof-upload-btn" onclick="openUploadProofModal()">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Tải ảnh lên
                  </button>
                </div>
                <div class="proof-gallery-grid" id="td-proof-images-list">
                  <!-- Rendered via JS -->
                </div>
              </div>

              <!-- CSAT Rating (Nếu đã đánh giá) -->
              <div id="td-csat-box" class="ticket-csat-box" style="display:none;">
                <div class="ticket-csat-head">
                  <strong class="ticket-csat-title"><i class="fa-solid fa-star"></i> Đánh giá của khách thuê (CSAT):</strong>
                  <div class="star-rating-box ticket-csat-stars" id="td-csat-stars"></div>
                </div>
                <p id="td-csat-feedback" class="ticket-csat-feedback">-</p>
              </div>
            </div>

            <!-- Cột phải: Dòng thời gian tiến trình xử lý (Timeline) -->
            <div>
              <div class="ticket-section-title"><i class="fa-solid fa-clock-rotate-left mo-icon-violet"></i> Nhật Ký Tiến Trình Xử Lý</div>
              <div class="ticket-timeline" id="td-timeline-list">
                <!-- Rendered via JS -->
              </div>
            </div>
          </div>

          <!-- Bottom Action Buttons Bar -->
          <div class="ticket-actions-bar" id="td-actions-bar">
            <!-- Rendered dynamically by current user role and ticket status -->
          </div>
        </div>
      </div>
    </div>

