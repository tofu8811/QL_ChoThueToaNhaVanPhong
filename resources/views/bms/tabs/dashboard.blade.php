<div id="tab-admin-dashboard" class="filament-tab-pane active">
  @php
    $totalBlds = $stats['total_buildings'] ?? 22;
    $totalU = $stats['total_units'] ?? 65;
    $rentedU = $stats['rented_units'] ?? 23;
    $availU = $stats['available_units'] ?? 39;
    $expU = $stats['expiring_units'] ?? 3;

    $rentedArea = $stats['rented_area'] ?? 6620;
    $availArea = $stats['available_area'] ?? 11940;
    $expArea = $stats['expiring_area'] ?? 2450;
    $totalUnitsArea = $stats['total_units_area'] ?? 21010;

    $nlaArea = $stats['nla_area'] ?? ($rentedArea + $availArea);
    $rentedPctArea = $stats['rented_pct_area'] ?? ($nlaArea > 0 ? round(($rentedArea / $nlaArea) * 100, 1) : 31.0);

    $rentedPct = $stats['rented_pct'] ?? 35.4;
    $availPct = $stats['available_pct'] ?? 60.0;
    $expPct = $stats['expiring_pct'] ?? 4.6;

    $offsetAvail = $stats['offset_avail'] ?? -35.4;
    $offsetExp = $stats['offset_exp'] ?? -95.4;

    $buildingPerfs = $stats['building_performances'] ?? [];
    $tPriorityLabel = $stats['first_ticket_priority_label'] ?? 'Ưu tiên cao';
    $tStatusLabel = $stats['first_ticket_status_label'] ?? 'Đang xử lý';

    $isPmView = request()->is('pm*') || (isset($currentUserRoleLabel) && str_contains($currentUserRoleLabel, 'BAN QUẢN LÝ'));
  @endphp

  <!-- Header Tổng quan vận hành & kinh doanh tòa nhà -->
  <div class="filament-page-header bms-page-header">
    <div>
      <h1 class="filament-page-title bms-page-title" id="dashboard-page-title">
        @if(($selectedBuildingId ?? 'ALL') !== 'ALL' && isset($selectedBuilding))
          Tổng Quan Vận Hành: {{ $selectedBuilding->name }}
        @else
          Tổng Quan Vận Hành & Kinh Doanh Tòa Nhà
        @endif
      </h1>
      <p id="dashboard-page-subtitle" class="bms-page-subtitle">
        @if(($selectedBuildingId ?? 'ALL') !== 'ALL' && isset($selectedBuilding))
          Bức tranh toàn cảnh về quy mô tài sản, tỷ lệ lấp đầy diện tích sàn và trạng thái vận hành tại {{ $selectedBuilding->name }}.
        @elseif($isPmView)
          Bức tranh toàn cảnh về quy mô tài sản, tỷ lệ lấp đầy diện tích sàn, phiếu sự cố kỹ thuật và vận hành tại các cao ốc được phân quyền phụ trách.
        @else
          Bức tranh toàn cảnh về quy mô tài sản, hợp đồng thuê, doanh thu công nợ và trạng thái vận hành toàn hệ thống.
        @endif
      </p>
    </div>
    <div class="bms-header-actions">
      @if(isset($assignedBuildings) && count($assignedBuildings) > 0)
      <div class="bms-dash-pm-select-wrap">
        <i class="fa-solid fa-city bms-dash-pm-select-icon"></i>
        <label for="pm-dashboard-building-select" class="bms-dash-pm-select-label">Tòa nhà:</label>
        <select id="pm-dashboard-building-select" class="bms-dash-pm-select" onchange="window.location.href = window.location.pathname + (this.value === 'ALL' ? '' : '?building_id=' + encodeURIComponent(this.value));">
          <option value="ALL" {{ ($selectedBuildingId ?? 'ALL') === 'ALL' ? 'selected' : '' }}>
            Tất cả tòa nhà phụ trách ({{ count($assignedBuildings) }} tòa)
          </option>
          @foreach($assignedBuildings as $ab)
            <option value="{{ $ab->id }}" {{ ($selectedBuildingId ?? '') === $ab->id ? 'selected' : '' }}>
              {{ $ab->name }}
            </option>
          @endforeach
        </select>
      </div>
      @endif
      <button type="button" class="btn-mo-outline bms-dash-btn-refresh" onclick="window.location.reload();">
        <i class="fa-solid fa-arrows-rotate"></i> Làm mới
      </button>
      <a href="{{ route('admin.dashboard.export-csv') }}" class="btn-mo-primary bms-dash-btn-export">
        <i class="fa-solid fa-file-export"></i> Xuất báo cáo
      </a>
    </div>
  </div>

  <!-- HÀNG 1: 4 THẺ KPI TRỤ CỘT TOÀN HỆ THỐNG (TÀI SẢN - HỢP ĐỒNG - DOANH THU - VẬN HÀNH) -->
  <div class="bms-kpi-grid">
    <!-- KPI 1: Quy mô tòa nhà & mặt bằng -->
    <div class="bms-kpi-card bms-kpi-card--clickable" onclick="if(window.location.pathname.startsWith('/pm')){ window.location.href='{{ route('pm.buildings') }}'; } else { switchFilamentTab('tab-admin-buildings', document.getElementById('nav-item-buildings')); }">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title" id="dashboard-card1-title">QUY MÔ TÀI SẢN & SÀN</div>
          <div class="bms-kpi-icon bms-kpi-icon--blue">
            <i class="fa-solid fa-city"></i>
          </div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number bms-kpi-number--blue" id="dashboard-total-blds">{{ $totalBlds }}</span>
          <span id="dashboard-total-blds-sub" class="bms-kpi-unit-sub">tòa nhà</span>
          <span class="bms-kpi-pill bms-kpi-pill--blue" id="dashboard-total-units-sub">{{ $totalU }} mặt bằng</span>
        </div>
      </div>
      <div class="bms-kpi-foot">
        <span id="dashboard-card1-foot-label">{{ $isPmView ? 'Tổng diện tích sàn (GFA):' : 'Tổng diện tích quản lý:' }}</span>
        <strong id="dashboard-card1-foot-val">{{ number_format($stats['total_leasable_area'] ?? 428430, 0, ',', '.') }} m²</strong>
      </div>
    </div>

    <!-- KPI 2: Khách thuê doanh nghiệp (Admin) / Tổng diện tích cho thuê NLA (PM) -->
    <div class="bms-kpi-card bms-kpi-card--clickable" onclick="if(window.location.pathname.startsWith('/pm')){ window.location.href='{{ route('pm.buildings') }}'; } else if(window.location.pathname.startsWith('/admin')){ window.location.href='{{ route('admin.tenants') }}'; } else { switchFilamentTab('tab-admin-tenants', document.getElementById('nav-item-tenants')); }">
      <div class="kpi-admin-content bms-kpi-content-col">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">KHÁCH THUÊ DOANH NGHIỆP</div>
            <div class="bms-kpi-icon bms-kpi-icon--blue">
              <i class="fa-solid fa-building-user"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number bms-kpi-number--blue">{{ sprintf('%02d', $stats['total_tenants'] ?? 0) }}</span>
            <span class="bms-kpi-unit-sub">doanh nghiệp</span>
            <span class="bms-kpi-pill bms-kpi-pill--blue">{{ $stats['active_contracts_count'] ?? count($recentContracts ?? []) }} HĐ hiệu lực</span>
          </div>
        </div>
        <div class="bms-kpi-foot">
          <span>Diện tích đang khai thác:</span>
          <strong>{{ number_format($rentedArea, 0, ',', '.') }} m²</strong>
        </div>
      </div>
      <div class="kpi-pm-content bms-kpi-content-col" style="display:none;">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">TỔNG DIỆN TÍCH CHO THUÊ (NLA)</div>
            <div class="bms-kpi-icon bms-kpi-icon--blue">
              <i class="fa-solid fa-cube"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number bms-kpi-number--blue bms-kpi-number--sm" id="pm-kpi-nla-area">{{ number_format($nlaArea, 0, ',', '.') }}</span>
            <span class="bms-kpi-unit-sub">m²</span>
            <span class="bms-kpi-pill bms-kpi-pill--blue">Khả dụng cho thuê</span>
          </div>
        </div>
        <div class="bms-kpi-foot bms-kpi-foot--sm">
          <span>Đã khai thác:</span>
          <strong id="pm-kpi-exploiting-area">{{ number_format($rentedArea, 0, ',', '.') }} m²</strong>
          <span class="bms-kpi-foot-sep">|</span>
          <span>Còn trống:</span>
          <strong id="pm-kpi-vacant-area" class="bms-kpi-vacant-val">{{ number_format($availArea, 0, ',', '.') }} m²</strong>
        </div>
      </div>
    </div>

    <!-- KPI 3: Doanh thu & Công nợ kỳ (Admin) / Tỷ lệ lấp đầy theo diện tích (PM theo chuẩn Office Leasing) -->
    <div class="bms-kpi-card bms-kpi-card--clickable" onclick="if(window.location.pathname.startsWith('/pm')){ window.location.href='{{ route('pm.buildings') }}'; } else if(window.location.pathname.startsWith('/admin')){ window.location.href='{{ route('admin.billing') }}'; } else if(window.currentUiRole==='admin'||window.currentUiRole==='super_admin'){ switchFilamentTab('tab-admin-billing', document.getElementById('nav-item-billing')); } else { switchFilamentTab('tab-admin-buildings', document.getElementById('nav-item-buildings')); }">
      <div class="kpi-admin-content bms-kpi-content-col">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">DOANH THU & CÔNG NỢ KỲ</div>
            <div class="bms-kpi-icon bms-kpi-icon--blue">
              <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number bms-kpi-number--blue bms-kpi-number--md">{{ number_format(($stats['billing_total'] ?? 888387500) / 1000000, 1, ',', '.') }} Tr</span>
            <span class="bms-kpi-pill bms-kpi-pill--blue">Đã thu {{ $stats['billing_paid_pct'] ?? 50.2 }}%</span>
          </div>
        </div>
        <div class="bms-kpi-foot">
          <span>Đã đối soát:</span>
          <strong>{{ number_format(($stats['billing_paid'] ?? 445720000) / 1000000, 1, ',', '.') }} Tr ({{ count($recentDebitNotes ?? []) }} phiếu)</strong>
        </div>
      </div>
      <div class="kpi-pm-content bms-kpi-content-col" style="display:none;">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">TỶ LỆ LẤP ĐẦY THEO DIỆN TÍCH</div>
            <div class="bms-kpi-icon bms-kpi-icon--emerald">
              <i class="fa-solid fa-arrow-trend-up"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number bms-kpi-number--emerald" id="pm-kpi-occupancy-rate">{{ number_format($rentedPctArea, 1, ',', '.') }}%</span>
            <span class="bms-kpi-pill bms-kpi-pill--emerald">+4,2% so tháng trước</span>
          </div>
        </div>
        <div class="bms-kpi-foot bms-kpi-foot--sm">
          <span>Theo số sàn:</span>
          <strong id="pm-kpi-floors-ratio">{{ $rentedU }}/{{ $totalU }} sàn</strong>
          <span class="bms-kpi-floors-pct">({{ round(($rentedU / max(1, $totalU)) * 100, 1) }}%)</span>
        </div>
      </div>
    </div>

    <!-- KPI 4: Leads CRM & Tư vấn (Admin) / Ticket bảo trì đang mở (PM) -->
    <div class="bms-kpi-card bms-kpi-card--clickable" onclick="if(window.location.pathname.startsWith('/pm')){ window.location.href='{{ route('pm.tickets') }}'; } else if(window.location.pathname.startsWith('/admin')){ window.location.href='{{ route('admin.leads') }}'; } else { switchFilamentTab('tab-sales-leads', document.getElementById('nav-item-leads')); }">
      <div class="kpi-admin-content bms-kpi-content-col">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">LEADS CRM &amp; TƯ VẤN</div>
            <div class="bms-kpi-icon bms-kpi-icon--amber">
              <i class="fa-solid fa-filter-circle-dollar"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number bms-kpi-number--amber">{{ sprintf('%02d', $stats['total_leads'] ?? 0) }}</span>
            <span class="bms-kpi-unit-sub">yêu cầu thuê</span>
            <span class="bms-kpi-pill bms-kpi-pill--amber">{{ $stats['pending_leads'] ?? 0 }} chờ phân bổ</span>
          </div>
        </div>
        <div class="bms-kpi-foot">
          <span>Mặt bằng sẵn sàng:</span>
          <strong>{{ $availU }} sàn ({{ number_format($availArea, 0, ',', '.') }} m²)</strong>
        </div>
      </div>
      <div class="kpi-pm-content bms-kpi-content-col" style="display:none;">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">TICKET BẢO TRÌ ĐANG MỞ</div>
            <div class="bms-kpi-icon bms-kpi-icon--rose">
              <i class="fa-solid fa-screwdriver-wrench"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number bms-kpi-number--rose">{{ sprintf('%02d', $stats['open_tickets'] ?? 0) }}</span>
            <span class="bms-kpi-unit-sub">phiếu sự cố</span>
            <span class="bms-kpi-pill bms-kpi-pill--rose">Xử lý trong ngày</span>
          </div>
        </div>
        <div class="bms-kpi-foot bms-kpi-foot--sm">
          <span>Mặt bằng cần chú ý:</span>
          <strong>{{ $expU }} sàn ({{ number_format($expArea, 0, ',', '.') }} m²)</strong>
        </div>
      </div>
    </div>
  </div>

  <!-- PHÂN HỆ VẬN HÀNH DÀNH RIÊNG CHO BAN QUẢN LÝ (PM WORKFLOW THEO FEATURE/FRONTEND) -->
  <div id="dashboard-section-pm" class="bms-dash-pm-section" style="display:none;">
    <div class="bms-dash-pm-grid">
      <!-- Khối trái: Biểu đồ cột Tỷ Lệ Lấp Đầy & Diện Tích Thuê 6 Tháng Gần Nhất -->
      <div class="bms-panel-card">
        <div class="bms-dash-panel-head">
          <div>
            <h3 class="bms-dash-panel-title">
              <i class="fa-solid fa-chart-column bms-kpi-number--blue"></i> Tỷ Lệ Lấp Đầy & Diện Tích Thuê (6 Tháng Gần Nhất)
            </h3>
            <p id="dashboard-pm-chart-sub" class="bms-dash-panel-sub">
              @if(($selectedBuildingId ?? 'ALL') !== 'ALL' && isset($selectedBuilding))
                Thống kê tiến độ phủ đầy mặt bằng tại {{ $selectedBuilding->name }}
              @else
                Thống kê tiến độ phủ đầy mặt bằng tại {{ $totalBlds }} cao ốc Ban Quản Lý phụ trách
              @endif
            </p>
          </div>
          <span class="badge-filament info bms-dash-badge-bold">Năm 2026</span>
        </div>

        <div class="bms-dash-chart-wrap">
          <div class="bms-dash-chart-bars">
            @forelse($stats['building_performances'] ?? [] as $bp)
              <div class="bms-dash-chart-col {{ count($stats['building_performances'] ?? []) === 1 ? 'bms-dash-chart-col--single' : '' }}">
                <div class="bms-dash-chart-pct">{{ $bp['occupancy_pct'] }}%</div>
                <div class="bms-dash-chart-bar" style="height:{{ max(12, $bp['occupancy_pct']) }}%;background:linear-gradient(180deg,#bfdbfe,{{ $bp['bar_color'] }});"></div>
                <div class="bms-dash-chart-label {{ count($stats['building_performances'] ?? []) === 1 ? 'bms-dash-chart-label--single' : '' }}" title="{{ $bp['name'] }}">{{ Str::limit($bp['name'], count($stats['building_performances'] ?? []) === 1 ? 26 : 10) }}</div>
              </div>
            @empty
              <div class="bms-dash-chart-empty">Chưa có dữ liệu thống kê lấp đầy.</div>
            @endforelse
          </div>
        </div>

        <div class="bms-dash-chart-foot">
          <span><i class="fa-solid fa-chart-simple bms-dash-chart-foot-icon"></i> Tỷ lệ lấp đầy theo từng tòa nhà</span>
          <strong class="bms-dash-chart-foot-val">{{ count($serverBuildings ?? []) }} tòa nhà đang {{ ($selectedBuildingId ?? 'ALL') !== 'ALL' ? 'hiển thị' : 'quản trị' }}</strong>
        </div>
      </div>

      <!-- Khối phải: Việc cần phê duyệt ngay (BQL & Kỹ thuật) -->
      <div class="bms-panel-card">
        <div class="bms-dash-panel-head bms-dash-panel-head--sm">
          <div>
            <h3 class="bms-dash-panel-title bms-dash-panel-title--tight">
              <i class="fa-solid fa-list-check bms-kpi-number--amber"></i> Yêu Cầu Vận Hành Cần Xử Lý
            </h3>
            <p class="bms-dash-panel-sub">Yêu cầu sự cố kỹ thuật chờ xử lý</p>
          </div>
          <span class="badge-filament warning bms-dash-badge-bold">{{ count(($recentTickets ?? collect())->filter(fn($t) => in_array($t->status?->value ?? (string)$t->status, ['NEW', 'OPEN', 'IN_PROGRESS']))) }} mục</span>
        </div>

        <div class="bms-dash-ticket-list">
          @forelse(($recentTickets ?? collect())->filter(fn($t) => in_array($t->status?->value ?? (string)$t->status, ['NEW', 'OPEN', 'IN_PROGRESS']))->take(4) as $tk)
            @php
              $isUrgent = in_array($tk->priority?->value ?? (string)$tk->priority, ['URGENT', 'HIGH']);
            @endphp
            <div class="bms-dash-ticket-item {{ $isUrgent ? 'bms-dash-ticket-item--urgent' : '' }}">
              <div class="bms-dash-ticket-info">
                <div class="bms-dash-ticket-title">{{ $tk->title }}</div>
                <div class="bms-dash-ticket-meta">{{ $tk->tenant?->company_name ?? 'Khách thuê' }} • {{ $tk->building?->name ?? 'Tòa nhà' }}</div>
              </div>
              <button class="btn-mo-primary bms-dash-ticket-btn" onclick="switchFilamentTab('tab-admin-tickets', document.getElementById('nav-item-tickets')); openTicketDetail('{{ $tk->id }}');">Xử lý</button>
            </div>
          @empty
            <div class="bms-dash-ticket-empty">
              <i class="fa-solid fa-circle-check bms-dash-ticket-empty-icon"></i>
              Hiện không có yêu cầu sự cố khẩn cấp nào cần phê duyệt.
            </div>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  <!-- PHÂN HỆ TÀI CHÍNH & TÀI SẢN DÀNH CHO QUẢN TRỊ VIÊN HỆ THỐNG (ADMIN SECTION) -->
  <div id="dashboard-section-admin">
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

  <!-- HÀNG 3: THEO DÕI TRỌNG ĐIỂM TỪ 3 PHÂN HỆ (MẶT BẰNG - CÔNG NỢ - LEADS CRM) -->
  <div>
    <div class="bms-dash-alerts-head">
      <div class="bms-dash-alerts-title-wrap">
        <h3 class="bms-dash-alerts-title">Theo Dõi Trọng Điểm: Mặt Bằng • Công Nợ • Leads CRM</h3>
      </div>
      <a href="{{ route('admin.buildings') }}" class="bms-dash-alerts-link">
        Xem tài nguyên mặt bằng <i class="fa-solid fa-chevron-right bms-dash-link-chevron"></i>
      </a>
    </div>

    <div class="bms-alerts-grid">
      <!-- Card 1: Mặt bằng trọng điểm (Từ bảng buildings/units) -->
      @php
        $topBld = !empty($buildingPerfs) ? $buildingPerfs[0] : null;
      @endphp
      <div class="bms-alert-card">
        <div>
          <div class="bms-dash-alert-top">
            <span class="bms-dash-alert-tag bms-dash-alert-tag--emerald">
              ● Tài nguyên mặt bằng
            </span>
            <span class="bms-dash-alert-meta">{{ $totalBlds }} tòa nhà</span>
          </div>
          <h4 class="bms-dash-alert-heading">{{ $topBld['name'] ?? 'Danh mục cao ốc văn phòng' }}</h4>
          <p class="bms-dash-alert-desc">
            @if($topBld)
              Đang khai thác: <strong>{{ $topBld['leased_units'] }}/{{ $topBld['total_units'] }} sàn</strong>
              • Tỷ lệ phủ {{ number_format($topBld['occupancy_pct'], 1) }}%
            @else
              Toàn hệ thống đang có {{ $availU }} mặt bằng trống sẵn sàng cho thuê.
            @endif
          </p>
        </div>
        <div class="bms-dash-alert-foot">
          <span class="bms-dash-alert-foot-lbl">Sàn trống toàn hệ thống: <strong class="bms-dash-alert-foot-val--emerald">{{ $availU }} sàn</strong></span>
          <a href="{{ route('admin.buildings') }}" class="btn-mo-outline bms-dash-alert-btn">
            Quản lý sàn
          </a>
        </div>
      </div>

      <!-- Card 2: Thông báo phí chờ thanh toán (Từ bảng debitnotes) -->
      <div class="bms-alert-card">
        <div>
          <div class="bms-dash-alert-top">
            <span class="bms-dash-alert-tag bms-dash-alert-tag--amber">
              ● Công nợ chờ thanh toán
            </span>
            <span class="bms-dash-alert-meta bms-dash-alert-meta--mono">{{ $pendingDebit?->debit_note_code ?? '---' }}</span>
          </div>
          <h4 class="bms-dash-alert-heading">{{ $pendingDebit?->tenant?->company_name ?? 'Không có công nợ tồn đọng' }}</h4>
          <p class="bms-dash-alert-desc">
            @if($pendingDebit)
              Cần thu: <strong class="bms-dash-alert-amt">{{ number_format($pendingDebit->total_amount ?? 0, 0, ',', '.') }} đ</strong>
              • Kỳ {{ $pendingDebit->billing_period ?? 'Hiện tại' }}
              • {{ $pendingDebit->building?->name ?? 'Tòa nhà' }}
            @else
              Tất cả các khoản phí kỳ này đã được thanh toán đối soát hoàn tất.
            @endif
          </p>
        </div>
        <div class="bms-dash-alert-foot">
          <span class="bms-dash-alert-foot-lbl">Hạn đóng: <strong class="bms-dash-alert-foot-val--amber">{{ $pendingDebit?->due_date ? \Carbon\Carbon::parse($pendingDebit->due_date)->format('d/m/Y') : 'Trong kỳ' }}</strong></span>
          <button type="button" class="bms-dash-alert-btn--soft-blue" onclick="if(window.location.pathname.startsWith('/admin')){ window.location.href='{{ route('admin.billing') }}'; } else { switchFilamentTab('tab-admin-billing', document.getElementById('nav-item-billing')); }">
            Xem công nợ
          </button>
        </div>
      </div>

      <!-- Card 3: Lead CRM cần điều phối (Từ bảng leads) -->
      @php
        $firstLead = ($leads ?? collect())->first();
      @endphp
      <div class="bms-alert-card">
        <div>
          <div class="bms-dash-alert-top">
            <span class="bms-dash-alert-tag bms-dash-alert-tag--blue">
              ● Leads CRM &amp; Tư vấn
            </span>
            <span class="bms-dash-alert-meta">{{ $stats['pending_leads'] ?? 0 }} chờ phân bổ</span>
          </div>
          <h4 class="bms-dash-alert-heading">{{ $firstLead?->company_name ?: ($firstLead?->contact_full_name ?? 'Chưa có Lead mới') }}</h4>
          <p class="bms-dash-alert-desc">
            @if($firstLead)
              Quan tâm: <strong>{{ $firstLead->building?->name ?? 'Tòa nhà văn phòng' }}</strong>
              • SĐT: {{ $firstLead->phone ?? '---' }}
            @else
              Hiện chưa có yêu cầu tư vấn mới chờ điều phối.
            @endif
          </p>
        </div>
        <div class="bms-dash-alert-foot">
          <span class="bms-dash-alert-foot-lbl">Tổng Leads: <strong class="bms-dash-alert-foot-val--blue">{{ $stats['total_leads'] ?? 0 }}</strong></span>
          <a href="{{ route('admin.leads') }}" class="btn-mo-outline bms-dash-alert-btn">
            Điều phối Leads
          </a>
        </div>
      </div>
    </div>
  </div>
  </div>
</div>
