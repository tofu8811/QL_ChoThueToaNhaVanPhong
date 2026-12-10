  <!-- PHÂN HỆ VẬN HÀNH DÀNH RIÊNG CHO BAN QUẢN LÝ (PM WORKFLOW THEO FEATURE/FRONTEND) -->
  <div id="dashboard-section-pm" class="bms-dash-pm-section" style="display:none;">
    <div class="bms-dash-pm-grid">
      <!-- Khối trái: Biểu đồ cột Tỷ Lệ Lấp Đầy & Diện Tích Thuê 6 Tháng Gần Nhất -->
      <div class="bms-panel-card" style="min-width:0;">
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

        @php $bpCount = count($stats['building_performances'] ?? []); @endphp
        <div class="bms-dash-chart-wrap" style="padding:10px 0 8px;overflow-x:auto;">
          <div class="bms-dash-chart-bars" style="gap:12px;justify-content:{{ $bpCount <= 6 ? 'center' : 'flex-start' }};{{ $bpCount > 6 ? 'width:max-content;min-width:100%;' : '' }}">
            @forelse($stats['building_performances'] ?? [] as $bp)
              <div class="bms-dash-chart-col {{ $bpCount === 1 ? 'bms-dash-chart-col--single' : '' }}" style="flex:{{ $bpCount <= 6 ? '1' : '0 0 64px' }};">
                <div class="bms-dash-chart-pct" style="white-space:nowrap;">{{ $bp['occupancy_pct'] }}%</div>
                <div class="bms-dash-chart-bar" style="height:{{ max(12, $bp['occupancy_pct']) }}%;background:linear-gradient(180deg,#bfdbfe,{{ $bp['bar_color'] }});"></div>
                <div class="bms-dash-chart-label {{ $bpCount === 1 ? 'bms-dash-chart-label--single' : '' }}" style="max-width:{{ $bpCount === 1 ? '220px' : '64px' }};" title="{{ $bp['name'] }}">{{ Str::limit($bp['name'], $bpCount === 1 ? 26 : 9) }}</div>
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

