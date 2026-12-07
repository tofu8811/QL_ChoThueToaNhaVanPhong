<!-- ==========================================================================
     MODULE 4: TICKETS & MAINTENANCE MODALS (ENDPOINTS 58 - 66)
     ========================================================================== -->

@php
  $activeTenantIdForTicket = request('tenant_id')
      ?? request()->cookie('tenant_id')
      ?? (\Illuminate\Support\Facades\Auth::guard('tenant')->id() ?? \Illuminate\Support\Facades\Auth::id());
  if (!$activeTenantIdForTicket && request()->is('tenant*')) {
      $demoTenant = \App\Models\Tenant::where('login_email', 'tenant.demo@officeleasing.vn')->first()
          ?? \App\Models\Tenant::where('status', 'ACTIVE')->has('contracts')->first()
          ?? \App\Models\Tenant::first();
      $activeTenantIdForTicket = $demoTenant?->id;
  }

  $tenantTicketBuildings = collect();
  if ($activeTenantIdForTicket) {
      $tenantTicketBuildings = \App\Models\Building::whereHas('contracts', function($q) use ($activeTenantIdForTicket) {
          $q->where('tenant_id', $activeTenantIdForTicket);
      })->orderBy('name')->get();
  }

  if ($tenantTicketBuildings->isEmpty()) {
      if (request()->is('tenant*')) {
          $nexus = \App\Models\Building::where('name', 'like', '%Nexus%')->first();
          $tenantTicketBuildings = $nexus ? collect([$nexus]) : \App\Models\Building::take(1)->get();
      } else {
          $tenantTicketBuildings = \App\Models\Building::orderBy('name')->get();
      }
  }
@endphp

<!-- MODAL 58: TẠO YÊU CẦU HỖ TRỢ / SỰ CỐ MỚI (TENANT TICKET) -->
<div id="ticket-modal" class="mo-modal mo-modal-overlay mo-modal-overlay--blur mo-modal-overlay--pad16" style="display:none;">
  <div class="mo-modal-dialog--580-scroll">
    <!-- Modal Header -->
    <div class="mo-modal-head--ticket">
      <div class="mo-modal-head-left">
        <div class="mo-modal-head-icon-box mo-modal-head-icon-box--blue">
          <i class="fa-solid fa-headset"></i>
        </div>
        <div>
          <h3 class="mo-modal-head-h3-tight">Gửi Yêu Cầu Hỗ Trợ & Sự Cố Kỹ Thuật</h3>
          <span class="mo-modal-head-sub-block">BQL & đội ngũ kỹ thuật tòa nhà tiếp nhận xử lý trong vòng 30 phút</span>
        </div>
      </div>
      <button type="button" class="mo-modal-close-round" onclick="closeTenantTicketModal()">&times;</button>
    </div>

    <!-- Modal Form -->
    <form id="form-create-ticket" novalidate onsubmit="handleTenantNewTicket(event)" class="mo-modal-form-scroll">
      <!-- Tòa nhà áp dụng (Chỉ hiển thị tòa nhà mà Tenant đang có hợp đồng thuê) -->
      <div class="mo-form-group--md">
        <label class="mo-form-label--upper">
          <i class="fa-solid fa-building mo-icon-primary"></i> TÒA NHÀ VĂN PHÒNG ÁP DỤNG <span class="mo-req">*</span>
        </label>
        <select id="ticket-building-id" class="filament-input mo-input-full-bold" onchange="clearTicketSingleFieldError('ticket-building-id')">
          @foreach($tenantTicketBuildings as $bld)
            <option value="{{ $bld->id }}" selected>{{ $bld->name }} ({{ $bld->district ?? 'TP.HCM' }})</option>
          @endforeach
        </select>
        <div id="err-ticket-building-id" class="field-error-slot mo-field-error" style="display:none;"></div>
      </div>

      <!-- Tiêu đề sự cố / yêu cầu -->
      <div class="mo-form-group--md">
        <label class="mo-form-label--upper">
          <i class="fa-solid fa-pen mo-icon-amber-dark"></i> TIÊU ĐỀ SỰ CỐ / YÊU CẦU <span class="mo-req">*</span>
        </label>
        <input type="text" id="ticket-title" class="filament-input mo-input-full" placeholder="VD: Hỏng bóng đèn led hành lang, Điều hòa phát tiếng kêu..." oninput="clearTicketSingleFieldError('ticket-title')">
        <div id="err-ticket-title" class="field-error-slot mo-field-error" style="display:none;"></div>
      </div>

      <!-- Danh mục & Mức độ ưu tiên -->
      <div class="mo-form-grid-2--14">
        <div>
          <label class="mo-form-label--upper">
            <i class="fa-solid fa-list-check mo-icon-violet-dark"></i> PHÂN LOẠI SỰ CỐ
          </label>
          <select id="ticket-category" class="filament-input mo-input-full">
            <option value="MAINTENANCE" selected>Sửa chữa kỹ thuật / Điện lạnh</option>
            <option value="OVERTIME_CONSTRUCTION">Đăng ký thi công ngoài giờ</option>
            <option value="SECURITY_CLEANING">Vệ sinh & An ninh tòa nhà</option>
            <option value="SERVICE_COMPLAINT">Khiếu nại chất lượng dịch vụ</option>
          </select>
        </div>
        <div>
          <label class="mo-form-label--upper">
            <i class="fa-solid fa-bolt mo-icon-orange"></i> MỨC ĐỘ ƯU TIÊN
          </label>
          <select id="ticket-priority" class="filament-input mo-input-full">
            <option value="NORMAL" selected>Bình thường</option>
            <option value="HIGH">Cao</option>
            <option value="URGENT">Khẩn cấp</option>
            <option value="LOW">Thấp</option>
          </select>
        </div>
      </div>

      <!-- Mô tả hiện trạng chi tiết -->
      <div class="mo-form-group--md">
        <label class="mo-form-label--upper">
          <i class="fa-solid fa-align-left mo-icon-sky"></i> MÔ TẢ HIỆN TRẠNG CHI TIẾT <span class="mo-req">*</span>
        </label>
        <textarea id="ticket-desc" class="filament-input mo-input-full" rows="3" placeholder="Mô tả cụ thể vị trí phòng, tầng, thời điểm bắt đầu xảy ra sự cố..." oninput="clearTicketSingleFieldError('ticket-desc')"></textarea>
        <div id="err-ticket-desc" class="field-error-slot mo-field-error" style="display:none;"></div>
      </div>

      <!-- Ảnh hiện trạng ban đầu -->
      <div class="mo-form-group--lg">
        <label class="mo-form-label--upper">
          <i class="fa-solid fa-image mo-icon-emerald"></i> ẢNH HIỆN TRẠNG (LINK ẢNH TÙY CHỌN)
        </label>
        <input type="url" id="ticket-image-url" class="filament-input mo-input-full" placeholder="https://images.unsplash.com/... hoặc để trống">
      </div>

      <!-- Footer Buttons -->
      <div class="mo-modal-foot--16">
        <button type="button" class="btn-mo-outline mo-btn-cancel-md" onclick="closeTenantTicketModal()">Hủy bỏ</button>
        <button type="submit" id="btn-submit-create-ticket" class="btn-mo-primary mo-btn-submit-blue">
          <i class="fa-solid fa-paper-plane"></i> Gửi Phiếu Sự Cố Đến Ban Quản Lý
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ==========================================================================
         MODULE 4: TICKET DETAIL & ACTION MODALS (ENDPOINTS 59 - 66)
         ========================================================================== -->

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
