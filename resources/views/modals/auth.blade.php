<!-- Auth Login Modal (Xác Thực Đa Tác Nhân) -->
    <div id="login-modal" class="mo-modal">
      <div class="login-modal-box">
        <!-- Header Sang Trọng -->
        <div class="login-modal-header">
          <div class="login-header-badge">
            <i class="fa-solid fa-shield-halved"></i> Cổng Đăng Nhập Hệ Thống
          </div>
          <h3 class="login-modal-title">Đăng Nhập Hệ Thống Quản Trị</h3>
          <p class="login-modal-sub">Truy cập không gian làm việc số theo vai trò của bạn</p>
          <div class="login-modal-close" onclick="closeLoginModal()">
            <i class="fa-solid fa-xmark"></i>
          </div>
        </div>

        <!-- Body Modal -->
        <div class="login-modal-body">
          <!-- Chọn nhanh vai trò thử nghiệm (Quick 1-Click) -->
          <div class="auth-quick-wrap">
            <div class="auth-quick-head">
              <span class="auth-quick-label">
                <i class="fa-solid fa-bolt auth-quick-bolt"></i> Chọn nhanh vai trò dùng thử:
              </span>
              <span class="auth-quick-trigger" onclick="selectSampleRole('admin', document.getElementById('chip-role-admin'), true)">⚡ 1-Click Đăng nhập</span>
            </div>

            <div class="sample-roles-grid">
              <!-- Role 1: Admin -->
              <div class="sample-role-pill" id="chip-role-admin" onclick="selectSampleRole('admin', this)" ondblclick="selectSampleRole('admin', this, true)">
                <div class="sample-role-icon sample-role-icon--admin">
                  <i class="fa-solid fa-crown"></i>
                </div>
                <div class="sample-role-meta sample-role-meta--grow">
                  <strong>Admin</strong>
                  <small>Toàn quyền hệ thống</small>
                </div>
                <button type="button" class="btn-pill-direct-login" onclick="event.stopPropagation(); selectSampleRole('admin', document.getElementById('chip-role-admin'), true);" title="Đăng nhập ngay">
                  Vào ngay
                </button>
              </div>

              <!-- Role 2: Ban Quản Lý (PM) -->
              <div class="sample-role-pill" id="chip-role-pm" onclick="selectSampleRole('pm', this)" ondblclick="selectSampleRole('pm', this, true)">
                <div class="sample-role-icon sample-role-icon--pm">
                  <i class="fa-solid fa-building-user"></i>
                </div>
                <div class="sample-role-meta sample-role-meta--grow">
                  <strong>Ban Quản Lý (PM)</strong>
                  <small>Vận hành tòa nhà</small>
                </div>
                <button type="button" class="btn-pill-direct-login" onclick="event.stopPropagation(); selectSampleRole('pm', document.getElementById('chip-role-pm'), true);" title="Đăng nhập ngay">
                  Vào ngay
                </button>
              </div>

              <!-- Role 3: Sales / Môi Giới -->
              <div class="sample-role-pill" id="chip-role-sales" onclick="selectSampleRole('sales', this)" ondblclick="selectSampleRole('sales', this, true)">
                <div class="sample-role-icon sample-role-icon--sales">
                  <i class="fa-solid fa-briefcase"></i>
                </div>
                <div class="sample-role-meta sample-role-meta--grow">
                  <strong>Chuyên Viên Sales</strong>
                  <small>Leads & Báo giá</small>
                </div>
                <button type="button" class="btn-pill-direct-login" onclick="event.stopPropagation(); selectSampleRole('sales', document.getElementById('chip-role-sales'), true);" title="Đăng nhập ngay">
                  Vào ngay
                </button>
              </div>

              <!-- Role 4: Kế Toán Công Nợ -->
              <div class="sample-role-pill" id="chip-role-accountant" onclick="selectSampleRole('accountant', this)" ondblclick="selectSampleRole('accountant', this, true)">
                <div class="sample-role-icon sample-role-icon--accountant">
                  <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
                <div class="sample-role-meta sample-role-meta--grow">
                  <strong>Kế Toán (Acc)</strong>
                  <small>Công nợ & Thanh toán</small>
                </div>
                <button type="button" class="btn-pill-direct-login" onclick="event.stopPropagation(); selectSampleRole('accountant', document.getElementById('chip-role-accountant'), true);" title="Đăng nhập ngay">
                  Vào ngay
                </button>
              </div>

              <!-- Role 5: Doanh Nghiệp Khách Thuê -->
              <div class="sample-role-pill sample-role-pill--full" id="chip-role-tenant" onclick="selectSampleRole('tenant', this)" ondblclick="selectSampleRole('tenant', this, true)">
                <div class="sample-role-icon sample-role-icon--tenant">
                  <i class="fa-solid fa-building"></i>
                </div>
                <div class="sample-role-meta sample-role-meta--grow">
                  <strong>Khách Thuê Doanh Nghiệp (Tenant)</strong>
                  <small>Cty Demo Tech — Hợp đồng, Ticket & Hóa đơn</small>
                </div>
                <button type="button" class="btn-pill-direct-login" onclick="event.stopPropagation(); selectSampleRole('tenant', document.getElementById('chip-role-tenant'), true);" title="Đăng nhập ngay">
                  Vào ngay
                </button>
              </div>
            </div>
          </div>

          <div class="login-divider-text">
            <span>Hoặc nhập tài khoản</span>
          </div>

          <!-- Main Login Form (Validation 0ms) -->
          <form id="auth-login-form" novalidate onsubmit="handleLoginSubmit(event)">
            <!-- Email Field -->
            <div class="mo-form-group">
              <label for="login-email" class="mo-form-label--md">Địa chỉ Email đăng nhập <span class="mo-req">*</span></label>
              <div class="mo-input-wrap">
                <i class="fa-solid fa-envelope mo-input-icon"></i>
                <input type="email" id="login-email" class="mo-input-icon-field" placeholder="name@company.com" autocomplete="email" oninput="moClearFieldError('login-email', 'err-login-email')">
              </div>
              <div class="field-error-slot mo-field-error" id="err-login-email" style="display:none;"></div>
            </div>

            <!-- Password Field -->
            <div class="mo-form-group--sm">
              <label for="login-password" class="mo-form-label--md">Mật khẩu <span class="mo-req">*</span></label>
              <div class="mo-input-wrap">
                <i class="fa-solid fa-lock mo-input-icon"></i>
                <input type="password" id="login-password" class="mo-input-icon-field" placeholder="••••••••" autocomplete="current-password" oninput="moClearFieldError('login-password', 'err-login-password')">
                <button type="button" class="toggle-pwd-btn mo-toggle-pwd-btn" onclick="moTogglePasswordVisibility('login-password', this)" title="Ẩn/Hiện mật khẩu">
                  <i class="fa-regular fa-eye" id="pwd-eye-icon"></i>
                </button>
              </div>
              <div class="field-error-slot mo-field-error" id="err-login-password" style="display:none;"></div>
            </div>

            <!-- Forgot Password Link -->
            <div class="auth-forgot-row">
              <a href="javascript:void(0)" onclick="openForgotPasswordModal()" class="auth-forgot-link">
                <i class="fa-solid fa-key auth-forgot-icon"></i>Quên mật khẩu?
              </a>
            </div>

            <!-- Error Box -->
            <div id="login-error-alert" class="auth-alert-box auth-alert-box--error" style="display:none;">
              <i class="fa-solid fa-circle-exclamation"></i>
              <span id="login-error-text">Thông tin đăng nhập không hợp lệ</span>
            </div>

            <!-- Submit Button -->
            <button type="submit" id="btn-submit-login" class="btn-login-submit">
              <i class="fa-solid fa-right-to-bracket"></i> Đăng Nhập Không Gian Làm Việc
            </button>
          </form>
        </div>
      </div>
    </div>

<!-- User Profile & Security Modal (Đổi Mật Khẩu & Bảo Mật - Endpoints 70, 71) -->
    <div id="profile-modal" class="mo-modal">
      <div class="profile-modal-box">
        <!-- Header -->
        <div class="login-modal-header profile-modal-header">
          <div class="profile-modal-header-row">
            <div>
              <div class="login-header-badge">
                <i class="fa-solid fa-shield-halved"></i> Quản Trị Tài Khoản
              </div>
              <h3 class="login-modal-title profile-modal-title">Đổi Mật Khẩu & Bảo Mật Tài Khoản</h3>
            </div>
            <div class="login-modal-close" onclick="closeProfileModal()">
              <i class="fa-solid fa-xmark"></i>
            </div>
          </div>

          <!-- Tab Navigation -->
          <div class="profile-tabs-header">
            <button class="profile-tab-btn active" id="btn-tab-profile-password" onclick="switchProfileModalTab('tab-profile-password', this)">
              <i class="fa-solid fa-key"></i> Đổi Mật Khẩu Cá Nhân
            </button>
          </div>
        </div>

        <!-- Body -->
        <div class="profile-modal-body">
          <!-- TAB: ĐỔI MẬT KHẨU CÁ NHÂN (Endpoint 71: PUT /api/v1/auth/password) -->
          <div id="tab-profile-password" class="profile-tab-pane active profile-tab-pane--active">
            <p class="profile-pwd-hint">
              Để đảm bảo an toàn tài khoản, vui lòng đặt mật khẩu có độ dài tối thiểu 8 ký tự, bao gồm chữ hoa, chữ thường, số và ký tự đặc biệt.
            </p>

            <form id="change-password-form" onsubmit="handleChangePasswordSubmit(event)" novalidate>
              <!-- 1. Mật khẩu hiện tại -->
              <div class="pwd-field-group mo-form-group">
                <label for="pwd-current" class="mo-form-label--pwd">
                  Mật khẩu hiện tại <span class="mo-req">*</span>
                </label>
                <div class="mo-input-wrap">
                  <i class="fa-solid fa-lock mo-input-icon"></i>
                  <input type="password" 
                         id="pwd-current" 
                         class="mo-input-icon-field"
                         placeholder="Nhập mật khẩu đang sử dụng" 
                         autocomplete="current-password"
                         oninput="handleCurrentPwdInput(this)"
                         onblur="handleCurrentPwdBlur(this)">
                  <button type="button" class="toggle-pwd-btn mo-toggle-pwd-btn" onclick="toggleFieldPasswordVisibility('pwd-current', this)" title="Ẩn/Hiện mật khẩu">
                    <i class="fa-regular fa-eye"></i>
                  </button>
                </div>
                <div class="field-error-slot mo-field-error--pwd" id="err-pwd-current" style="display:none;"></div>
              </div>

              <!-- 2. Mật khẩu mới -->
              <div class="pwd-field-group mo-form-group">
                <label for="pwd-new" class="mo-form-label--pwd">
                  Mật khẩu mới <span class="mo-req">*</span>
                </label>
                <div class="mo-input-wrap">
                  <i class="fa-solid fa-key mo-input-icon"></i>
                  <input type="password" 
                         id="pwd-new" 
                         class="mo-input-icon-field"
                         placeholder="Tối thiểu 8 ký tự (hoa, thường, số, ký tự đặc biệt)" 
                         autocomplete="new-password"
                         oninput="handleNewPwdInput(this)"
                         onblur="handleNewPwdBlur(this)">
                  <button type="button" class="toggle-pwd-btn mo-toggle-pwd-btn" onclick="toggleFieldPasswordVisibility('pwd-new', this)" title="Ẩn/Hiện mật khẩu">
                    <i class="fa-regular fa-eye"></i>
                  </button>
                </div>
                <div class="field-error-slot mo-field-error--pwd" id="err-pwd-new" style="display:none;"></div>

                <!-- Password Strength Meter & Real-time Checklist -->
                <div id="pwd-strength-container" class="pwd-strength-box">
                  <div class="pwd-strength-head">
                    <span class="pwd-strength-title">Độ mạnh mật khẩu:</span>
                    <span id="pwd-strength-label" class="pwd-strength-label">Chưa nhập</span>
                  </div>
                  <!-- Thanh tiến trình độ mạnh 4 nấc -->
                  <div class="pwd-strength-bars">
                    <div id="pwd-bar-1" class="pwd-strength-bar"></div>
                    <div id="pwd-bar-2" class="pwd-strength-bar"></div>
                    <div id="pwd-bar-3" class="pwd-strength-bar"></div>
                    <div id="pwd-bar-4" class="pwd-strength-bar"></div>
                  </div>
                  <!-- Checklist 4 tiêu chuẩn -->
                  <div class="pwd-rules-grid">
                    <div id="rule-len" class="pwd-rule-item">
                      <i class="fa-solid fa-circle-xmark rule-icon pwd-rule-icon"></i> Ít nhất 8 ký tự
                    </div>
                    <div id="rule-case" class="pwd-rule-item">
                      <i class="fa-solid fa-circle-xmark rule-icon pwd-rule-icon"></i> Chữ hoa & thường
                    </div>
                    <div id="rule-num" class="pwd-rule-item">
                      <i class="fa-solid fa-circle-xmark rule-icon pwd-rule-icon"></i> Chứa ít nhất 1 số
                    </div>
                    <div id="rule-sym" class="pwd-rule-item">
                      <i class="fa-solid fa-circle-xmark rule-icon pwd-rule-icon"></i> Ký tự đặc biệt (!@#...)
                    </div>
                  </div>
                </div>
              </div>

              <!-- 3. Xác nhận mật khẩu mới -->
              <div class="pwd-field-group mo-form-group--md">
                <label for="pwd-confirm" class="mo-form-label--pwd">
                  Xác nhận mật khẩu mới <span class="mo-req">*</span>
                </label>
                <div class="mo-input-wrap">
                  <i class="fa-solid fa-check-double mo-input-icon"></i>
                  <input type="password" 
                         id="pwd-confirm" 
                         class="mo-input-icon-field"
                         placeholder="Nhập lại mật khẩu mới" 
                         autocomplete="new-password"
                         oninput="handleConfirmPwdInput(this)"
                         onblur="handleConfirmPwdBlur(this)">
                  <button type="button" class="toggle-pwd-btn mo-toggle-pwd-btn" onclick="toggleFieldPasswordVisibility('pwd-confirm', this)" title="Ẩn/Hiện mật khẩu">
                    <i class="fa-regular fa-eye"></i>
                  </button>
                </div>
                <div class="field-error-slot mo-field-error--pwd" id="err-pwd-confirm" style="display:none;"></div>
              </div>

              <!-- Alert tổng quát -->
              <div id="change-pwd-alert" class="auth-alert-box" style="display:none;"></div>

              <button type="submit" id="btn-submit-change-pwd" class="btn-login-submit btn-login-submit--pwd">
                <i class="fa-solid fa-floppy-disk"></i> Cập Nhật Mật Khẩu Mới
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Forgot Password Modal (Khôi Phục Mật Khẩu Tenant) -->
    <div id="forgot-password-modal" class="mo-modal">
      <div class="login-modal-box">
        <div class="login-modal-header">
          <div class="login-header-badge">
            <i class="fa-solid fa-shield-halved"></i> Khôi Phục Tài Khoản
          </div>
          <h3 class="login-modal-title">Quên Mật Khẩu Khách Thuê</h3>
          <p class="login-modal-sub">Nhập email hoặc mã khách thuê để nhận liên kết khôi phục</p>
          <div class="login-modal-close" onclick="closeForgotPasswordModal()">
            <i class="fa-solid fa-xmark"></i>
          </div>
        </div>

        <div class="login-modal-body">
          <form id="forgot-password-form" novalidate onsubmit="handleForgotPasswordSubmit(event)">
            <div class="mo-form-group">
              <label for="forgot-email" class="mo-form-label--md">Địa chỉ Email hoặc Mã khách thuê <span class="mo-req">*</span></label>
              <div class="mo-input-wrap">
                <i class="fa-solid fa-envelope mo-input-icon"></i>
                <input type="text" id="forgot-email" class="mo-input-icon-field" placeholder="name@company.com hoặc TNT-..." autocomplete="email" oninput="moClearFieldError('forgot-email', 'err-forgot-email')">
              </div>
              <div class="field-error-slot mo-field-error" id="err-forgot-email" style="display:none;"></div>
            </div>

            <div id="forgot-error-alert" class="auth-alert-box auth-alert-box--error" style="display:none;">
              <i class="fa-solid fa-circle-exclamation"></i>
              <span id="forgot-error-text">Lỗi khôi phục</span>
            </div>

            <div id="forgot-success-alert" class="auth-alert-box auth-alert-box--success" style="display:none;">
              <i class="fa-solid fa-circle-check"></i>
              <span id="forgot-success-text">Liên kết khôi phục đã được gửi vào email!</span>
            </div>

            <button type="submit" id="btn-submit-forgot" class="btn-login-submit btn-login-submit--gradient">
              <i class="fa-solid fa-paper-plane"></i> Gửi Yêu Cầu Khôi Phục
            </button>

            <div class="auth-back-wrap">
              <a href="javascript:void(0)" onclick="closeForgotPasswordModal(); openLoginModal();" class="auth-back-link">
                <i class="fa-solid fa-arrow-left"></i> Quay lại Đăng nhập
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
