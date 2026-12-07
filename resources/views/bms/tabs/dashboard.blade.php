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

  @include('bms.tabs.dashboard.kpi-cards')
  @include('bms.tabs.dashboard.pm-operations')

  <!-- PHÂN HỆ TÀI CHÍNH & TÀI SẢN DÀNH CHO QUẢN TRỊ VIÊN HỆ THỐNG (ADMIN SECTION) -->
  <div id="dashboard-section-admin">
    @include('bms.tabs.dashboard.admin-analytics')
    @include('bms.tabs.dashboard.focus-lists')
  </div>
</div>
