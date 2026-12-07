        <!-- 1. Họ và tên người liên hệ -->
        <div class="form-field">
          <label for="lead-fullname">Họ và tên người liên hệ <span class="lw-required-star">*</span></label>
          <input type="text" 
                 id="lead-fullname" 
                 wire:model.defer="contact_full_name" 
                 placeholder="Nguyễn Văn A" 
                 @if($isTenantLoggedIn) readonly class="lw-input-readonly" @endif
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
          <label for="lead-phone">Số điện thoại liên hệ <span class="lw-required-star">*</span></label>
          <input type="tel" 
                 id="lead-phone" 
                 wire:model.defer="phone" 
                 inputmode="numeric" 
                 autocomplete="tel"
                 maxlength="11"
                 placeholder="0901234567" 
                 @if($isTenantLoggedIn) readonly class="lw-input-readonly" @endif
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
          <label for="lead-email">Email doanh nghiệp <span class="lw-required-star">*</span></label>
          <input type="email" 
                 id="lead-email" 
                 wire:model.defer="email" 
                 autocomplete="email"
                 placeholder="contact@company.com" 
                 @if($isTenantLoggedIn) readonly class="lw-input-readonly" @endif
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
                 @if($isTenantLoggedIn) readonly class="lw-input-readonly" @endif>
          <div class="field-error-slot">
            @error('company_name')
              <span>{{ $message }}</span>
            @enderror
          </div>
        </div>

