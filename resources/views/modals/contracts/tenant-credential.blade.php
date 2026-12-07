<!-- MODAL 10: THÔNG BÁO TÀI KHOẢN KHÁCH THUÊ ĐƯỢC CẤP (KÝ DUYỆT THÀNH CÔNG) -->
<div id="modal-tenant-credential" class="mo-modal mo-modal-overlay mo-modal-overlay--blur mo-modal-overlay--top" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--540">
    <div class="mo-modal-head--gradient-green">
      <h3 class="mo-modal-title"><i class="fa-solid fa-shield-halved"></i> Ký Duyệt Thành Công — Cấp Mật Khẩu Khách Thuê</h3>
      <button type="button" class="mo-modal-close-btn mo-modal-close-btn--20" onclick="closeTenantCredentialModal()">&times;</button>
    </div>
    <div class="mo-modal-body--20">
      <div class="contract-cred-banner">
        <i class="fa-solid fa-circle-check"></i> Hợp đồng đã kích hoạt <strong>ACTIVE</strong> và các sàn đã chuyển sang <strong>LEASED</strong>. Tài khoản Cổng Khách Thuê (Tenant Portal) đã được khởi tạo:
      </div>
      <div class="contract-cred-box">
        <div><strong>Doanh nghiệp:</strong> <span id="cred-company-name" class="contract-cred-company"></span></div>
        <div><strong>Mã khách thuê:</strong> <span id="cred-tenant-code" class="contract-cred-code"></span></div>
        <div><strong>Email đăng nhập:</strong> <span id="cred-email" class="contract-cred-email"></span></div>
        <div class="contract-cred-pwd-row">
          <span><strong>Mật khẩu khởi tạo:</strong> <code id="cred-password" class="contract-cred-pwd-code"></code></span>
          <button type="button" class="btn-mo-outline contract-cred-copy-btn" onclick="copyTenantPassword()"><i class="fa-solid fa-copy"></i> Sao chép</button>
        </div>
      </div>
      <p class="contract-cred-note">
        <i class="fa-solid fa-circle-info"></i> Khách thuê bắt buộc phải đổi mật khẩu ở lần đăng nhập đầu tiên (<code>must_change_password: true</code>).
      </p>
      <div class="mo-modal-foot--10">
        <button type="button" class="btn-mo-primary contract-cred-done-btn" onclick="closeTenantCredentialModal()">
          <i class="fa-solid fa-check"></i> Hoàn Tất & Đóng
        </button>
      </div>
    </div>
  </div>
</div>
