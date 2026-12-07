@php
  $activeTenantIdForTicket = request('tenant_id')
      ?? request()->cookie('tenant_id')
      ?? (\Illuminate\Support\Facades\Auth::guard('tenant')->id() ?? \Illuminate\Support\Facades\Auth::id());
  if (!$activeTenantIdForTicket && request()->is('tenant*')) {
      $demoTenant = \App\Models\Tenant::where('login_email', 'tenant.demo@officeleasing.vn')->first()
          ?? \App\Models\Tenant::where('status', 'ACTIVE')->has('contracts')->first()
          ?? \App\Models\Tenant::first();
      $activeTenantIdForTicket = $demoTenant?->id;
  }

  $tenantTicketBuildings = collect();
  if ($activeTenantIdForTicket) {
      $tenantTicketBuildings = \App\Models\Building::whereHas('contracts', function($q) use ($activeTenantIdForTicket) {
          $q->where('tenant_id', $activeTenantIdForTicket);
      })->orderBy('name')->get();
  }

  if ($tenantTicketBuildings->isEmpty()) {
      if (request()->is('tenant*')) {
          $nexus = \App\Models\Building::where('name', 'like', '%Nexus%')->first();
          $tenantTicketBuildings = $nexus ? collect([$nexus]) : \App\Models\Building::take(1)->get();
      } else {
          $tenantTicketBuildings = \App\Models\Building::orderBy('name')->get();
      }
  }
@endphp

<!-- MODAL 58: TẠO YÊU CẦU HỖ TRỢ / SỰ CỐ MỚI (TENANT TICKET) -->
<div id="ticket-modal" class="mo-modal mo-modal-overlay mo-modal-overlay--blur mo-modal-overlay--pad16" style="display:none;">
  <div class="mo-modal-dialog--580-scroll">
    <!-- Modal Header -->
    <div class="mo-modal-head--ticket">
      <div class="mo-modal-head-left">
        <div class="mo-modal-head-icon-box mo-modal-head-icon-box--blue">
          <i class="fa-solid fa-headset"></i>
        </div>
        <div>
          <h3 class="mo-modal-head-h3-tight">Gửi Yêu Cầu Hỗ Trợ & Sự Cố Kỹ Thuật</h3>
          <span class="mo-modal-head-sub-block">BQL & đội ngũ kỹ thuật tòa nhà tiếp nhận xử lý trong vòng 30 phút</span>
        </div>
      </div>
      <button type="button" class="mo-modal-close-round" onclick="closeTenantTicketModal()">&times;</button>
    </div>

    <!-- Modal Form -->
    <form id="form-create-ticket" novalidate onsubmit="handleTenantNewTicket(event)" class="mo-modal-form-scroll">
      <!-- Tòa nhà áp dụng (Chỉ hiển thị tòa nhà mà Tenant đang có hợp đồng thuê) -->
      <div class="mo-form-group--md">
        <label class="mo-form-label--upper">
          <i class="fa-solid fa-building mo-icon-primary"></i> TÒA NHÀ VĂN PHÒNG ÁP DỤNG <span class="mo-req">*</span>
        </label>
        <select id="ticket-building-id" class="filament-input mo-input-full-bold" onchange="clearTicketSingleFieldError('ticket-building-id')">
          @foreach($tenantTicketBuildings as $bld)
            <option value="{{ $bld->id }}" selected>{{ $bld->name }} ({{ $bld->district ?? 'TP.HCM' }})</option>
          @endforeach
        </select>
        <div id="err-ticket-building-id" class="field-error-slot mo-field-error" style="display:none;"></div>
      </div>

      <!-- Tiêu đề sự cố / yêu cầu -->
      <div class="mo-form-group--md">
        <label class="mo-form-label--upper">
          <i class="fa-solid fa-pen mo-icon-amber-dark"></i> TIÊU ĐỀ SỰ CỐ / YÊU CẦU <span class="mo-req">*</span>
        </label>
        <input type="text" id="ticket-title" class="filament-input mo-input-full" placeholder="VD: Hỏng bóng đèn led hành lang, Điều hòa phát tiếng kêu..." oninput="clearTicketSingleFieldError('ticket-title')">
        <div id="err-ticket-title" class="field-error-slot mo-field-error" style="display:none;"></div>
      </div>

      <!-- Danh mục & Mức độ ưu tiên -->
      <div class="mo-form-grid-2--14">
        <div>
          <label class="mo-form-label--upper">
            <i class="fa-solid fa-list-check mo-icon-violet-dark"></i> PHÂN LOẠI SỰ CỐ
          </label>
          <select id="ticket-category" class="filament-input mo-input-full">
            <option value="MAINTENANCE" selected>Sửa chữa kỹ thuật / Điện lạnh</option>
            <option value="OVERTIME_CONSTRUCTION">Đăng ký thi công ngoài giờ</option>
            <option value="SECURITY_CLEANING">Vệ sinh & An ninh tòa nhà</option>
            <option value="SERVICE_COMPLAINT">Khiếu nại chất lượng dịch vụ</option>
          </select>
        </div>
        <div>
          <label class="mo-form-label--upper">
            <i class="fa-solid fa-bolt mo-icon-orange"></i> MỨC ĐỘ ƯU TIÊN
          </label>
          <select id="ticket-priority" class="filament-input mo-input-full">
            <option value="NORMAL" selected>Bình thường</option>
            <option value="HIGH">Cao</option>
            <option value="URGENT">Khẩn cấp</option>
            <option value="LOW">Thấp</option>
          </select>
        </div>
      </div>

      <!-- Mô tả hiện trạng chi tiết -->
      <div class="mo-form-group--md">
        <label class="mo-form-label--upper">
          <i class="fa-solid fa-align-left mo-icon-sky"></i> MÔ TẢ HIỆN TRẠNG CHI TIẾT <span class="mo-req">*</span>
        </label>
        <textarea id="ticket-desc" class="filament-input mo-input-full" rows="3" placeholder="Mô tả cụ thể vị trí phòng, tầng, thời điểm bắt đầu xảy ra sự cố..." oninput="clearTicketSingleFieldError('ticket-desc')"></textarea>
        <div id="err-ticket-desc" class="field-error-slot mo-field-error" style="display:none;"></div>
      </div>

      <!-- Ảnh hiện trạng ban đầu -->
      <div class="mo-form-group--lg">
        <label class="mo-form-label--upper">
          <i class="fa-solid fa-image mo-icon-emerald"></i> ẢNH HIỆN TRẠNG (LINK ẢNH TÙY CHỌN)
        </label>
        <input type="url" id="ticket-image-url" class="filament-input mo-input-full" placeholder="https://images.unsplash.com/... hoặc để trống">
      </div>

      <!-- Footer Buttons -->
      <div class="mo-modal-foot--16">
        <button type="button" class="btn-mo-outline mo-btn-cancel-md" onclick="closeTenantTicketModal()">Hủy bỏ</button>
        <button type="submit" id="btn-submit-create-ticket" class="btn-mo-primary mo-btn-submit-blue">
          <i class="fa-solid fa-paper-plane"></i> Gửi Phiếu Sự Cố Đến Ban Quản Lý
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ==========================================================================
         MODULE 4: TICKET DETAIL & ACTION MODALS (ENDPOINTS 59 - 66)
         ========================================================================== -->

