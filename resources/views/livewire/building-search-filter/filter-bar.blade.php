  <!-- Advanced Filter Floating Box -->
  <div class="container mo-filter-container" id="mo-building-filter-section">
    <div class="mo-filter-box" x-data="{
      keyword: $wire.entangle('keyword'),
      province: $wire.entangle('province'),
      district: $wire.entangle('district'),
      grade: $wire.entangle('grade'),
      price: $wire.entangle('price'),
      area: $wire.entangle('area'),

      provinceMap: {
        '1': 'Hà Nội',
        '79': 'TP. Hồ Chí Minh',
        '75': 'Đồng Nai',
        '48': 'Đà Nẵng'
      },
      gradeMap: {
        'A': 'Tòa nhà Hạng A',
        'B': 'Tòa nhà Hạng B',
        'C': 'Tòa nhà Hạng C'
      },
      priceMap: {
        'under500k': 'Dưới 500.000 đ/m²',
        '500kto1m': '500k - 1tr đ/m²',
        'over1m': 'Trên 1.000.000 đ/m²',
        'under20': 'Dưới 500.000 đ/m²',
        '20to35': '500k - 1tr đ/m²',
        'over35': 'Trên 1.000.000 đ/m²'
      },
      areaMap: {
        'under150': 'Dưới 150 m²',
        '150to500': '150 - 500 m²',
        'over500': 'Trên 500 m²'
      },

      get hasActive() {
        return (Boolean(this.keyword) && String(this.keyword).trim() !== '') ||
               (Boolean(this.province) && this.province !== 'all') ||
               (Boolean(this.district) && this.district !== 'all') ||
               (Boolean(this.grade) && this.grade !== 'all') ||
               (Boolean(this.price) && this.price !== 'all') ||
               (Boolean(this.area) && this.area !== 'all');
      },

      remove(type) {
        if (type === 'keyword') { this.keyword = ''; }
        else if (type === 'province') { this.province = 'all'; this.district = 'all'; }
        else if (type === 'district') { this.district = 'all'; }
        else if (type === 'grade') { this.grade = 'all'; }
        else if (type === 'price') { this.price = 'all'; }
        else if (type === 'area') { this.area = 'all'; }
        $wire.removeFilter(type);
      },

      resetAll() {
        this.keyword = '';
        this.province = 'all';
        this.district = 'all';
        this.grade = 'all';
        this.price = 'all';
        this.area = 'all';
        $wire.resetFilters();
      }
    }">
      <div class="mo-filter-grid">
        <!-- Search Keyword -->
        <div class="mo-filter-group">
          <label class="mo-filter-label"><i class="fa-solid fa-magnifying-glass"></i> Tên tòa nhà hoặc đường</label>
          <div class="mo-input-wrap lw-bsf-input-wrap">
            <i class="fa-solid fa-search"></i>
            <input type="text" x-model="keyword" wire:keydown.enter="applySearch" placeholder="Ví dụ: Capital Place, Keangnam, Nexus, Pegasus..." class="lw-bsf-keyword-input">
            <button type="button" 
                    class="mo-input-clear-btn" 
                    x-show="keyword && keyword.trim().length > 0" 
                    @click="keyword = ''; $wire.set('keyword', ''); applySearch();" 
                    title="Xóa tìm kiếm">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
        </div>

        <!-- Province / Thành phố -->
        <div class="mo-filter-group">
          <label class="mo-filter-label"><i class="fa-solid fa-map-location-dot"></i> Tỉnh / Thành phố</label>
          <select x-model="province" @change="$wire.set('province', province); $wire.set('district', 'all')" class="mo-filter-select">
            <option value="all">Toàn quốc (Tất cả khu vực)</option>
            <option value="1">Thành phố Hà Nội</option>
            <option value="79">TP. Hồ Chí Minh</option>
            <option value="75">Thành phố Đồng Nai</option>
            <option value="48">Thành phố Đà Nẵng</option>
          </select>
        </div>

        <!-- District / Khu vực / Phường (Đọc ĐỘNG 100% từ Database) -->
        <div class="mo-filter-group">
          <label class="mo-filter-label"><i class="fa-solid fa-location-dot"></i> Khu vực / Phường</label>
          <select x-model="district" class="mo-filter-select">
            <option value="all">Tất cả khu vực / phường</option>

            @if($province === 'all')
              {{-- Toàn quốc: Nhóm động theo từng Tỉnh/Thành trực tiếp từ DB --}}
              @php
                $grouped = collect($dbDistricts)->groupBy('province');
              @endphp
              @foreach($grouped as $provName => $dList)
                <optgroup label="{{ $provName }}">
                  @foreach($dList as $d)
                    <option value="{{ $d['name'] }}">{{ $d['name'] }} ({{ $d['count'] }} tòa)</option>
                  @endforeach
                </optgroup>
              @endforeach

              @if(!empty($dbWards))
                <optgroup label="Phường / Xã có văn phòng cho thuê">
                  @foreach($dbWards as $w)
                    <option value="{{ $w['display_label'] }}">{{ $w['display_label'] }} ({{ $w['count'] }} tòa)</option>
                  @endforeach
                </optgroup>
              @endif
            @else
              {{-- Tỉnh/Thành cụ thể: Liệt kê động từ DB --}}
              @if(!empty($dbDistricts))
                <optgroup label="Khu Vực có văn phòng cho thuê">
                  @foreach($dbDistricts as $d)
                    <option value="{{ $d['name'] }}">{{ $d['name'] }} ({{ $d['count'] }} tòa)</option>
                  @endforeach
                </optgroup>
              @endif

              @if(!empty($dbWards))
                <optgroup label="Phường / Xã (Có văn phòng cho thuê)">
                  @foreach($dbWards as $w)
                    <option value="{{ $w['display_label'] }}">{{ $w['display_label'] }} ({{ $w['count'] }} tòa)</option>
                  @endforeach
                </optgroup>
              @endif

              {{-- Bổ sung các phường mới từ file địa giới hành chính nếu chưa có trong DB --}}
              @if(!empty($geoData['wards']))
                <optgroup label="Địa chỉ sau sáp nhập (Phường Mới)">
                  @foreach($geoData['wards'] as $ward)
                    @php $wLabel = $ward['display_label'] ?? $ward['name']; @endphp
                    @if(!empty($ward['district_hint']) && !collect($dbWards)->contains('display_label', $wLabel))
                      <option value="{{ $wLabel }}">{{ $wLabel }}</option>
                    @endif
                  @endforeach
                </optgroup>
              @endif
            @endif

            @if(!empty($district) && $district !== 'all' && !collect($dbDistricts)->contains('name', $district) && !collect($dbWards)->contains('display_label', $district))
              <option value="{{ $district }}" selected>{{ $district }}</option>
            @endif
          </select>
        </div>

        <!-- Grade -->
        <div class="mo-filter-group">
          <label class="mo-filter-label"><i class="fa-solid fa-medal"></i> Hạng văn phòng</label>
          <select x-model="grade" class="mo-filter-select">
            <option value="all">Tất cả hạng</option>
            <option value="A">Hạng A / A+ (Quốc tế & Xanh)</option>
            <option value="B">Hạng B / B+ (Hiện đại)</option>
            <option value="C">Hạng C / Tiêu chuẩn</option>
          </select>
        </div>

        <!-- Price Range -->
        <div class="mo-filter-group">
          <label class="mo-filter-label"><i class="fa-solid fa-coins"></i> Khoảng giá (VNĐ/m²)</label>
          <select x-model="price" class="mo-filter-select">
            <option value="all">Tất cả mức giá</option>
            <option value="under500k">Dưới 500.000 đ / m² (Kinh tế)</option>
            <option value="500kto1m">500.000 - 1.000.000 đ / m² (Phổ biến)</option>
            <option value="over1m">Trên 1.000.000 đ / m² (Hạng A VIP)</option>
          </select>
        </div>

        <!-- Area Range -->
        <div class="mo-filter-group">
          <label class="mo-filter-label"><i class="fa-solid fa-vector-square"></i> Diện tích</label>
          <select x-model="area" class="mo-filter-select">
            <option value="all">Tất cả diện tích</option>
            <option value="under150">Dưới 150 m²</option>
            <option value="150to500">150 - 500 m²</option>
            <option value="over500">Trên 500 m² (Nguyên sàn)</option>
          </select>
        </div>

        <!-- Search Submit Button -->
        <div>
          <button class="btn-filter-submit" type="button" wire:click="applySearch" id="btn-filter-search" title="Tìm kiếm theo các tiêu chí đã chọn">
            <i class="fa-solid fa-magnifying-glass"></i> Tìm
          </button>
        </div>
      </div>

      <!-- Active Applied Filters Chips (Hiển thị các bộ lọc đang chọn - Phản hồi 0ms bằng Alpine.js) -->
      <div class="mo-active-filters-bar" x-show="hasActive" x-cloak style="display: none;">
        <span class="mo-active-filters-label">
          <i class="fa-solid fa-filter lw-bsf-chip-icon--filter"></i> Đang lọc theo:
        </span>

        <div class="mo-active-chips-wrap">
          {{-- 1. Từ khóa --}}
          <span class="mo-active-filter-chip" x-show="Boolean(keyword) && String(keyword).trim() !== ''" style="display: none;">
            <i class="fa-solid fa-magnifying-glass lw-bsf-chip-icon--blue"></i>
            <span>Từ khóa: <strong x-text="'&quot;' + String(keyword).trim() + '&quot;'"></strong></span>
            <button type="button" class="chip-remove-btn" @click="remove('keyword')" title="Xóa từ khóa">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </span>

          {{-- 2. Tỉnh / Thành phố --}}
          <span class="mo-active-filter-chip" x-show="Boolean(province) && province !== 'all'" style="display: none;">
            <i class="fa-solid fa-city lw-bsf-chip-icon--orange"></i>
            <span x-text="provinceMap[province] || province"></span>
            <button type="button" class="chip-remove-btn" @click="remove('province')" title="Bỏ chọn tỉnh thành">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </span>

          {{-- 3. Quận / Huyện / Khu vực --}}
          <span class="mo-active-filter-chip" x-show="Boolean(district) && district !== 'all'" style="display: none;">
            <i class="fa-solid fa-location-dot lw-bsf-chip-icon--emerald"></i>
            <span x-text="district"></span>
            <button type="button" class="chip-remove-btn" @click="remove('district')" title="Bỏ chọn khu vực">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </span>

          {{-- 4. Hạng văn phòng --}}
          <span class="mo-active-filter-chip" x-show="Boolean(grade) && grade !== 'all'" style="display: none;">
            <i class="fa-solid fa-award lw-bsf-chip-icon--amber"></i>
            <span x-text="gradeMap[grade] || ('Hạng ' + grade)"></span>
            <button type="button" class="chip-remove-btn" @click="remove('grade')" title="Bỏ chọn hạng">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </span>

          {{-- 5. Khoảng giá --}}
          <span class="mo-active-filter-chip" x-show="Boolean(price) && price !== 'all'" style="display: none;">
            <i class="fa-solid fa-coins lw-bsf-chip-icon--violet"></i>
            <span x-text="priceMap[price] || price"></span>
            <button type="button" class="chip-remove-btn" @click="remove('price')" title="Bỏ chọn mức giá">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </span>

          {{-- 6. Diện tích --}}
          <span class="mo-active-filter-chip" x-show="Boolean(area) && area !== 'all'" style="display: none;">
            <i class="fa-solid fa-vector-square lw-bsf-chip-icon--sky"></i>
            <span x-text="areaMap[area] || area"></span>
            <button type="button" class="chip-remove-btn" @click="remove('area')" title="Bỏ chọn diện tích">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </span>

          {{-- Nút Xóa tất cả bộ lọc --}}
          <button class="mo-chip-clear-all" type="button" @click="resetAll()" title="Đặt lại toàn bộ tiêu chí tìm kiếm">
            <i class="fa-solid fa-rotate-left"></i> Xóa tất cả bộ lọc
          </button>
        </div>
      </div>
    </div>
  </div>

