    <!-- 1. MODAL ADMIN: THÊM / SỬA (API 73 & 75) -->
    <div id="staff-admin-modal" class="mo-modal">
      <div class="mo-modal-content mo-modal-dialog--520-plain">
        <div class="mo-modal-header mo-modal-head--gradient-navy">
          <div>
            <h3 id="staff-admin-modal-title" class="mo-modal-title--lg">
              <i class="fa-solid fa-user-shield"></i> Thêm Quản Trị Viên Mới
            </h3>
            <span class="mo-modal-subtitle">Quyền Quản trị viên hệ thống (Admin)</span>
          </div>
          <button class="mo-modal-close mo-modal-close--white" onclick="closeModal('staff-admin-modal')">&times;</button>
        </div>
        <div class="mo-modal-body mo-modal-body--22">
          <form id="form-staff-admin" onsubmit="handleStaffAdminSubmit(event)">
            <input type="hidden" id="admin-form-id" value="">
            <input type="hidden" id="admin-form-mode" value="create">

            <div class="mo-form-group--md">
              <label class="staff-form-label">Họ và tên Quản trị viên <span class="mo-req">*</span></label>
              <input type="text" id="admin-form-fullname" class="form-control staff-form-input" placeholder="VD: Nguyễn Văn An" oninput="moClearFieldError('admin-form-fullname', 'err-admin-fullname')">
              <div id="err-admin-fullname" class="field-error-slot mo-field-error" style="display:none;"></div>
            </div>

            <div class="mo-form-group--md">
              <label class="staff-form-label">Email đăng nhập <span class="mo-req">*</span></label>
              <input type="email" id="admin-form-email" class="form-control staff-form-input" placeholder="admin@domain.com" oninput="moClearFieldError('admin-form-email', 'err-admin-email')">
              <div id="err-admin-email" class="field-error-slot mo-field-error" style="display:none;"></div>
            </div>

            <div class="mo-form-group--md">
              <label class="staff-form-label">Số điện thoại liên hệ</label>
              <input type="tel" id="admin-form-phone" class="form-control staff-form-input" placeholder="0901234567" oninput="moSanitizeNumeric(this); moClearFieldError('admin-form-phone', 'err-admin-phone')">
              <div id="err-admin-phone" class="field-error-slot mo-field-error" style="display:none;"></div>
            </div>

            <div id="admin-form-password-group" class="mo-form-group--md">
              <div class="staff-pwd-head">
                <label class="staff-pwd-label">
                  Mật khẩu đăng nhập <span id="admin-form-password-req" class="mo-req" style="display:none;">*</span>
                </label>
                <button type="button" onclick="generateRandomPasswordForInput('admin-form-password', 'Ad@')" class="btn-mo-outline tenant-pwd-default-btn" title="Điền mật khẩu mặc định">
                  <i class="fa-solid fa-key"></i> Dùng MK Mặc Định
                </button>
              </div>
              <div class="mo-input-wrap">
                <input type="password" id="admin-form-password" class="form-control staff-form-input--pwd" placeholder="Để trống để hệ thống tự đặt mật khẩu mặc định (123456Aa@)..." oninput="moClearFieldError('admin-form-password', 'err-admin-password')">
                <button type="button" class="staff-pwd-toggle-btn" onclick="moTogglePasswordVisibility('admin-form-password', this)" title="Ẩn/Hiện mật khẩu">
                  <i class="fa-regular fa-eye"></i>
                </button>
              </div>
              <small id="admin-form-password-hint" class="staff-pwd-hint">Để trống nếu không muốn đổi (khi sửa) hoặc để hệ thống tự sinh và gửi email (khi tạo mới).</small>
              <div id="err-admin-password" class="field-error-slot mo-field-error" style="display:none;"></div>
            </div>

            <div id="admin-form-issuper-group" class="staff-issuper-box">
              <label id="admin-form-issuper-label" class="staff-issuper-label">
                <input type="checkbox" id="admin-form-issuper" class="staff-issuper-checkbox">
                <span id="admin-form-issuper-text">Cấp quyền Admin cấp cao (Toàn quyền quản trị nhân sự)</span>
              </label>
              <div id="admin-form-issuper-hint" class="staff-guard-hint" style="display:none;">
                <i class="fa-solid fa-shield-halved staff-guard-hint-icon"></i>
                <span><strong>Bảo vệ phiên đăng nhập:</strong> Bạn không thể tự tước quyền Admin cấp cao của chính mình để tránh mất quyền quản trị.</span>
              </div>
            </div>

            <div class="mo-form-group--xl">
              <label class="staff-form-label">Trạng thái tài khoản</label>
              <select id="admin-form-status" class="form-control staff-form-input staff-form-select-trans">
                <option value="ACTIVE">Hoạt động (ACTIVE)</option>
                <option value="LOCKED">Tạm khóa (LOCKED)</option>
                <option value="PENDING">Chờ kích hoạt (PENDING)</option>
              </select>
              <div id="admin-form-status-hint" class="staff-guard-hint" style="display:none;">
                <i class="fa-solid fa-lock staff-guard-hint-icon"></i>
                <span><strong>Bảo vệ phiên đăng nhập:</strong> Bạn không thể tự khóa hoặc đổi trạng thái tài khoản đang đăng nhập của chính mình.</span>
              </div>
            </div>

            <div class="mo-modal-foot--10">
              <button type="button" class="btn-mo-outline" onclick="closeModal('staff-admin-modal')">Hủy bỏ</button>
              <button type="submit" id="btn-submit-staff-admin" class="btn-mo-orange">
                <i class="fa-solid fa-floppy-disk"></i> Lưu Thông Tin
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- 2. MODAL CHI TIẾT ADMIN (API 74) -->
    <div id="staff-admin-detail-modal" class="mo-modal">
      <div class="mo-modal-content mo-modal-dialog--480-plain">
        <div class="mo-modal-header mo-modal-head--navy-solid">
          <h3 class="mo-modal-title"><i class="fa-solid fa-id-badge"></i> Chi Tiết Quản Trị Viên</h3>
          <button class="mo-modal-close mo-modal-close--white" onclick="closeModal('staff-admin-detail-modal')">&times;</button>
        </div>
        <div class="mo-modal-body mo-modal-body--20" id="body-staff-admin-detail">
          <div class="staff-detail-loading"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải dữ liệu...</div>
        </div>
      </div>
    </div>

