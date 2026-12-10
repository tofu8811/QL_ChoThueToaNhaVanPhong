    <!-- 5. MODAL BAN QUẢN LÝ (PM): THÊM / SỬA (API 83 & 85) -->
    <div id="staff-pm-modal" class="mo-modal">
      <div class="mo-modal-content mo-modal-dialog--600">
        <div class="mo-modal-header mo-modal-head--gradient-amber">
          <div>
            <h3 id="staff-pm-modal-title" class="mo-modal-title--lg">
              <i class="fa-solid fa-helmet-safety"></i> Thêm Nhân Sự Ban Quản Lý (PM)
            </h3>
            <span class="mo-modal-subtitle">Quản lý kỹ thuật, sự cố bảo trì & dịch vụ tòa nhà</span>
          </div>
          <button class="mo-modal-close mo-modal-close--white" onclick="closeModal('staff-pm-modal')">&times;</button>
        </div>
        <div class="mo-modal-body mo-modal-body--22-scroll">
          <form id="form-staff-pm" onsubmit="handleStaffPmSubmit(event)">
            <input type="hidden" id="pm-form-id" value="">
            <input type="hidden" id="pm-form-mode" value="create">

            <div class="staff-grid-code-name">
              <div>
                <label class="staff-form-label">Mã nhân viên</label>
                <input type="text" id="pm-form-code" readonly class="form-control staff-form-input--code" placeholder="Tự động cấp...">
                <small class="contract-auto-hint"><i class="fa-solid fa-lock contract-auto-hint-icon"></i> Tự động từ CSDL</small>
              </div>
              <div>
                <label class="staff-form-label">Họ và tên <span class="mo-req">*</span></label>
                <input type="text" id="pm-form-fullname" class="form-control staff-form-input" placeholder="VD: Đỗ Minh Quang" oninput="moClearFieldError('pm-form-fullname', 'err-pm-fullname')">
                <div id="err-pm-fullname" class="field-error-slot mo-field-error" style="display:none;"></div>
              </div>
            </div>

            <div class="staff-grid-2">
              <div>
                <label class="staff-form-label">Email đăng nhập <span class="mo-req">*</span></label>
                <input type="email" id="pm-form-email" class="form-control staff-form-input" placeholder="pm.quang@domain.com" oninput="moClearFieldError('pm-form-email', 'err-pm-email')">
                <div id="err-pm-email" class="field-error-slot mo-field-error" style="display:none;"></div>
              </div>
              <div>
                <label class="staff-form-label">Số điện thoại di động</label>
                <input type="tel" id="pm-form-phone" class="form-control staff-form-input" placeholder="0912345678" oninput="moSanitizeNumeric(this); moClearFieldError('pm-form-phone', 'err-pm-phone')">
                <div id="err-pm-phone" class="field-error-slot mo-field-error" style="display:none;"></div>
              </div>
            </div>

            <div class="staff-grid-2">
              <div>
                <label class="staff-form-label">Hotline sự cố khẩn cấp (24/7)</label>
                <input type="tel" id="pm-form-hotline" class="form-control staff-form-input" placeholder="VD: 0909000111" oninput="moSanitizeNumeric(this); moClearFieldError('pm-form-hotline', 'err-pm-hotline')">
                <div id="err-pm-hotline" class="field-error-slot mo-field-error" style="display:none;"></div>
              </div>
              <div>
                <label class="staff-form-label">Bộ phận chuyên trách</label>
                <select id="pm-form-department" class="form-control staff-form-input">
                  <option value="TECHNICAL">Kỹ thuật & Cơ điện (TECHNICAL)</option>
                  <option value="SECURITY">An ninh & Bảo vệ (SECURITY)</option>
                  <option value="CLEANING">Vệ sinh & Môi trường (CLEANING)</option>
                  <option value="CUSTOMER_CARE">Chăm sóc khách thuê (CUSTOMER_CARE)</option>
                </select>
              </div>
            </div>

            <div id="pm-form-password-group" class="mo-form-group--md">
              <div class="staff-pwd-head">
                <label class="staff-pwd-label">
                  Mật khẩu đăng nhập <span id="pm-form-password-req" class="mo-req" style="display:none;">*</span>
                </label>
                <button type="button" onclick="generateRandomPasswordForInput('pm-form-password', 'Pm@')" class="btn-mo-outline tenant-pwd-default-btn" title="Điền mật khẩu mặc định">
                  <i class="fa-solid fa-key"></i> Dùng MK Mặc Định
                </button>
              </div>
              <div class="mo-input-wrap">
                <input type="password" id="pm-form-password" class="form-control staff-form-input--pwd" placeholder="Để trống để hệ thống tự đặt mật khẩu mặc định (123456Aa@)..." oninput="moClearFieldError('pm-form-password', 'err-pm-password')">
                <button type="button" class="staff-pwd-toggle-btn" onclick="moTogglePasswordVisibility('pm-form-password', this)" title="Ẩn/Hiện mật khẩu">
                  <i class="fa-regular fa-eye"></i>
                </button>
              </div>
              <small id="pm-form-password-hint" class="staff-pwd-hint">Để trống nếu không muốn đổi (khi sửa) hoặc để hệ thống tự sinh và gửi email (khi tạo mới).</small>
              <div id="err-pm-password" class="field-error-slot mo-field-error" style="display:none;"></div>
            </div>

            <div class="mo-form-group--xl">
              <label class="staff-form-label">Trạng thái</label>
              <select id="pm-form-status" class="form-control staff-form-input">
                <option value="ACTIVE">Hoạt động (ACTIVE)</option>
                <option value="LOCKED">Tạm khóa (LOCKED)</option>
                <option value="PENDING">Chờ kích hoạt (PENDING)</option>
              </select>
            </div>

            <div class="mo-modal-foot--10">
              <button type="button" class="btn-mo-outline" onclick="closeModal('staff-pm-modal')">Hủy bỏ</button>
              <button type="submit" id="btn-submit-staff-pm" class="btn-mo-orange">
                <i class="fa-solid fa-floppy-disk"></i> Lưu Nhân Sự BQL
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- 6. MODAL CHI TIẾT BQL (PM) (API 84) -->
    <div id="staff-pm-detail-modal" class="mo-modal">
      <div class="mo-modal-content mo-modal-dialog--540">
        <div class="mo-modal-header mo-modal-head--amber-dark-solid">
          <h3 class="mo-modal-title"><i class="fa-solid fa-helmet-safety"></i> Chi Tiết Ban Quản Lý</h3>
          <button class="mo-modal-close mo-modal-close--white" onclick="closeModal('staff-pm-detail-modal')">&times;</button>
        </div>
        <div class="mo-modal-body mo-modal-body--20" id="body-staff-pm-detail">
          <div class="staff-detail-loading"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải dữ liệu...</div>
        </div>
      </div>
    </div>

