<!-- TAB 1: BÁO CÁO HIỆU SUẤT KINH DOANH CÁ NHÂN (ROLE 3: SALES KPI) -->
<div id="tab-sales-performance" class="filament-tab-pane" style="display:none;">
  <div class="filament-page-header bms-page-header">
    <div>
      <h1 class="filament-page-title bms-page-title">Báo Cáo Hiệu Suất Kinh Doanh Cá Nhân</h1>
      <p class="bms-page-subtitle">Thống kê số lượng Lead đang phụ trách, tỷ lệ chuyển đổi, doanh số chốt hợp đồng và tiến độ đạt KPI của chuyên viên Sales.</p>
    </div>
    <div class="bms-header-actions">
      <button class="btn-mo-outline bms-btn-white" onclick="window.location.reload()">
        <i class="fa-solid fa-arrows-rotate"></i> Làm mới
      </button>
      <button class="btn-mo-primary bms-btn-primary" onclick="window.location.href='{{ route('sales.leads') }}'">
        <i class="fa-solid fa-filter-circle-dollar"></i> Mở phễu CRM Leads
      </button>
    </div>
  </div>

  <!-- 4 KPI Thống kê cá nhân của Sales -->
  <div class="bms-kpi-grid">
    <div class="bms-kpi-card">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title">LEADS ĐANG PHỤ TRÁCH</div>
          <div class="bms-kpi-icon bms-kpi-icon--blue"><i class="fa-solid fa-users"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number bms-kpi-number--slate">{{ $activeLeadsCount ?? count(($leads ?? collect())->filter(fn($l) => !in_array($l->status?->value ?? (string)$l->status, ['WON', 'LOST']))) }}</span>
          <span class="bms-kpi-pill bms-kpi-pill--blue">Đang tiếp nhận</span>
        </div>
      </div>
      <div class="bms-kpi-foot"><span>Hạn mức nhận khách:</span><strong>15 leads tối đa</strong></div>
    </div>

    <div class="bms-kpi-card">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title">DEAL ĐANG TIẾN TRIỂN</div>
          <div class="bms-kpi-icon bms-kpi-icon--emerald"><i class="fa-solid fa-chart-pie"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number bms-kpi-number--emerald">{{ count(($leads ?? collect())->filter(fn($l) => ($l->status?->value ?? (string)$l->status) === 'NEGOTIATING')) }}</span>
          <span class="bms-kpi-pill bms-kpi-pill--emerald">Đang chăm sóc</span>
        </div>
      </div>
      <div class="bms-kpi-foot"><span>Tỷ lệ tiếp cận:</span><strong>Đạt tiến độ phễu</strong></div>
    </div>

    <div class="bms-kpi-card">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title">DOANH SỐ HỢP ĐỒNG THEO DÕI</div>
          <div class="bms-kpi-icon bms-kpi-icon--amber"><i class="fa-solid fa-file-invoice-dollar"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number bms-kpi-number--amber-sm">{{ number_format(($recentContracts ?? collect())->sum('monthly_rent') * 12, 0, ',', '.') }} đ</span>
          <span class="bms-kpi-pill bms-kpi-pill--amber">Hợp đồng thuê</span>
        </div>
      </div>
      <div class="bms-kpi-foot"><span>Tổng giá trị quy năm:</span><strong>Năm 2026</strong></div>
    </div>

    <div class="bms-kpi-card">
      <div>
        <div class="bms-kpi-top">
          <div class="bms-kpi-title">HỢP ĐỒNG ĐÃ KÝ</div>
          <div class="bms-kpi-icon bms-kpi-icon--purple"><i class="fa-solid fa-file-signature"></i></div>
        </div>
        <div class="bms-kpi-main">
          <span class="bms-kpi-number bms-kpi-number--purple">{{ count($recentContracts ?? []) }}</span>
          <span class="bms-kpi-pill bms-kpi-pill--purple">Đã ký kết</span>
        </div>
      </div>
      <div class="bms-kpi-foot"><span>Trạng thái:</span><strong>Hợp đồng có hiệu lực</strong></div>
    </div>
  </div>

  <!-- Bảng tóm tắt các Deal đang ở giai đoạn nước rút (Thương lượng & Chốt) -->
  <div class="filament-card bms-card-mt20">
    <div class="bms-card-head">
      <div>
        <h3 class="bms-card-title-row">
          <i class="fa-solid fa-trophy mo-icon-amber"></i> Deal Nước Rút Cần Đẩy Nhanh Trong Tháng (Đàm Phán & Chốt)
        </h3>
        <p class="bms-card-sub-row">Danh sách khách hàng tiềm năng đã qua khảo sát mặt bằng và đang thương lượng điều khoản hợp đồng.</p>
      </div>
    </div>

    <div class="table-responsive">
    <table class="mo-table">
      <thead>
        <tr>
          <th>Khách Hàng / Doanh Nghiệp</th>
          <th>Tòa Nhà & Diện Tích Dự Kiến</th>
          <th>Đơn Giá Đàm Phán</th>
          <th>Tiến Độ Pipeline</th>
          <th>Trạng Thái</th>
          <th class="bms-th-right">Thao Tác</th>
        </tr>
      </thead>
      <tbody>
        @php
          $activeDeals = ($leads ?? collect())->filter(function ($l) {
              $st = $l->status?->value ?? (string)$l->status;
              return !in_array($st, ['WON', 'LOST']);
          });
        @endphp
        @forelse($activeDeals as $dl)
          @php
            $leadCompany = $dl->company_name ?: ($dl->contact_full_name ?? 'Khách hàng');
            $leadContact = ($dl->contact_full_name ?? '') . ($dl->phone ? ' • ' . $dl->phone : '');
            $bldName = $dl->building->name ?? 'Tòa nhà văn phòng';
            $areaText = $dl->desired_area_sqm ? number_format($dl->desired_area_sqm, 0, ',', '.') . ' m²' : 'Mặt bằng trống';
            
            // Tính toán đơn giá đàm phán chính xác
            $priceText = null;
            if ($dl->unit && (float)($dl->unit->base_rental_price ?? 0) > 0) {
                $priceText = $dl->unit->formatted_rent_price;
            } elseif ((float)($dl->budget_max ?? 0) > 0 && (float)($dl->desired_area_sqm ?? 0) > 0) {
                $unitPrice = round((float)$dl->budget_max / (float)$dl->desired_area_sqm);
                $priceText = number_format($unitPrice, 0, ',', '.') . ' đ/m²';
            } elseif ($dl->building && (float)($dl->building->min_rent_price_per_sqm ?? 0) > 0) {
                $priceText = number_format((float)$dl->building->min_rent_price_per_sqm, 0, ',', '.') . ' đ/m²';
            } else {
                $priceText = 'Đang thỏa thuận';
            }

            $stRaw = $dl->status?->value ?? (string)$dl->status;
            $stBadge = match($stRaw) {
                'WON' => '<span class="badge-filament success sales-badge--won"><i class="fa-solid fa-circle-check"></i> Đã hoàn thành</span>',
                'LOST' => '<span class="badge-filament danger sales-badge--lost"><i class="fa-solid fa-circle-xmark"></i> Thất bại</span>',
                'NEGOTIATING' => '<span class="badge-filament warning sales-badge--neg"><i class="fa-solid fa-handshake"></i> Đang đàm phán</span>',
                'PENDING_ASSIGN' => '<span class="badge-filament warning sales-badge--pend"><i class="fa-solid fa-clock"></i> Chờ phân bổ</span>',
                default => '<span class="badge-filament secondary sales-badge--new"><i class="fa-solid fa-sparkles"></i> Mới tiếp nhận</span>',
            };

            $pipelineIcon = match($stRaw) {
                'NEGOTIATING' => 'fa-handshake',
                'WON' => 'fa-trophy',
                'LOST' => 'fa-ban',
                'PENDING_ASSIGN' => 'fa-clock',
                default => 'fa-sparkles',
            };
            $pipelineClass = match($stRaw) {
                'NEGOTIATING' => 'sales-pipe--neg',
                'WON' => 'sales-pipe--won',
                'LOST' => 'sales-pipe--lost',
                'PENDING_ASSIGN' => 'sales-pipe--pend',
                default => 'sales-pipe--new',
            };
          @endphp
          <tr>
            <td>
              <strong>{{ $leadCompany }}</strong>
              <div class="bms-sub-text">{{ $leadContact }}</div>
            </td>
            <td><strong>{{ $bldName }}</strong> - {{ $areaText }}</td>
            <td><strong class="sales-price-val">{{ $priceText }}</strong></td>
            <td><span class="badge-filament {{ $pipelineClass }}"><i class="fa-solid {{ $pipelineIcon }}"></i> {{ method_exists($dl->status, 'label') ? $dl->status->label() : ($dl->status?->name ?? $stRaw) }}</span></td>
            <td>{!! $stBadge !!}</td>
            <td class="bms-td-right">
              <button class="btn-mo-primary sales-view-btn-sm" onclick="openLeadDetailModal('{{ $dl->id }}')">Xem Deal</button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="bms-empty-cell--20">
              <i class="fa-solid fa-circle-check bms-empty-icon--emerald"></i>
              Hiện không có deal nào cần đẩy nhanh trong tháng. Các hợp đồng đã hoàn tất hoặc phễu đang chờ tiếp nhận thêm khách hàng mới.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
    </div>
  </div>
</div>

