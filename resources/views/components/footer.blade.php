    <footer class="mo-footer">
      <div class="container">
        <div class="mo-footer-grid">
          <div class="mo-footer-col">
            <div class="mo-logo" style="margin-bottom: 14px; cursor: pointer;" onclick="return handlePublicLogoClick(event);" title="Về trang chủ Cổng thông tin">
              <div class="mo-logo-icon" style="background:#ea580c;">
                <i class="fa-solid fa-building-wheat"></i>
              </div>
              <div class="mo-logo-text">
                <h1 style="color:#ffffff;">Office</h1>
              </div>
            </div>
            <p style="line-height: 1.6; margin-bottom: 14px;">Office - Nền tảng quản lý và tư vấn cho thuê cao ốc văn phòng hàng đầu TP.HCM. Cung cấp giải pháp tìm kiếm mặt bằng thông minh và số hóa quy trình quản trị tòa nhà trọn gói.</p>
            <p><i class="fa-solid fa-location-dot" style="color:#ea580c;"></i> Văn phòng TP.HCM: 65 Huỳnh Thúc Kháng, Bến Nghé, Quận 1, TP.HCM</p>
          </div>

          @php
            $footerLocations = $headerLocations ?? [];
            $footerTopDistricts = $footerLocations['top_districts'] ?? [];
          @endphp
          <div class="mo-footer-col">
            <h4>Khu Vực Nổi Bật</h4>
            <ul>
              @forelse($footerTopDistricts as $td)
                <li>
                  <a href="{{ route('home', ['district' => $td['name']]) }}" onclick="return handleHeaderFilter(event, 'district', '{{ addslashes($td['name']) }}', '{{ route('home', ['district' => $td['name']]) }}')">
                    Văn phòng {{ $td['name'] }}
                  </a>
                </li>
              @empty
                <li><a href="{{ route('home') }}" onclick="return handleHeaderFilter(event, 'reset', null, '{{ route('home') }}')">Tất cả tòa nhà văn phòng</a></li>
              @endforelse
            </ul>
          </div>

          <div class="mo-footer-col">
            <h4>Phân Loại Hạng &amp; Giá</h4>
            <ul>
              <li><a href="{{ route('home', ['grade' => 'A']) }}" onclick="return handleHeaderFilter(event, 'grade', 'A', '{{ route('home', ['grade' => 'A']) }}')">Văn phòng Hạng A</a></li>
              <li><a href="{{ route('home', ['grade' => 'B']) }}" onclick="return handleHeaderFilter(event, 'grade', 'B', '{{ route('home', ['grade' => 'B']) }}')">Văn phòng Hạng B</a></li>
              <li><a href="{{ route('home', ['grade' => 'C']) }}" onclick="return handleHeaderFilter(event, 'grade', 'C', '{{ route('home', ['grade' => 'C']) }}')">Văn phòng Hạng C</a></li>
              <li><a href="{{ route('home', ['price' => 'under500k']) }}" onclick="return handleHeaderFilter(event, 'price', 'under500k', '{{ route('home', ['price' => 'under500k']) }}')">Văn phòng giá dưới 500k/m²</a></li>
              <li><a href="{{ route('home') }}" onclick="return handleHeaderFilter(event, 'reset', null, '{{ route('home') }}')">Tất cả tòa nhà</a></li>
            </ul>
          </div>

          <div class="mo-footer-col">
            <h4>Hỗ Trợ &amp; Dịch Vụ</h4>
            <ul>
              <li><a href="{{ route('quote.page') }}">Đặt lịch khảo sát thực tế</a></li>
              <li><a href="{{ route('home') }}">Tìm kiếm tòa nhà văn phòng</a></li>
            </ul>
          </div>
        </div>

        <div class="mo-footer-bottom" style="justify-content: center; text-align: center;">
          <div>Hệ thống Quản lý và Cho thuê Văn phòng</div>
        </div>
      </div>
    </footer>
  </div>

  <!-- ==========================================================================
       VIEW B: FILAMENT PHP ADMIN PANEL (QUẢN TRỊ 4 TÁC NHÂN: ADMIN, SALES, BQL, TENANT)
