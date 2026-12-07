  <!-- HÀNG 2: PHÂN TÍCH TRẠNG THÁI MẶT BẰNG (DONUT CHART) & HIỆU SUẤT KHAI THÁC THEO TÒA NHÀ -->
  <div class="bms-analytics-grid">
    <!-- Cột trái: Phân bổ trạng thái mặt bằng (Donut Chart) -->
    <div class="bms-panel-card">
      <div class="bms-dash-panel-head--sm">
        <h3 class="bms-dash-panel-title">Quản Lý Trạng Thái Mặt Bằng</h3>
        <p class="bms-dash-panel-sub">Phân bổ {{ $totalU }} mặt bằng ({{ number_format($totalUnitsArea, 0, ',', '.') }} m²) trên {{ $totalBlds }} tòa nhà</p>
      </div>

      <!-- Biểu đồ Donut tỷ lệ lấp đầy mặt bằng -->
      <div class="bms-dash-donut-wrap">
        <div class="bms-dash-donut-box">
          <svg width="168" height="168" viewBox="0 0 42 42" class="bms-dash-donut-svg">
            <circle cx="21" cy="21" r="15.9155" fill="transparent" stroke="#f1f5f9" stroke-width="5"></circle>
            <!-- Đang thuê ổn định -->
            <circle cx="21" cy="21" r="15.9155" fill="transparent" stroke="#2563eb" stroke-width="5" stroke-dasharray="{{ $rentedPct }} {{ 100 - $rentedPct }}" stroke-dashoffset="0"></circle>
            <!-- Trống sẵn sàng -->
            <circle cx="21" cy="21" r="15.9155" fill="transparent" stroke="#10b981" stroke-width="5" stroke-dasharray="{{ $availPct }} {{ 100 - $availPct }}" stroke-dashoffset="{{ $offsetAvail }}"></circle>
            <!-- Sắp hết hạn & bảo trì -->
            <circle cx="21" cy="21" r="15.9155" fill="transparent" stroke="#e11d48" stroke-width="5" stroke-dasharray="{{ $expPct }} {{ 100 - $expPct }}" stroke-dashoffset="{{ $offsetExp }}"></circle>
          </svg>
          <div class="bms-dash-donut-center">
            <div class="bms-dash-donut-pct">{{ $rentedPct }}%</div>
            <div class="bms-dash-donut-label">ĐÃ CHO THUÊ</div>
          </div>
        </div>
      </div>

      <!-- Chú thích 3 trạng thái mặt bằng (kèm số căn và diện tích m²) -->
      <div class="bms-dash-legend-list">
        <div class="bms-dash-legend-row">
          <span class="bms-dash-legend-key">
            <span class="bms-dash-dot bms-dash-dot--blue"></span>
            Đang thuê ổn định
          </span>
          <strong class="bms-dash-legend-val">{{ $rentedU }} căn • {{ number_format($rentedArea, 0, ',', '.') }} m² ({{ $rentedPct }}%)</strong>
        </div>
        <div class="bms-dash-legend-row">
          <span class="bms-dash-legend-key">
            <span class="bms-dash-dot bms-dash-dot--emerald"></span>
            Trống sẵn sàng bàn giao
          </span>
          <strong class="bms-dash-legend-val">{{ $availU }} căn • {{ number_format($availArea, 0, ',', '.') }} m² ({{ $availPct }}%)</strong>
        </div>
        <div class="bms-dash-legend-row">
          <span class="bms-dash-legend-key">
            <span class="bms-dash-dot bms-dash-dot--rose"></span>
            Sắp hết hạn / Bảo trì
          </span>
          <strong class="bms-dash-legend-val">{{ $expU }} căn • {{ number_format($expArea, 0, ',', '.') }} m² ({{ $expPct }}%)</strong>
        </div>
      </div>
    </div>

    <!-- Cột phải: Hiệu Suất Lấp Đầy Theo Tòa Nhà -->
    <div class="bms-panel-card">
      <div>
        <div class="bms-dash-panel-head--wrap">
          <div>
            <h3 class="bms-dash-panel-title">Hiệu Suất Lấp Đầy Theo Tòa Nhà</h3>
            <p class="bms-dash-panel-sub">Thống kê mặt bằng đang cho thuê tại các tòa nhà trọng điểm</p>
          </div>
          <div class="bms-dash-perf-legend">
            <span class="bms-dash-perf-legend-item">
              <span class="bms-dash-square bms-dash-square--blue"></span> Đang khai thác
            </span>
            <span class="bms-dash-perf-legend-item">
              <span class="bms-dash-square bms-dash-square--amber"></span> Còn nhiều sàn trống
            </span>
          </div>
        </div>

        <div id="dashboard-perf-building-box">
          @forelse($buildingPerfs as $idx => $bp)
            <div class="bms-building-perf-item bms-dash-perf-item {{ $loop->last ? 'bms-dash-perf-item--last' : '' }}" onclick="switchFilamentTab('tab-admin-buildings', document.getElementById('nav-item-buildings')); setTimeout(() => { if(typeof openManageBuildingUnitsModal === 'function') openManageBuildingUnitsModal('{{ $bp['id'] }}', '{{ addslashes($bp['name']) }}'); }, 200);" title="Bấm để xem & quản lý các mặt bằng của {{ $bp['name'] }}">
              <div class="bms-building-perf-head">
                <div class="bms-dash-perf-title-wrap">
                  <strong class="bms-dash-perf-bld-name">{{ $bp['name'] }} ({{ $bp['district'] }})</strong>
                  <span class="bms-dash-perf-unit-pill">{{ $bp['total_units'] }} mặt bằng</span>
                </div>
                <div>
                  <span class="bms-dash-perf-stats">
                    Đã thuê {{ $bp['leased_units'] }}/{{ $bp['total_units'] }} sàn (còn {{ $bp['available_units'] ?? ($bp['total_units'] - $bp['leased_units']) }} trống)
                  </span>
                  <strong class="bms-dash-perf-pct" style="color:{{ $bp['bar_color'] ?? '#2563eb' }};">{{ number_format($bp['occupancy_pct'], 1) }}%</strong>
                </div>
              </div>
              <div class="bms-progress-track">
                <div class="bms-progress-fill" style="width:{{ min(100, $bp['occupancy_pct']) }}%;background:{{ $bp['bar_color'] ?? '#2563eb' }};"></div>
              </div>
            </div>
          @empty
            <div class="bms-dash-perf-empty">Chưa có dữ liệu mặt bằng theo tòa nhà.</div>
          @endforelse
        </div>
      </div>

      <!-- Footer Nhận xét tự động từ dữ liệu thật -->
      <div class="bms-dash-perf-foot">
        <div class="bms-dash-perf-note">
          <i class="fa-solid fa-circle-info bms-dash-perf-note-icon"></i>
          <span>
            @if(!empty($buildingPerfs))
              <strong>{{ $buildingPerfs[0]['name'] }}</strong> dẫn đầu tỷ lệ khai thác ({{ $buildingPerfs[0]['leased_units'] }}/{{ $buildingPerfs[0]['total_units'] }} mặt bằng), toàn hệ thống hiện có <strong>{{ $availU }} mặt bằng trống</strong> ({{ number_format($availArea, 0, ',', '.') }} m²) sẵn sàng chào thuê.
            @else
              Thống kê hiệu suất lấp đầy tại các tòa nhà trọng điểm.
            @endif
          </span>
        </div>
        <a href="javascript:void(0)" onclick="switchFilamentTab('tab-admin-buildings', document.getElementById('nav-item-buildings'))" class="bms-dash-link-btn">
          Quản lý tòa nhà <i class="fa-solid fa-chevron-right bms-dash-link-chevron"></i>
        </a>
      </div>
    </div>
  </div>

