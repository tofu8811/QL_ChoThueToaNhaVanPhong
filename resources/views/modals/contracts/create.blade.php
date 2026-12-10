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

