<div class="lead-form-wrap" x-data="{
    // Quản lý trạng thái lỗi Client-side (0ms delay, ZERO request server)
    clientErrors: {
        fullname: '',
        phone: '',
        email: '',
        tour: ''
    },

    // Quản lý cờ lỗi từ Server (bị hủy ngay khi người dùng chạm vào/chỉnh sửa trường đó)
    serverErrors: {
        fullname: @error('contact_full_name') true @else false @enderror,
        phone: @error('phone') true @else false @enderror,
        email: @error('email') true @else false @enderror,
        tour: @error('preferred_site_tour_at') true @else false @enderror
    },

    // Kiểm tra tính hợp lệ của từng trường
    validateFullname(val) {
        this.serverErrors.fullname = false;
        if (!val || val.trim().length < 2) {
            this.clientErrors.fullname = 'Vui lòng nhập họ và tên người liên hệ.';
            return false;
        }
        this.clientErrors.fullname = '';
        return true;
    },

    validatePhone(val) {
        this.serverErrors.phone = false;
        let clean = (val || '').replace(/[^0-9]/g, '');
        if (!clean) {
            this.clientErrors.phone = 'Vui lòng cung cấp số điện thoại hợp lệ.';
            return false;
        }
        // Chuẩn Việt Nam: bắt đầu bằng 0, độ dài 10 hoặc 11 chữ số (chấp nhận mọi đầu số di động và cố định)
        let regex = /^0[0-9]{9,10}$/;
        if (!regex.test(clean)) {
            this.clientErrors.phone = 'Vui lòng cung cấp số điện thoại hợp lệ.';
            return false;
        }
        this.clientErrors.phone = '';
        return true;
    },

    validateEmail(val) {
        this.serverErrors.email = false;
        if (!val || val.trim() === '') {
            this.clientErrors.email = 'Vui lòng cung cấp địa chỉ email hợp lệ.';
            return false;
        }
        let regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if (!regex.test(val.trim())) {
            this.clientErrors.email = 'Vui lòng cung cấp địa chỉ email hợp lệ.';
            return false;
        }
        this.clientErrors.email = '';
        return true;
    },

    validateTour(val) {
        this.serverErrors.tour = false;
        if (!val) {
            this.clientErrors.tour = '';
            return true;
        }
        let selectedTime = new Date(val).getTime();
        // Thời gian khảo sát phải cách thời điểm gửi form ít nhất 3 ngày (72 giờ)
        let minTime = Date.now() + (3 * 24 * 60 * 60 * 1000);
        if (selectedTime < minTime) {
            this.clientErrors.tour = 'Thời gian muốn khảo sát thực tế phải cách thời điểm gửi yêu cầu ít nhất 3 ngày.';
            return false;
        }
        this.clientErrors.tour = '';
        return true;
    },

    submitForm(e) {
        let valid = true;
        let fn = document.getElementById('lead-fullname')?.value || '';
        let ph = document.getElementById('lead-phone')?.value || '';
        let em = document.getElementById('lead-email')?.value || '';
        let tr = document.getElementById('lead-tour')?.value || '';

        if (!this.validateFullname(fn)) valid = false;
        if (!this.validatePhone(ph)) valid = false;
        if (!this.validateEmail(em)) valid = false;
        if (tr && !this.validateTour(tr)) valid = false;

        if (!valid) {
            return;
        }

        $wire.submit();
    }
}">
  @if($isSubmitted)
    <div style="text-align: center; padding: 40px 20px;">
      <div style="width: 72px; height: 72px; border-radius: 50%; background: {{ $resultType === 'success' ? '#ecfdf5' : '#eff6ff' }}; color: {{ $resultType === 'success' ? '#10b981' : '#3b82f6' }}; display: inline-flex; align-items: center; justify-content: center; font-size: 32px; margin-bottom: 20px;">
        <i class="fa-solid {{ $resultType === 'success' ? 'fa-circle-check' : 'fa-circle-info' }}"></i>
      </div>
      <h2 style="font-size: 24px; font-weight: 800; color: var(--mo-primary); margin-bottom: 12px;">{{ $resultTitle }}</h2>
      <p style="color: #475569; font-size: 15px; max-width: 580px; margin: 0 auto 28px; line-height: 1.6;">{{ $resultMessage }}</p>
      
      <div style="display: flex; gap: 12px; justify-content: center;">
        <button type="button" wire:click="resetForm" class="btn-mo-orange" style="padding: 10px 24px; font-size: 14px;">
          <i class="fa-solid fa-rotate-left"></i> Gửi Yêu Cầu Khác
        </button>
        <a href="{{ route('home') }}" class="btn-mo-outline" style="padding: 10px 24px; font-size: 14px; text-decoration: none;">
          <i class="fa-solid fa-arrow-left"></i> Về Trang Chủ
        </a>
      </div>
    </div>
  @else
    <div style="text-align: center; margin-bottom: 24px;">
      <h1 style="font-size: 28px; font-weight: 800; color: var(--mo-primary); margin-top: 8px;">Đăng Ký Nhận Báo Giá & Đặt Lịch Khảo Sát</h1>
      <p style="color: #64748b; font-size: 14px; margin-top: 4px;">Điền thông tin nhu cầu doanh nghiệp. Chuyên viên tư vấn sẽ liên hệ và gửi hồ sơ báo giá trong vòng 30 phút.</p>
    </div>

    @if($isTenantLoggedIn)
      <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 16px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
        <div style="width: 32px; height: 32px; border-radius: 50%; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 15px; flex-shrink: 0;">
          <i class="fa-solid fa-building-circle-check"></i>
        </div>
        <div style="font-size: 13.5px; color: #166534; font-weight: 700;">
          Tài khoản doanh nghiệp: <span style="font-weight: 600;">{{ $company_name }}</span>
        </div>
      </div>
    @endif

    <form @submit.prevent="submitForm($event)" novalidate>
      <div class="lead-form-grid">
        <!-- 1. Họ và tên người liên hệ -->
        <div class="form-field">
          <label for="lead-fullname">Họ và tên người liên hệ <span style="color:#ef4444;">*</span></label>
          <input type="text" 
                 id="lead-fullname" 
                 wire:model.defer="contact_full_name" 
                 placeholder="Nguyễn Văn A" 
                 @if($isTenantLoggedIn) readonly style="background-color: #f8fafc; cursor: not-allowed; color: #475569;" @endif
                 @input="serverErrors.fullname = false; if (clientErrors.fullname) validateFullname($event.target.value)"
                 @blur="serverErrors.fullname = false; validateFullname($event.target.value)">
          <div class="field-error-slot">
            <span x-show="clientErrors.fullname" x-text="clientErrors.fullname" x-cloak></span>
            @error('contact_full_name')
              <span x-show="serverErrors.fullname && !clientErrors.fullname" x-cloak>{{ $message }}</span>
            @enderror
          </div>
        </div>

        <!-- 2. Số điện thoại liên hệ (Chặn chữ, dấu cách ngay lập tức ở client-side) -->
        <div class="form-field">
          <label for="lead-phone">Số điện thoại liên hệ <span style="color:#ef4444;">*</span></label>
          <input type="tel" 
                 id="lead-phone" 
                 wire:model.defer="phone" 
                 inputmode="numeric" 
                 autocomplete="tel"
                 maxlength="11"
                 placeholder="0901234567" 
                 @if($isTenantLoggedIn) readonly style="background-color: #f8fafc; cursor: not-allowed; color: #475569;" @endif
                 oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                 @input="serverErrors.phone = false; let clean = $event.target.value.replace(/[^0-9]/g, ''); $event.target.value = clean; if (clientErrors.phone) validatePhone(clean);"
                 @blur="serverErrors.phone = false; validatePhone($event.target.value)">
          <div class="field-error-slot">
            <span x-show="clientErrors.phone" x-text="clientErrors.phone" x-cloak></span>
            @error('phone')
              <span x-show="serverErrors.phone && !clientErrors.phone" x-cloak>{{ $message }}</span>
            @enderror
          </div>
        </div>

        <!-- 3. Email doanh nghiệp -->
        <div class="form-field">
          <label for="lead-email">Email doanh nghiệp <span style="color:#ef4444;">*</span></label>
          <input type="email" 
                 id="lead-email" 
                 wire:model.defer="email" 
                 autocomplete="email"
                 placeholder="contact@company.com" 
                 @if($isTenantLoggedIn) readonly style="background-color: #f8fafc; cursor: not-allowed; color: #475569;" @endif
                 @input="serverErrors.email = false; if (clientErrors.email) validateEmail($event.target.value)"
                 @blur="serverErrors.email = false; validateEmail($event.target.value)">
          <div class="field-error-slot">
            <span x-show="clientErrors.email" x-text="clientErrors.email" x-cloak></span>
            @error('email')
              <span x-show="serverErrors.email && !clientErrors.email" x-cloak>{{ $message }}</span>
            @enderror
          </div>
        </div>

        <!-- 4. Tên công ty / Doanh nghiệp -->
        <div class="form-field">
          <label for="lead-company">Tên công ty / Doanh nghiệp</label>
          <input type="text" 
                 id="lead-company" 
                 wire:model.defer="company_name" 
                 placeholder="Công ty TNHH ABC Việt Nam"
                 @if($isTenantLoggedIn) readonly style="background-color: #f8fafc; cursor: not-allowed; color: #475569;" @endif>
          <div class="field-error-slot">
            @error('company_name')
              <span>{{ $message }}</span>
            @enderror
          </div>
        </div>

        <!-- 5. KHU VỰC (TỈNH / THÀNH PHỐ) - NẰM RIÊNG 1 DÒNG ĐỘC LẬP PHÍA TRÊN Ô TÒA NHÀ -->
        @php
          $pSelected = $province_code ? $provinces->firstWhere('code', $province_code) : null;
          $pInitialLabel = $pSelected ? ($pSelected->name . ($pSelected->buildings_count > 0 ? " ({$pSelected->buildings_count} tòa nhà)" : "")) : '-- Tất cả khu vực (Toàn quốc) --';
        @endphp
        <div class="form-field full">
          <label for="lead-province"><span>Khu vực (Tỉnh / Thành phố) <span style="font-weight: 400; color: #64748b; font-size: 12.5px;">- Lọc danh sách tòa nhà theo khu vực</span></span></label>

          <div class="custom-search-select"
               x-data="moSearchableSelect({
                 wireProp: 'province_code',
                 initialValue: {{ $province_code ? (int)$province_code : 'null' }},
                 defaultLabel: '-- Tất cả khu vực (Toàn quốc) --',
                 items: [
                   { value: '', label: '-- Tất cả khu vực (Toàn quốc) --' },
                   @foreach($provinces as $p)
                     { value: '{{ $p->code }}', label: '{{ addslashes($p->name . ($p->buildings_count > 0 ? " ({$p->buildings_count} tòa nhà)" : "")) }}' },
                   @endforeach
                 ]
               })"
               wire:key="province-search-select"
               @click.outside="close()"
               @keydown="onKeyDown($event)">
            
            <!-- Trigger button hiển thị giống 100% thẻ select -->
            <div class="custom-select-trigger"
                 :class="{ 'is-open': open }"
                 tabindex="0"
                 @click="toggle()">
              <span class="trigger-text" x-text="currentLabel">{{ $pInitialLabel }}</span>
              <span wire:loading.remove wire:target="province_code">
                <i class="fa-solid fa-chevron-down trigger-arrow"></i>
              </span>
              <span wire:loading wire:target="province_code">
                <i class="fa-solid fa-spinner fa-spin" style="font-size: 12px; color: var(--mo-orange, #ea580c); margin-left: 8px;"></i>
              </span>
            </div>

            <!-- Dropdown popup chứa ô tìm kiếm nhanh (có dấu và không dấu) -->
            <div class="custom-select-dropdown" x-show="open" x-cloak>
              <div class="custom-select-search-wrap">
                <div class="custom-select-search-inner">
                  <i class="fa-solid fa-magnifying-glass" style="font-size: 12px; color: #94a3b8; margin-right: 6px;"></i>
                  <input type="text"
                         class="custom-select-search-input"
                         x-ref="searchInput"
                         x-model="search"
                         @input="highlightedIndex = 0"
                         placeholder="Nhập tên khu vực / tỉnh thành để tìm nhanh..."
                         autocomplete="off">
                  <button type="button" x-show="search" @click="search = ''; $refs.searchInput.focus()" style="background:none; border:none; padding:0; cursor:pointer; color:#94a3b8; font-size:12px;">
                    <i class="fa-solid fa-xmark"></i>
                  </button>
                </div>
              </div>

              <div class="custom-select-options-list" x-ref="optionsList">
                <template x-for="(item, idx) in filteredItems" :key="item.value">
                  <div class="custom-select-option"
                       :class="{
                         'is-selected': selectedValue == item.value || (!selectedValue && !item.value),
                         'is-highlighted': highlightedIndex === idx
                       }"
                       @mouseenter="highlightedIndex = idx"
                       @click="select(item.value)"
                       x-text="item.label">
                  </div>
                </template>
                <div x-show="filteredItems.length === 0" class="custom-select-empty">
                  <i class="fa-solid fa-magnifying-glass" style="margin-right: 6px;"></i> Không tìm thấy khu vực phù hợp
                </div>
              </div>
            </div>
          </div>

          <div class="field-error-slot">
            @error('province_code')
              <span>{{ $message }}</span>
            @enderror
          </div>
        </div>

        <!-- 6. Tòa nhà văn phòng quan tâm (Được lọc tự động sau khi chọn khu vực) -->
        @php
          $bSelected = $building_id ? $buildings->firstWhere('id', $building_id) : null;
          $bDefaultLabel = $buildings->isEmpty() ? '-- Chưa có tòa nhà tại khu vực này (Tư vấn tìm kiếm thêm) --' : "-- Để trống nếu muốn nhận tư vấn thêm (hoặc chọn trong {$buildings->count()} tòa nhà) --";
          $bInitialLabel = $bSelected ? ($bSelected->district ? "{$bSelected->name} ({$bSelected->district})" : $bSelected->name) : $bDefaultLabel;
        @endphp
        <div class="form-field">
          <label for="lead-building"><span>Tòa nhà văn phòng quan tâm <span style="font-size: 12px; color: #64748b; font-weight: normal;">(Tùy chọn)</span></span></label>

          <div class="custom-search-select"
               x-data="moSearchableSelect({
                 wireProp: 'building_id',
                 initialValue: {{ $building_id ? json_encode($building_id) : 'null' }},
                 defaultLabel: '{{ addslashes($bDefaultLabel) }}',
                 items: [
                   @if(!$buildings->isEmpty())
                     { value: '', label: '{{ addslashes($bDefaultLabel) }}' },
                   @endif
                   @foreach($buildings as $b)
                     @php
                       $bLabel = $b->district ? "{$b->name} ({$b->district})" : $b->name;
                     @endphp
                     { value: '{{ $b->id }}', label: '{{ addslashes($bLabel) }}' },
                   @endforeach
                 ]
               })"
               wire:key="building-search-select-{{ $province_code ?? 'all' }}-{{ $buildings->count() }}"
               @click.outside="close()"
               @keydown="onKeyDown($event)">
            
            <!-- Trigger button hiển thị giống 100% thẻ select -->
            <div class="custom-select-trigger"
                 :class="{ 'is-open': open }"
                 tabindex="0"
                 @click="toggle()">
              <span class="trigger-text" x-text="currentLabel">{{ $bInitialLabel }}</span>
              <span wire:loading.remove wire:target="province_code">
                <i class="fa-solid fa-chevron-down trigger-arrow"></i>
              </span>
              <span wire:loading wire:target="province_code">
                <i class="fa-solid fa-spinner fa-spin" style="font-size: 12px; color: var(--mo-orange, #ea580c); margin-left: 8px;"></i>
              </span>
            </div>

            <!-- Dropdown popup chứa ô tìm kiếm nhanh (có dấu và không dấu) -->
            <div class="custom-select-dropdown" x-show="open" x-cloak>
              <div class="custom-select-search-wrap">
                <div class="custom-select-search-inner">
                  <i class="fa-solid fa-magnifying-glass" style="font-size: 12px; color: #94a3b8; margin-right: 6px;"></i>
                  <input type="text"
                         class="custom-select-search-input"
                         x-ref="searchInput"
                         x-model="search"
                         @input="highlightedIndex = 0"
                         placeholder="Nhập tên tòa nhà, quận để tìm nhanh..."
                         autocomplete="off">
                  <button type="button" x-show="search" @click="search = ''; $refs.searchInput.focus()" style="background:none; border:none; padding:0; cursor:pointer; color:#94a3b8; font-size:12px;">
                    <i class="fa-solid fa-xmark"></i>
                  </button>
                </div>
              </div>

              <div class="custom-select-options-list" x-ref="optionsList">
                <template x-for="(item, idx) in filteredItems" :key="item.value">
                  <div class="custom-select-option"
                       :class="{
                         'is-selected': selectedValue == item.value || (!selectedValue && !item.value),
                         'is-highlighted': highlightedIndex === idx
                       }"
                       @mouseenter="highlightedIndex = idx"
                       @click="select(item.value)"
                       x-text="item.label">
                  </div>
                </template>
                <div x-show="filteredItems.length === 0" class="custom-select-empty">
                  <i class="fa-solid fa-magnifying-glass" style="margin-right: 6px;"></i> Không tìm thấy tòa nhà phù hợp
                </div>
              </div>
            </div>
          </div>

          <div class="field-error-slot">
            @error('building_id')
              <span>{{ $message }}</span>
            @enderror
          </div>
        </div>

        <!-- 7. Mặt bằng cụ thể (nếu có) -->
        <div class="form-field">
          <label for="lead-unit"><span>Mặt bằng / Tầng cụ thể <span style="font-size: 12px; color: #64748b; font-weight: normal;">(Tùy chọn)</span></span></label>
          <select id="lead-unit" wire:model.live="unit_id" {{ empty($building_id) ? 'disabled' : '' }}>
            <option value="">{{ empty($building_id) ? '-- Hãy chọn tòa nhà trước --' : '-- Chọn mặt bằng sàn trống --' }}</option>
            @foreach($units as $u)
              <option value="{{ $u->id }}">{{ ($u->unit_code ? $u->unit_code . ' - ' : '') . ($u->name ? $u->name : ('Tầng ' . $u->floor_number)) }} ({{ number_format($u->area_sqm, 0) }} m²)</option>
            @endforeach
          </select>
          <div class="field-error-slot">
            @error('unit_id')
              <span>{{ $message }}</span>
            @enderror
          </div>
        </div>

        <!-- 8. Diện tích cần tìm -->
        <div class="form-field">
          <label for="lead-area"><span>Diện tích dự kiến thuê <span style="font-size: 12px; color: #64748b; font-weight: normal;">(m²)</span></span></label>
          <input type="number" id="lead-area" wire:model.defer="desired_area_sqm" placeholder="Ví dụ: 150" min="1" step="1">
          <div class="field-error-slot">
            @error('desired_area_sqm')
              <span>{{ $message }}</span>
            @enderror
          </div>
        </div>

        <!-- 9. Lịch hẹn khảo sát (Validate cách thời gian gửi form tối thiểu 3 ngày) -->
        <div class="form-field">
          <label for="lead-tour"><span>Thời gian muốn khảo sát thực tế <span style="font-size: 12px; color: #64748b; font-weight: normal;">(Site tour)</span></span></label>
          <input type="datetime-local" 
                 id="lead-tour" 
                 wire:model.defer="preferred_site_tour_at"
                 min="{{ now()->addDays(3)->format('Y-m-d\TH:i') }}"
                 @input="serverErrors.tour = false; if (clientErrors.tour) validateTour($event.target.value)"
                 @change="serverErrors.tour = false; validateTour($event.target.value)"
                 @blur="serverErrors.tour = false; validateTour($event.target.value)">
          <div class="field-error-slot">
            <span x-show="clientErrors.tour" x-text="clientErrors.tour" x-cloak></span>
            @error('preferred_site_tour_at')
              <span x-show="serverErrors.tour && !clientErrors.tour" x-cloak>{{ $message }}</span>
            @enderror
          </div>
        </div>

        <!-- 10. Yêu cầu chi tiết khác -->
        <div class="form-field full">
          <label for="lead-notes">Yêu cầu chi tiết khác (Vị trí, hướng, ngân sách, số chỗ đỗ xe...)</label>
          <textarea id="lead-notes" wire:model.defer="customer_note" rows="4" placeholder="Ví dụ: Cần bàn giao hoàn thiện cơ bản, có phòng họp sẵn, ngân sách khoảng 500.000 - 800.000 đ/m²..."></textarea>
          <div class="field-error-slot">
            @error('customer_note')
              <span>{{ $message }}</span>
            @enderror
          </div>
        </div>
      </div>

      <div style="margin-top: 24px; text-align: center;">
        <button type="submit" class="btn-mo-orange" style="font-size: 15px; padding: 12px 36px; min-width: 260px;" wire:loading.attr="disabled">
          <span wire:loading.remove>
            <i class="fa-solid fa-paper-plane"></i> Gửi Yêu Cầu Cho Nhân Viên Tư Vấn
          </span>
          <span wire:loading>
            <i class="fa-solid fa-spinner fa-spin"></i> Đang gửi yêu cầu...
          </span>
        </button>
      </div>
    </form>
  @endif
  <script src="{{ asset('js/portal/lead-quotation.js') }}"></script>
</div>
