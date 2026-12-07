<!-- ==========================================================================
         MODULE 5: STAFF & RBAC MODALS (ENDPOINTS 72 - 91)
         ========================================================================== -->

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

    <!-- 3. MODAL SALES: THÊM / SỬA (API 78 & 80) -->
    <div id="staff-sale-modal" class="mo-modal">
      <div class="mo-modal-content mo-modal-dialog--600">
        <div class="mo-modal-header mo-modal-head--gradient-blue">
          <div>
            <h3 id="staff-sale-modal-title" class="mo-modal-title--lg">
              <i class="fa-solid fa-user-tie"></i> Thêm Nhân Viên Sales Mới
            </h3>
            <span class="mo-modal-subtitle">Quản trị nhân sự & phân bổ Lead khách hàng</span>
          </div>
          <button class="mo-modal-close mo-modal-close--white" onclick="closeModal('staff-sale-modal')">&times;</button>
        </div>
        <div class="mo-modal-body mo-modal-body--22-scroll">
          <form id="form-staff-sale" onsubmit="handleStaffSaleSubmit(event)">
            <input type="hidden" id="sale-form-id" value="">
            <input type="hidden" id="sale-form-mode" value="create">

            <div class="staff-grid-code-name">
              <div>
                <label class="staff-form-label">Mã nhân viên</label>
                <input type="text" id="sale-form-code" readonly class="form-control staff-form-input--code" placeholder="Tự động cấp...">
                <small class="contract-auto-hint"><i class="fa-solid fa-lock contract-auto-hint-icon"></i> Tự động từ CSDL</small>
              </div>
              <div>
                <label class="staff-form-label">Họ và tên <span class="mo-req">*</span></label>
                <input type="text" id="sale-form-fullname" class="form-control staff-form-input" placeholder="VD: Lê Hoàng Long" oninput="moClearFieldError('sale-form-fullname', 'err-sale-fullname')">
                <div id="err-sale-fullname" class="field-error-slot mo-field-error" style="display:none;"></div>
              </div>
            </div>

            <div class="staff-grid-2">
              <div>
                <label class="staff-form-label">Email đăng nhập <span class="mo-req">*</span></label>
                <input type="email" id="sale-form-email" class="form-control staff-form-input" placeholder="long.le@domain.com" oninput="moClearFieldError('sale-form-email', 'err-sale-email')">
                <div id="err-sale-email" class="field-error-slot mo-field-error" style="display:none;"></div>
              </div>
              <div>
                <label class="staff-form-label">Số điện thoại</label>
                <input type="tel" id="sale-form-phone" class="form-control staff-form-input" placeholder="0908889999" oninput="moSanitizeNumeric(this); moClearFieldError('sale-form-phone', 'err-sale-phone')">
                <div id="err-sale-phone" class="field-error-slot mo-field-error" style="display:none;"></div>
              </div>
            </div>

            <div id="sale-form-password-group" class="mo-form-group--md">
              <div class="staff-pwd-head">
                <label class="staff-pwd-label">
                  Mật khẩu đăng nhập <span id="sale-form-password-req" class="mo-req" style="display:none;">*</span>
                </label>
                <button type="button" onclick="generateRandomPasswordForInput('sale-form-password', 'Sa@')" class="btn-mo-outline tenant-pwd-default-btn" title="Điền mật khẩu mặc định">
                  <i class="fa-solid fa-key"></i> Dùng MK Mặc Định
                </button>
              </div>
              <div class="mo-input-wrap">
                <input type="password" id="sale-form-password" class="form-control staff-form-input--pwd" placeholder="Để trống để hệ thống tự đặt mật khẩu mặc định (123456Aa@)..." oninput="moClearFieldError('sale-form-password', 'err-sale-password')">
                <button type="button" class="staff-pwd-toggle-btn" onclick="moTogglePasswordVisibility('sale-form-password', this)" title="Ẩn/Hiện mật khẩu">
                  <i class="fa-regular fa-eye"></i>
                </button>
              </div>
              <small id="sale-form-password-hint" class="staff-pwd-hint">Để trống nếu không muốn đổi (khi sửa) hoặc để hệ thống tự sinh và gửi email (khi tạo mới).</small>
              <div id="err-sale-password" class="field-error-slot mo-field-error" style="display:none;"></div>
            </div>

            <div class="staff-grid-2">
              <div>
                <label class="staff-form-label">Hạn mức Lead cùng lúc (Max)</label>
                <input type="number" id="sale-form-max-leads" min="1" value="10" class="form-control staff-form-input">
              </div>
              <div>
                <label class="staff-form-label">Tỷ lệ hoa hồng (%)</label>
                <input type="number" step="0.1" id="sale-form-commission" placeholder="VD: 5.0" class="form-control staff-form-input">
              </div>
            </div>

            <div class="mo-form-group--xl">
              <label class="staff-form-label">Trạng thái làm việc</label>
              <select id="sale-form-status" class="form-control staff-form-input">
                <option value="ACTIVE">Hoạt động (ACTIVE - Nhận Lead)</option>
                <option value="LOCKED">Tạm ngưng (LOCKED - Loại khỏi vòng phân bổ)</option>
                <option value="PENDING">Chờ kích hoạt (PENDING)</option>
              </select>
            </div>

            <div class="mo-modal-foot--10">
              <button type="button" class="btn-mo-outline" onclick="closeModal('staff-sale-modal')">Hủy bỏ</button>
              <button type="submit" id="btn-submit-staff-sale" class="btn-mo-orange">
                <i class="fa-solid fa-floppy-disk"></i> Lưu Nhân Viên Sales
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- 4. MODAL CHI TIẾT SALES (API 79) -->
    <div id="staff-sale-detail-modal" class="mo-modal">
      <div class="mo-modal-content mo-modal-dialog--580-plain">
        <div class="mo-modal-header mo-modal-head--blue-solid">
          <h3 class="mo-modal-title"><i class="fa-solid fa-id-card"></i> Hồ Sơ Sales & Hiệu Suất KPI</h3>
          <button class="mo-modal-close mo-modal-close--white" onclick="closeModal('staff-sale-detail-modal')">&times;</button>
        </div>
        <div class="mo-modal-body mo-modal-body--20" id="body-staff-sale-detail">
          <div class="staff-detail-loading"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải dữ liệu...</div>
        </div>
      </div>
    </div>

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

    <!-- 7. MODAL KẾ TOÁN (ACCOUNTANTS): THÊM / SỬA (API 88 & 90) -->
    <div id="staff-accountant-modal" class="mo-modal">
      <div class="mo-modal-content mo-modal-dialog--600">
        <div class="mo-modal-header mo-modal-head--gradient-emerald">
          <div>
            <h3 id="staff-accountant-modal-title" class="mo-modal-title--lg">
              <i class="fa-solid fa-calculator"></i> Thêm Nhân Viên Kế Toán Mới
            </h3>
            <span class="mo-modal-subtitle">Quản lý hóa đơn cước phí & công nợ tòa nhà</span>
          </div>
          <button class="mo-modal-close mo-modal-close--white" onclick="closeModal('staff-accountant-modal')">&times;</button>
        </div>
        <div class="mo-modal-body mo-modal-body--22-scroll">
          <form id="form-staff-accountant" onsubmit="handleStaffAccountantSubmit(event)">
            <input type="hidden" id="acc-form-id" value="">
            <input type="hidden" id="acc-form-mode" value="create">

            <div class="staff-grid-code-name">
              <div>
                <label class="staff-form-label">Mã nhân viên</label>
                <input type="text" id="acc-form-code" readonly class="form-control staff-form-input--code" placeholder="Tự động cấp...">
                <small class="contract-auto-hint"><i class="fa-solid fa-lock contract-auto-hint-icon"></i> Tự động từ CSDL</small>
              </div>
              <div>
                <label class="staff-form-label">Họ và tên <span class="mo-req">*</span></label>
                <input type="text" id="acc-form-fullname" class="form-control staff-form-input" placeholder="VD: Trần Thị Mai" oninput="moClearFieldError('acc-form-fullname', 'err-acc-fullname')">
                <div id="err-acc-fullname" class="field-error-slot mo-field-error" style="display:none;"></div>
              </div>
            </div>

            <div class="staff-grid-2">
              <div>
                <label class="staff-form-label">Email đăng nhập <span class="mo-req">*</span></label>
                <input type="email" id="acc-form-email" class="form-control staff-form-input" placeholder="mai.tran@domain.com" oninput="moClearFieldError('acc-form-email', 'err-acc-email')">
                <div id="err-acc-email" class="field-error-slot mo-field-error" style="display:none;"></div>
              </div>
              <div>
                <label class="staff-form-label">Số điện thoại</label>
                <input type="tel" id="acc-form-phone" class="form-control staff-form-input" placeholder="0933334444" oninput="moSanitizeNumeric(this); moClearFieldError('acc-form-phone', 'err-acc-phone')">
                <div id="err-acc-phone" class="field-error-slot mo-field-error" style="display:none;"></div>
              </div>
            </div>

            <div id="acc-form-password-group" class="mo-form-group--md">
              <div class="staff-pwd-head">
                <label class="staff-pwd-label">
                  Mật khẩu đăng nhập <span id="acc-form-password-req" class="mo-req" style="display:none;">*</span>
                </label>
                <button type="button" onclick="generateRandomPasswordForInput('acc-form-password', 'Ac@')" class="btn-mo-outline tenant-pwd-default-btn" title="Điền mật khẩu mặc định">
                  <i class="fa-solid fa-key"></i> Dùng MK Mặc Định
                </button>
              </div>
              <div class="mo-input-wrap">
                <input type="password" id="acc-form-password" class="form-control staff-form-input--pwd" placeholder="Để trống để hệ thống tự đặt mật khẩu mặc định (123456Aa@)..." oninput="moClearFieldError('acc-form-password', 'err-acc-password')">
                <button type="button" class="staff-pwd-toggle-btn" onclick="moTogglePasswordVisibility('acc-form-password', this)" title="Ẩn/Hiện mật khẩu">
                  <i class="fa-regular fa-eye"></i>
                </button>
              </div>
              <small id="acc-form-password-hint" class="staff-pwd-hint">Để trống nếu không muốn đổi (khi sửa) hoặc để hệ thống tự sinh và gửi email (khi tạo mới).</small>
              <div id="err-acc-password" class="field-error-slot mo-field-error" style="display:none;"></div>
            </div>

            <div class="staff-acc-adjust-box">
              <label class="staff-acc-adjust-label">
                <input type="checkbox" id="acc-form-can-adjust" class="staff-acc-adjust-checkbox">
                <span>Cho phép phê duyệt phiếu điều chỉnh cước (can_approve_adjustment)</span>
              </label>
            </div>

            <div class="mo-form-group--xl">
              <label class="staff-form-label">Trạng thái</label>
              <select id="acc-form-status" class="form-control staff-form-input">
                <option value="ACTIVE">Hoạt động (ACTIVE)</option>
                <option value="LOCKED">Tạm khóa (LOCKED)</option>
                <option value="PENDING">Chờ kích hoạt (PENDING)</option>
              </select>
            </div>

            <div class="mo-modal-foot--10">
              <button type="button" class="btn-mo-outline" onclick="closeModal('staff-accountant-modal')">Hủy bỏ</button>
              <button type="submit" id="btn-submit-staff-accountant" class="btn-mo-orange">
                <i class="fa-solid fa-floppy-disk"></i> Lưu Kế Toán
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- 8. MODAL CHI TIẾT KẾ TOÁN (API 89) -->
    <div id="staff-accountant-detail-modal" class="mo-modal">
      <div class="mo-modal-content mo-modal-dialog--540">
        <div class="mo-modal-header mo-modal-head--emerald-dark-solid">
          <h3 class="mo-modal-title"><i class="fa-solid fa-calculator"></i> Chi Tiết Nhân Viên Kế Toán</h3>
          <button class="mo-modal-close mo-modal-close--white" onclick="closeModal('staff-accountant-detail-modal')">&times;</button>
        </div>
        <div class="mo-modal-body mo-modal-body--20" id="body-staff-accountant-detail">
          <div class="staff-detail-loading"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải dữ liệu...</div>
        </div>
      </div>
    </div>

    <!-- 9. MODAL THÔNG BÁO MẬT KHẨU KHỞI TẠO / CẤP LẠI (ONE-TIME CREDENTIAL MODAL) -->
    <div id="staff-credential-success-modal" class="mo-modal">
      <div class="mo-modal-content mo-modal-dialog--480-cred">
        <div class="mo-modal-header mo-modal-head--gradient-emerald-bright">
          <h3 id="staff-credential-modal-title" class="mo-modal-title--16-5-flex">
            <i class="fa-solid fa-circle-check"></i> Cấp Mật Khẩu Thành Công
          </h3>
          <button class="mo-modal-close mo-modal-close--white" onclick="closeModal('staff-credential-success-modal')">&times;</button>
        </div>
        <div class="mo-modal-body mo-modal-body--22">
          <p id="staff-credential-modal-desc" class="staff-cred-desc">
            Tài khoản nhân sự đã được thiết lập thành công. Vui lòng sao chép mật khẩu bên dưới:
          </p>
          
          <div class="staff-cred-box">
            <div class="staff-cred-row">
              <span class="lead-cred-label">Họ và tên:</span>
              <strong id="staff-credential-name" class="staff-cred-val">---</strong>
            </div>
            <div class="staff-cred-row">
              <span class="lead-cred-label">Email đăng nhập:</span>
              <strong id="staff-credential-email" class="staff-cred-val--mono">---</strong>
            </div>
            <div class="staff-cred-pwd-row">
              <span class="staff-cred-pwd-label">Mật khẩu:</span>
              <div class="staff-cred-pwd-actions">
                <code id="staff-credential-password" class="staff-cred-pwd-code">---</code>
                <button type="button" class="btn-mo-outline staff-cred-copy-btn" onclick="copyStaffCredentialPassword()" title="Sao chép mật khẩu">
                  <i class="fa-regular fa-copy"></i>
                </button>
              </div>
            </div>
          </div>

          <div class="staff-cred-mail-note">
            <i class="fa-solid fa-envelope-circle-check staff-cred-mail-icon"></i>
            <span>Thông tin tài khoản và mật khẩu đã được tự động xếp vào hàng đợi gửi email thông báo cho nhân sự.</span>
          </div>

          <div class="mo-modal-foot">
            <button type="button" class="btn-mo-primary staff-cred-close-btn" onclick="closeModal('staff-credential-success-modal')">
              <i class="fa-solid fa-check"></i> Đóng
            </button>
          </div>
        </div>
      </div>
    </div>
