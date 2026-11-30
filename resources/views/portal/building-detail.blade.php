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

    // Danh sách các diện tích cắt thuê thực tế từ units
    $availableAreas = collect();
    if (isset($building->units)) {
        $availableAreas = $building->units
            ->whereIn('status', ['AVAILABLE', 'EXPIRING_SOON'])
            ->pluck('area_sqm')
            ->filter()
            ->map(fn($a) => (int)$a == $a ? (int)$a : round((float)$a, 1))
            ->unique()
            ->sort()
            ->values();

        if ($availableAreas->isEmpty()) {
            $availableAreas = $building->units
                ->pluck('area_sqm')
                ->filter()
                ->map(fn($a) => (int)$a == $a ? (int)$a : round((float)$a, 1))
                ->unique()
                ->sort()
                ->values();
        }
    }

    // Khu vực tỉnh / thành phố hiển thị thay cho quận
    $provinceRaw = $building->province ?: ($building->provinceRelation?->name ?? 'TP. Hồ Chí Minh');
    $areaDisplay = 'TP.HCM';
    if (!empty($provinceRaw)) {
        if (str_contains(mb_strtolower($provinceRaw), 'hồ chí minh') || str_contains(mb_strtoupper($provinceRaw), 'HCM')) {
            $areaDisplay = 'TP.HCM';
        } elseif (str_contains(mb_strtolower($provinceRaw), 'hà nội')) {
            $areaDisplay = 'Hà Nội';
        } elseif (str_contains(mb_strtolower($provinceRaw), 'đà nẵng')) {
            $areaDisplay = 'Đà Nẵng';
        } else {
            $areaDisplay = $provinceRaw;
        }
    }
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
      <div class="container" style="padding-top: 28px; padding-bottom: 50px;">

        <!-- Detail Hero Grid (Hiển thị trọn vẹn trong 1 màn hình) -->
        <div class="detail-hero-grid">
          <!-- Cột Trái: Gallery ảnh bằng Alpine.js (0ms delay) -->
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

          <!-- Cột Phải: Thông tin cơ bản & Bảng phí & Nút Nhận báo giá -->
          <div class="detail-info-card">
            <!-- Breadcrumbs chuẩn theo bố cục ảnh -->
            <div class="detail-breadcrumb-top">
              <a href="{{ route('home') }}">TRANG CHỦ</a>
              <span class="bc-sep">/</span>
              <a href="{{ route('home') }}">VĂN PHÒNG CHO THUÊ</a>
              <span class="bc-sep">/</span>
              <span>VĂN PHÒNG {{ mb_strtoupper($areaDisplay) }}</span>
            </div>

            <!-- Tên tòa nhà & Giá thuê tiếng Việt -->
            <h1 class="detail-building-title">{{ mb_strtoupper($building->name ?? 'TÒA NHÀ VĂN PHÒNG') }}</h1>
            <div class="detail-building-price">
              <span class="price-val">
                @if($minPriceVnd > 0)
                  {{ number_format($minPriceVnd, 0, ',', '.') }} đ
                  @if($maxPriceVnd > $minPriceVnd)
                    - {{ number_format($maxPriceVnd, 0, ',', '.') }} đ
                  @endif
                @else
                  Liên hệ báo giá
                @endif
              </span>
              @if($minPriceVnd > 0)
                <span class="price-unit">/ m²</span>
              @endif
            </div>

            <!-- Danh sách thông tin cơ bản -->
            <div class="detail-quick-specs">
              <div class="spec-row">
                <div class="spec-label"><i class="fa-regular fa-building"></i> Tên tòa nhà:</div>
                <div class="spec-value">{{ $building->name ?? '---' }}</div>
              </div>
              <div class="spec-row">
                <div class="spec-label"><i class="fa-solid fa-location-dot"></i> Vị trí:</div>
                <div class="spec-value">{{ $building->address }}{{ $building->ward ? ', ' . $building->ward : '' }} ({{ $areaDisplay }})</div>
              </div>
              <div class="spec-row">
                <div class="spec-label"><i class="fa-solid fa-layer-group"></i> Kết cấu:</div>
                <div class="spec-value">{{ $building->total_basements > 0 ? $building->total_basements . ' hầm - ' : '' }}{{ $building->total_floors }} tầng</div>
              </div>
              <div class="spec-row">
                <div class="spec-label"><i class="fa-solid fa-maximize"></i> Diện Tích (m2):</div>
                <div class="spec-value">
                  @if($availableAreas->isNotEmpty())
                    {{ $availableAreas->implode(', ') }}
                  @elseif($building->total_leasable_area_sqm > 0)
                    {{ number_format($building->total_leasable_area_sqm, 0, ',', '.') }}
                  @else
                    Đang cập nhật
                  @endif
                </div>
              </div>
              <div class="spec-row">
                <div class="spec-label"><i class="fa-solid fa-compass"></i> Hướng:</div>
                <div class="spec-value">{{ $building->direction ?: 'Đang cập nhật' }}</div>
              </div>
              <div class="spec-row">
                <div class="spec-label"><i class="fa-solid fa-award"></i> Xếp Hạng:</div>
                <div class="spec-value">{{ $building->grade ?? 'A' }}</div>
              </div>
              @if($building->ceiling_height_meters > 0 || $building->elevators_count > 0)
                <div class="spec-row">
                  <div class="spec-label"><i class="fa-solid fa-ruler-vertical"></i> Chiều cao trần:</div>
                  <div class="spec-value">
                    {{ $building->ceiling_height_meters ? $building->ceiling_height_meters . ' m' : 'Đang cập nhật' }}
                    @if($building->elevators_count > 0)
                      <span style="font-weight: 500; color: #64748b; margin-left: 10px;"><i class="fa-solid fa-elevator"></i> {{ $building->elevators_count }} thang máy</span>
                    @endif
                  </div>
                </div>
              @endif
            </div>

            <!-- Các loại phí (2 cột) -->
            <div class="detail-fees-heading">Các loại phí:</div>
            <div class="detail-fees-grid">
              <div class="fee-col">
                <div class="fee-item">
                  <span class="fee-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                  <span class="fee-label">Phí quản lý:</span>
                  <span class="fee-val">{{ $building->default_service_fee_per_sqm > 0 ? number_format($building->default_service_fee_per_sqm, 0, ',', '.') . ' VNĐ/m²' : 'Đã bao gồm' }}</span>
                </div>
                <div class="fee-item">
                  <span class="fee-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                  <span class="fee-label">Gửi xe máy:</span>
                  <span class="fee-val">{{ $building->motorbike_parking_fee > 0 ? number_format($building->motorbike_parking_fee, 0, ',', '.') . ' VNĐ/xe/tháng' : 'Thoả thuận' }}</span>
                </div>
                <div class="fee-item">
                  <span class="fee-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                  <span class="fee-label">Gửi ô tô:</span>
                  <span class="fee-val">{{ $building->car_parking_fee > 0 ? number_format($building->car_parking_fee, 0, ',', '.') . ' VNĐ/xe/tháng' : 'Thoả thuận' }}</span>
                </div>
                <div class="fee-item">
                  <span class="fee-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                  <span class="fee-label">Tiền điện:</span>
                  <span class="fee-val">{{ $building->electricity_unit_price > 0 ? number_format($building->electricity_unit_price, 0, ',', '.') . ' VNĐ/kWh' : 'Giá kinh doanh nhà nước' }}</span>
                </div>
                <div class="fee-item">
                  <span class="fee-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                  <span class="fee-label">Điện máy lạnh:</span>
                  <span class="fee-val" title="{{ $building->air_conditioner_spec ?? 'Đã bao gồm' }}">
                    {{ (!empty($building->air_conditioner_spec) && mb_strlen($building->air_conditioner_spec) <= 22) ? $building->air_conditioner_spec : 'Đã bao gồm' }}
                  </span>
                </div>
              </div>

              <div class="fee-col">
                <div class="fee-item">
                  <span class="fee-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                  <span class="fee-label">Phí ngoài giờ:</span>
                  <span class="fee-val">{{ $building->overtime_fee_per_hour > 0 ? number_format($building->overtime_fee_per_hour, 0, ',', '.') . ' VNĐ/giờ' : 'Thoả thuận' }}</span>
                </div>
                <div class="fee-item">
                  <span class="fee-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                  <span class="fee-label">Thời hạn thuê:</span>
                  <span class="fee-val">3 năm</span>
                </div>
                <div class="fee-item">
                  <span class="fee-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                  <span class="fee-label">Đặt cọc:</span>
                  <span class="fee-val">{{ $building->deposit_term_months ?: 3 }} tháng tiền thuê</span>
                </div>
                <div class="fee-item">
                  <span class="fee-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                  <span class="fee-label">Thanh toán:</span>
                  <span class="fee-val">{{ $building->payment_term_months == 3 ? 'Theo quý' : ($building->payment_term_months == 1 ? 'Theo tháng' : 'Mỗi ' . ($building->payment_term_months ?: 3) . ' tháng') }}</span>
                </div>
                <div class="fee-item">
                  <span class="fee-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                  <span class="fee-label">Thuế VAT:</span>
                  <span class="fee-val">10%</span>
                </div>
              </div>
            </div>

            <!-- Ngày cập nhật -->
            <div class="detail-updated-at">
              Ngày cập nhật: {{ $building->updated_at ? $building->updated_at->translatedFormat('j \\T\\h\\á\\n\\g n, Y') : date('d/m/Y') }}
            </div>

            <!-- Nút hành động duy nhất: Nhận báo giá -->
            <div class="detail-cta-row">
              <a href="{{ route('quote.page', ['building_id' => $building->id]) }}" class="btn-quote-primary">
                NHẬN BÁO GIÁ
              </a>
            </div>
          </div>
        </div>

        <!-- Dòng ghi chú chân layout hero -->
        <div class="detail-disclaimer-note">
          <strong>Lưu ý:</strong> Giá thuê và diện tích sẽ thay đổi theo từng thời điểm, vui lòng liên hệ để nhận báo giá chi tiết. Dịch vụ tư vấn, đưa đón khảo sát, đàm phán hoàn toàn miễn phí.
        </div>

        <!-- Giới thiệu tòa nhà (Hiển thị phía dưới khi cuộn trang) -->
        @if(!empty($building->description))
          @php
            $cleanBuildingName = preg_replace('/^tòa nhà\s+/ui', '', $building->name ?? '');
          @endphp
          <div class="detail-description-card">
            <h2 class="section-title">GIỚI THIỆU TÒA NHÀ {{ mb_strtoupper($cleanBuildingName) }}</h2>
            <div class="description-content">{!! nl2br(e($building->description)) !!}</div>
          </div>
        @endif

        <!-- Nhúng Livewire 3 Component: Bảng Mặt Bằng & Diện Tích Cắt Thuê Trống -->
        <livewire:floor-vacancy-list :buildingId="$building->id ?? ''" />

        <!-- Bản đồ vị trí tòa nhà -->
        <div class="detail-floors-card">
          <h2 style="font-size: 20px; font-weight: 800; color: var(--mo-primary); margin-bottom: 14px;">BẢN ĐỒ</h2>
          <div class="detail-map-mock" style="margin-top: 0;">
            <iframe src="https://maps.google.com/maps?q={{ urlencode($building->address ?? 'Quận 1 TP.HCM') }}&t=&z=15&ie=UTF8&iwloc=&output=embed" loading="lazy"></iframe>
          </div>
        </div>
      </div>
    </main>

    <!-- Footer -->
    @include('components.footer')
  </div>
@endsection
