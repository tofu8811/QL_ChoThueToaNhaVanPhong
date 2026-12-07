        <!-- 5. KHU VỰC (TỈNH / THÀNH PHỐ) - NẰM RIÊNG 1 DÒNG ĐỘC LẬP PHÍA TRÊN Ô TÒA NHÀ -->
        @php
          $pSelected = $province_code ? $provinces->firstWhere('code', $province_code) : null;
          $pInitialLabel = $pSelected ? ($pSelected->name . ($pSelected->buildings_count > 0 ? " ({$pSelected->buildings_count} tòa nhà)" : "")) : '-- Tất cả khu vực (Toàn quốc) --';
        @endphp
        <div class="form-field full">
          <label for="lead-province"><span>Khu vực (Tỉnh / Thành phố) <span class="lw-field-hint">- Lọc danh sách tòa nhà theo khu vực</span></span></label>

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
                <i class="fa-solid fa-spinner fa-spin lw-select-spinner"></i>
              </span>
            </div>

            <!-- Dropdown popup chứa ô tìm kiếm nhanh (có dấu và không dấu) -->
            <div class="custom-select-dropdown" x-show="open" x-cloak>
              <div class="custom-select-search-wrap">
                <div class="custom-select-search-inner">
                  <i class="fa-solid fa-magnifying-glass lw-select-search-icon"></i>
                  <input type="text"
                         class="custom-select-search-input"
                         x-ref="searchInput"
                         x-model="search"
                         @input="highlightedIndex = 0"
                         placeholder="Nhập tên khu vực / tỉnh thành để tìm nhanh..."
                         autocomplete="off">
                  <button type="button" x-show="search" @click="search = ''; $refs.searchInput.focus()" class="lw-select-clear-btn">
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
                  <i class="fa-solid fa-magnifying-glass lw-select-empty-icon"></i> Không tìm thấy khu vực phù hợp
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
          <label for="lead-building"><span>Tòa nhà văn phòng quan tâm <span class="lw-field-opt">(Tùy chọn)</span></span></label>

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
                <i class="fa-solid fa-spinner fa-spin lw-select-spinner"></i>
              </span>
            </div>

            <!-- Dropdown popup chứa ô tìm kiếm nhanh (có dấu và không dấu) -->
            <div class="custom-select-dropdown" x-show="open" x-cloak>
              <div class="custom-select-search-wrap">
                <div class="custom-select-search-inner">
                  <i class="fa-solid fa-magnifying-glass lw-select-search-icon"></i>
                  <input type="text"
                         class="custom-select-search-input"
                         x-ref="searchInput"
                         x-model="search"
                         @input="highlightedIndex = 0"
                         placeholder="Nhập tên tòa nhà, quận để tìm nhanh..."
                         autocomplete="off">
                  <button type="button" x-show="search" @click="search = ''; $refs.searchInput.focus()" class="lw-select-clear-btn">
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
                  <i class="fa-solid fa-magnifying-glass lw-select-empty-icon"></i> Không tìm thấy tòa nhà phù hợp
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
          <label for="lead-unit"><span>Mặt bằng / Tầng cụ thể <span class="lw-field-opt">(Tùy chọn)</span></span></label>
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
          <label for="lead-area"><span>Diện tích dự kiến thuê <span class="lw-field-opt">(m²)</span></span></label>
          <input type="number" id="lead-area" wire:model.defer="desired_area_sqm" placeholder="Ví dụ: 150" min="1" step="1">
          <div class="field-error-slot">
            @error('desired_area_sqm')
              <span>{{ $message }}</span>
            @enderror
          </div>
        </div>

        <!-- 9. Lịch hẹn khảo sát (Validate cách thời gian gửi form tối thiểu 3 ngày) -->
        <div class="form-field">
          <label for="lead-tour"><span>Thời gian muốn khảo sát thực tế <span class="lw-field-opt">(Site tour)</span></span></label>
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

      <div class="lw-quote-submit-wrap">
        <button type="submit" class="btn-mo-orange lw-quote-submit-btn" wire:loading.attr="disabled">
          <span wire:loading.remove>
            <i class="fa-solid fa-paper-plane"></i> Gửi Yêu Cầu Cho Nhân Viên Tư Vấn
          </span>
          <span wire:loading>
            <i class="fa-solid fa-spinner fa-spin"></i> Đang gửi yêu cầu...
          </span>
        </button>
