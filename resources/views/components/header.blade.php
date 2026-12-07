    @php
      $hnInfo = $headerLocations['hanoi'] ?? ['count' => 0, 'districts' => [], 'wards' => [], 'col1' => [], 'col2' => [], 'col3' => []];
      $hnCount = $hnInfo['count'] ?? 0;
      $hnDistricts = $hnInfo['districts'] ?? [];
      $hnCol1 = $hnInfo['col1'] ?? [];
      $hnCol2 = $hnInfo['col2'] ?? [];
      $hnCol3 = $hnInfo['col3'] ?? [];
      $isHnActive = (request('province') === '1' || request('province_code') === '1');

      $hcmInfo = $headerLocations['hcm'] ?? ['count' => 0, 'districts' => [], 'wards' => [], 'col1' => [], 'col2' => [], 'col3' => []];
      $hcmCount = $hcmInfo['count'] ?? 0;
      $hcmDistricts = $hcmInfo['districts'] ?? [];
      $hcmCol1 = $hcmInfo['col1'] ?? [];
      $hcmCol2 = $hcmInfo['col2'] ?? [];
      $hcmCol3 = $hcmInfo['col3'] ?? [];
      $isHcmActive = (request('province') === '79' || request('province_code') === '79' || (!request()->has('province') && request()->has('district')));

      $dnInfo = $headerLocations['danang'] ?? ['count' => 0, 'districts' => [], 'wards' => [], 'col1' => [], 'col2' => [], 'col3' => []];
      $dnCount = $dnInfo['count'] ?? 0;
      $dnDistricts = $dnInfo['districts'] ?? [];
      $dnCol1 = $dnInfo['col1'] ?? [];
      $dnCol2 = $dnInfo['col2'] ?? [];
      $dnCol3 = $dnInfo['col3'] ?? [];
      $isDnActive = (request('province') === '48' || request('province_code') === '48');

      $otherProvinces = $headerLocations['other_provinces'] ?? [];
      $otherList = is_array($otherProvinces) ? $otherProvinces : (is_iterable($otherProvinces) ? $otherProvinces : []);
      $isOtherActive = request()->has('province') && !in_array(request('province'), ['1', '79', '48']);
      $isGradeActive = request()->has('grade') || (request()->has('price') && in_array(request('price'), ['under500k', 'under20']));
      $totalNationwide = $headerLocations['total_nationwide'] ?? 22;

      $formatDistSubtext = function (?string $dist) {
          if (!$dist) return '';
          if (preg_match('/^Quận\s+(\d+)$/ui', $dist, $m)) {
              return 'Q.' . $m[1];
          }
          return trim(preg_replace('/^(Quận|Huyện|Thành phố)\s+/ui', '', $dist));
      };
    @endphp

    <!-- Dòng kẻ xanh dương trên cùng -->
    <div class="mo-topbar"></div>

    <!-- Main Header -->
    <header class="mo-header">
      <div class="container">
        <a href="{{ route('home') }}" class="mo-logo mo-logo--link" onclick="return handlePublicLogoClick(event);" title="Về trang chủ Cổng thông tin">
          <div class="mo-logo-icon">
            <i class="fa-solid fa-building-wheat"></i>
          </div>
          <div class="mo-logo-text">
            <h1>Office</h1>
          </div>
        </a>

        <nav class="mo-nav">
          <!-- 1. Tất cả tòa nhà toàn quốc -->
          <a href="{{ route('home') }}" 
             class="mo-nav-item {{ (request()->routeIs('home') && !request()->has('province') && !request()->has('province_code') && !request()->has('district') && !request()->has('grade')) ? 'active' : '' }}" 
             onclick="return handleHeaderFilter(event, 'reset', null, '{{ route('home') }}')">Toàn Quốc</a>

          <!-- 2. Hà Nội Dropdown (Đọc động 100% từ Database) -->
          @php
            $hnInfo = $headerLocations['hanoi'] ?? ['count' => 0, 'districts' => [], 'wards' => [], 'col1' => [], 'col2' => [], 'col3' => []];
            $hnCount = $hnInfo['count'] ?? 0;
            $hnDistricts = $hnInfo['districts'] ?? [];
            $hnCol1 = $hnInfo['col1'] ?? [];
            $hnCol2 = $hnInfo['col2'] ?? [];
            $hnCol3 = $hnInfo['col3'] ?? [];
            $isHnActive = (request('province') === '1' || request('province_code') === '1');
          @endphp
          <div class="mo-nav-dropdown-wrap">
            <button type="button" 
               class="mo-nav-item {{ $isHnActive ? 'active' : '' }}" 
               onclick="toggleNavDropdown(event, this)">
              Hà Nội <i class="fa-solid fa-chevron-down nav-caret"></i>
            </button>
            <div class="mo-nav-dropdown mo-mega-dropdown">
              <a href="{{ route('home', ['province' => '1']) }}" 
                 class="mo-mega-header-link" 
                 onclick="return handleHeaderFilter(event, 'province', '1', '{{ route('home', ['province' => '1']) }}')">
                <span><i class="fa-solid fa-city mo-mega-city-icon"></i> <strong>Xem tất cả văn phòng cho thuê Thủ đô Hà Nội</strong></span>
                <span class="badge-num badge-num--primary-bold">{{ $hnCount }} cao ốc</span>
              </a>

              <div class="mo-nav-mega-grid">
                <!-- Cột 1: Phường / Xã -->
                <div class="mo-mega-col">
                  <div class="mo-mega-col-title"><i class="fa-solid fa-map-pin mo-mega-col-icon"></i> Phường / Xã</div>
                  @forelse($hnCol1 as $w)
                    <a href="{{ route('home', ['district' => $w['display_label'], 'province' => '1']) }}" class="mo-mega-item" onclick="return handleHeaderFilter(event, 'district', '{{ $w['display_label'] }}', '{{ route('home', ['district' => $w['display_label'], 'province' => '1']) }}', '1')">
                      <span class="mo-mega-item-text" title="{{ $w['display_label'] }}">
                        <span>{{ $w['ward'] }}</span>
                        @if(!empty($w['district']))
                          <small class="mo-mega-subtext">({{ $formatDistSubtext($w['district']) }})</small>
                        @endif
                      </span>
                      @if(($w['count'] ?? 0) > 0)
                        <span class="badge-num badge-num--primary-sm">{{ $w['count'] }} tòa</span>
                      @endif
                    </a>
                  @empty
                    <div class="mo-dropdown-empty mo-dropdown-empty--compact">Đang cập nhật nguồn cung</div>
                  @endforelse
                </div>

                <!-- Cột 2: Phường / Tuyến Phố (tiếp) -->
                <div class="mo-mega-col">
                  <div class="mo-mega-col-title mo-mega-col-sub">&nbsp;</div>
                  @forelse($hnCol2 as $w)
                    <a href="{{ route('home', ['district' => $w['display_label'], 'province' => '1']) }}" class="mo-mega-item" onclick="return handleHeaderFilter(event, 'district', '{{ $w['display_label'] }}', '{{ route('home', ['district' => $w['display_label'], 'province' => '1']) }}', '1')">
                      <span class="mo-mega-item-text" title="{{ $w['display_label'] }}">
                        <span>{{ $w['ward'] }}</span>
                        @if(!empty($w['district']))
                          <small class="mo-mega-subtext">({{ $formatDistSubtext($w['district']) }})</small>
                        @endif
                      </span>
                      @if(($w['count'] ?? 0) > 0)
                        <span class="badge-num badge-num--primary-sm">{{ $w['count'] }} tòa</span>
                      @endif
                    </a>
                  @empty
                    <div class="mo-dropdown-empty mo-dropdown-empty--compact">Đang cập nhật nguồn cung</div>
                  @endforelse
                </div>

                <!-- Cột 3: Phường / Tuyến Phố (tiếp) -->
                <div class="mo-mega-col">
                  <div class="mo-mega-col-title mo-mega-col-sub">&nbsp;</div>
                  @forelse($hnCol3 as $w)
                    <a href="{{ route('home', ['district' => $w['display_label'], 'province' => '1']) }}" class="mo-mega-item" onclick="return handleHeaderFilter(event, 'district', '{{ $w['display_label'] }}', '{{ route('home', ['district' => $w['display_label'], 'province' => '1']) }}', '1')">
                      <span class="mo-mega-item-text" title="{{ $w['display_label'] }}">
                        <span>{{ $w['ward'] }}</span>
                        @if(!empty($w['district']))
                          <small class="mo-mega-subtext">({{ $formatDistSubtext($w['district']) }})</small>
                        @endif
                      </span>
                      @if(($w['count'] ?? 0) > 0)
                        <span class="badge-num badge-num--primary-sm">{{ $w['count'] }} tòa</span>
                      @endif
                    </a>
                  @empty
                    <div class="mo-dropdown-empty mo-dropdown-empty--compact">Đang cập nhật nguồn cung</div>
                  @endforelse
                </div>

                <!-- Cột 4: Khu Vực -->
                <div class="mo-mega-col">
                  <div class="mo-mega-col-title"><i class="fa-solid fa-location-dot mo-mega-col-icon"></i> Quận / Huyện</div>
                  @forelse($hnDistricts as $d)
                    <a href="{{ route('home', ['district' => $d['name'], 'province' => '1']) }}" class="mo-mega-item" onclick="return handleHeaderFilter(event, 'district', '{{ $d['name'] }}', '{{ route('home', ['district' => $d['name'], 'province' => '1']) }}', '1')">
                      <span class="mo-mega-item-text" title="{{ $d['name'] }}">{{ $d['name'] }}</span>
                      <span class="badge-num badge-num--primary-sm">{{ $d['count'] }} tòa</span>
                    </a>
                  @empty
                    <div class="mo-dropdown-empty mo-dropdown-empty--compact">Đang cập nhật nguồn cung</div>
                  @endforelse
                </div>
              </div>
            </div>
          </div>

          <!-- 3. TP. Hồ Chí Minh Dropdown (Đọc động 100% từ Database) -->
          @php
            $hcmInfo = $headerLocations['hcm'] ?? ['count' => 0, 'districts' => [], 'wards' => [], 'col1' => [], 'col2' => [], 'col3' => []];
            $hcmCount = $hcmInfo['count'] ?? 0;
            $hcmDistricts = $hcmInfo['districts'] ?? [];
            $hcmCol1 = $hcmInfo['col1'] ?? [];
            $hcmCol2 = $hcmInfo['col2'] ?? [];
            $hcmCol3 = $hcmInfo['col3'] ?? [];
            $isHcmActive = (request('province') === '79' || request('province_code') === '79' || (!request()->has('province') && request()->has('district')));
          @endphp
          <div class="mo-nav-dropdown-wrap">
            <button type="button" 
               class="mo-nav-item {{ $isHcmActive ? 'active' : '' }}" 
               onclick="toggleNavDropdown(event, this)">
              TP. Hồ Chí Minh <i class="fa-solid fa-chevron-down nav-caret"></i>
            </button>
            <div class="mo-nav-dropdown mo-mega-dropdown mo-mega-hcm">
              <a href="{{ route('home', ['province' => '79']) }}" 
                 class="mo-mega-header-link" 
                 onclick="return handleHeaderFilter(event, 'province', '79', '{{ route('home', ['province' => '79']) }}')">
                <span><i class="fa-solid fa-city mo-mega-city-icon"></i> <strong>Xem tất cả văn phòng cho thuê TP. Hồ Chí Minh</strong></span>
                <span class="badge-num badge-num--primary-bold">{{ $hcmCount }} cao ốc</span>
              </a>

              <div class="mo-nav-mega-grid">
                <!-- Cột 1: Phường / Xã -->
                <div class="mo-mega-col">
                  <div class="mo-mega-col-title"><i class="fa-solid fa-map-pin mo-mega-col-icon"></i> Phường / Xã</div>
                  @forelse($hcmCol1 as $w)
                    <a href="{{ route('home', ['district' => $w['display_label'], 'province' => '79']) }}" class="mo-mega-item" onclick="return handleHeaderFilter(event, 'district', '{{ $w['display_label'] }}', '{{ route('home', ['district' => $w['display_label'], 'province' => '79']) }}', '79')">
                      <span class="mo-mega-item-text" title="{{ $w['display_label'] }}">
                        <span>{{ $w['ward'] }}</span>
                        @if(!empty($w['district']))
                          <small class="mo-mega-subtext">({{ $formatDistSubtext($w['district']) }})</small>
                        @endif
                      </span>
                      @if(($w['count'] ?? 0) > 0)
                        <span class="badge-num badge-num--primary-sm">{{ $w['count'] }} tòa</span>
                      @endif
                    </a>
                  @empty
                    <div class="mo-dropdown-empty mo-dropdown-empty--compact">Đang cập nhật nguồn cung</div>
                  @endforelse
                </div>

                <!-- Cột 2: Phường / Tuyến Phố (tiếp) -->
                <div class="mo-mega-col">
                  <div class="mo-mega-col-title mo-mega-col-sub">&nbsp;</div>
                  @forelse($hcmCol2 as $w)
                    <a href="{{ route('home', ['district' => $w['display_label'], 'province' => '79']) }}" class="mo-mega-item" onclick="return handleHeaderFilter(event, 'district', '{{ $w['display_label'] }}', '{{ route('home', ['district' => $w['display_label'], 'province' => '79']) }}', '79')">
                      <span class="mo-mega-item-text" title="{{ $w['display_label'] }}">
                        <span>{{ $w['ward'] }}</span>
                        @if(!empty($w['district']))
                          <small class="mo-mega-subtext">({{ $formatDistSubtext($w['district']) }})</small>
                        @endif
                      </span>
                      @if(($w['count'] ?? 0) > 0)
                        <span class="badge-num badge-num--primary-sm">{{ $w['count'] }} tòa</span>
                      @endif
                    </a>
                  @empty
                    <div class="mo-dropdown-empty mo-dropdown-empty--compact">Đang cập nhật nguồn cung</div>
                  @endforelse
                </div>

                <!-- Cột 3: Phường / Tuyến Phố (tiếp) -->
                <div class="mo-mega-col">
                  <div class="mo-mega-col-title mo-mega-col-sub">&nbsp;</div>
                  @forelse($hcmCol3 as $w)
                    <a href="{{ route('home', ['district' => $w['display_label'], 'province' => '79']) }}" class="mo-mega-item" onclick="return handleHeaderFilter(event, 'district', '{{ $w['display_label'] }}', '{{ route('home', ['district' => $w['display_label'], 'province' => '79']) }}', '79')">
                      <span class="mo-mega-item-text" title="{{ $w['display_label'] }}">
                        <span>{{ $w['ward'] }}</span>
                        @if(!empty($w['district']))
                          <small class="mo-mega-subtext">({{ $formatDistSubtext($w['district']) }})</small>
                        @endif
                      </span>
                      @if(($w['count'] ?? 0) > 0)
                        <span class="badge-num badge-num--primary-sm">{{ $w['count'] }} tòa</span>
                      @endif
                    </a>
                  @empty
                    <div class="mo-dropdown-empty mo-dropdown-empty--compact">Đang cập nhật nguồn cung</div>
                  @endforelse
                </div>

                <!-- Cột 4: Khu Vực -->
                <div class="mo-mega-col">
                  <div class="mo-mega-col-title"><i class="fa-solid fa-location-dot mo-mega-col-icon"></i> Quận / Huyện</div>
                  @forelse($hcmDistricts as $d)
                    <a href="{{ route('home', ['district' => $d['name'], 'province' => '79']) }}" class="mo-mega-item" onclick="return handleHeaderFilter(event, 'district', '{{ $d['name'] }}', '{{ route('home', ['district' => $d['name'], 'province' => '79']) }}', '79')">
                      <span class="mo-mega-item-text" title="{{ $d['name'] }}">{{ $d['name'] }}</span>
                      <span class="badge-num badge-num--primary-sm">{{ $d['count'] }} tòa</span>
                    </a>
                  @empty
                    <div class="mo-dropdown-empty mo-dropdown-empty--compact">Đang cập nhật nguồn cung</div>
                  @endforelse
                </div>
              </div>
            </div>
          </div>

          <!-- 4. Đà Nẵng Dropdown (Đọc động 100% từ Database) -->
          @php
            $dnInfo = $headerLocations['danang'] ?? ['count' => 0, 'districts' => [], 'wards' => [], 'col1' => [], 'col2' => [], 'col3' => []];
            $dnCount = $dnInfo['count'] ?? 0;
            $dnDistricts = $dnInfo['districts'] ?? [];
            $dnCol1 = $dnInfo['col1'] ?? [];
            $dnCol2 = $dnInfo['col2'] ?? [];
            $dnCol3 = $dnInfo['col3'] ?? [];
            $isDnActive = (request('province') === '48' || request('province_code') === '48');
          @endphp
          <div class="mo-nav-dropdown-wrap">
            <button type="button" 
               class="mo-nav-item {{ $isDnActive ? 'active' : '' }}" 
               onclick="toggleNavDropdown(event, this)">
              Đà Nẵng <i class="fa-solid fa-chevron-down nav-caret"></i>
            </button>
            <div class="mo-nav-dropdown mo-mega-dropdown mo-mega-danang">
              <a href="{{ route('home', ['province' => '48']) }}" 
                 class="mo-mega-header-link" 
                 onclick="return handleHeaderFilter(event, 'province', '48', '{{ route('home', ['province' => '48']) }}')">
                <span><i class="fa-solid fa-city mo-mega-city-icon"></i> <strong>Xem tất cả văn phòng cho thuê Đà Nẵng</strong></span>
                <span class="badge-num badge-num--primary-bold">{{ $dnCount }} cao ốc</span>
              </a>

              <div class="mo-nav-mega-grid mo-grid-danang">
                <!-- Cột 1: Phường / Xã -->
                <div class="mo-mega-col">
                  <div class="mo-mega-col-title"><i class="fa-solid fa-map-pin mo-mega-col-icon"></i> Phường / Xã</div>
                  @forelse(($dnInfo['wards'] ?? []) as $w)
                    <a href="{{ route('home', ['district' => $w['display_label'], 'province' => '48']) }}" class="mo-mega-item" onclick="return handleHeaderFilter(event, 'district', '{{ $w['display_label'] }}', '{{ route('home', ['district' => $w['display_label'], 'province' => '48']) }}', '48')">
                      <span class="mo-mega-item-text" title="{{ $w['display_label'] }}">
                        <span>{{ $w['ward'] }}</span>
                        @if(!empty($w['district']))
                          <small class="mo-mega-subtext">({{ $formatDistSubtext($w['district']) }})</small>
                        @endif
                      </span>
                      @if(($w['count'] ?? 0) > 0)
                        <span class="badge-num badge-num--primary-sm">{{ $w['count'] }} tòa</span>
                      @endif
                    </a>
                  @empty
                    <div class="mo-dropdown-empty mo-dropdown-empty--compact">Đang cập nhật nguồn cung</div>
                  @endforelse
                </div>

                <!-- Cột 2: Quận / Huyện -->
                <div class="mo-mega-col">
                  <div class="mo-mega-col-title"><i class="fa-solid fa-location-dot mo-mega-col-icon"></i> Quận / Huyện</div>
                  @forelse($dnDistricts as $d)
                    <a href="{{ route('home', ['district' => $d['name'], 'province' => '48']) }}" class="mo-mega-item" onclick="return handleHeaderFilter(event, 'district', '{{ $d['name'] }}', '{{ route('home', ['district' => $d['name'], 'province' => '48']) }}', '48')">
                      <span class="mo-mega-item-text" title="{{ $d['name'] }}">{{ $d['name'] }}</span>
                      <span class="badge-num badge-num--primary-sm">{{ $d['count'] }} tòa</span>
                    </a>
                  @empty
                    <div class="mo-dropdown-empty mo-dropdown-empty--compact">Đang cập nhật nguồn cung</div>
                  @endforelse
                </div>
              </div>
            </div>
          </div>

          <!-- 5. Khu Vực Khác Dropdown (Động từ Database) -->
          @php
            $otherProvinces = $headerLocations['other_provinces'] ?? [];
            $otherList = is_array($otherProvinces) ? $otherProvinces : (is_iterable($otherProvinces) ? $otherProvinces : []);
            $isOtherActive = request()->has('province') && !in_array(request('province'), ['1', '79', '48']);
          @endphp
          <div class="mo-nav-dropdown-wrap">
            <button type="button" 
               class="mo-nav-item {{ $isOtherActive ? 'active' : '' }}" 
               onclick="toggleNavDropdown(event, this)">
              Khu Vực Khác <i class="fa-solid fa-chevron-down nav-caret"></i>
            </button>
            <div class="mo-nav-dropdown">
              @if(!empty($otherList))
                @foreach($otherList as $op)
                  @php
                    $pName = is_array($op) ? ($op['province'] ?? '') : ($op->province ?? '');
                    $pCode = is_array($op) ? ($op['province_code'] ?? $pName) : ($op->province_code ?? $pName);
                    $pCount = is_array($op) ? ($op['count'] ?? 0) : ($op->count ?? 0);
                    $cleanProvName = str_replace('Thành phố ', '', $pName);
                  @endphp
                  <a href="{{ route('home', ['province' => $pCode]) }}" 
                     class="mo-dropdown-link" 
                     onclick="return handleHeaderFilter(event, 'province', '{{ $pCode }}', '{{ route('home', ['province' => $pCode]) }}')">
                    <span><i class="fa-solid fa-location-dot mo-dropdown-icon--other"></i> <strong>{{ $cleanProvName }}</strong></span>
                    <span class="badge-num">{{ $pCount }} tòa</span>
                  </a>
                @endforeach
              @else
                <div class="mo-dropdown-empty">
                  <i class="fa-solid fa-compass"></i>
                  <span>Đang mở rộng mạng lưới tỉnh thành</span>
                </div>
              @endif
              <div class="mo-dropdown-divider"></div>
              <a href="{{ route('quote.page') }}" 
                 class="mo-dropdown-link mo-dropdown-link--propose">
                <span><i class="fa-solid fa-plus-circle"></i> Đề xuất tỉnh thành khác</span>
              </a>
            </div>
          </div>

          <!-- 6. Văn Phòng Theo Hạng Dropdown -->
          @php
            $isGradeActive = request()->has('grade') || (request()->has('price') && in_array(request('price'), ['under500k', 'under20']));
          @endphp
          <div class="mo-nav-dropdown-wrap">
            <button type="button" 
               class="mo-nav-item {{ $isGradeActive ? 'active' : '' }}" 
               onclick="toggleNavDropdown(event, this)">
              Văn Phòng Theo Hạng <i class="fa-solid fa-chevron-down nav-caret"></i>
            </button>
            <div class="mo-nav-dropdown mo-dropdown-grades">
              <a href="{{ route('home') }}" 
                 class="mo-dropdown-link" 
                 onclick="return handleHeaderFilter(event, 'reset', null, '{{ route('home') }}')">
                <span><i class="fa-solid fa-layer-group mo-dropdown-icon--grade-all"></i> <strong>Tất cả theo hạng</strong></span>
              </a>
              <div class="mo-dropdown-divider"></div>
              <a href="{{ route('home', ['grade' => 'A']) }}" 
                 class="mo-dropdown-link {{ request('grade') === 'A' ? 'active-link' : '' }}" 
                 onclick="return handleHeaderFilter(event, 'grade', 'A', '{{ route('home', ['grade' => 'A']) }}')">
                <span><i class="fa-solid fa-award mo-dropdown-icon--grade-a"></i> Văn phòng Hạng A</span>
                <span class="badge-num badge-num--grade-a">Quốc tế</span>
              </a>
              <a href="{{ route('home', ['grade' => 'B']) }}" 
                 class="mo-dropdown-link {{ request('grade') === 'B' ? 'active-link' : '' }}" 
                 onclick="return handleHeaderFilter(event, 'grade', 'B', '{{ route('home', ['grade' => 'B']) }}')">
                <span><i class="fa-solid fa-building mo-dropdown-icon--grade-b"></i> Văn phòng Hạng B</span>
                <span class="badge-num badge-num--grade-b">Chuyên nghiệp</span>
              </a>
              <a href="{{ route('home', ['grade' => 'C']) }}" 
                 class="mo-dropdown-link {{ request('grade') === 'C' ? 'active-link' : '' }}" 
                 onclick="return handleHeaderFilter(event, 'grade', 'C', '{{ route('home', ['grade' => 'C']) }}')">
                <span><i class="fa-regular fa-building mo-dropdown-icon--grade-c"></i> Văn phòng Hạng C</span>
                <span class="badge-num badge-num--grade-c">Tiêu chuẩn</span>
              </a>
              <a href="{{ route('home', ['price' => 'under500k']) }}" 
                 class="mo-dropdown-link {{ in_array(request('price'), ['under500k', 'under20']) ? 'active-link' : '' }}" 
                 onclick="return handleHeaderFilter(event, 'price', 'under500k', '{{ route('home', ['price' => 'under500k']) }}')">
                <span><i class="fa-solid fa-tag mo-dropdown-icon--grade-budget"></i> Văn phòng Giá Rẻ</span>
                <span class="badge-num badge-num--grade-budget">&lt; 500k/m²</span>
              </a>
            </div>
          </div>

          <!-- 7. Nhận Báo Giá -->
          <a href="{{ route('quote.page') }}" 
             class="mo-nav-item mo-nav-item--link {{ request()->routeIs('quote.page') ? 'active' : '' }}">Nhận Báo Giá</a>

        </nav>

        <div class="mo-header-actions">
          <!-- Nút Đăng Nhập / Thông tin User Auth -->
          <div id="auth-actions-container" class="mo-auth-actions">
            <!-- Chưa đăng nhập: Nút mở Modal Login -->
            <button id="btn-open-login" class="btn-mo-primary mo-btn-login" onclick="openLoginModal()">
              <i class="fa-solid fa-right-to-bracket"></i> Đăng Nhập
            </button>

            @include('components.user-dropdown-menu')
          </div>

          <!-- Nút Hamburger Menu trên Mobile / Tablet -->
          <button type="button" class="mo-hamburger-btn" id="btn-mo-hamburger" onclick="toggleMobileMenu()" aria-label="Mở Menu Điều Hướng">
            <i class="fa-solid fa-bars"></i>
          </button>
        </div>
      </div>
    </header>

    <!-- Off-canvas Mobile Menu Drawer Backdrop -->
    <div id="mo-mobile-backdrop" class="mo-mobile-backdrop" onclick="closeMobileMenu()"></div>

    <!-- Off-canvas Mobile Menu Drawer -->
    <aside id="mo-mobile-drawer" class="mo-mobile-drawer" aria-label="Menu điều hướng di động">
      <div class="mo-drawer-header">
        <a href="{{ route('home') }}" class="mo-logo mo-logo--link" onclick="closeMobileMenu(); return handlePublicLogoClick(event);" title="Về trang chủ Cổng thông tin">
          <div class="mo-logo-icon">
            <i class="fa-solid fa-building-wheat"></i>
          </div>
          <div class="mo-logo-text">
            <h1 class="mo-drawer-brand-title">Office</h1>
          </div>
        </a>
        <button type="button" class="mo-drawer-close-btn" onclick="closeMobileMenu()" aria-label="Đóng menu">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <div class="mo-drawer-body">
        <!-- Quick Action Quote Button -->
        <div class="mo-drawer-quick-actions">
          <a href="{{ route('quote.page') }}" class="btn-mo-orange mo-drawer-quote-btn" onclick="closeMobileMenu()">
            <i class="fa-solid fa-calculator"></i> Nhận Báo Giá Nhanh 2026
          </a>
        </div>

        <!-- Navigation Accordion List -->
        <div class="mo-drawer-nav">
          <!-- 1. Toàn quốc -->
          <a href="{{ route('home') }}" 
             class="mo-drawer-link {{ (request()->routeIs('home') && !request()->has('province') && !request()->has('province_code') && !request()->has('district') && !request()->has('grade')) ? 'active' : '' }}"
             onclick="closeMobileMenu(); return handleHeaderFilter(event, 'reset', null, '{{ route('home') }}')">
            <i class="fa-solid fa-globe mo-drawer-icon mo-drawer-icon--primary"></i>
            <span>Toàn Quốc</span>
            <span class="badge-num badge-num--drawer badge-num--drawer-auto">{{ $totalNationwide }} cao ốc</span>
          </a>

          <!-- 2. Hà Nội Accordion -->
          <div class="mo-drawer-accordion-item">
            <button type="button" class="mo-drawer-accordion-btn" onclick="toggleDrawerAccordion(this)">
              <span><i class="fa-solid fa-city mo-drawer-icon mo-drawer-icon--primary"></i> Hà Nội</span>
              <span class="badge-num badge-num--drawer">{{ $hnCount }} tòa</span>
              <i class="fa-solid fa-chevron-down accordion-caret"></i>
            </button>
            <div class="mo-drawer-accordion-content">
              <a href="{{ route('home', ['province' => '1']) }}" class="mo-drawer-sublink highlight" onclick="closeMobileMenu(); return handleHeaderFilter(event, 'province', '1', '{{ route('home', ['province' => '1']) }}')">
                <span><i class="fa-solid fa-arrow-right"></i> Tất cả văn phòng Hà Nội</span>
                <span class="badge-num badge-num--primary-xs">{{ $hnCount }}</span>
              </a>
              @if(!empty($hnDistricts))
                <div class="mo-drawer-subgroup-title">Khu vực / Quận trọng điểm:</div>
                <div class="mo-drawer-tags-grid">
                  @foreach($hnDistricts as $d)
                    <a href="{{ route('home', ['district' => $d['name'], 'province' => '1']) }}" class="mo-drawer-tag" onclick="closeMobileMenu(); return handleHeaderFilter(event, 'district', '{{ $d['name'] }}', '{{ route('home', ['district' => $d['name'], 'province' => '1']) }}')">
                      {{ $d['name'] }} <small>({{ $d['count'] }})</small>
                    </a>
                  @endforeach
                </div>
              @endif
            </div>
          </div>

          <!-- 3. TP. Hồ Chí Minh Accordion -->
          <div class="mo-drawer-accordion-item">
            <button type="button" class="mo-drawer-accordion-btn" onclick="toggleDrawerAccordion(this)">
              <span><i class="fa-solid fa-city mo-drawer-icon mo-drawer-icon--primary"></i> TP. Hồ Chí Minh</span>
              <span class="badge-num badge-num--drawer">{{ $hcmCount }} tòa</span>
              <i class="fa-solid fa-chevron-down accordion-caret"></i>
            </button>
            <div class="mo-drawer-accordion-content">
              <a href="{{ route('home', ['province' => '79']) }}" class="mo-drawer-sublink highlight" onclick="closeMobileMenu(); return handleHeaderFilter(event, 'province', '79', '{{ route('home', ['province' => '79']) }}')">
                <span><i class="fa-solid fa-arrow-right"></i> Tất cả văn phòng TP.HCM</span>
                <span class="badge-num badge-num--primary-xs">{{ $hcmCount }}</span>
              </a>
              @if(!empty($hcmDistricts))
                <div class="mo-drawer-subgroup-title">Khu vực / Quận trọng điểm:</div>
                <div class="mo-drawer-tags-grid">
                  @foreach($hcmDistricts as $d)
                    <a href="{{ route('home', ['district' => $d['name'], 'province' => '79']) }}" class="mo-drawer-tag" onclick="closeMobileMenu(); return handleHeaderFilter(event, 'district', '{{ $d['name'] }}', '{{ route('home', ['district' => $d['name'], 'province' => '79']) }}')">
                      {{ $d['name'] }} <small>({{ $d['count'] }})</small>
                    </a>
                  @endforeach
                </div>
              @endif
            </div>
          </div>

          <!-- 4. Đà Nẵng Accordion -->
          <div class="mo-drawer-accordion-item">
            <button type="button" class="mo-drawer-accordion-btn" onclick="toggleDrawerAccordion(this)">
              <span><i class="fa-solid fa-water mo-drawer-icon mo-drawer-icon--primary"></i> Đà Nẵng</span>
              <span class="badge-num badge-num--drawer">{{ $dnCount }} tòa</span>
              <i class="fa-solid fa-chevron-down accordion-caret"></i>
            </button>
            <div class="mo-drawer-accordion-content">
              <a href="{{ route('home', ['province' => '48']) }}" class="mo-drawer-sublink highlight" onclick="closeMobileMenu(); return handleHeaderFilter(event, 'province', '48', '{{ route('home', ['province' => '48']) }}')">
                <span><i class="fa-solid fa-arrow-right"></i> Tất cả văn phòng Đà Nẵng</span>
                <span class="badge-num badge-num--primary-xs">{{ $dnCount }}</span>
              </a>
              @if(!empty($dnDistricts))
                <div class="mo-drawer-tags-grid">
                  @foreach($dnDistricts as $d)
                    <a href="{{ route('home', ['district' => $d['name'], 'province' => '48']) }}" class="mo-drawer-tag" onclick="closeMobileMenu(); return handleHeaderFilter(event, 'district', '{{ $d['name'] }}', '{{ route('home', ['district' => $d['name'], 'province' => '48']) }}')">
                      {{ $d['name'] }} <small>({{ $d['count'] }})</small>
                    </a>
                  @endforeach
                </div>
              @endif
            </div>
          </div>

          <!-- 5. Tỉnh thành khác Accordion -->
          <div class="mo-drawer-accordion-item">
            <button type="button" class="mo-drawer-accordion-btn" onclick="toggleDrawerAccordion(this)">
              <span><i class="fa-solid fa-map-location-dot mo-drawer-icon mo-drawer-icon--emerald"></i> Khu Vực Khác</span>
              <i class="fa-solid fa-chevron-down accordion-caret"></i>
            </button>
            <div class="mo-drawer-accordion-content">
              @forelse($otherList as $op)
                @php
                  $pName = is_array($op) ? ($op['province'] ?? '') : ($op->province ?? '');
                  $pCode = is_array($op) ? ($op['province_code'] ?? $pName) : ($op->province_code ?? $pName);
                  $pCount = is_array($op) ? ($op['count'] ?? 0) : ($op->count ?? 0);
                  $cleanProvName = str_replace('Thành phố ', '', $pName);
                @endphp
                <a href="{{ route('home', ['province' => $pCode]) }}" class="mo-drawer-sublink" onclick="closeMobileMenu(); return handleHeaderFilter(event, 'province', '{{ $pCode }}', '{{ route('home', ['province' => $pCode]) }}')">
                  <span>{{ $cleanProvName }}</span>
                  <span class="badge-num badge-num--slate-xs">{{ $pCount }} tòa</span>
                </a>
              @empty
                <div class="mo-drawer-empty">Đang mở rộng mạng lưới tỉnh thành</div>
              @endforelse
            </div>
          </div>

          <!-- 6. Phân Loại Hạng & Giá Accordion -->
          <div class="mo-drawer-accordion-item">
            <button type="button" class="mo-drawer-accordion-btn" onclick="toggleDrawerAccordion(this)">
              <span><i class="fa-solid fa-layer-group mo-drawer-icon mo-drawer-icon--violet"></i> Hạng & Giá Thuê</span>
              <i class="fa-solid fa-chevron-down accordion-caret"></i>
            </button>
            <div class="mo-drawer-accordion-content">
              <a href="{{ route('home', ['grade' => 'A']) }}" class="mo-drawer-sublink" onclick="closeMobileMenu(); return handleHeaderFilter(event, 'grade', 'A', '{{ route('home', ['grade' => 'A']) }}')">
                <span><i class="fa-solid fa-award mo-drawer-subicon mo-drawer-subicon--yellow"></i> Văn phòng Hạng A</span>
              </a>
              <a href="{{ route('home', ['grade' => 'B']) }}" class="mo-drawer-sublink" onclick="closeMobileMenu(); return handleHeaderFilter(event, 'grade', 'B', '{{ route('home', ['grade' => 'B']) }}')">
                <span><i class="fa-solid fa-building mo-drawer-subicon mo-drawer-subicon--blue"></i> Văn phòng Hạng B</span>
              </a>
              <a href="{{ route('home', ['grade' => 'C']) }}" class="mo-drawer-sublink" onclick="closeMobileMenu(); return handleHeaderFilter(event, 'grade', 'C', '{{ route('home', ['grade' => 'C']) }}')">
                <span><i class="fa-regular fa-building mo-drawer-subicon mo-drawer-subicon--emerald"></i> Văn phòng Hạng C</span>
              </a>
              <a href="{{ route('home', ['price' => 'under500k']) }}" class="mo-drawer-sublink" onclick="closeMobileMenu(); return handleHeaderFilter(event, 'price', 'under500k', '{{ route('home', ['price' => 'under500k']) }}')">
                <span><i class="fa-solid fa-tag mo-drawer-subicon mo-drawer-subicon--violet"></i> Văn phòng Tiết Kiệm (&lt; 500k/m²)</span>
              </a>
            </div>
          </div>

          <!-- 7. Nhận Báo Giá Link -->
          <a href="{{ route('quote.page') }}"
             class="mo-drawer-link {{ request()->routeIs('quote.page') ? 'active' : '' }}"
             onclick="closeMobileMenu();">
            <i class="fa-solid fa-file-invoice-dollar mo-drawer-icon mo-drawer-icon--orange"></i>
            <span>Tư Vấn Miễn Phí & Khảo Sát</span>
          </a>
        </div>
      </div>

      <div class="mo-drawer-footer">
        <div class="mo-drawer-hotline-label">Hotline tư vấn hỗ trợ khảo sát:</div>
        <a href="tel:19006868" class="mo-drawer-hotline-link">
          <i class="fa-solid fa-phone-volume mo-drawer-hotline-icon"></i> 1900 6868 - 0903 000 888
        </a>
      </div>
    </aside>

    <script src="{{ asset('js/portal/header-nav.js') }}"></script>
