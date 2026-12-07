  <!-- Main Content Area -->
  <div class="container">
    <!-- Market Highlights Strip (4 Value Proposition Cards on 1 Row) -->
    <div class="mo-stats-strip">
      <div class="mo-stat-item">
        <span class="mo-stat-num">100% Miễn phí</span>
        <span class="mo-stat-label">Tư vấn, khảo sát thực tế &amp; hỗ trợ đàm phán hợp đồng</span>
      </div>
      <div class="mo-stat-item">
        <span class="mo-stat-num">Báo giá nhanh chóng</span>
        <span class="mo-stat-label">Nhận bảng so sánh chi tiết &amp; mặt bằng trống trong thời gian sớm nhất</span>
      </div>
      <div class="mo-stat-item">
        <span class="mo-stat-num">Đa dạng phân khúc</span>
        <span class="mo-stat-label">Văn phòng Hạng A, B, C</span>
      </div>
      <div class="mo-stat-item">
        <span class="mo-stat-num">Khảo sát linh hoạt</span>
        <span class="mo-stat-label">Chủ động đặt lịch xem văn phòng thực tế theo khung giờ doanh nghiệp.</span>
      </div>
    </div>

    <div class="mo-content-grid">
      <!-- Left Sidebar Filters -->
      <aside class="mo-sidebar">
        <!-- Card 1: Khu Vực / Tỉnh Thành Trọng Điểm -->
        <div class="mo-sidebar-card">
          <h3 class="mo-sidebar-title"><i class="fa-solid fa-map-location-dot"></i> Tỉnh / Thành Trọng Điểm</h3>
          <div class="mo-filter-list">
            <div class="mo-filter-item lw-bsf-filter-item {{ $province === '1' ? 'active' : '' }}" wire:click="setProvince('1')">
              <span><i class="fa-solid fa-city lw-bsf-icon--blue"></i> Thủ Đô Hà Nội</span>
              <span class="mo-filter-count">{{ $stats['count_hanoi'] ?? 0 }} tòa</span>
            </div>
            <div class="mo-filter-item lw-bsf-filter-item {{ $province === '79' ? 'active' : '' }}" wire:click="setProvince('79')">
              <span><i class="fa-solid fa-city lw-bsf-icon--orange"></i> TP. Hồ Chí Minh</span>
              <span class="mo-filter-count">{{ $stats['count_hcm'] ?? 0 }} tòa</span>
            </div>
            <div class="mo-filter-item lw-bsf-filter-item {{ $province === '75' ? 'active' : '' }}" wire:click="setProvince('75')">
              <span><i class="fa-solid fa-industry lw-bsf-icon--emerald"></i> Thành phố Đồng Nai</span>
              <span class="mo-filter-count">{{ $stats['count_dongnai'] ?? 0 }} tòa</span>
            </div>
            <div class="mo-filter-item lw-bsf-filter-item {{ $province === '48' ? 'active' : '' }}" wire:click="setProvince('48')">
              <span><i class="fa-solid fa-water lw-bsf-icon--indigo"></i> Thành phố Đà Nẵng</span>
              <span class="mo-filter-count">{{ $stats['count_danang'] ?? 0 }} tòa</span>
            </div>
          </div>
        </div>

        <!-- Card 2: Phân theo Hạng VP -->
        <div class="mo-sidebar-card">
          <h3 class="mo-sidebar-title"><i class="fa-solid fa-layer-group"></i> Phân theo Hạng VP</h3>
          <div class="mo-filter-list">
            <div class="mo-filter-item lw-bsf-filter-item {{ $grade === 'A' ? 'active' : '' }}" wire:click="setGrade('A')">
              <span><i class="fa-solid fa-award lw-bsf-icon--amber"></i> Văn phòng Hạng A</span>
              <span class="mo-filter-count">{{ $stats['count_grade_a'] ?? 0 }}</span>
            </div>
            <div class="mo-filter-item lw-bsf-filter-item {{ $grade === 'B' ? 'active' : '' }}" wire:click="setGrade('B')">
              <span><i class="fa-solid fa-building lw-bsf-icon--blue-500"></i> Văn phòng Hạng B</span>
              <span class="mo-filter-count">{{ $stats['count_grade_b'] ?? 0 }}</span>
            </div>
            <div class="mo-filter-item lw-bsf-filter-item {{ $grade === 'C' ? 'active' : '' }}" wire:click="setGrade('C')">
              <span><i class="fa-regular fa-building lw-bsf-icon--emerald"></i> Văn phòng Hạng C & Giá rẻ</span>
              <span class="mo-filter-count">{{ $stats['count_grade_c'] ?? 0 }}</span>
            </div>
          </div>
        </div>

        <!-- Card 3: Khu vực nổi bật (Đếm động từ DB) -->
        <div class="mo-sidebar-card">
          <h3 class="mo-sidebar-title"><i class="fa-solid fa-location-crosshairs"></i> Khu Vực & Địa Bàn Tiêu Biểu</h3>
          <div class="mo-filter-list">
            @forelse($stats['top_districts'] ?? [] as $td)
              <div class="mo-filter-item lw-bsf-filter-item {{ $district === $td['name'] ? 'active' : '' }}" wire:click="setDistrict('{{ $td['name'] }}')">
                <span>{{ $td['name'] }}@if(!empty($td['short_province'])) ({{ $td['short_province'] }})@endif</span>
                <span class="mo-filter-count">{{ $td['count'] }} tòa</span>
              </div>
            @empty
              <div class="lw-bsf-empty-districts">Chưa có dữ liệu khu vực.</div>
            @endforelse
          </div>
        </div>

        <!-- Direct Contact Box -->
        <div class="mo-consult-banner">
          <i class="fa-solid fa-headset lw-bsf-consult-icon"></i>
          <h4>Bạn cần báo giá toàn bộ tòa nhà phù hợp?</h4>
          <p>Chuyên viên sẽ gửi bảng so sánh chi tiết mặt bằng trống, giá thuê và phí quản lý trong vòng 30 phút.</p>
          <a href="{{ route('quote.page') }}" class="btn-mo-orange lw-bsf-consult-btn">
            Gửi Yêu Cầu Báo Giá
          </a>
        </div>
      </aside>

      <!-- Right Content: Building Listings -->
      <div class="mo-listings-wrapper lw-bsf-listings" id="mo-building-listings">
        <div class="mo-listings-header">
          <div class="mo-listings-title">
            <h2>Danh sách tòa nhà văn phòng cho thuê</h2>
            <p>
              Hiển thị {{ $buildings->total() }} tòa nhà văn phòng phù hợp với bộ lọc
              <span wire:loading wire:target="applySearch, sortBy" class="lw-bsf-loading"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải...</span>
            </p>
          </div>
          <div class="mo-sort-controls">
            <span class="lw-bsf-sort-label"><i class="fa-solid fa-arrow-down-wide-short"></i> Sắp xếp:</span>
            <select class="mo-sort-select" wire:model.live="sortBy">
              <option value="featured">Đề xuất nổi bật</option>
              <option value="price-asc">Giá từ thấp đến cao</option>
              <option value="price-desc">Giá từ cao đến thấp</option>
              <option value="area-desc">Diện tích sàn lớn nhất</option>
            </select>
          </div>
        </div>

        <!-- Building Cards Grid -->
        <div class="mo-building-grid">
          @forelse($buildings as $b)
            @php
              $minPriceVnd = (float) ($b->min_rent_price_per_sqm ?: 0);
              $maxPriceVnd = (float) ($b->max_rent_price_per_sqm ?: 0);
              $image = $b->primaryImage?->image_url ?? $b->images->first()?->image_url ?? 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=800&q=80';
              $slug = $b->slug ?? \Illuminate\Support\Str::slug($b->name);
              $gradeLabel = 'Hạng ' . ($b->grade ?? 'A');
            @endphp
            <article class="mo-building-card" wire:key="building-card-{{ $b->id }}">
              <a href="{{ route('buildings.show', $slug) }}" class="lw-bsf-card-link">
                <div class="mo-card-thumb lw-bsf-card-thumb">
                  <img src="{{ $image }}" alt="{{ $b->name }}">
                  <div class="mo-thumb-badges">
                    <span class="mo-badge-grade">{{ $gradeLabel }}</span>
                    @if((int) ($b->available_units_count ?? 0) > 0)
                      <span class="mo-badge-status empty"><i class="fa-solid fa-circle lw-bsf-badge-dot"></i> Đang trống ({{ (int) $b->available_units_count }})</span>
                    @else
                      <span class="mo-badge-status lw-bsf-badge-empty"><i class="fa-solid fa-circle-minus lw-bsf-badge-dot"></i> Chưa có sàn trống</span>
                    @endif
                  </div>
                </div>
              </a>
              <div class="mo-card-body">
                <span class="mo-card-district"><i class="fa-solid fa-location-dot"></i> {{ $b->district ?? 'TP.HCM' }}</span>
                <h3 class="mo-card-name">
                  <a href="{{ route('buildings.show', $slug) }}" class="lw-bsf-card-title-link">{{ $b->name }}</a>
                </h3>
                <p class="mo-card-address">{{ $b->address }}</p>

                <div class="mo-card-specs">
                  <div class="mo-spec-item"><i class="fa-solid fa-expand"></i> Sàn: <strong>{{ number_format($b->total_leasable_area_sqm ? $b->total_leasable_area_sqm / ($b->total_floors ?: 20) : 1000) }} m²</strong></div>
                  <div class="mo-spec-item"><i class="fa-solid fa-layer-group"></i> Quy mô: <strong>{{ $b->total_floors ?: 25 }} Tầng</strong></div>
                  <div class="mo-spec-item"><i class="fa-solid fa-table-cells"></i> Cắt thuê: <strong>100 - {{ number_format($b->total_leasable_area_sqm ?: 1500) }} m²</strong></div>
                  <div class="mo-spec-item"><i class="fa-solid fa-shield-halved"></i> Tiêu chuẩn: <strong>Quốc tế</strong></div>
                </div>

                <div class="mo-card-pricing">
                  <div class="mo-price-box">
                    <span class="price-usd lw-bsf-price-val">
                      {{ number_format($minPriceVnd, 0, ',', '.') }} đ@if($maxPriceVnd > $minPriceVnd) - {{ number_format($maxPriceVnd, 0, ',', '.') }} đ@endif
                    </span>
                    <span class="price-unit lw-bsf-price-unit">/ m²</span>
                  </div>
                </div>
              </div>
            </article>
          @empty
            @php
              $currentRegionName = 'Toàn Quốc';
              if ($district !== 'all') {
                $currentRegionName = $district;
              } elseif ($province === '1') {
                $currentRegionName = 'Hà Nội';
              } elseif ($province === '79') {
                $currentRegionName = 'TP. Hồ Chí Minh';
              } elseif ($province === '48') {
                $currentRegionName = 'Đà Nẵng';
              } elseif ($province === '75') {
                $currentRegionName = 'Đồng Nai';
              } elseif ($province !== 'all') {
                $currentRegionName = is_numeric($province) ? ('Tỉnh thành mã ' . $province) : $province;
              } elseif ($keyword) {
                $currentRegionName = 'từ khóa "' . $keyword . '"';
              }
            @endphp
            <div class="mo-empty-lead-card lw-bsf-empty-card">
              <div class="lw-bsf-empty-icon-box">
                <i class="fa-solid fa-building-circle-xmark"></i>
              </div>
              <h3 class="mo-empty-lead-title lw-bsf-empty-title">
                Không tìm thấy tòa nhà phù hợp tại {{ $currentRegionName }}
              </h3>
              <p class="mo-empty-lead-desc lw-bsf-empty-desc">
                Hiện hệ thống chưa ghi nhận tòa nhà cho thuê nào khớp với bộ lọc <strong>{{ $currentRegionName }}</strong>. Quý khách có thể xem lại toàn bộ danh sách tòa nhà hoặc gửi yêu cầu tìm mặt bằng theo nhu cầu.
              </p>
              <div class="lw-bsf-empty-actions">
                <button class="btn-mo-outline lw-bsf-empty-btn-reset" type="button" wire:click="resetFilters">
                  <i class="fa-solid fa-rotate-left"></i> Xem tất cả tòa nhà ({{ $stats['total_buildings'] ?? 0 }} tòa)
                </button>
                <a href="{{ route('quote.page') }}" class="btn-mo-orange lw-bsf-empty-btn-quote">
                  <i class="fa-solid fa-file-invoice-dollar"></i> Gửi Yêu Cầu Báo Giá
                </a>
              </div>
            </div>
          @endforelse
        </div>

        <!-- Pagination (Maison Office Styled Livewire Pagination) -->
        {{ $buildings->links('livewire.pagination') }}
      </div>
    </div>
  </div>

