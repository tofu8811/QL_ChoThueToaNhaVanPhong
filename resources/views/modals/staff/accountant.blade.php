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

