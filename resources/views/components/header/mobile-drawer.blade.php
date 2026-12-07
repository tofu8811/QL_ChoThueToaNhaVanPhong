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

