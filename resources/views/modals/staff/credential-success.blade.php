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
