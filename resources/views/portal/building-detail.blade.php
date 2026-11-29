@extends('layouts.portal')

@section('title', ($building->name ?? 'Chi tiết tòa nhà') . ' - Cho Thuê Văn Phòng ' . ($building->district ?? 'TP.HCM'))

@section('meta')
  <meta name="description" content="Thông tin diện tích trống, giá thuê, kết cấu và phí dịch vụ tại tòa nhà {{ $building->name ?? '' }}, {{ $building->address ?? '' }}.">
  <meta property="og:title" content="{{ $building->name ?? '' }} - Cho Thuê Văn Phòng Chuyên Nghiệp">
  <meta property="og:description" content="Giá thuê từ {{ number_format($building->min_rent_price_per_sqm ?? 600000, 0, ',', '.') }} VNĐ/m². Cập nhật mặt bằng trống mới nhất 2026.">
  <meta property="og:type" content="article">
  <meta property="og:url" content="{{ url()->current() }}">
  @php
    $heroImg = $building->primaryImage?->image_url ?? $building->images?->first()?->image_url ?? 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80';
    $minPriceVnd = (float) ($building->min_rent_price_per_sqm ?: 0);
    $maxPriceVnd = (float) ($building->max_rent_price_per_sqm ?: 0);

    // Danh sách ảnh gallery hiển thị (ảnh chính đầu tiên, không trùng lặp)
    $galleryImages = collect();
    if ($building->primaryImage?->image_url) {
        $galleryImages->push($building->primaryImage->image_url);
    }
    if (isset($building->images)) {
        foreach ($building->images as $img) {
            if (!empty($img->image_url)) {
                $galleryImages->push($img->image_url);
            }
        }
    }
    $galleryImages = $galleryImages->unique()->values();
  @endphp
  <meta property="og:image" content="{{ $heroImg }}">
  <!-- Schema.org Product / Place -->
  <script type="application/ld+json">
  {!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Place',
    'name' => $building->name ?? 'Cao ốc văn phòng',
    'address' => [
      '@type' => 'PostalAddress',
      'streetAddress' => $building->address ?? '',
      'addressLocality' => $building->district ?? 'TP.HCM',
      'addressRegion' => 'Hồ Chí Minh',
      'addressCountry' => 'VN',
    ],
  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
  </script>
@endsection

@section('content')
  <div id="portal-wrapper">
    <!-- Header -->
    @include('components.header')

    <main id="page-detail" class="page-section active" style="display:block;">
      <div class="container" style="padding-top: 24px; padding-bottom: 50px;">
        <div class="mo-breadcrumbs">
          <a href="{{ route('home') }}">Trang chủ</a>
          <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i>
          <a href="{{ route('home') }}">Văn phòng cho thuê TP.HCM</a>
          <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i>
          <span>{{ $building->name ?? 'Tòa nhà văn phòng' }}</span>
        </div>

        <!-- Detail Hero Grid -->
        <div class="detail-hero-grid">
          <!-- Gallery ảnh bằng Alpine.js (0ms delay) -->
          <div class="detail-gallery" x-data="{
              activeImg: '{{ $heroImg }}',
              canScrollPrev: false,
              canScrollNext: false,
              init() {
                this.$nextTick(() => { this.checkScroll(); });
                window.addEventListener('resize', () => { this.checkScroll(); });
              },
              checkScroll() {
                const el = this.$refs.thumbsTrack;
                if (!el) return;
                this.canScrollPrev = el.scrollLeft > 4;
                this.canScrollNext = el.scrollLeft < (el.scrollWidth - el.clientWidth - 4);
              },
              slideThumbs(dir) {
                const el = this.$refs.thumbsTrack;
                if (!el) return;
                const step = el.clientWidth * 0.8;
                el.scrollBy({ left: dir === 'next' ? step : -step, behavior: 'smooth' });
                setTimeout(() => { this.checkScroll(); }, 320);
              }
          }">
            <div class="detail-main-img">
              <img :src="activeImg" alt="{{ $building->name ?? 'Tòa nhà' }}" id="detail-hero-img">
            </div>
            <div class="detail-thumbs-slider">
              <button type="button" 
                      class="thumb-slider-btn prev" 
                      @click="slideThumbs('prev')" 
                      x-show="canScrollPrev" 
                      x-transition
                      aria-label="Xem ảnh trước">
                <i class="fa-solid fa-chevron-left"></i>
              </button>

              <div class="detail-sub-thumbs" x-ref="thumbsTrack" @scroll="checkScroll()">
                @if($galleryImages->count() > 0)
                  @foreach($galleryImages as $imgUrl)
                    <img src="{{ $imgUrl }}" @click="activeImg = '{{ $imgUrl }}'" :class="{ 'active': activeImg === '{{ $imgUrl }}' }">
                  @endforeach
                @else
                  <img src="{{ $heroImg }}" @click="activeImg = '{{ $heroImg }}'" :class="{ 'active': activeImg === '{{ $heroImg }}' }">
                  <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=600&q=80" @click="activeImg = 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=600&q=80'" :class="{ 'active': activeImg === 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=600&q=80' }">
                  <img src="https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=600&q=80" @click="activeImg = 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=600&q=80'" :class="{ 'active': activeImg === 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=600&q=80' }">
                  <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=600&q=80" @click="activeImg = 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=600&q=80'" :class="{ 'active': activeImg === 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=600&q=80' }">
                @endif
              </div>

              <button type="button" 
                      class="thumb-slider-btn next" 
                      @click="slideThumbs('next')" 
                      x-show="canScrollNext" 
                      x-transition
                      aria-label="Xem ảnh kế tiếp">
                <i class="fa-solid fa-chevron-right"></i>
              </button>
            </div>
          </div>

          <!-- Quick Specs & Action -->
          @php
            $availableUnitCount = $building->units
                ? $building->units->filter(function ($unit) {
                    $status = $unit->status instanceof \BackedEnum ? $unit->status->value : (string) $unit->status;
                    return in_array($status, ['AVAILABLE', 'EXPIRING_SOON'], true);
                })->count()
                : 0;
          @endphp
          <div class="detail-info-card">
            <span class="badge-filament info"><i class="fa-solid fa-award"></i> Tòa nhà Hạng {{ $building->grade ?? 'A' }}</span>
            @if($availableUnitCount > 0)
              <span class="badge-filament success" style="margin-left: 6px;"><i class="fa-solid fa-circle-check"></i> Đang trống ({{ $availableUnitCount }} sàn)</span>
            @else
              <span class="badge-filament" style="margin-left: 6px; background:#f1f5f9; color:#475569; border:1px solid #cbd5e1;"><i class="fa-solid fa-clock"></i> Chưa có sàn trống</span>
            @endif
            <h1 style="font-size: 26px; font-weight: 800; color: var(--mo-primary); margin-top: 10px;">{{ $building->name ?? 'Tòa nhà' }}</h1>
            <p style="font-size: 14px; color: #64748b; margin-top: 4px;">
              <i class="fa-solid fa-location-dot" style="color:#ea580c;"></i> {{ $building->address ?? 'TP. Hồ Chí Minh' }}
            </p>

            <div class="detail-price-highlight">
              <div style="font-size: 13px; color: #64748b; font-weight: 500;">Giá chào thuê chính thức:</div>
              <div style="font-size: 26px; font-weight: 800; color: #ea580c;">
                {{ number_format($minPriceVnd, 0, ',', '.') }} đ
                @if($maxPriceVnd > $minPriceVnd)
                  - {{ number_format($maxPriceVnd, 0, ',', '.') }} đ
                @endif
                <span style="font-size: 16px; font-weight: 600; color: #64748b;">/ m²</span>
              </div>
              <div style="font-size: 12px; color: #94a3b8;">
                (Đơn giá áp dụng theo diện tích sàn thuê thực tế - Chưa bao gồm VAT & PQL)
              </div>
            </div>

            <!-- Specs Table -->
            <table class="detail-specs-table">
              <tr>
                <td><i class="fa-solid fa-layer-group"></i> Kết cấu tòa nhà</td>
                <td>{{ $building->total_floors }} Tầng nổi - {{ $building->total_basements > 0 ? $building->total_basements . ' Tầng hầm' : 'Không có hầm' }}</td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-expand"></i> Diện tích sàn khả dụng</td>
                <td>{{ number_format($building->total_leasable_area_sqm ?: 0, 0, ',', '.') }} m²</td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-compass"></i> Hướng chính diện</td>
                <td>{{ $building->direction ?: 'Đang cập nhật' }}</td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-ruler-vertical"></i> Chiều cao trần tiêu chuẩn</td>
                <td>{{ $building->ceiling_height_meters ? $building->ceiling_height_meters . ' m' : 'Đang cập nhật' }}</td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-elevator"></i> Hệ thống thang máy</td>
                <td>{{ $building->elevators_count > 0 ? $building->elevators_count . ' Thang máy' : 'Thang bộ' }}</td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-snowflake"></i> Hệ thống điều hòa</td>
                <td>{{ $building->air_conditioner_spec ?: 'Đang cập nhật' }}</td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-bolt"></i> Máy phát điện dự phòng</td>
                <td>{{ $building->backup_generator_spec ?: 'Đang cập nhật' }}</td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-clock"></i> Giờ làm việc tiêu chuẩn</td>
                <td>{{ $building->working_hours_desc ?: 'Đang cập nhật' }}</td>
              </tr>
            </table>

            @if(!empty($building->description))
              <div style="margin-top: 14px; padding: 12px 14px; background: #f8fafc; border-left: 3px solid var(--mo-blue-accent); border-radius: 4px; font-size: 13.5px; line-height: 1.6; color: #334155;">
                <div style="font-weight: 700; color: var(--mo-primary); margin-bottom: 4px;"><i class="fa-solid fa-circle-info"></i> Giới thiệu tòa nhà:</div>
                <div style="white-space: pre-line;">{{ $building->description }}</div>
              </div>
            @endif

            <div style="margin-top: 20px;">
              <a href="{{ route('quote.page', ['building_id' => $building->id]) }}" class="btn-mo-orange" style="width: 100%; justify-content: center; text-decoration: none; padding: 12px 20px; font-size: 15px; font-weight: 700; border-radius: 8px; box-sizing: border-box;">
                <i class="fa-solid fa-file-invoice-dollar"></i> Nhận Báo Giá & Đặt Lịch Khảo Sát
              </a>
            </div>
          </div>
        </div>

        <!-- Nhúng Livewire 3 Component: Bảng Mặt Bằng & Diện Tích Cắt Thuê Trống -->
        <livewire:floor-vacancy-list :buildingId="$building->id ?? ''" />

        <!-- Bản đồ vị trí tòa nhà -->
        <div class="detail-floors-card">
          <h2 style="font-size: 20px; font-weight: 800; color: var(--mo-primary);"><i class="fa-solid fa-map-pin"></i> Vị Trí Tòa Nhà Trên Bản Đồ TP. Hồ Chí Minh</h2>
          <p style="font-size: 13.5px; color: #64748b;">Tọa lạc tại vị trí đắc địa, giao thông thuận tiện kết nối các tuyến đường huyết mạch</p>
          <div class="detail-map-mock">
            <iframe src="https://maps.google.com/maps?q={{ urlencode($building->address ?? 'Quận 1 TP.HCM') }}&t=&z=15&ie=UTF8&iwloc=&output=embed" loading="lazy"></iframe>
          </div>
        </div>
      </div>
    </main>

    <!-- Footer -->
    @include('components.footer')
  </div>
@endsection
