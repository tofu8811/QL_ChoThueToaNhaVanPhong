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

