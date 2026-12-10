<!-- MODAL 1: TẠO MỚI LEAD THỦ CÔNG (POST /api/v1/crm/leads) -->
<div id="modal-create-lead" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--560">
    <div class="mo-modal-head">
      <h3 class="mo-modal-title"><i class="fa-solid fa-user-plus"></i> Tiếp Nhận Khách Hàng Tiềm Năng Mới</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeCreateLeadModal()">&times;</button>
    </div>
    <form id="form-create-lead" onsubmit="submitCreateLead(event)" novalidate class="mo-modal-body--20">
      <div class="mo-form-grid-2">
        <div class="form-field">
          <label class="mo-form-label">Họ và Tên <span class="mo-req">*</span></label>
          <input type="text" id="lead-contact-name" class="filament-input-sm" placeholder="Nguyễn Văn A" oninput="moClearFieldError('lead-contact-name', 'err-lead-contact-name')">
          <div class="field-error-slot" id="err-lead-contact-name"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Số Điện Thoại <span class="mo-req">*</span></label>
          <input type="tel" id="lead-contact-phone" class="filament-input-sm" placeholder="0901234567" oninput="moClearFieldError('lead-contact-phone', 'err-lead-contact-phone')">
          <div class="field-error-slot" id="err-lead-contact-phone"></div>
        </div>
      </div>
      <div class="mo-form-grid-2">
        <div class="form-field">
          <label class="mo-form-label">Email</label>
          <input type="email" id="lead-contact-email" class="filament-input-sm" placeholder="khachhang@company.vn" oninput="moClearFieldError('lead-contact-email', 'err-lead-contact-email')">
          <div class="field-error-slot" id="err-lead-contact-email"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Tên Doanh Nghiệp / Công Ty</label>
          <input type="text" id="lead-company-name" class="filament-input-sm" placeholder="Công ty TNHH Giải Pháp AI" oninput="moClearFieldError('lead-company-name', 'err-lead-company-name')">
          <div class="field-error-slot" id="err-lead-company-name"></div>
        </div>
      </div>
      <div class="mo-form-grid-2">
        <div class="form-field">
          <label class="mo-form-label">Tòa Nhà Quan Tâm</label>
          <select id="create-lead-building" class="filament-input-sm" onchange="moClearFieldError('create-lead-building', 'err-create-lead-building')">
            <!-- Rendered via JS -->
          </select>
          <div class="field-error-slot" id="err-create-lead-building"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Nguồn Tiếp Cận</label>
          <select id="lead-source" class="filament-input-sm">
            <option value="DIRECT_CALL">Hotline / Gọi Trực Tiếp</option>
            <option value="WEBSITE">Form Đăng Ký Website</option>
            <option value="REFERRAL">Người Quen Giới Thiệu</option>
            <option value="WALK_IN">Khách Vãng Lai Trực Tiếp</option>
          </select>
        </div>
      </div>
      <div class="mo-form-grid-2">
        <div class="form-field">
          <label class="mo-form-label">Diện Tích Cần Thuê (m²)</label>
          <input type="number" step="0.1" id="lead-expected-area" class="filament-input-sm" placeholder="VD: 150" min="0" oninput="moClearFieldError('lead-expected-area', 'err-lead-expected-area')">
          <div class="field-error-slot" id="err-lead-expected-area"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Ngân Sách Tối Đa (VNĐ/tháng)</label>
          <input type="number" step="1" id="lead-expected-budget" class="filament-input-sm" placeholder="VD: 50000000" min="0" oninput="moClearFieldError('lead-expected-budget', 'err-lead-expected-budget')">
          <div class="field-error-slot" id="err-lead-expected-budget"></div>
        </div>
      </div>
      <div class="form-field mo-form-group--lg">
        <label class="mo-form-label">Ghi Chú Nhu Cầu Cụ Thể</label>
        <textarea id="lead-notes" rows="2" class="filament-input-sm" placeholder="Yêu cầu hướng đẹp, bàn giao thô hoặc hoàn thiện..."></textarea>
      </div>
      <div class="mo-modal-foot--divided">
        <button type="button" class="btn-mo-outline" onclick="closeCreateLeadModal()">Hủy Bỏ</button>
        <button type="submit" id="btn-submit-create-lead" class="btn-mo-orange"><i class="fa-solid fa-check"></i> Lưu Hồ Sơ Lead</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL 2: CHI TIẾT LEAD & TIMELINE CHĂM SÓC (GET /api/v1/crm/leads/{id}) -->
<div id="modal-lead-detail" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--lg">
    <div class="mo-modal-head">
      <h3 class="mo-modal-title"><i class="fa-solid fa-address-card"></i> Hồ Sơ Chi Tiết Khách Hàng Tiềm Năng & Timeline</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeLeadDetailModal()">&times;</button>
    </div>
    <div id="lead-detail-content" class="mo-modal-body--scroll">
      <!-- Rendered via JS -->
    </div>
  </div>
</div>

<!-- MODAL 3: PHÂN CÔNG SALES (POST /api/v1/crm/leads/{id}/assign) -->
<div id="modal-assign-lead-sales" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--sm">
    <div class="mo-modal-head mo-modal-head--compact">
      <h3 class="mo-modal-title--sm"><i class="fa-solid fa-user-gear"></i> Phân Công Sales Phụ Trách</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeAssignSalesModal()">&times;</button>
    </div>
    <div class="mo-modal-body--18">
      <p class="lead-modal-desc">
        Điều phối khách hàng <strong id="assign-lead-contact-name" class="lead-modal-strong"></strong> cho nhân viên Sales:
      </p>
      <div class="form-field mo-form-group--lg">
        <label class="mo-form-label--plain">Nhân Viên Sales</label>
        <select id="assign-sales-select" class="filament-input-sm mo-select-full">
          <option value="">Đang tải danh sách Sales...</option>
        </select>
      </div>
      <div class="mo-modal-foot">
        <button type="button" class="btn-mo-outline" onclick="closeAssignSalesModal()">Đóng</button>
        <button type="button" id="btn-submit-assign-sales" class="btn-mo-primary" onclick="submitAssignLeadSales()"><i class="fa-solid fa-check"></i> Xác Nhận Phân Công</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL 4: CHUYỂN ĐỔI LEAD THÀNH KHÁCH THUÊ (POST /api/v1/crm/leads/{id}/convert-to-tenant) -->
<div id="modal-convert-lead" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--md">
    <div class="mo-modal-head mo-modal-head--compact mo-modal-head--green">
      <h3 class="mo-modal-title--sm"><i class="fa-solid fa-award"></i> Chốt Hợp Đồng - Chuyển Đổi Sang Khách Thuê</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeConvertToTenantModal()">&times;</button>
    </div>
    <div class="mo-modal-body--18">
      <p class="lead-modal-desc--lg">
        Xác nhận chốt đàm phán thành công cho Lead <strong id="convert-lead-name" class="lead-modal-strong"></strong>. Hệ thống sẽ tự động tạo hồ sơ Khách Thuê Doanh Nghiệp (Tenant) mới để lập hợp đồng.
      </p>
      <div class="form-field mo-form-group">
        <label class="mo-form-label--plain">Tên Doanh Nghiệp / Công Ty <span class="mo-req">*</span></label>
        <input type="text" id="convert-company-name" class="filament-input-sm" required placeholder="Công ty Cổ phần Alpha" oninput="moClearFieldError('convert-company-name', 'err-convert-company-name')">
        <div class="field-error-slot" id="err-convert-company-name"></div>
      </div>
      <div class="form-field mo-form-group--lg">
        <label class="mo-form-label--plain">Mã Số Thuế (MST) <span class="mo-req">*</span></label>
        <input type="text" id="convert-tax-code" class="filament-input-sm" required placeholder="VD: 0312345678" oninput="moClearFieldError('convert-tax-code', 'err-convert-tax-code')">
        <div class="field-error-slot" id="err-convert-tax-code"></div>
      </div>
      <div class="mo-modal-foot">
        <button type="button" class="btn-mo-outline" onclick="closeConvertToTenantModal()">Hủy</button>
        <button type="button" id="btn-submit-convert-lead" class="btn-mo-primary btn-convert-lead" onclick="submitConvertToTenant()">
          <i class="fa-solid fa-arrow-right-to-bracket"></i> Tạo Khách Thuê & Chốt Won
        </button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL 5: THÔNG TIN BÀN GIAO TÀI KHOẢN KHÁCH THUÊ SAU KHI CONVERT -->
<div id="modal-lead-converted-credential" class="mo-modal mo-modal-overlay mo-modal-overlay--cred" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--500">
    <div class="mo-modal-head mo-modal-head--green">
      <h3 class="mo-modal-title">
        <i class="fa-solid fa-circle-check"></i> Chốt Thành Công & Khởi Tạo Khách Thuê
      </h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeLeadCredentialModal()">&times;</button>
    </div>
    <div class="mo-modal-body--22">
      <div class="lead-cred-banner">
        <div class="lead-cred-banner-title">
          <i class="fa-solid fa-sparkles"></i> Khách hàng đã được chuyển đổi sang hồ sơ Khách Thuê Doanh Nghiệp (Tenant)
        </div>
        <div class="lead-cred-banner-sub">
          Hồ sơ doanh nghiệp đã được khởi tạo để sẵn sàng lập hợp đồng thuê. Mật khẩu Tenant Portal sẽ được tự động kích hoạt và bàn giao khi Hợp đồng chính thức được duyệt.
        </div>
      </div>

      <div class="lead-cred-box">
        <div class="lead-cred-row">
          <span class="lead-cred-label">Mã Khách Thuê:</span>
          <strong id="cred-lead-code" class="lead-cred-code">---</strong>
        </div>
        <div class="lead-cred-row">
          <span class="lead-cred-label">Doanh nghiệp:</span>
          <strong id="cred-lead-company" class="lead-cred-company">---</strong>
        </div>
        <div class="lead-cred-row">
          <span class="lead-cred-label">Tài khoản (Email):</span>
          <strong id="cred-lead-email" class="lead-cred-val">---</strong>
        </div>
        <div class="lead-cred-row">
          <span class="lead-cred-label">Số điện thoại:</span>
          <strong id="cred-lead-phone" class="lead-cred-val">---</strong>
        </div>
        <div class="lead-cred-row--pwd">
          <span class="lead-cred-label--bold">Mật khẩu Portal:</span>
          <span id="cred-lead-password" class="lead-cred-pwd-pill">Cấp khi duyệt HĐ</span>
        </div>
      </div>

      <div class="lead-cred-actions">
        <button type="button" id="btn-lead-copy-cred" class="btn-mo-outline lead-cred-copy-btn" onclick="copyLeadCredential()">
          <i class="fa-solid fa-copy"></i> Sao Chép Thông Tin Bàn Giao
        </button>
        <button type="button" id="btn-lead-goto-contract" class="btn-mo-primary lead-cred-contract-btn">
          <i class="fa-solid fa-file-signature"></i> Chuyển Sang Lập Hợp Đồng Dự Thảo
        </button>
      </div>
    </div>
  </div>
</div>
