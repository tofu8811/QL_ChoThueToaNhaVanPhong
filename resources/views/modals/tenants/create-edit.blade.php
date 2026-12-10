<!-- MODAL 1: TẠO KHÁCH THUÊ MỚI (POST /api/v1/admin/tenants) -->
<div id="modal-create-tenant" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--540">
    <div class="mo-modal-head">
      <h3 class="mo-modal-title"><i class="fa-solid fa-building-user"></i> Tạo Hồ Sơ Khách Thuê Doanh Nghiệp Mới</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeCreateTenantModal()">&times;</button>
    </div>
    <form id="form-create-tenant" onsubmit="submitCreateTenant(event)" novalidate class="mo-modal-body--20">
      <div class="mo-form-grid-2--wide-left">
        <div class="form-field">
          <label class="mo-form-label">Tên Doanh Nghiệp / Công Ty <span class="mo-req">*</span></label>
          <input type="text" id="tenant-company-name" class="filament-input-sm" placeholder="Công ty TNHH VinaTech" oninput="moClearFieldError('tenant-company-name', 'err-tenant-company-name')">
          <div class="field-error-slot" id="err-tenant-company-name"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Mã Số Thuế (MST) <span class="mo-req">*</span></label>
          <input type="text" id="tenant-tax-code" class="filament-input-sm" placeholder="0312345678" oninput="moClearFieldError('tenant-tax-code', 'err-tenant-tax-code')">
          <div class="field-error-slot" id="err-tenant-tax-code"></div>
        </div>
      </div>
      <div class="mo-form-grid-2">
        <div class="form-field">
          <label class="mo-form-label">Người Đại Diện Pháp Luật <span class="mo-req">*</span></label>
          <input type="text" id="tenant-rep-name" class="filament-input-sm" placeholder="Nguyễn Văn B" oninput="moClearFieldError('tenant-rep-name', 'err-tenant-rep-name')">
          <div class="field-error-slot" id="err-tenant-rep-name"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Số Điện Thoại Liên Hệ <span class="mo-req">*</span></label>
          <input type="tel" id="tenant-contact-phone" class="filament-input-sm" placeholder="0987654321" oninput="moClearFieldError('tenant-contact-phone', 'err-tenant-contact-phone')">
          <div class="field-error-slot" id="err-tenant-contact-phone"></div>
        </div>
      </div>
      <div class="mo-form-grid-2--mid-left">
        <div class="form-field">
          <label class="mo-form-label">Email Đăng Nhập Portal <span class="mo-req">*</span></label>
          <input type="email" id="tenant-contact-email" class="filament-input-sm" placeholder="contact@vinatech.vn" oninput="moClearFieldError('tenant-contact-email', 'err-tenant-contact-email')">
          <div class="field-error-slot" id="err-tenant-contact-email"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Trạng Thái Hồ Sơ</label>
          <select id="tenant-status" class="filament-input-sm">
            <option value="ACTIVE">Đang Hoạt Động</option>
            <option value="LOCKED">Tạm Khóa / Ngừng Hoạt Động</option>
          </select>
        </div>
      </div>
      <div class="form-field mo-form-group">
        <label class="mo-form-label">Địa Chỉ Trụ Sở ĐKKD <span class="mo-req">*</span></label>
        <input type="text" id="tenant-address" class="filament-input-sm" placeholder="Tầng 10, Tòa nhà Bitexco, Q.1, TP.HCM" oninput="moClearFieldError('tenant-address', 'err-tenant-address')">
        <div class="field-error-slot" id="err-tenant-address"></div>
      </div>
      <div class="form-field mo-form-group--lg">
        <div class="tenant-pwd-head">
          <label class="tenant-pwd-label">Mật Khẩu Khởi Tạo Portal</label>
          <button type="button" onclick="document.getElementById('tenant-password').value='{{ \App\Helpers\PasswordHelper::DEFAULT_PASSWORD }}'; moClearFieldError('tenant-password', 'err-tenant-password');" class="btn-mo-outline tenant-pwd-default-btn">
            <i class="fa-solid fa-key"></i> Dùng MK Mặc Định
          </button>
        </div>
        <input type="text" id="tenant-password" class="filament-input-sm mo-input-mono" value="{{ \App\Helpers\PasswordHelper::DEFAULT_PASSWORD }}" placeholder="Để trống để tự cấp mật khẩu mặc định ({{ \App\Helpers\PasswordHelper::DEFAULT_PASSWORD }})..." oninput="moClearFieldError('tenant-password', 'err-tenant-password')">
        <div class="field-error-slot" id="err-tenant-password"></div>
      </div>
      <div class="mo-modal-foot--divided">
        <button type="button" class="btn-mo-outline" onclick="closeCreateTenantModal()">Hủy Bỏ</button>
        <button type="submit" id="btn-submit-create-tenant" class="btn-mo-orange"><i class="fa-solid fa-check"></i> Lưu Hồ Sơ Khách Thuê</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL 2: SỬA HỒ SƠ PHÁP LÝ KHÁCH THUÊ (PUT /api/v1/admin/tenants/{id}) -->
<div id="modal-edit-tenant" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--540">
    <div class="mo-modal-head">
      <h3 class="mo-modal-title"><i class="fa-solid fa-pen-to-square"></i> Cập Nhật Thông Tin Khách Thuê</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeEditTenantModal()">&times;</button>
    </div>
    <form id="form-edit-tenant" onsubmit="submitEditTenant(event)" novalidate class="mo-modal-body--20">
      <div class="mo-form-grid-2--wide-left">
        <div class="form-field">
          <label class="mo-form-label">Tên Doanh Nghiệp <span class="mo-req">*</span></label>
          <input type="text" id="edit-tenant-company-name" class="filament-input-sm" oninput="moClearFieldError('edit-tenant-company-name', 'err-edit-tenant-company-name')">
          <div class="field-error-slot" id="err-edit-tenant-company-name"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Mã Số Thuế (MST)</label>
          <input type="text" id="edit-tenant-tax-code" class="filament-input-sm" oninput="moClearFieldError('edit-tenant-tax-code', 'err-edit-tenant-tax-code')">
          <div class="field-error-slot" id="err-edit-tenant-tax-code"></div>
        </div>
      </div>
      <div class="mo-form-grid-2">
        <div class="form-field">
          <label class="mo-form-label">Người Đại Diện</label>
          <input type="text" id="edit-tenant-rep-name" class="filament-input-sm" oninput="moClearFieldError('edit-tenant-rep-name', 'err-edit-tenant-rep-name')">
          <div class="field-error-slot" id="err-edit-tenant-rep-name"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Số Điện Thoại</label>
          <input type="tel" id="edit-tenant-contact-phone" class="filament-input-sm" oninput="moClearFieldError('edit-tenant-contact-phone', 'err-edit-tenant-contact-phone')">
          <div class="field-error-slot" id="err-edit-tenant-contact-phone"></div>
        </div>
      </div>
      <div class="mo-form-grid-2--mid-left">
        <div class="form-field">
          <label class="mo-form-label">Email Đăng Nhập Portal <span class="mo-req">*</span></label>
          <input type="email" id="edit-tenant-contact-email" class="filament-input-sm" oninput="moClearFieldError('edit-tenant-contact-email', 'err-edit-tenant-contact-email')">
          <div class="field-error-slot" id="err-edit-tenant-contact-email"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Trạng Thái</label>
          <select id="edit-tenant-status" class="filament-input-sm">
            <option value="ACTIVE">Đang Hoạt Động</option>
            <option value="LOCKED">Tạm Khóa / Ngừng Hoạt Động</option>
          </select>
        </div>
      </div>
      <div class="form-field mo-form-group--lg">
        <label class="mo-form-label">Địa Chỉ Trụ Sở ĐKKD <span class="mo-req">*</span></label>
        <input type="text" id="edit-tenant-address" class="filament-input-sm" oninput="moClearFieldError('edit-tenant-address', 'err-edit-tenant-address')">
        <div class="field-error-slot" id="err-edit-tenant-address"></div>
      </div>
      <div class="mo-modal-foot--divided">
        <button type="button" class="btn-mo-outline" onclick="closeEditTenantModal()">Đóng</button>
        <button type="submit" id="btn-submit-edit-tenant" class="btn-mo-primary"><i class="fa-solid fa-save"></i> Cập Nhật Hồ Sơ</button>
      </div>
    </form>
  </div>
</div>

