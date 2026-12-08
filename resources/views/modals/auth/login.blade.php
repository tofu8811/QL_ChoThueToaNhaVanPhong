<!-- Auth Login Modal (Xác Thực Đa Tác Nhân) -->
    <div id="login-modal" class="mo-modal">
      <div class="login-modal-box">
        <!-- Header Sang Trọng -->
        <div class="login-modal-header">
          <div class="login-header-badge">
            <i class="fa-solid fa-shield-halved"></i>
          </div>
          <h3 class="login-modal-title">Đăng Nhập</h3>
          <div class="login-modal-close" onclick="closeLoginModal()">
            <i class="fa-solid fa-xmark"></i>
          </div>
        </div>

        <!-- Body Modal -->
        <div class="login-modal-body">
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

