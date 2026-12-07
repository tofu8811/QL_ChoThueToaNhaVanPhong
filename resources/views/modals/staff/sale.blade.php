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

