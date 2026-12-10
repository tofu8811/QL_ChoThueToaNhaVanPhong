<!-- TAB: CẤU HÌNH TÀI KHOẢN EMAIL GỬI THÔNG BÁO -->
<div id="tab-admin-mail-settings" class="filament-tab-pane" style="display:none;">
  <!-- 1. Header Trang Chuẩn Đồng Bộ Với Các Tab BMS (Buildings, Contracts, Billing...) -->
  <div class="filament-page-header bms-page-header--end">
    <div>
      <h1 class="filament-page-title bms-page-title--icon">
        <i class="fa-solid fa-envelope-open-text mo-icon-primary"></i> Thiết Lập Email
      </h1>
    </div>
    <div class="bms-mail-actions">
      <!-- Công tắc BẬT / TẮT gửi email độc lập -->
      <div id="box-mail-toggle-wrapper" class="bms-mail-toggle-box">
        <span class="bms-mail-toggle-label">Gửi email:</span>
        <label class="mail-toggle-switch">
          <input type="checkbox" id="toggle-mail-status-input" onchange="toggleMailStatus(this.checked)">
          <span class="mail-toggle-slider"></span>
        </label>
        <span id="badge-mail-toggle-status" class="badge-pill bms-mail-status-badge">
          Đang tắt
        </span>
      </div>

      <button type="button" class="btn-mo-outline bms-mail-btn" onclick="loadMailSettings()">
        <i class="fa-solid fa-arrows-rotate"></i> Làm mới
      </button>
      <button type="button" id="btn-clear-mail-settings" class="btn-mo-outline text-danger bms-mail-btn bms-mail-btn--danger" style="display: none;" onclick="clearMailSettings()">
        <i class="fa-solid fa-trash-can"></i> Xóa cấu hình
      </button>
    </div>
  </div>

  <!-- 3. Khu Vực Nội Dung Chính: 2 Cột Bố Trí Cân Đối & Padding Đầy Đủ -->
  <div class="bms-mail-grid">
    <!-- CỘT TRÁI: FORM CẤU HÌNH SMTP & SENDER (Padding 24px) -->
    <div class="filament-card bms-mail-card">

      <form id="form-mail-settings" onsubmit="event.preventDefault(); saveMailSettings();">
        <!-- Ẩn các thông số kỹ thuật xuống Backend, mặc định kết nối Gmail SMTP -->
        <input type="hidden" id="mail_mailer" value="smtp">
        <input type="hidden" id="mail_host" value="smtp.gmail.com">
        <input type="hidden" id="mail_port" value="587">
        <input type="hidden" id="mail_encryption" value="tls">

        <h4 class="bms-mail-section-title">
          <i class="fa-brands fa-google bms-mail-google-icon"></i> 1. Tài Khoản Gmail Gửi Thông Báo (SMTP)
        </h4>

        <div class="bms-mail-grid-2">
          <div>
            <label class="bms-mail-label">
              Tài khoản Gmail gửi <span class="bms-req-danger">*</span>
            </label>
            <input type="email" id="mail_username" class="form-control bms-mail-input" placeholder="Ví dụ: bql.office@gmail.com" oninput="handleGmailUsernameInput(this.value)" required>
          </div>

          <div>
            <label class="bms-mail-label">
              Mật khẩu ứng dụng (App Password) <span class="bms-req-danger">*</span>
            </label>
            <div class="mo-input-wrap">
              <input type="password" id="mail_password" class="form-control bms-mail-input bms-mail-input--pwd" placeholder="Nhập mật khẩu ứng dụng 16 ký tự">
              <button type="button" class="bms-mail-pwd-toggle" onclick="toggleMailPasswordVisibility()" title="Hiện / Ẩn mật khẩu">
                <i class="fa-solid fa-eye" id="icon-toggle-mail-pwd"></i>
              </button>
            </div>
            <small class="bms-mail-help" id="help-mail-password">
              Khi đã lưu: để trống nếu muốn giữ nguyên mật khẩu cũ.
            </small>
          </div>
        </div>

        <h4 class="bms-mail-section-title">
          <i class="fa-solid fa-id-badge mo-icon-emerald"></i> 2. Thông Tin Người Gửi Hiển Thị & Phản Hồi (No-Reply)
        </h4>

        <div class="bms-mail-grid-2 bms-mail-grid-2--compact">
          <div>
            <label class="bms-mail-label">
              Tên người gửi hiển thị (From Name) <span class="bms-req-danger">*</span>
            </label>
            <input type="text" id="mail_from_name" class="form-control bms-mail-input" placeholder="Ví dụ: Ban Quản Lý Tòa Nhà (No-Reply)" required>
          </div>

          <div>
            <label class="bms-mail-label">
              Địa chỉ email người gửi (From Address) <span class="bms-req-danger">*</span>
            </label>
            <input type="email" id="mail_from_address" class="form-control bms-mail-input" placeholder="Ví dụ: bql.office@gmail.com" required>
          </div>
        </div>

        <!-- Khóa cứng cấu hình No-Reply tự động (Không để khách reply về email cá nhân) -->
        <input type="hidden" id="mail_reply_to_address" value="noreply@officeleasing.vn">
        <input type="hidden" id="mail_reply_to_name" value="No-Reply (Do Not Reply)">

        <div class="bms-mail-submit-bar">
          <button type="submit" id="btn-save-mail-settings" class="btn-mo-primary bms-mail-submit-btn">
            <i class="fa-solid fa-floppy-disk"></i> Lưu & Kích Hoạt Gửi Email
          </button>
        </div>
      </form>
    </div>

    <!-- CỘT PHẢI: TEST KẾT NỐI & HƯỚNG DẪN CẤU HÌNH (Padding 22px) -->
    <div class="bms-mail-side-col">
      <!-- Khối Kiểm Tra Kết Nối SMTP -->
      <div class="filament-card bms-mail-test-card">
        <h4 class="bms-mail-test-title">
          <i class="fa-solid fa-paper-plane mo-icon-primary"></i> Kiểm Tra & Gửi Email Thử Nghiệm
        </h4>
        <p class="bms-mail-test-desc">
          Gửi thử 1 bức thư kiểm tra kết nối SMTP thực tế đến hộp thư của bạn trước khi đưa vào vận hành.
        </p>

        <div class="mo-form-group--md">
          <label class="bms-mail-label bms-mail-label--sm">
            Địa chỉ email nhận thử nghiệm <span class="bms-req-danger">*</span>
          </label>
          <input type="email" id="test_recipient_email" class="form-control bms-mail-input" placeholder="Nhập email của bạn để nhận test">
        </div>

        <button type="button" id="btn-test-mail-connection" class="btn-mo-orange bms-mail-test-btn" onclick="testMailConnection()">
          <i class="fa-solid fa-bolt"></i> Gửi Thử Nghiệm Ngay
        </button>

        <!-- Khối hiển thị thông báo kết quả test -->
        <div id="test-mail-result-box" class="bms-mail-result-box" style="display: none;"></div>
      </div>

      <!-- Khối Hướng dẫn cấu hình Google App Password -->
      <div class="filament-card bms-mail-guide-card">
        <h5 class="bms-mail-guide-title">
          <i class="fa-brands fa-google bms-mail-google-icon"></i> Hướng dẫn tạo Mật khẩu ứng dụng (Gmail)
        </h5>
        <ol class="bms-mail-guide-list">
          <li>Bật <strong>Xác thực 2 bước (2FA)</strong> trong tài khoản Google.</li>
          <li>Truy cập mục <em>Bảo mật &rarr; Mật khẩu ứng dụng (App Passwords)</em>.</li>
          <li>Tạo mật khẩu mới cho ứng dụng (ví dụ đặt tên: <em>OfficeBMS</em>).</li>
          <li>Copy chuỗi 16 ký tự (ví dụ: <code class="bms-mail-guide-code">xxxx yyyy zzzz wwww</code>) dán vào ô <strong>Mật khẩu ứng dụng</strong> ở trên.</li>
        </ol>
      </div>
    </div>
  </div>
</div>
