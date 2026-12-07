<!-- MODAL 1: LẬP & SỬA HỢP ĐỒNG THUÊ (POST / PUT /api/v1/admin/contracts) -->
<div id="modal-create-contract" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--1060">
    <div class="mo-modal-head mo-modal-head--24">
      <div>
        <h3 id="modal-contract-title" class="mo-modal-title--16-5"><i class="fa-solid fa-file-signature"></i> Khởi Tạo Hợp Đồng Thuê Văn Phòng (Dự Thảo)</h3>
        <p id="modal-contract-subtitle" class="mo-modal-subtitle--sub">Dành cho Chuyên viên Sales & Ban Quản Lý (PM) — Tạo dự thảo hợp đồng để trình duyệt</p>
      </div>
      <button type="button" class="mo-modal-close-btn mo-modal-close-btn--22" onclick="closeCreateContractModal()">&times;</button>
    </div>
    <form id="form-create-contract" onsubmit="submitCreateContract(event)" novalidate class="mo-modal-body--24-scroll">
      <input type="hidden" id="contract-edit-id" value="">
      <input type="hidden" id="contract-lead-id" value="">
      
      <!-- PHẦN 1: THÔNG TIN PHÁP LÝ & VỊ TRÍ THUÊ -->
      <div class="contract-section-title">
        <i class="fa-solid fa-building-circle-check"></i> 1. Chủ thể & Vị trí mặt bằng
      </div>
      <div class="contract-grid-3">
        <div class="form-field">
          <label class="mo-form-label">Loại Hợp Đồng <span class="mo-req">*</span></label>
          <select id="contract-type-select" class="filament-input-sm" onchange="handleContractTypeChange(this.value)">
            <option value="DRAFT" selected>Dự thảo hợp đồng thuê</option>
            <option value="BOOKING">Hợp đồng đặt cọc giữ chỗ (BOOKING)</option>
          </select>
          <div class="field-error-slot" id="err-contract-type"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Khách Thuê Doanh Nghiệp <span class="mo-req">*</span></label>
          <select id="contract-tenant-select" class="filament-input-sm contract-select-tall" onchange="handleContractTenantChange(this.value)">
            <!-- Rendered via JS -->
          </select>
          <div class="field-error-slot" id="err-contract-tenant"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Tòa Nhà Văn Phòng <span class="mo-req">*</span></label>
          <select id="contract-building-select" class="filament-input-sm contract-select-tall" onchange="handleContractBuildingChange(this.value)">
            <!-- Rendered via JS -->
          </select>
          <div class="field-error-slot" id="err-contract-building"></div>
        </div>
      </div>

      <!-- KHỐI DÀNH RIÊNG CHO HỢP ĐỒNG ĐẶT CỌC GIỮ CHỖ (BOOKING) -->
      <div id="booking-fields-row" class="contract-booking-box" style="display:none;">
        <div class="contract-booking-title">
          <i class="fa-solid fa-hourglass-half"></i> Thông số đặt cọc giữ chỗ (Booking)
        </div>
        <div class="contract-booking-grid">
          <div class="form-field">
            <label class="contract-sub-label">Tiền Cọc Giữ Chỗ Tạm Thời (VNĐ) <span class="mo-req">*</span></label>
            <input type="number" step="1000" id="contract-booking-deposit" class="filament-input-sm" placeholder="VD: 50000000" oninput="moClearFieldError('contract-booking-deposit', 'err-contract-booking-deposit')">
            <div class="field-error-slot" id="err-contract-booking-deposit"></div>
          </div>
          <div class="form-field">
            <label class="contract-sub-label">Hạn Chót Giữ Chỗ Đến Ngày <span class="mo-req">*</span></label>
            <input type="date" id="contract-reservation-expires-at" class="filament-input-sm" onchange="moClearFieldError('contract-reservation-expires-at', 'err-contract-reservation-expires-at')">
            <div class="field-error-slot" id="err-contract-reservation-expires-at"></div>
          </div>
        </div>
      </div>

      <!-- CHỌN NHIỀU MẶT BẰNG CHO THUÊ (MULTI-UNIT SELECTOR) -->
      <div class="form-field mo-form-group--md">
        <div class="contract-units-head">
          <label class="contract-units-label">
            Danh Sách Mặt Bằng Cho Thuê (Hỗ trợ 1 hoặc nhiều mặt bằng) <span class="mo-req">*</span>
          </label>
          <span id="selected-units-badge" class="contract-units-badge">
            Đã chọn: 0 mặt bằng (0 m²)
          </span>
        </div>
        <div id="contract-units-container" class="contract-units-box">
          <div class="contract-units-empty">
            <i class="fa-solid fa-arrow-up"></i> Vui lòng chọn Tòa nhà văn phòng trước để tải danh sách mặt bằng trống.
          </div>
        </div>
        <select id="contract-unit-select" style="display:none;"></select>
        <div class="field-error-slot contract-units-err" id="err-contract-units"></div>
      </div>

      <!-- PHẦN 2: TỔNG HỢP TÀI CHÍNH HỢP ĐỒNG (THUÊ SÀN, PHÍ DV & TIỀN CỌC) -->
      <div class="contract-section-title">
        <i class="fa-solid fa-calculator"></i> 2. Tổng hợp tài chính hợp đồng (Cộng dồn từ từng sàn chọn)
      </div>
      <div class="contract-finance-box">
        <input type="hidden" id="contract-unit-rent-price">
        <input type="hidden" id="contract-unit-service-fee">

        <div class="contract-grid-4">
          <div class="form-field">
            <label class="contract-sub-label">Tổng Diện Tích NLA (m²) <span class="mo-req">*</span></label>
            <input type="number" step="0.1" id="contract-unit-area" class="filament-input-sm contract-input-readonly" placeholder="0 m²" readonly oninput="recalculateContractFinancials()">
            <div class="contract-field-hint"><i class="fa-solid fa-layer-group"></i> Cộng dồn diện tích các sàn</div>
            <div class="field-error-slot" id="err-contract-unit-area"></div>
          </div>
          <div class="form-field">
            <label class="contract-sub-label">Tổng Tiền Thuê Sàn (VNĐ/tháng) <span class="mo-req">*</span></label>
            <input type="number" step="1000" id="contract-rent" class="filament-input-sm contract-input-rent" placeholder="Tự động tính từ các sàn" oninput="calculateCustomDeposit()">
            <div class="field-error-slot" id="err-contract-rent"></div>
          </div>
          <div class="form-field">
            <label class="contract-sub-label">Tổng Phí Dịch Vụ (VNĐ/tháng)</label>
            <input type="number" step="1000" id="contract-service-fee" class="filament-input-sm contract-input-service" placeholder="Tự động tính từ các sàn" oninput="calculateCustomDeposit()">
            <div class="field-error-slot" id="err-contract-service-fee"></div>
          </div>
          <div class="form-field">
            <label class="contract-sub-label">Tiền Cọc Bảo Đảm ({{ config('leasing.deposit_months', 3) }} Tháng) <span class="mo-req">*</span></label>
            <input type="number" step="1000" id="contract-deposit" class="filament-input-sm contract-input-deposit" placeholder="Quy chuẩn cọc {{ config('leasing.deposit_months', 3) }} tháng" oninput="moClearFieldError('contract-deposit', 'err-contract-deposit')">
            <div class="field-error-slot" id="err-contract-deposit"></div>
          </div>
        </div>

        <!-- THUẾ VAT VÀ TỔNG PHẢI THU HÀNG THÁNG -->
        <div class="contract-grid-vat">
          <div class="form-field">
            <label class="contract-sub-label">Chính Sách Thuế VAT ({{ (int)(config('leasing.vat_rate', 0.10) * 100) }}%) <span class="mo-req">*</span></label>
            <select id="contract-vat-policy" class="filament-input-sm" onchange="recalculateContractFinancials()">
              <option value="EXCLUSIVE" selected>Chưa gồm VAT (Cộng thêm {{ (int)(config('leasing.vat_rate', 0.10) * 100) }}% VAT)</option>
              <option value="INCLUSIVE">Đã bao gồm thuế VAT ({{ (int)(config('leasing.vat_rate', 0.10) * 100) }}%)</option>
            </select>
          </div>
          <div class="form-field">
            <label class="contract-sub-label">Tiền Thuế VAT {{ (int)(config('leasing.vat_rate', 0.10) * 100) }}% (VNĐ/tháng)</label>
            <input type="text" id="contract-vat-amount" class="filament-input-sm contract-input-readonly--sky" readonly placeholder="Tự động tính VAT">
          </div>
          <div class="form-field">
            <label class="contract-sub-label--total">Tổng Phải Thu / Tháng (Gồm VAT)</label>
            <input type="text" id="contract-total-with-vat" class="filament-input-sm contract-input-total-vat" readonly placeholder="Tổng cộng hàng tháng">
          </div>
        </div>
      </div>

      <!-- CARD TÓM TẮT TÀI CHÍNH -->
      <div id="contract-financial-card" class="contract-summary-card" style="display:none;">
        <div class="contract-summary-badge-row">
          <span class="contract-summary-badge">
            <i class="fa-solid fa-shield-check"></i> Đảm bảo giữ chỗ độc quyền
          </span>
        </div>
        <div id="contract-financial-breakdown" class="contract-summary-breakdown">
          <!-- Dynamically populated -->
        </div>
      </div>

      <!-- PHẦN 3: THỜI HẠN & KỲ THANH TOÁN -->
      <div class="contract-section-title">
        <i class="fa-solid fa-calendar-days"></i> 3. Thời hạn hợp đồng & Kỳ thanh toán
      </div>
      <div class="contract-grid-3-eq">
        <div class="form-field">
          <label class="mo-form-label">Mã Hợp Đồng</label>
          <input type="text" id="contract-code-input" readonly class="filament-input-sm contract-input-readonly--code" placeholder="Hệ thống tự động cấp...">
          <small class="contract-auto-hint"><i class="fa-solid fa-lock contract-auto-hint-icon"></i> Tự động từ CSDL</small>
          <div class="field-error-slot" id="err-contract-code"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Ngày Bắt Đầu Thuê <span class="mo-req">*</span></label>
          <input type="date" id="contract-start-date" class="filament-input-sm" onchange="handleContractStartDateChange(this.value)">
          <div class="field-error-slot" id="err-contract-start-date"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Ngày Kết Thúc Thuê <span class="mo-req">*</span></label>
          <input type="date" id="contract-end-date" class="filament-input-sm" onchange="moClearFieldError('contract-end-date', 'err-contract-end-date'); recalculateContractFinancials();">
          <div class="field-error-slot" id="err-contract-end-date"></div>
        </div>
      </div>
      <div class="contract-grid-3-eq">
        <div class="form-field">
          <label class="mo-form-label">Ngày Bàn Giao Mặt Bằng</label>
          <input type="date" id="contract-handover-date" class="filament-input-sm" onchange="moClearFieldError('contract-handover-date', 'err-contract-handover-date')">
          <div class="field-error-slot" id="err-contract-handover-date"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Kỳ Thanh Toán (Tháng)</label>
          <input type="number" id="contract-billing-cycle" value="{{ config('leasing.default_payment_cycle', 1) }}" min="1" class="filament-input-sm" oninput="moClearFieldError('contract-billing-cycle', 'err-contract-billing-cycle')">
          <div class="field-error-slot" id="err-contract-billing-cycle"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Hạn Đóng Tiền Hàng Tháng</label>
          <input type="number" id="contract-payment-day" value="{{ config('leasing.default_payment_due_day', 5) }}" min="1" max="28" class="filament-input-sm" oninput="moClearFieldError('contract-payment-day', 'err-contract-payment-day')">
          <div class="field-error-slot" id="err-contract-payment-day"></div>
        </div>
      </div>
      <div class="form-field mo-form-group--sm">
        <label class="mo-form-label">Điều Khoản Bổ Sung / Ghi Chú Hợp Đồng</label>
        <textarea id="contract-notes" rows="4" class="filament-input-sm contract-notes-area" placeholder="Quy định thời gian miễn phí thi công ban đầu, tiêu chuẩn bàn giao trần sàn hoàn thiện..."></textarea>
      </div>

      <!-- PHẦN 4: HỒ SƠ ĐÍNH KÈM & CHỨNG TỪ CỌC (UPLOAD PRIVATE STORAGE) -->
      <div class="contract-section-title contract-section-title--spaced">
        <i class="fa-solid fa-paperclip"></i> 4. Hồ Sơ Đính Kèm & Chứng Từ Cọc (Tùy chọn)
      </div>
      <div class="form-field contract-attach-box">
        <label class="mo-form-label">
          <i class="fa-solid fa-cloud-arrow-up text-blue-600"></i> Tải lên Ủy nhiệm chi cọc / Giấy thỏa thuận / Hồ sơ scan (.PDF, .PNG, .JPG)
        </label>
        <input type="file" id="contract-create-attachments" multiple accept=".pdf,.png,.jpg,.jpeg" class="contract-attach-input">
        <small class="contract-attach-hint">
          <i class="fa-solid fa-shield-halved text-emerald-600"></i> Tệp sẽ được tự động mã hóa và lưu trữ an toàn trên Supabase Private Bucket. Tối đa 20MB/file.
        </small>
      </div>
    </form>
    <div class="contract-footer-bar">
      <span class="mo-modal-foot-note">
        <i class="fa-solid fa-shield-halved text-emerald-600"></i> Hệ thống tự động giữ chỗ mặt bằng và kiểm tra trùng lịch thuê khi lưu.
      </span>
      <div class="mo-modal-foot--10">
        <button type="button" class="btn-mo-outline contract-footer-btn" onclick="closeCreateContractModal()">Hủy</button>
        <button type="button" id="btn-submit-create-contract" class="btn-mo-orange contract-footer-submit" onclick="submitCreateContract(event)"><i class="fa-solid fa-file-circle-plus"></i> Khởi Tạo Dự Thảo</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL 2: GIỮ CHỖ SÀN (POST /api/v1/admin/contracts/reserve) -->
<div id="modal-reserve-contract" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--520">
    <div class="mo-modal-head mo-modal-head--compact mo-modal-head--amber-solid">
      <h3 class="mo-modal-title--sm"><i class="fa-solid fa-hourglass-half"></i> Đặt Cọc Giữ Chỗ Sàn Văn Phòng</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeReserveContractModal()">&times;</button>
    </div>
    <form id="form-reserve-contract" onsubmit="submitReserveContract(event)" class="mo-modal-body--18">
      <div class="form-field mo-form-group">
        <label class="mo-form-label--plain">Khách Hàng Đặt Cọc Giữ Chỗ <span class="mo-req">*</span></label>
        <select id="reserve-tenant-select" class="filament-input-sm" required></select>
      </div>
      <div class="form-field mo-form-group">
        <label class="mo-form-label--plain">Tòa Nhà Văn Phòng <span class="mo-req">*</span></label>
        <select id="reserve-building-select" class="filament-input-sm" required></select>
      </div>
      <div class="mo-form-grid-2">
        <div class="form-field">
          <label class="mo-form-label--plain">Số Tiền Đặt Cọc Giữ Chỗ ($)</label>
          <input type="number" step="0.01" id="reserve-deposit" class="filament-input-sm" placeholder="VD: 5000">
        </div>
        <div class="form-field">
          <label class="mo-form-label--plain">Hạn Chót Giữ Chỗ <span class="mo-req">*</span></label>
          <input type="date" id="reserve-expiry-date" class="filament-input-sm" required>
        </div>
      </div>
      <div class="form-field mo-form-group--lg">
        <label class="mo-form-label--plain">Ghi Chú Giữ Chỗ</label>
        <textarea id="reserve-notes" rows="3" class="filament-input-sm contract-textarea-resize" placeholder="Ghi chú mặt bằng giữ, thỏa thuận..."></textarea>
      </div>
      <div class="mo-modal-foot">
        <button type="button" class="btn-mo-outline" onclick="closeReserveContractModal()">Hủy</button>
        <button type="submit" id="btn-submit-reserve-contract" class="btn-mo-primary contract-btn-amber"><i class="fa-solid fa-check"></i> Tạo Giữ Chỗ (RESERVED)</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL 3: CHI TIẾT HỢP ĐỒNG (GET /api/v1/admin/contracts/{id}) -->
<div id="modal-contract-detail" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--920">
    <div class="mo-modal-head">
      <h3 class="mo-modal-title"><i class="fa-solid fa-file-contract"></i> Hồ Sơ Hợp Đồng Thuê & Tài Liệu Ký Kết</h3>
      <div class="contract-detail-actions">
        <a id="btn-detail-print-contract" href="#" target="_blank" class="btn-mo-outline contract-print-btn" title="Mở trang in và xuất PDF">
          <i class="fa-solid fa-file-pdf"></i> Xuất PDF
        </a>
        <button type="button" class="mo-modal-close-btn mo-modal-close-btn--20" onclick="closeContractDetailModal()">&times;</button>
      </div>
    </div>
    <div id="contract-detail-content" class="mo-modal-body--scroll"></div>
  </div>
</div>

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

<!-- MODAL 5: GIA HẠN HỢP ĐỒNG (POST /api/v1/admin/contracts/{id}/renew) -->
<div id="modal-renew-contract" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--md">
    <div class="mo-modal-head mo-modal-head--compact mo-modal-head--sky-solid">
      <h3 class="mo-modal-title--sm"><i class="fa-solid fa-calendar-plus"></i> Lập Phụ Lục Gia Hạn Hợp Đồng</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeRenewContractModal()">&times;</button>
    </div>
    <div class="mo-modal-body--18">
      <p class="lead-modal-desc">
        Hợp đồng <strong id="renew-contract-code" class="lead-modal-strong"></strong> hiện hết hạn ngày: <span id="renew-current-end-date" class="contract-renew-date"></span>
      </p>
      <div class="form-field mo-form-group">
        <label class="mo-form-label--plain">Ngày Kết Thúc Thuê Mới <span class="mo-req">*</span></label>
        <input type="date" id="renew-new-end-date" class="filament-input-sm" required>
      </div>
      <div class="form-field mo-form-group">
        <label class="mo-form-label--plain">Đơn Giá Thuê Mới Điều Chỉnh ($/tháng - Bỏ trống nếu giữ nguyên)</label>
        <input type="number" step="0.01" id="renew-new-rent" class="filament-input-sm" placeholder="VD: 4800">
      </div>
      <div class="form-field mo-form-group--lg">
        <label class="mo-form-label--plain">Lý Do / Ghi Chú Phụ Lục Gia Hạn</label>
        <textarea id="renew-notes" rows="3" class="filament-input-sm contract-textarea-resize" placeholder="Gia hạn thêm 2 năm theo thỏa thuận..."></textarea>
      </div>
      <div class="mo-modal-foot">
        <button type="button" class="btn-mo-outline" onclick="closeRenewContractModal()">Hủy</button>
        <button type="button" id="btn-submit-renew-contract" class="btn-mo-primary contract-btn-sky" onclick="submitRenewContract()"><i class="fa-solid fa-check"></i> Xác Nhận Gia Hạn</button>
      </div>
    </div>
  </div>
</div>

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

<!-- MODAL 7: UPLOAD SCAN HỢP ĐỒNG (POST /api/v1/admin/contracts/{id}/upload-files) -->
<div id="modal-upload-contract-scan" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--450">
    <div class="mo-modal-head mo-modal-head--compact">
      <h3 class="mo-modal-title--sm"><i class="fa-solid fa-cloud-arrow-up"></i> Tải Lên Bản Scan Hợp Đồng Đã Ký</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeUploadContractScanModal()">&times;</button>
    </div>
    <form id="form-upload-contract-scan" onsubmit="submitUploadContractScan(event)" class="mo-modal-body--18">
      <div class="form-field mo-form-group--lg">
        <label class="mo-form-label--plain">Chọn File Scan Hợp Đồng (PDF, PNG, JPG, tối đa 20MB)</label>
        <input type="file" id="contract-scan-file-input" accept=".pdf,.png,.jpg,.jpeg" multiple required class="mo-input-file-dashed">
      </div>
      <div class="mo-modal-foot">
        <button type="button" class="btn-mo-outline" onclick="closeUploadContractScanModal()">Hủy</button>
        <button type="submit" class="btn-mo-orange"><i class="fa-solid fa-upload"></i> Upload Supabase Storage</button>
      </div>
    </form>
  </div>
</div>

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

<!-- MODAL 10: THÔNG BÁO TÀI KHOẢN KHÁCH THUÊ ĐƯỢC CẤP (KÝ DUYỆT THÀNH CÔNG) -->
<div id="modal-tenant-credential" class="mo-modal mo-modal-overlay mo-modal-overlay--blur mo-modal-overlay--top" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--540">
    <div class="mo-modal-head--gradient-green">
      <h3 class="mo-modal-title"><i class="fa-solid fa-shield-halved"></i> Ký Duyệt Thành Công — Cấp Mật Khẩu Khách Thuê</h3>
      <button type="button" class="mo-modal-close-btn mo-modal-close-btn--20" onclick="closeTenantCredentialModal()">&times;</button>
    </div>
    <div class="mo-modal-body--20">
      <div class="contract-cred-banner">
        <i class="fa-solid fa-circle-check"></i> Hợp đồng đã kích hoạt <strong>ACTIVE</strong> và các sàn đã chuyển sang <strong>LEASED</strong>. Tài khoản Cổng Khách Thuê (Tenant Portal) đã được khởi tạo:
      </div>
      <div class="contract-cred-box">
        <div><strong>Doanh nghiệp:</strong> <span id="cred-company-name" class="contract-cred-company"></span></div>
        <div><strong>Mã khách thuê:</strong> <span id="cred-tenant-code" class="contract-cred-code"></span></div>
        <div><strong>Email đăng nhập:</strong> <span id="cred-email" class="contract-cred-email"></span></div>
        <div class="contract-cred-pwd-row">
          <span><strong>Mật khẩu khởi tạo:</strong> <code id="cred-password" class="contract-cred-pwd-code"></code></span>
          <button type="button" class="btn-mo-outline contract-cred-copy-btn" onclick="copyTenantPassword()"><i class="fa-solid fa-copy"></i> Sao chép</button>
        </div>
      </div>
      <p class="contract-cred-note">
        <i class="fa-solid fa-circle-info"></i> Khách thuê bắt buộc phải đổi mật khẩu ở lần đăng nhập đầu tiên (<code>must_change_password: true</code>).
      </p>
      <div class="mo-modal-foot--10">
        <button type="button" class="btn-mo-primary contract-cred-done-btn" onclick="closeTenantCredentialModal()">
          <i class="fa-solid fa-check"></i> Hoàn Tất & Đóng
        </button>
      </div>
    </div>
  </div>
</div>
