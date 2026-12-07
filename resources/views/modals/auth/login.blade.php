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

