<!-- MODAL 1: TẠO KHÁCH THUÊ MỚI (POST /api/v1/admin/tenants) -->
<div id="modal-create-tenant" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--540">
    <div class="mo-modal-head">
      <h3 class="mo-modal-title"><i class="fa-solid fa-building-user"></i> Tạo Hồ Sơ Khách Thuê Doanh Nghiệp Mới</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeCreateTenantModal()">&times;</button>
    </div>
    <form id="form-create-tenant" onsubmit="submitCreateTenant(event)" novalidate class="mo-modal-body--20">
      <div class="mo-form-grid-2--wide-left">
        <div class="form-field">
          <label class="mo-form-label">Tên Doanh Nghiệp / Công Ty <span class="mo-req">*</span></label>
          <input type="text" id="tenant-company-name" class="filament-input-sm" placeholder="Công ty TNHH VinaTech" oninput="moClearFieldError('tenant-company-name', 'err-tenant-company-name')">
          <div class="field-error-slot" id="err-tenant-company-name"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Mã Số Thuế (MST) <span class="mo-req">*</span></label>
          <input type="text" id="tenant-tax-code" class="filament-input-sm" placeholder="0312345678" oninput="moClearFieldError('tenant-tax-code', 'err-tenant-tax-code')">
          <div class="field-error-slot" id="err-tenant-tax-code"></div>
        </div>
      </div>
      <div class="mo-form-grid-2">
        <div class="form-field">
          <label class="mo-form-label">Người Đại Diện Pháp Luật <span class="mo-req">*</span></label>
          <input type="text" id="tenant-rep-name" class="filament-input-sm" placeholder="Nguyễn Văn B" oninput="moClearFieldError('tenant-rep-name', 'err-tenant-rep-name')">
          <div class="field-error-slot" id="err-tenant-rep-name"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Số Điện Thoại Liên Hệ <span class="mo-req">*</span></label>
          <input type="tel" id="tenant-contact-phone" class="filament-input-sm" placeholder="0987654321" oninput="moClearFieldError('tenant-contact-phone', 'err-tenant-contact-phone')">
          <div class="field-error-slot" id="err-tenant-contact-phone"></div>
        </div>
      </div>
      <div class="mo-form-grid-2--mid-left">
        <div class="form-field">
          <label class="mo-form-label">Email Đăng Nhập Portal <span class="mo-req">*</span></label>
          <input type="email" id="tenant-contact-email" class="filament-input-sm" placeholder="contact@vinatech.vn" oninput="moClearFieldError('tenant-contact-email', 'err-tenant-contact-email')">
          <div class="field-error-slot" id="err-tenant-contact-email"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Trạng Thái Hồ Sơ</label>
          <select id="tenant-status" class="filament-input-sm">
            <option value="ACTIVE">Đang Hoạt Động</option>
            <option value="LOCKED">Tạm Khóa / Ngừng Hoạt Động</option>
          </select>
        </div>
      </div>
      <div class="form-field mo-form-group">
        <label class="mo-form-label">Địa Chỉ Trụ Sở ĐKKD <span class="mo-req">*</span></label>
        <input type="text" id="tenant-address" class="filament-input-sm" placeholder="Tầng 10, Tòa nhà Bitexco, Q.1, TP.HCM" oninput="moClearFieldError('tenant-address', 'err-tenant-address')">
        <div class="field-error-slot" id="err-tenant-address"></div>
      </div>
      <div class="form-field mo-form-group--lg">
        <div class="tenant-pwd-head">
          <label class="tenant-pwd-label">Mật Khẩu Khởi Tạo Portal</label>
          <button type="button" onclick="document.getElementById('tenant-password').value='{{ \App\Helpers\PasswordHelper::DEFAULT_PASSWORD }}'; moClearFieldError('tenant-password', 'err-tenant-password');" class="btn-mo-outline tenant-pwd-default-btn">
            <i class="fa-solid fa-key"></i> Dùng MK Mặc Định
          </button>
        </div>
        <input type="text" id="tenant-password" class="filament-input-sm mo-input-mono" value="{{ \App\Helpers\PasswordHelper::DEFAULT_PASSWORD }}" placeholder="Để trống để tự cấp mật khẩu mặc định ({{ \App\Helpers\PasswordHelper::DEFAULT_PASSWORD }})..." oninput="moClearFieldError('tenant-password', 'err-tenant-password')">
        <div class="field-error-slot" id="err-tenant-password"></div>
      </div>
      <div class="mo-modal-foot--divided">
        <button type="button" class="btn-mo-outline" onclick="closeCreateTenantModal()">Hủy Bỏ</button>
        <button type="submit" id="btn-submit-create-tenant" class="btn-mo-orange"><i class="fa-solid fa-check"></i> Lưu Hồ Sơ Khách Thuê</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL 2: SỬA HỒ SƠ PHÁP LÝ KHÁCH THUÊ (PUT /api/v1/admin/tenants/{id}) -->
<div id="modal-edit-tenant" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--540">
    <div class="mo-modal-head">
      <h3 class="mo-modal-title"><i class="fa-solid fa-pen-to-square"></i> Cập Nhật Thông Tin Khách Thuê</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeEditTenantModal()">&times;</button>
    </div>
    <form id="form-edit-tenant" onsubmit="submitEditTenant(event)" novalidate class="mo-modal-body--20">
      <div class="mo-form-grid-2--wide-left">
        <div class="form-field">
          <label class="mo-form-label">Tên Doanh Nghiệp <span class="mo-req">*</span></label>
          <input type="text" id="edit-tenant-company-name" class="filament-input-sm" oninput="moClearFieldError('edit-tenant-company-name', 'err-edit-tenant-company-name')">
          <div class="field-error-slot" id="err-edit-tenant-company-name"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Mã Số Thuế (MST)</label>
          <input type="text" id="edit-tenant-tax-code" class="filament-input-sm" oninput="moClearFieldError('edit-tenant-tax-code', 'err-edit-tenant-tax-code')">
          <div class="field-error-slot" id="err-edit-tenant-tax-code"></div>
        </div>
      </div>
      <div class="mo-form-grid-2">
        <div class="form-field">
          <label class="mo-form-label">Người Đại Diện</label>
          <input type="text" id="edit-tenant-rep-name" class="filament-input-sm" oninput="moClearFieldError('edit-tenant-rep-name', 'err-edit-tenant-rep-name')">
          <div class="field-error-slot" id="err-edit-tenant-rep-name"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Số Điện Thoại</label>
          <input type="tel" id="edit-tenant-contact-phone" class="filament-input-sm" oninput="moClearFieldError('edit-tenant-contact-phone', 'err-edit-tenant-contact-phone')">
          <div class="field-error-slot" id="err-edit-tenant-contact-phone"></div>
        </div>
      </div>
      <div class="mo-form-grid-2--mid-left">
        <div class="form-field">
          <label class="mo-form-label">Email Đăng Nhập Portal <span class="mo-req">*</span></label>
          <input type="email" id="edit-tenant-contact-email" class="filament-input-sm" oninput="moClearFieldError('edit-tenant-contact-email', 'err-edit-tenant-contact-email')">
          <div class="field-error-slot" id="err-edit-tenant-contact-email"></div>
        </div>
        <div class="form-field">
          <label class="mo-form-label">Trạng Thái</label>
          <select id="edit-tenant-status" class="filament-input-sm">
            <option value="ACTIVE">Đang Hoạt Động</option>
            <option value="LOCKED">Tạm Khóa / Ngừng Hoạt Động</option>
          </select>
        </div>
      </div>
      <div class="form-field mo-form-group--lg">
        <label class="mo-form-label">Địa Chỉ Trụ Sở ĐKKD <span class="mo-req">*</span></label>
        <input type="text" id="edit-tenant-address" class="filament-input-sm" oninput="moClearFieldError('edit-tenant-address', 'err-edit-tenant-address')">
        <div class="field-error-slot" id="err-edit-tenant-address"></div>
      </div>
      <div class="mo-modal-foot--divided">
        <button type="button" class="btn-mo-outline" onclick="closeEditTenantModal()">Đóng</button>
        <button type="submit" id="btn-submit-edit-tenant" class="btn-mo-primary"><i class="fa-solid fa-save"></i> Cập Nhật Hồ Sơ</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL 3: UPLOAD GIẤY PHÉP ĐKKD LÊN SUPABASE (POST /api/v1/admin/tenants/{id}/upload-license) -->
<div id="modal-upload-license" class="mo-modal mo-modal-overlay" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--sm">
    <div class="mo-modal-head mo-modal-head--compact">
      <h3 class="mo-modal-title--sm"><i class="fa-solid fa-cloud-arrow-up"></i> Tải Lên Giấy Phép Kinh Doanh</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeUploadLicenseModal()">&times;</button>
    </div>
    <form id="form-upload-license" onsubmit="submitUploadLicense(event)" class="mo-modal-body--18">
      <p class="lead-modal-desc--lg">
        Tải lên tài liệu scan GPKD / Giấy phép thành lập cho: <strong id="upload-license-company-name" class="lead-modal-strong"></strong>
      </p>
      <div class="form-field mo-form-group--lg">
        <label class="mo-form-label--plain">Chọn Tập Tin (PDF, PNG, JPG, tối đa 10MB)</label>
        <input type="file" id="license-file-input" accept=".pdf,.png,.jpg,.jpeg" required class="mo-input-file-dashed">
      </div>
      <div class="mo-modal-foot">
        <button type="button" class="btn-mo-outline" onclick="closeUploadLicenseModal()">Hủy</button>
        <button type="submit" class="btn-mo-orange"><i class="fa-solid fa-upload"></i> Upload Supabase Storage</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL 4: ĐĂNG KÝ THÊM NHÂN VIÊN VĂN PHÒNG (ROLE 2: TENANT) -->
<div id="modal-add-tenant-employee" class="mo-modal mo-modal-overlay mo-modal-overlay--blur mo-modal-overlay--padded" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--500">
    <div class="mo-modal-head mo-modal-head--gradient-blue">
      <h3 class="mo-modal-title"><i class="fa-solid fa-user-plus"></i> Đăng Ký Cấp Thẻ Nhân Viên Mới</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeModal('modal-add-tenant-employee')">&times;</button>
    </div>
    <form onsubmit="handleSaveNewEmployee(event)" class="mo-modal-body--20">
      <div class="mo-form-group">
        <label class="mo-form-label--upper-block">HỌ VÀ TÊN NHÂN VIÊN <span class="mo-req">*</span></label>
        <input type="text" id="new-emp-name" class="filament-input mo-input-full" required placeholder="Nguyễn Văn A">
      </div>
      <div class="mo-form-grid-2">
        <div>
          <label class="mo-form-label--upper-block">EMAIL CÔNG TY <span class="mo-req">*</span></label>
          <input type="email" id="new-emp-email" class="filament-input mo-input-full" required placeholder="staff@company.vn">
        </div>
        <div>
          <label class="mo-form-label--upper-block">SỐ ĐIỆN THOẠI</label>
          <input type="text" id="new-emp-phone" class="filament-input mo-input-full" placeholder="0901234567">
        </div>
      </div>
      <div class="mo-form-grid-2 mo-form-group--lg">
        <div>
          <label class="mo-form-label--upper-block">PHÒNG BAN / CHỨC VỤ</label>
          <input type="text" id="new-emp-dept" class="filament-input mo-input-full" placeholder="Kỹ thuật / Marketing">
        </div>
        <div>
          <label class="mo-form-label--upper-block">BIỂN SỐ XE (NẾU CÓ)</label>
          <input type="text" id="new-emp-plate" class="filament-input mo-input-full" placeholder="59A-123.45">
        </div>
      </div>
      <div class="mo-modal-foot--10">
        <button type="button" class="btn-mo-outline" onclick="closeModal('modal-add-tenant-employee')">Hủy bỏ</button>
        <button type="submit" class="btn-mo-primary"><i class="fa-solid fa-check"></i> Cấp thẻ & Gửi BQL</button>
      </div>
    </form>
  </div>
</div>

@php
  $activeTenantId = request('tenant_id')
      ?? request()->cookie('tenant_id')
      ?? (\Illuminate\Support\Facades\Auth::guard('tenant')->id() ?? \Illuminate\Support\Facades\Auth::id());
  if (!$activeTenantId && request()->is('tenant*')) {
      $demoTenant = \App\Models\Tenant::where('login_email', 'tenant.demo@officeleasing.vn')->first()
          ?? \App\Models\Tenant::where('status', 'ACTIVE')->has('contracts')->first()
          ?? \App\Models\Tenant::first();
      $activeTenantId = $demoTenant?->id;
  }

  $tenantRentedBuildings = collect();
  if ($activeTenantId) {
      $tenantRentedBuildings = \App\Models\Building::whereHas('contracts', function($q) use ($activeTenantId) {
          $q->where('tenant_id', $activeTenantId);
      })->orderBy('name')->get();
  }

  if ($tenantRentedBuildings->isEmpty()) {
      if (request()->is('tenant*')) {
          $nexus = \App\Models\Building::where('name', 'like', '%Nexus%')->first();
          $tenantRentedBuildings = $nexus ? collect([$nexus]) : \App\Models\Building::take(1)->get();
      } else {
          $tenantRentedBuildings = \App\Models\Building::orderBy('name')->get();
      }
  }
@endphp

<!-- MODAL 5: ĐĂNG KÝ THI CÔNG NGOÀI GIỜ (ROLE 2: TENANT -> ROLE 4: BQL DUYỆT) -->
<div id="modal-tenant-after-hours" class="mo-modal mo-modal-overlay mo-modal-overlay--blur mo-modal-overlay--pad16" style="display:none;">
  <div class="mo-modal-dialog--580-scroll">
    <!-- Modal Header -->
    <div class="mo-modal-head--afterhours">
      <div class="mo-modal-head-left">
        <div class="mo-modal-head-icon-box mo-modal-head-icon-box--amber">
          <i class="fa-solid fa-clock"></i>
        </div>
        <div>
          <h3 class="mo-modal-head-h3-tight">Đăng Ký Giấy Phép Thi Công Ngoài Giờ</h3>
          <span class="mo-modal-head-sub-block">BQL thẩm định an toàn PCCC & phê duyệt trong vòng 2h làm việc</span>
        </div>
      </div>
      <button type="button" class="mo-modal-close-round" onclick="closeModal('modal-tenant-after-hours')">&times;</button>
    </div>

    <!-- Modal Form -->
    <form id="form-tenant-after-hours" novalidate onsubmit="handleSubmitAfterHours(event)" class="mo-modal-form-scroll">
      <!-- Tòa nhà áp dụng (Chỉ hiển thị tòa nhà mà Tenant đang có hợp đồng thuê) -->
      <div class="mo-form-group--md">
        <label class="mo-form-label--upper">
          <i class="fa-solid fa-building mo-icon-primary"></i> TÒA NHÀ VĂN PHÒNG ÁP DỤNG <span class="mo-req">*</span>
        </label>
        <select id="ah-building-id" class="filament-input mo-input-full-bold" onchange="clearSingleFieldError('ah-building-id')">
          @foreach($tenantRentedBuildings as $bld)
            <option value="{{ $bld->id }}" selected>{{ $bld->name }} ({{ $bld->ward ?? $bld->province ?? 'TP.HCM' }})</option>
          @endforeach
        </select>
        <div id="err-ah-building-id" class="field-error-msg" style="display:none;"></div>
      </div>

      <!-- Nội dung / Hạng mục thi công -->
      <div class="mo-form-group--md">
        <label class="mo-form-label--upper">
          <i class="fa-solid fa-screwdriver-wrench mo-icon-amber-dark"></i> NỘI DUNG / HẠNG MỤC THI CÔNG <span class="mo-req">*</span>
        </label>
        <input type="text" id="ah-title" class="filament-input mo-input-full" placeholder="Ví dụ: Lắp đặt vách kính cách âm phòng họp & đi dây mạng" oninput="clearSingleFieldError('ah-title')">
        <div id="err-ah-title" class="field-error-msg" style="display:none;"></div>
      </div>

      <!-- Ngày thi công & Khung giờ -->
      <div class="mo-form-grid-2--14">
        <div>
          <label class="mo-form-label--upper">
            <i class="fa-solid fa-calendar-days mo-icon-sky"></i> NGÀY THI CÔNG <span class="mo-req">*</span>
          </label>
          <input type="date" id="ah-date" class="filament-input mo-input-full" onchange="clearSingleFieldError('ah-date')">
          <div id="err-ah-date" class="field-error-msg" style="display:none;"></div>
        </div>
        <div>
          <label class="mo-form-label--upper">
            <i class="fa-solid fa-business-time mo-icon-violet-dark"></i> KHUNG GIỜ THI CÔNG <span class="mo-req">*</span>
          </label>
          <select id="ah-time" class="filament-input mo-input-full" onchange="clearSingleFieldError('ah-time')">
            <option value="">-- Chọn khung giờ đăng ký --</option>
            <option value="18:00 - 22:00">18:00 - 22:00 (Buổi tối ngày thường)</option>
            <option value="22:00 - 06:00">22:00 - 06:00 (Xuyên đêm - Giám sát PCCC)</option>
            <option value="08:00 - 18:00 T7/CN">08:00 - 18:00 (Thứ 7 & Chủ Nhật)</option>
            <option value="18:00 - 06:00 T7/CN">18:00 - 06:00 (Xuyên đêm cuối tuần)</option>
          </select>
          <div id="err-ah-time" class="field-error-msg" style="display:none;"></div>
        </div>
      </div>

      <!-- Số lượng công nhân & Đơn vị thi công -->
      <div class="mo-form-grid-2--14">
        <div>
          <label class="mo-form-label--upper">
            <i class="fa-solid fa-users mo-icon-emerald"></i> SỐ LƯỢNG CÔNG NHÂN <span class="mo-req">*</span>
          </label>
          <input type="number" id="ah-workers" class="filament-input mo-input-full" min="1" max="50" placeholder="Số người vào tòa nhà" oninput="clearSingleFieldError('ah-workers')">
          <div id="err-ah-workers" class="field-error-msg" style="display:none;"></div>
        </div>
        <div>
          <label class="mo-form-label--upper">
            <i class="fa-solid fa-helmet-safety mo-icon-orange"></i> ĐƠN VỊ THI CÔNG (NHÀ THẦU) <span class="mo-req">*</span>
          </label>
          <input type="text" id="ah-contractor" class="filament-input mo-input-full" placeholder="Ví dụ: Công ty Nội Thất An Cường" oninput="clearSingleFieldError('ah-contractor')">
          <div id="err-ah-contractor" class="field-error-msg" style="display:none;"></div>
        </div>
      </div>

      <!-- Danh sách CCCD công nhân -->
      <div class="mo-form-group--md">
        <label class="mo-form-label--upper">
          <i class="fa-solid fa-address-card mo-icon-slate"></i> DANH SÁCH CCCD CÔNG NHÂN VÀO TÒA NHÀ <span class="mo-req">*</span>
        </label>
        <textarea id="ah-worker-list" class="filament-input mo-input-full" rows="3" placeholder="1. Nguyễn Văn Hùng - CCCD: 079089001234 - SĐT: 0908123456&#10;2. Trần Văn Nam - CCCD: 079090005678 - SĐT: 0912345678" oninput="clearSingleFieldError('ah-worker-list')"></textarea>
        <div id="err-ah-worker-list" class="field-error-msg" style="display:none;"></div>
      </div>

      <!-- Hộp cam kết PCCC & Vệ sinh môi trường -->
      <div class="ah-agreement-box">
        <label class="ah-agreement-label">
          <input type="checkbox" id="ah-agreement" class="ah-agreement-checkbox" onchange="clearSingleFieldError('ah-agreement')">
          <span class="ah-agreement-text">
            <strong class="ah-agreement-strong"><i class="fa-solid fa-shield-halved"></i> Cam kết PCCC & An ninh tòa nhà:</strong>
            Doanh nghiệp và nhà thầu cam kết tuân thủ nghiêm ngặt quy chuẩn PCCC, không sử dụng hàn xì khi chưa có bình chữa cháy dự phòng, không gây tiếng ồn quá mức và dọn dẹp vệ sinh trước 06:00 sáng. <span class="mo-req">*</span>
          </span>
        </label>
        <div id="err-ah-agreement" class="field-error-msg ah-agreement-error" style="display:none;"></div>
      </div>

      <!-- Footer Buttons -->
      <div class="mo-modal-foot--16">
        <button type="button" class="btn-mo-outline mo-btn-cancel-md" onclick="closeModal('modal-tenant-after-hours')">Hủy bỏ</button>
        <button type="submit" id="btn-submit-after-hours" class="btn-mo-primary mo-btn-submit-amber">
          <i class="fa-solid fa-paper-plane"></i> Gửi BQL Phê Duyệt
        </button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL 6: TẢI LÊN ỦY NHIỆM CHI (UNC) ĐỐI SOÁT CÔNG NỢ (ROLE 2: TENANT -> ROLE 4: BQL) -->
<div id="modal-upload-unc" class="mo-modal mo-modal-overlay mo-modal-overlay--blur mo-modal-overlay--padded" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--500">
    <div class="mo-modal-head mo-modal-head--gradient-emerald">
      <h3 class="mo-modal-title"><i class="fa-solid fa-file-invoice-dollar"></i> Tải Lên Ủy Nhiệm Chi (UNC) Đối Soát</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeModal('modal-upload-unc')">&times;</button>
    </div>
    <form onsubmit="handleSubmitUnc(event)" class="mo-modal-body--20">
      <div class="mo-form-group">
        <label class="mo-form-label--upper-block">HÓA ĐƠN / KỲ CƯỚC THANH TOÁN</label>
        <input type="text" id="unc-debit-code" class="filament-input mo-input-readonly" value="DN-202611-001 (Kỳ 11/2026 - 427.587.875 đ)" readonly>
      </div>
      <div class="mo-form-grid-2">
        <div>
          <label class="mo-form-label--upper-block">NGÂN HÀNG CHUYỂN <span class="mo-req">*</span></label>
          <input type="text" id="unc-bank-name" class="filament-input mo-input-full" required value="Vietcombank" placeholder="Vietcombank / Techcombank">
        </div>
        <div>
          <label class="mo-form-label--upper-block">MÃ GIAO DỊCH (FT CODE) <span class="mo-req">*</span></label>
          <input type="text" id="unc-ref-code" class="filament-input mo-input-full mo-input-mono" required placeholder="FT261117894562">
        </div>
      </div>
      <div class="mo-form-group--lg">
        <label class="mo-form-label--upper-block">ẢNH CHỤP ỦY NHIỆM CHI / BIÊN LAI CHUYỂN KHOẢN <span class="mo-req">*</span></label>
        <div class="unc-dropzone">
          <i class="fa-solid fa-cloud-arrow-up unc-dropzone-icon"></i>
          <span class="unc-dropzone-name" id="unc-preview-name">Chọn ảnh chụp UNC (.png, .jpg, .pdf)</span>
          <label class="btn-mo-primary unc-dropzone-btn">
            <i class="fa-solid fa-image"></i> Chọn tập tin
            <input type="file" accept="image/*,.pdf" style="display:none;" onchange="handleSelectUncFile(this)" required>
          </label>
        </div>
      </div>
      <div class="mo-modal-foot--10">
        <button type="button" class="btn-mo-outline" onclick="closeModal('modal-upload-unc')">Đóng</button>
        <button type="submit" class="btn-mo-primary unc-submit-btn"><i class="fa-solid fa-check"></i> Gửi Kế Toán Đối Soát</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL 7: ĐÁNH GIÁ CHẤT LƯỢNG CSAT DỊCH VỤ BQL (ROLE 2: TENANT -> CSAT RATING) -->
<div id="modal-tenant-csat" class="mo-modal mo-modal-overlay mo-modal-overlay--blur mo-modal-overlay--padded" style="display:none;">
  <div class="mo-modal-dialog mo-modal-dialog--md">
    <div class="mo-modal-head--purple">
      <h3 class="mo-modal-title"><i class="fa-solid fa-star"></i> Đánh Giá Chất Lượng Dịch Vụ (CSAT)</h3>
      <button type="button" class="mo-modal-close-btn" onclick="closeModal('modal-tenant-csat')">&times;</button>
    </div>
    <form onsubmit="handleSubmitCsat(event)" class="mo-modal-body--20">
      <p class="lead-modal-desc--lg">
        Nghiệm thu Ticket: <strong id="csat-ticket-code" class="csat-code">TK-202611-0001</strong>
      </p>
      <div class="csat-stars-wrap">
        <label class="csat-stars-label">MỨC ĐỘ HÀI LÒNG CỦA BẠN</label>
        <div class="csat-stars-row" id="csat-stars-container">
          <i class="fa-solid fa-star csat-star" data-val="1" onclick="setCsatRating(1)"></i>
          <i class="fa-solid fa-star csat-star" data-val="2" onclick="setCsatRating(2)"></i>
          <i class="fa-solid fa-star csat-star" data-val="3" onclick="setCsatRating(3)"></i>
          <i class="fa-solid fa-star csat-star" data-val="4" onclick="setCsatRating(4)"></i>
          <i class="fa-solid fa-star csat-star" data-val="5" onclick="setCsatRating(5)"></i>
        </div>
        <span class="csat-rating-text" id="csat-rating-text">5 sao - Rất hài lòng</span>
      </div>
      <div class="mo-form-group--lg">
        <label class="mo-form-label--upper-block">GÓP Ý CHO ĐỘI NGŨ KỸ THUẬT / BQL</label>
        <textarea id="csat-feedback" class="filament-input mo-input-full" rows="3" placeholder="Kỹ thuật viên có mặt đúng hẹn, xử lý chuyên nghiệp và dọn dẹp sạch sẽ sau sửa chữa."></textarea>
      </div>
      <div class="mo-modal-foot--10">
        <button type="button" class="btn-mo-outline" onclick="closeModal('modal-tenant-csat')">Bỏ qua</button>
        <button type="submit" class="btn-mo-primary csat-submit-btn"><i class="fa-solid fa-paper-plane"></i> Gửi Đánh Giá</button>
      </div>
    </form>
  </div>
</div>
