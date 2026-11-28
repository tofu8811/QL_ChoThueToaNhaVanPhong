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
  <div class="filament-page-header" style="align-items:center;margin-bottom:22px;">
    <div>
      <h1 class="filament-page-title" id="dashboard-page-title" style="font-size:23px;margin-bottom:4px;">
        @if(($selectedBuildingId ?? 'ALL') !== 'ALL' && isset($selectedBuilding))
          Tổng Quan Vận Hành: {{ $selectedBuilding->name }}
        @else
          Tổng Quan Vận Hành & Kinh Doanh Tòa Nhà
        @endif
      </h1>
      <p id="dashboard-page-subtitle" style="font-size:13.5px;color:#64748b;margin:0;">
        @if(($selectedBuildingId ?? 'ALL') !== 'ALL' && isset($selectedBuilding))
          Bức tranh toàn cảnh về quy mô tài sản, tỷ lệ lấp đầy diện tích sàn và trạng thái vận hành tại {{ $selectedBuilding->name }}.
        @elseif($isPmView)
          Bức tranh toàn cảnh về quy mô tài sản, tỷ lệ lấp đầy diện tích sàn, phiếu sự cố kỹ thuật và vận hành tại các cao ốc được phân quyền phụ trách.
        @else
          Bức tranh toàn cảnh về quy mô tài sản, hợp đồng thuê, doanh thu công nợ và trạng thái vận hành toàn hệ thống.
        @endif
      </p>
    </div>
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
      @if(isset($assignedBuildings) && count($assignedBuildings) > 0)
      <div style="display:inline-flex;align-items:center;gap:8px;background:#ffffff;border:1.5px solid #cbd5e1;padding:6px 12px;border-radius:8px;box-shadow:0 1px 3px rgba(15,23,42,0.05);">
        <i class="fa-solid fa-city" style="color:#2563eb;font-size:13px;"></i>
        <label for="pm-dashboard-building-select" style="font-size:12.5px;font-weight:700;color:#475569;margin:0;white-space:nowrap;">Tòa nhà:</label>
        <select id="pm-dashboard-building-select" style="border:none;background:transparent;font-size:13px;font-weight:600;color:#0f172a;cursor:pointer;outline:none;padding:2px 4px;" onchange="window.location.href = window.location.pathname + (this.value === 'ALL' ? '' : '?building_id=' + encodeURIComponent(this.value));">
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
      <button type="button" class="btn-mo-outline" style="background:#fff;padding:8px 15px;font-size:13px;border-radius:8px;display:inline-flex;align-items:center;gap:7px;" onclick="window.location.reload();">
        <i class="fa-solid fa-arrows-rotate"></i> Làm mới
      </button>
      <a href="{{ route('admin.dashboard.export-csv') }}" class="btn-mo-primary" style="background:#2563eb;padding:8px 16px;font-size:13px;border-radius:8px;display:inline-flex;align-items:center;gap:7px;box-shadow:0 4px 12px rgba(37,99,235,0.25);text-decoration:none;">
        <i class="fa-solid fa-file-export"></i> Xuất báo cáo
      </a>
    </div>
  </div>

  <!-- HÀNG 1: 4 THẺ KPI TRỤ CỘT TOÀN HỆ THỐNG (TÀI SẢN - HỢP ĐỒNG - DOANH THU - VẬN HÀNH) -->
  <div class="bms-kpi-grid">
    <!-- KPI 1: Quy mô tòa nhà & mặt bằng -->
    <div class="bms-kpi-card" style="cursor:pointer;" onclick="if(window.location.pathname.startsWith('/pm')){ window.location.href='{{ route('pm.buildings') }}'; } else { switchFilamentTab('tab-admin-buildings', document.getElementById('nav-item-buildings')); }">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title" id="dashboard-card1-title">QUY MÔ TÀI SẢN & SÀN</div>
          <div class="bms-kpi-icon" style="background:#eff6ff;color:#2563eb;">
            <i class="fa-solid fa-city"></i>
          </div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number" id="dashboard-total-blds" style="color:#2563eb;">{{ $totalBlds }}</span>
          <span id="dashboard-total-blds-sub" style="font-size:13.5px;font-weight:600;color:#64748b;">tòa nhà</span>
          <span class="bms-kpi-pill" id="dashboard-total-units-sub" style="background:#eff6ff;color:#1d4ed8;">{{ $totalU }} mặt bằng</span>
        </div>
      </div>
      <div class="bms-kpi-foot">
        <span id="dashboard-card1-foot-label">{{ $isPmView ? 'Tổng diện tích sàn (GFA):' : 'Tổng diện tích quản lý:' }}</span>
        <strong id="dashboard-card1-foot-val">{{ number_format($stats['total_leasable_area'] ?? 428430, 0, ',', '.') }} m²</strong>
      </div>
    </div>

    <!-- KPI 2: Khách thuê doanh nghiệp (Admin) / Tổng diện tích cho thuê NLA (PM) -->
    <div class="bms-kpi-card" style="cursor:pointer;" onclick="if(window.location.pathname.startsWith('/pm')){ window.location.href='{{ route('pm.buildings') }}'; } else if(window.location.pathname.startsWith('/admin')){ window.location.href='{{ route('admin.tenants') }}'; } else { switchFilamentTab('tab-admin-tenants', document.getElementById('nav-item-tenants')); }">
      <div class="kpi-admin-content" style="display:flex;flex-direction:column;justify-content:space-between;height:100%;">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">KHÁCH THUÊ DOANH NGHIỆP</div>
            <div class="bms-kpi-icon" style="background:#eff6ff;color:#2563eb;">
              <i class="fa-solid fa-building-user"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number" style="color:#2563eb;">{{ sprintf('%02d', $stats['total_tenants'] ?? 0) }}</span>
            <span style="font-size:13.5px;font-weight:600;color:#64748b;">doanh nghiệp</span>
            <span class="bms-kpi-pill" style="background:#eff6ff;color:#1d4ed8;">{{ $stats['active_contracts_count'] ?? count($recentContracts ?? []) }} HĐ hiệu lực</span>
          </div>
        </div>
        <div class="bms-kpi-foot">
          <span>Diện tích đang khai thác:</span>
          <strong>{{ number_format($rentedArea, 0, ',', '.') }} m²</strong>
        </div>
      </div>
      <div class="kpi-pm-content" style="display:none;flex-direction:column;justify-content:space-between;height:100%;">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">TỔNG DIỆN TÍCH CHO THUÊ (NLA)</div>
            <div class="bms-kpi-icon" style="background:#eff6ff;color:#2563eb;">
              <i class="fa-solid fa-cube"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number" id="pm-kpi-nla-area" style="color:#2563eb;font-size:26px;">{{ number_format($nlaArea, 0, ',', '.') }}</span>
            <span style="font-size:13.5px;font-weight:600;color:#64748b;">m²</span>
            <span class="bms-kpi-pill" style="background:#eff6ff;color:#1d4ed8;">Khả dụng cho thuê</span>
          </div>
        </div>
        <div class="bms-kpi-foot" style="font-size:12px;">
          <span>Đã khai thác:</span>
          <strong id="pm-kpi-exploiting-area">{{ number_format($rentedArea, 0, ',', '.') }} m²</strong>
          <span style="color:#cbd5e1;margin:0 4px;">|</span>
          <span>Còn trống:</span>
          <strong id="pm-kpi-vacant-area" style="color:#0284c7;">{{ number_format($availArea, 0, ',', '.') }} m²</strong>
        </div>
      </div>
    </div>

    <!-- KPI 3: Doanh thu & Công nợ kỳ (Admin) / Tỷ lệ lấp đầy theo diện tích (PM theo chuẩn Office Leasing) -->
    <div class="bms-kpi-card" style="cursor:pointer;" onclick="if(window.location.pathname.startsWith('/pm')){ window.location.href='{{ route('pm.buildings') }}'; } else if(window.location.pathname.startsWith('/admin')){ window.location.href='{{ route('admin.billing') }}'; } else if(window.currentUiRole==='admin'||window.currentUiRole==='super_admin'){ switchFilamentTab('tab-admin-billing', document.getElementById('nav-item-billing')); } else { switchFilamentTab('tab-admin-buildings', document.getElementById('nav-item-buildings')); }">
      <div class="kpi-admin-content" style="display:flex;flex-direction:column;justify-content:space-between;height:100%;">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">DOANH THU & CÔNG NỢ KỲ</div>
            <div class="bms-kpi-icon" style="background:#eff6ff;color:#2563eb;">
              <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number" style="color:#2563eb;font-size:28px;">{{ number_format(($stats['billing_total'] ?? 888387500) / 1000000, 1, ',', '.') }} Tr</span>
            <span class="bms-kpi-pill" style="background:#eff6ff;color:#1d4ed8;">Đã thu {{ $stats['billing_paid_pct'] ?? 50.2 }}%</span>
          </div>
        </div>
        <div class="bms-kpi-foot">
          <span>Đã đối soát:</span>
          <strong>{{ number_format(($stats['billing_paid'] ?? 445720000) / 1000000, 1, ',', '.') }} Tr ({{ count($recentDebitNotes ?? []) }} phiếu)</strong>
        </div>
      </div>
      <div class="kpi-pm-content" style="display:none;flex-direction:column;justify-content:space-between;height:100%;">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">TỶ LỆ LẤP ĐẦY THEO DIỆN TÍCH</div>
            <div class="bms-kpi-icon" style="background:#ecfdf5;color:#059669;">
              <i class="fa-solid fa-arrow-trend-up"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number" id="pm-kpi-occupancy-rate" style="color:#059669;">{{ number_format($rentedPctArea, 1, ',', '.') }}%</span>
            <span class="bms-kpi-pill" style="background:#ecfdf5;color:#047857;">+4,2% so tháng trước</span>
          </div>
        </div>
        <div class="bms-kpi-foot" style="font-size:12px;">
          <span>Theo số sàn:</span>
          <strong id="pm-kpi-floors-ratio">{{ $rentedU }}/{{ $totalU }} sàn</strong>
          <span style="color:#64748b;font-size:11.5px;margin-left:4px;">({{ round(($rentedU / max(1, $totalU)) * 100, 1) }}%)</span>
        </div>
      </div>
    </div>

    <!-- KPI 4: Leads CRM & Tư vấn (Admin) / Ticket bảo trì đang mở (PM) -->
    <div class="bms-kpi-card" style="cursor:pointer;" onclick="if(window.location.pathname.startsWith('/pm')){ window.location.href='{{ route('pm.tickets') }}'; } else if(window.location.pathname.startsWith('/admin')){ window.location.href='{{ route('admin.leads') }}'; } else { switchFilamentTab('tab-sales-leads', document.getElementById('nav-item-leads')); }">
      <div class="kpi-admin-content" style="display:flex;flex-direction:column;justify-content:space-between;height:100%;">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">LEADS CRM &amp; TƯ VẤN</div>
            <div class="bms-kpi-icon" style="background:#fef3c7;color:#d97706;">
              <i class="fa-solid fa-filter-circle-dollar"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number" style="color:#d97706;">{{ sprintf('%02d', $stats['total_leads'] ?? 0) }}</span>
            <span style="font-size:13.5px;font-weight:600;color:#64748b;">yêu cầu thuê</span>
            <span class="bms-kpi-pill" style="background:#fef3c7;color:#b45309;">{{ $stats['pending_leads'] ?? 0 }} chờ phân bổ</span>
          </div>
        </div>
        <div class="bms-kpi-foot">
          <span>Mặt bằng sẵn sàng:</span>
          <strong>{{ $availU }} sàn ({{ number_format($availArea, 0, ',', '.') }} m²)</strong>
        </div>
      </div>
      <div class="kpi-pm-content" style="display:none;flex-direction:column;justify-content:space-between;height:100%;">
        <div>
          <div class="bms-kpi-top">
            <div class="bms-kpi-title">TICKET BẢO TRÌ ĐANG MỞ</div>
            <div class="bms-kpi-icon" style="background:#fef2f2;color:#e11d48;">
              <i class="fa-solid fa-screwdriver-wrench"></i>
            </div>
          </div>
          <div class="bms-kpi-main">
            <span class="bms-kpi-number" style="color:#e11d48;">{{ sprintf('%02d', $stats['open_tickets'] ?? 0) }}</span>
            <span style="font-size:13.5px;font-weight:600;color:#64748b;">phiếu sự cố</span>
            <span class="bms-kpi-pill" style="background:#fee2e2;color:#b91c1c;">Xử lý trong ngày</span>
          </div>
        </div>
        <div class="bms-kpi-foot" style="font-size:12px;">
          <span>Mặt bằng cần chú ý:</span>
          <strong>{{ $expU }} sàn ({{ number_format($expArea, 0, ',', '.') }} m²)</strong>
        </div>
      </div>
    </div>
  </div>

  <!-- PHÂN HỆ VẬN HÀNH DÀNH RIÊNG CHO BAN QUẢN LÝ (PM WORKFLOW THEO FEATURE/FRONTEND) -->
  <div id="dashboard-section-pm" style="display:none;margin-top:20px;">
    <div style="display:grid;grid-template-columns:1.5fr 1fr;gap:24px;margin-bottom:24px;">
      <!-- Khối trái: Biểu đồ cột Tỷ Lệ Lấp Đầy & Diện Tích Thuê 6 Tháng Gần Nhất -->
      <div class="bms-panel-card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
          <div>
            <h3 style="font-size:16px;font-weight:800;color:#0f172a;margin:0 0 4px 0;display:flex;align-items:center;gap:8px;">
              <i class="fa-solid fa-chart-column" style="color:#2563eb;"></i> Tỷ Lệ Lấp Đầy & Diện Tích Thuê (6 Tháng Gần Nhất)
            </h3>
            <p id="dashboard-pm-chart-sub" style="font-size:12px;color:#64748b;margin:0;">
              @if(($selectedBuildingId ?? 'ALL') !== 'ALL' && isset($selectedBuilding))
                Thống kê tiến độ phủ đầy mặt bằng tại {{ $selectedBuilding->name }}
              @else
                Thống kê tiến độ phủ đầy mặt bằng tại {{ $totalBlds }} cao ốc Ban Quản Lý phụ trách
              @endif
            </p>
          </div>
          <span class="badge-filament info" style="font-weight:700;">Năm 2026</span>
        </div>

        <div style="padding:10px 0 16px;">
          <div style="display:flex;align-items:flex-end;gap:16px;height:210px;padding-top:20px;border-bottom:1px solid #e2e8f0;justify-content:center;">
            @forelse($stats['building_performances'] ?? [] as $bp)
              <div style="flex:1;display:flex;flex-direction:column;align-items:center;height:100%;justify-content:flex-end;{{ count($stats['building_performances'] ?? []) === 1 ? 'max-width:240px;' : '' }}">
                <div style="font-size:11px;font-weight:700;color:#64748b;margin-bottom:4px;">{{ $bp['occupancy_pct'] }}%</div>
                <div style="width:100%;height:{{ max(12, $bp['occupancy_pct']) }}%;background:linear-gradient(180deg,#bfdbfe,{{ $bp['bar_color'] }});border-radius:6px 6px 0 0;"></div>
                <div style="font-size:11px;margin-top:8px;color:#0f172a;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:{{ count($stats['building_performances'] ?? []) === 1 ? '220px' : '90px' }};" title="{{ $bp['name'] }}">{{ Str::limit($bp['name'], count($stats['building_performances'] ?? []) === 1 ? 26 : 10) }}</div>
              </div>
            @empty
              <div style="width:100%;text-align:center;color:#94a3b8;padding:40px 0;">Chưa có dữ liệu thống kê lấp đầy.</div>
            @endforelse
          </div>
        </div>

        <div style="margin-top:12px;display:flex;justify-content:space-between;align-items:center;font-size:12.5px;color:#64748b;">
          <span><i class="fa-solid fa-chart-simple" style="color:#16a34a;"></i> Tỷ lệ lấp đầy theo từng tòa nhà</span>
          <strong style="color:#0f172a;">{{ count($serverBuildings ?? []) }} tòa nhà đang {{ ($selectedBuildingId ?? 'ALL') !== 'ALL' ? 'hiển thị' : 'quản trị' }}</strong>
        </div>
      </div>

      <!-- Khối phải: Việc cần phê duyệt ngay (BQL & Kỹ thuật) -->
      <div class="bms-panel-card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
          <div>
            <h3 style="font-size:16px;font-weight:800;color:#0f172a;margin:0 0 2px 0;display:flex;align-items:center;gap:8px;">
              <i class="fa-solid fa-list-check" style="color:#f59e0b;"></i> Yêu Cầu Vận Hành Cần Xử Lý
            </h3>
            <p style="font-size:12px;color:#64748b;margin:0;">Yêu cầu sự cố kỹ thuật chờ xử lý</p>
          </div>
          <span class="badge-filament warning" style="font-weight:700;">{{ count(($recentTickets ?? collect())->filter(fn($t) => in_array($t->status?->value ?? (string)$t->status, ['NEW', 'OPEN', 'IN_PROGRESS']))) }} mục</span>
        </div>

        <div style="display:flex;flex-direction:column;gap:10px;">
          @forelse(($recentTickets ?? collect())->filter(fn($t) => in_array($t->status?->value ?? (string)$t->status, ['NEW', 'OPEN', 'IN_PROGRESS']))->take(4) as $tk)
            @php
              $isUrgent = in_array($tk->priority?->value ?? (string)$tk->priority, ['URGENT', 'HIGH']);
            @endphp
            <div style="padding:10px 12px;background:{{ $isUrgent ? '#fffbeb' : '#f8fafc' }};border:1px solid {{ $isUrgent ? '#fde68a' : '#e2e8f0' }};border-radius:8px;display:flex;justify-content:space-between;align-items:center;">
              <div style="overflow:hidden;padding-right:8px;">
                <div style="font-weight:700;font-size:13px;color:{{ $isUrgent ? '#92400e' : '#0f172a' }};white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $tk->title }}</div>
                <div style="font-size:11.5px;color:{{ $isUrgent ? '#b45309' : '#64748b' }};">{{ $tk->tenant?->company_name ?? 'Khách thuê' }} • {{ $tk->building?->name ?? 'Tòa nhà' }}</div>
              </div>
              <button class="btn-mo-primary" style="padding:5px 12px;font-size:12px;flex-shrink:0;" onclick="switchFilamentTab('tab-admin-tickets', document.getElementById('nav-item-tickets')); openTicketDetail('{{ $tk->id }}');">Xử lý</button>
            </div>
          @empty
            <div style="padding:20px;text-align:center;color:#94a3b8;font-size:13px;">
              <i class="fa-solid fa-circle-check" style="color:#10b981;font-size:20px;margin-bottom:6px;display:block;"></i>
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
      <div style="margin-bottom:16px;">
        <h3 style="font-size:16px;font-weight:800;color:#0f172a;margin:0 0 4px 0;">Quản Lý Trạng Thái Mặt Bằng</h3>
        <p style="font-size:12px;color:#64748b;margin:0;line-height:1.4;">Phân bổ {{ $totalU }} mặt bằng ({{ number_format($totalUnitsArea, 0, ',', '.') }} m²) trên {{ $totalBlds }} tòa nhà</p>
      </div>

      <!-- Biểu đồ Donut tỷ lệ lấp đầy mặt bằng -->
      <div style="display:flex;justify-content:center;align-items:center;padding:10px 0 18px;">
        <div style="position:relative;width:168px;height:168px;display:flex;align-items:center;justify-content:center;">
          <svg width="168" height="168" viewBox="0 0 42 42" style="transform:rotate(-90deg);">
            <circle cx="21" cy="21" r="15.9155" fill="transparent" stroke="#f1f5f9" stroke-width="5"></circle>
            <!-- Đang thuê ổn định -->
            <circle cx="21" cy="21" r="15.9155" fill="transparent" stroke="#2563eb" stroke-width="5" stroke-dasharray="{{ $rentedPct }} {{ 100 - $rentedPct }}" stroke-dashoffset="0"></circle>
            <!-- Trống sẵn sàng -->
            <circle cx="21" cy="21" r="15.9155" fill="transparent" stroke="#10b981" stroke-width="5" stroke-dasharray="{{ $availPct }} {{ 100 - $availPct }}" stroke-dashoffset="{{ $offsetAvail }}"></circle>
            <!-- Sắp hết hạn & bảo trì -->
            <circle cx="21" cy="21" r="15.9155" fill="transparent" stroke="#e11d48" stroke-width="5" stroke-dasharray="{{ $expPct }} {{ 100 - $expPct }}" stroke-dashoffset="{{ $offsetExp }}"></circle>
          </svg>
          <div style="position:absolute;text-align:center;">
            <div style="font-size:24px;font-weight:800;color:#0f172a;line-height:1.1;">{{ $rentedPct }}%</div>
            <div style="font-size:10px;font-weight:700;color:#64748b;letter-spacing:0.5px;margin-top:2px;">ĐÃ CHO THUÊ</div>
          </div>
        </div>
      </div>

      <!-- Chú thích 3 trạng thái mặt bằng (kèm số căn và diện tích m²) -->
      <div style="border-top:1px solid #f1f5f9;padding-top:14px;display:flex;flex-direction:column;gap:10px;font-size:12.5px;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
          <span style="display:flex;align-items:center;gap:8px;color:#475569;">
            <span style="width:8px;height:8px;border-radius:50%;background:#2563eb;display:inline-block;"></span>
            Đang thuê ổn định
          </span>
          <strong style="color:#0f172a;">{{ $rentedU }} căn • {{ number_format($rentedArea, 0, ',', '.') }} m² ({{ $rentedPct }}%)</strong>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;">
          <span style="display:flex;align-items:center;gap:8px;color:#475569;">
            <span style="width:8px;height:8px;border-radius:50%;background:#10b981;display:inline-block;"></span>
            Trống sẵn sàng bàn giao
          </span>
          <strong style="color:#0f172a;">{{ $availU }} căn • {{ number_format($availArea, 0, ',', '.') }} m² ({{ $availPct }}%)</strong>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;">
          <span style="display:flex;align-items:center;gap:8px;color:#475569;">
            <span style="width:8px;height:8px;border-radius:50%;background:#e11d48;display:inline-block;"></span>
            Sắp hết hạn / Bảo trì
          </span>
          <strong style="color:#0f172a;">{{ $expU }} căn • {{ number_format($expArea, 0, ',', '.') }} m² ({{ $expPct }}%)</strong>
        </div>
      </div>
    </div>

    <!-- Cột phải: Hiệu Suất Lấp Đầy Theo Tòa Nhà -->
    <div class="bms-panel-card">
      <div>
        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
          <div>
            <h3 style="font-size:16px;font-weight:800;color:#0f172a;margin:0 0 4px 0;">Hiệu Suất Lấp Đầy Theo Tòa Nhà</h3>
            <p style="font-size:12px;color:#64748b;margin:0;">Thống kê mặt bằng đang cho thuê tại các tòa nhà trọng điểm</p>
          </div>
          <div style="display:flex;align-items:center;gap:12px;font-size:11.5px;color:#64748b;">
            <span style="display:inline-flex;align-items:center;gap:5px;">
              <span style="width:9px;height:9px;border-radius:2px;background:#2563eb;display:inline-block;"></span> Đang khai thác
            </span>
            <span style="display:inline-flex;align-items:center;gap:5px;">
              <span style="width:9px;height:9px;border-radius:2px;background:#f59e0b;display:inline-block;"></span> Còn nhiều sàn trống
            </span>
          </div>
        </div>

        <div id="dashboard-perf-building-box">
          @forelse($buildingPerfs as $idx => $bp)
            <div class="bms-building-perf-item" style="{{ $loop->last ? 'margin-bottom:4px;' : '' }}cursor:pointer;padding:8px 10px;margin-left:-10px;margin-right:-10px;border-radius:8px;transition:background 0.15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'" onclick="switchFilamentTab('tab-admin-buildings', document.getElementById('nav-item-buildings')); setTimeout(() => { if(typeof openManageBuildingUnitsModal === 'function') openManageBuildingUnitsModal('{{ $bp['id'] }}', '{{ addslashes($bp['name']) }}'); }, 200);" title="Bấm để xem & quản lý các mặt bằng của {{ $bp['name'] }}">
              <div class="bms-building-perf-head">
                <div style="display:flex;align-items:center;gap:8px;">
                  <strong style="color:#0f172a;">{{ $bp['name'] }} ({{ $bp['district'] }})</strong>
                  <span style="background:#f1f5f9;color:#475569;font-size:11px;padding:2px 7px;border-radius:5px;font-weight:600;">{{ $bp['total_units'] }} mặt bằng</span>
                </div>
                <div>
                  <span style="color:#64748b;font-size:12px;margin-right:6px;">
                    Đã thuê {{ $bp['leased_units'] }}/{{ $bp['total_units'] }} sàn (còn {{ $bp['available_units'] ?? ($bp['total_units'] - $bp['leased_units']) }} trống)
                  </span>
                  <strong style="color:{{ $bp['bar_color'] ?? '#2563eb' }};font-size:13px;">{{ number_format($bp['occupancy_pct'], 1) }}%</strong>
                </div>
              </div>
              <div class="bms-progress-track">
                <div class="bms-progress-fill" style="width:{{ min(100, $bp['occupancy_pct']) }}%;background:{{ $bp['bar_color'] ?? '#2563eb' }};"></div>
              </div>
            </div>
          @empty
            <div style="padding:20px;text-align:center;color:#94a3b8;">Chưa có dữ liệu mặt bằng theo tòa nhà.</div>
          @endforelse
        </div>
      </div>

      <!-- Footer Nhận xét tự động từ dữ liệu thật -->
      <div style="border-top:1px solid #f1f5f9;padding-top:14px;margin-top:14px;display:flex;justify-content:space-between;align-items:center;gap:12px;font-size:12.5px;">
        <div style="display:flex;align-items:center;gap:8px;color:#475569;">
          <i class="fa-solid fa-circle-info" style="color:#2563eb;font-size:14px;"></i>
          <span>
            @if(!empty($buildingPerfs))
              <strong>{{ $buildingPerfs[0]['name'] }}</strong> dẫn đầu tỷ lệ khai thác ({{ $buildingPerfs[0]['leased_units'] }}/{{ $buildingPerfs[0]['total_units'] }} mặt bằng), toàn hệ thống hiện có <strong>{{ $availU }} mặt bằng trống</strong> ({{ number_format($availArea, 0, ',', '.') }} m²) sẵn sàng chào thuê.
            @else
              Thống kê hiệu suất lấp đầy tại các tòa nhà trọng điểm.
            @endif
          </span>
        </div>
        <a href="javascript:void(0)" onclick="switchFilamentTab('tab-admin-buildings', document.getElementById('nav-item-buildings'))" style="color:#2563eb;font-weight:700;white-space:nowrap;text-decoration:none;">
          Quản lý tòa nhà <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i>
        </a>
      </div>
    </div>
  </div>

  <!-- HÀNG 3: THEO DÕI TRỌNG ĐIỂM TỪ 3 PHÂN HỆ (MẶT BẰNG - CÔNG NỢ - LEADS CRM) -->
  <div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
      <div style="display:flex;align-items:center;gap:10px;">
        <h3 style="font-size:16px;font-weight:800;color:#0f172a;margin:0;">Theo Dõi Trọng Điểm: Mặt Bằng • Công Nợ • Leads CRM</h3>
      </div>
      <a href="{{ route('admin.buildings') }}" style="font-size:12.5px;font-weight:700;color:#2563eb;text-decoration:none;">
        Xem tài nguyên mặt bằng <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i>
      </a>
    </div>

    <div class="bms-alerts-grid">
      <!-- Card 1: Mặt bằng trọng điểm (Từ bảng buildings/units) -->
      @php
        $topBld = !empty($buildingPerfs) ? $buildingPerfs[0] : null;
      @endphp
      <div class="bms-alert-card">
        <div>
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
            <span style="background:#ecfdf5;color:#047857;font-size:11px;font-weight:700;padding:3px 9px;border-radius:6px;">
              ● Tài nguyên mặt bằng
            </span>
            <span style="font-size:11.5px;color:#64748b;font-weight:700;">{{ $totalBlds }} tòa nhà</span>
          </div>
          <h4 style="font-size:14.5px;font-weight:800;color:#0f172a;margin:0 0 4px 0;">{{ $topBld['name'] ?? 'Danh mục cao ốc văn phòng' }}</h4>
          <p style="font-size:12.5px;color:#64748b;margin:0;">
            @if($topBld)
              Đang khai thác: <strong>{{ $topBld['leased_units'] }}/{{ $topBld['total_units'] }} sàn</strong>
              • Tỷ lệ phủ {{ number_format($topBld['occupancy_pct'], 1) }}%
            @else
              Toàn hệ thống đang có {{ $availU }} mặt bằng trống sẵn sàng cho thuê.
            @endif
          </p>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;padding-top:12px;border-top:1px solid #f1f5f9;font-size:12px;">
          <span style="color:#64748b;">Sàn trống toàn hệ thống: <strong style="color:#059669;">{{ $availU }} sàn</strong></span>
          <a href="{{ route('admin.buildings') }}" class="btn-mo-outline" style="padding:5px 12px;font-size:12px;border-radius:7px;text-decoration:none;">
            Quản lý sàn
          </a>
        </div>
      </div>

      <!-- Card 2: Thông báo phí chờ thanh toán (Từ bảng debitnotes) -->
      <div class="bms-alert-card">
        <div>
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
            <span style="background:#fef3c7;color:#b45309;font-size:11px;font-weight:700;padding:3px 9px;border-radius:6px;">
              ● Công nợ chờ thanh toán
            </span>
            <span style="font-family:monospace;font-size:11.5px;color:#64748b;font-weight:700;">{{ $pendingDebit?->debit_note_code ?? '---' }}</span>
          </div>
          <h4 style="font-size:14.5px;font-weight:800;color:#0f172a;margin:0 0 4px 0;">{{ $pendingDebit?->tenant?->company_name ?? 'Không có công nợ tồn đọng' }}</h4>
          <p style="font-size:12.5px;color:#64748b;margin:0;">
            @if($pendingDebit)
              Cần thu: <strong style="color:#ea580c;">{{ number_format($pendingDebit->total_amount ?? 0, 0, ',', '.') }} đ</strong>
              • Kỳ {{ $pendingDebit->billing_period ?? 'Hiện tại' }}
              • {{ $pendingDebit->building?->name ?? 'Tòa nhà' }}
            @else
              Tất cả các khoản phí kỳ này đã được thanh toán đối soát hoàn tất.
            @endif
          </p>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;padding-top:12px;border-top:1px solid #f1f5f9;font-size:12px;">
          <span style="color:#64748b;">Hạn đóng: <strong style="color:#d97706;">{{ $pendingDebit?->due_date ? \Carbon\Carbon::parse($pendingDebit->due_date)->format('d/m/Y') : 'Trong kỳ' }}</strong></span>
          <button type="button" style="background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;font-weight:700;padding:5px 12px;font-size:12px;border-radius:7px;cursor:pointer;" onclick="if(window.location.pathname.startsWith('/admin')){ window.location.href='{{ route('admin.billing') }}'; } else { switchFilamentTab('tab-admin-billing', document.getElementById('nav-item-billing')); }">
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
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
            <span style="background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:700;padding:3px 9px;border-radius:6px;">
              ● Leads CRM &amp; Tư vấn
            </span>
            <span style="font-size:11.5px;color:#64748b;font-weight:700;">{{ $stats['pending_leads'] ?? 0 }} chờ phân bổ</span>
          </div>
          <h4 style="font-size:14.5px;font-weight:800;color:#0f172a;margin:0 0 4px 0;">{{ $firstLead?->company_name ?: ($firstLead?->contact_full_name ?? 'Chưa có Lead mới') }}</h4>
          <p style="font-size:12.5px;color:#64748b;margin:0;">
            @if($firstLead)
              Quan tâm: <strong>{{ $firstLead->building?->name ?? 'Tòa nhà văn phòng' }}</strong>
              • SĐT: {{ $firstLead->phone ?? '---' }}
            @else
              Hiện chưa có yêu cầu tư vấn mới chờ điều phối.
            @endif
          </p>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;padding-top:12px;border-top:1px solid #f1f5f9;font-size:12px;">
          <span style="color:#64748b;">Tổng Leads: <strong style="color:#1d4ed8;">{{ $stats['total_leads'] ?? 0 }}</strong></span>
          <a href="{{ route('admin.leads') }}" class="btn-mo-outline" style="padding:5px 12px;font-size:12px;border-radius:7px;text-decoration:none;">
            Điều phối Leads
          </a>
        </div>
      </div>
    </div>
  </div>
  </div>
</div>
