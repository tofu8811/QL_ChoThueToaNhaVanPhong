<!-- ==========================================================================
     PHÂN HỆ KINH DOANH & SALES PIPELINE (ROLE 3: SALES)
     ĐÁP ỨNG ĐẦY ĐỦ 4 TIÊU CHÍ NGHIỆP VỤ ROLE 3: NHÂN VIÊN MÔI GIỚI / SALES
     ========================================================================== -->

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

<!-- TAB 2: QUẢN LÝ KHÁCH HÀNG TIỀM NĂNG & PIPELINE CRM -->
<div id="tab-sales-leads" class="filament-tab-pane" style="display:none;">
  <div class="filament-page-header bms-page-header">
    <div>
      <h1 class="filament-page-title bms-page-title">Quản Lý Leads & Phễu Chăm Sóc Khách Hàng (CRM)</h1>
      <p class="bms-page-subtitle">Tiếp nhận Lead từ cổng thông tin hoặc tạo mới; cập nhật quy trình: Tiếp nhận → Đi xem sàn → Gửi báo giá/LOI → Thương lượng → Chốt hợp đồng.</p>
    </div>
    <div class="bms-header-actions">
      <div class="crm-view-switcher">
        <button type="button" id="btn-crm-view-table" class="crm-view-btn is-active" onclick="switchCrmViewMode('table')">
          <i class="fa-solid fa-table-list"></i> Dạng Bảng
        </button>
        <button type="button" id="btn-crm-view-kanban" class="crm-view-btn" onclick="switchCrmViewMode('kanban')">
          <i class="fa-solid fa-table-columns"></i> Kanban Pipeline
        </button>
      </div>
      <button class="btn-mo-outline bms-btn-white" onclick="loadCrmLeads()">
        <i class="fa-solid fa-arrows-rotate"></i> Làm mới
      </button>
      @if(!request()->is('admin*') && ($bms_role ?? '') !== 'admin' && ($currentUserRoleLabel ?? '') !== 'ADMIN')
      <button class="btn-mo-primary bms-btn-primary" onclick="openCreateLeadModal()">
        <i class="fa-solid fa-plus"></i> Tạo Lead mới
      </button>
      @endif
    </div>
  </div>

  <!-- Bộ lọc nhanh & Tìm kiếm -->
  <div class="filament-card bms-filter-card">
    <div class="bms-filter-row">
      <div class="bms-search-group">
        <div class="bms-search-wrap">
          <i class="fa-solid fa-magnifying-glass bms-search-icon"></i>
          <input type="text" id="crm-search-input" class="filament-input-sm bms-search-input" placeholder="Tìm theo tên khách, số điện thoại, công ty..." oninput="toggleSearchClearBtn(this)" onkeydown="if(event.key==='Enter'){ event.preventDefault(); doCrmSearch(); }">
          <button type="button" class="bms-search-clear-btn" id="btn-clear-crm-search" onclick="handleClearSearchInput('crm-search-input', doCrmSearch)" title="Xóa tìm kiếm">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <button type="button" class="btn-mo-primary bms-search-btn" onclick="doCrmSearch()">
          <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
        </button>
      </div>
      <div class="bms-filter-controls">
        <div class="bms-filter-select-group">
          <label for="crm-status-select" class="bms-filter-label">Trạng thái:</label>
          <select id="crm-status-select" class="filament-input-sm bms-filter-select crm-status-select" onchange="handleCrmStatusFilter(this.value)">
            <option value="ALL">-- Tất cả trạng thái --</option>
            <option value="PENDING_ASSIGN" id="opt-pending-assign">⚠️ Chờ phân bổ</option>
            <option value="NEW">Mới tiếp nhận</option>
            <option value="NEGOTIATING">Đang đàm phán</option>
            <option value="WON">Thành công (Chốt thuê)</option>
            <option value="LOST">Thất bại (Từ chối)</option>
          </select>
        </div>
        <button type="button" class="btn-mo-outline bms-filter-reset-btn" onclick="resetCrmFilters()" title="Đặt lại bộ lọc & hiển thị toàn bộ Leads">
          <i class="fa-solid fa-rotate-left"></i> Đặt lại
        </button>
        <span class="bms-filter-count">Tổng cộng: <strong id="crm-leads-count" class="bms-filter-count-val">0</strong> leads</span>
      </div>
    </div>
  </div>

  <!-- Bảng dữ liệu Leads (Chế độ xem Bảng) -->
  <div class="filament-card" id="crm-table-view">
    <div class="table-responsive">
      <table class="mo-table">
        <thead>
          <tr>
            <th>Mã Lead / Ngày</th>
            <th>Khách Hàng / Công Ty</th>
            <th>Tòa Nhà / Nhu Cầu</th>
            <th>Trạng Thái Pipeline</th>
            <th>Sales Phụ Trách</th>
            <th>Ghi Chú</th>
            <th class="bms-th-right">Thao Tác</th>
          </tr>
        </thead>
        <tbody id="crm-leads-tbody">
          <!-- Rendered via JS crm-leads.blade.php -->
        </tbody>
      </table>
    </div>
  </div>

  <!-- Bảng Kanban Pipeline CRM (Chế độ xem Kanban) -->
  <div id="crm-kanban-view" class="crm-kanban-wrap" style="display:none;">
    <div class="bms-kanban-grid crm-kanban-grid-scroll">
      <!-- 1. Mới (NEW) -->
      <div class="crm-kanban-col">
        <div class="crm-kanban-col-head">
          <strong class="crm-kanban-col-title crm-kanban-col-title--new"><i class="fa-solid fa-inbox"></i> 1. Tiếp nhận</strong>
          <span class="badge-filament info" id="kanban-count-new">0</span>
        </div>
        <div id="kanban-col-new" class="crm-kanban-list"></div>
      </div>

      <!-- 2. Đàm phán (NEGOTIATING) -->
      <div class="crm-kanban-col">
        <div class="crm-kanban-col-head crm-kanban-col-head--neg">
          <strong class="crm-kanban-col-title crm-kanban-col-title--neg"><i class="fa-solid fa-handshake"></i> 2. Đang đàm phán</strong>
          <span class="badge-filament purple badge-filament--purple" id="kanban-count-negotiating">0</span>
        </div>
        <div id="kanban-col-negotiating" class="crm-kanban-list"></div>
      </div>

      <!-- 3. Thành công (WON) -->
      <div class="crm-kanban-col">
        <div class="crm-kanban-col-head crm-kanban-col-head--won">
          <strong class="crm-kanban-col-title crm-kanban-col-title--won"><i class="fa-solid fa-trophy"></i> 3. Chốt cọc (Won)</strong>
          <span class="badge-filament success" id="kanban-count-won">0</span>
        </div>
        <div id="kanban-col-won" class="crm-kanban-list"></div>
      </div>

      <!-- 4. Thất bại (LOST) -->
      <div class="crm-kanban-col">
        <div class="crm-kanban-col-head crm-kanban-col-head--lost">
          <strong class="crm-kanban-col-title crm-kanban-col-title--lost"><i class="fa-solid fa-ban"></i> 4. Thất bại (Lost)</strong>
          <span class="badge-filament danger" id="kanban-count-lost">0</span>
        </div>
        <div id="kanban-col-lost" class="crm-kanban-list"></div>
      </div>
    </div>
  </div>
</div>

<!-- TAB 3: LẬP BÁO GIÁ & THƯ NGỎ (QUOTATION / LOI) -->
<div id="tab-sales-quotes" class="filament-tab-pane" style="display:none;">
  <div class="filament-page-header bms-page-header">
    <div>
      <h1 class="filament-page-title bms-page-title">Lập Báo Giá & Thư Ngỏ Thuê Văn Phòng (Quotation / LOI)</h1>
      <p class="bms-page-subtitle">Chọn mặt bằng trống, tính toán chi phí thuê, phí dịch vụ, thời gian miễn phí thi công ban đầu và xuất file báo giá gửi khách hàng.</p>
    </div>
  </div>

  <div class="filament-card sales-quote-card">
    <h3 class="sales-quote-title">
      <i class="fa-solid fa-calculator sales-quote-title-icon"></i> Thiết Lập Thông Số Thư Ngỏ LOI & Báo Giá (100% VNĐ)
    </h3>
    <div class="bms-quotes-grid">
      <div class="form-field">
        <label class="mo-form-label--upper-block">Chọn Tòa Nhà Văn Phòng</label>
        <select id="calc-building" onchange="calculateQuickQuoteDetail()" class="filament-input mo-input-full">
          @forelse($serverBuildings ?? [] as $b)
            <option value="{{ $b['minRentPrice'] ?? 600000 }}" data-name="{{ $b['name'] }}" data-district="{{ $b['district'] ?? 'Quận 1' }}" data-service="{{ $b['serviceFeeVnd'] ?? 120000 }}">{{ $b['name'] }} ({{ $b['priceVnd'] ?? number_format($b['minRentPrice'] ?? 600000, 0, ',', '.') . ' đ' }}/m²)</option>
          @empty
            <option value="1150000" data-name="Vietcombank Tower" data-district="Quận 1" data-service="140000">Vietcombank Tower (1.150.000 đ/m²)</option>
            <option value="1400000" data-name="Deutsches Haus" data-district="Quận 1" data-service="160000">Deutsches Haus (1.400.000 đ/m²)</option>
            <option value="680000" data-name="Lim Tower 3" data-district="Quận 1" data-service="120000">Lim Tower 3 (680.000 đ/m²)</option>
            <option value="530000" data-name="Pearl Plaza" data-district="Bình Thạnh" data-service="100000">Pearl Plaza (530.000 đ/m²)</option>
          @endforelse
        </select>
      </div>
      <div class="form-field">
        <label class="mo-form-label--upper-block">Diện Tích Thuê (m²)</label>
        <input type="number" id="calc-area" value="200" min="20" oninput="calculateQuickQuoteDetail()" class="filament-input mo-input-full">
      </div>
      <div class="form-field">
        <label class="mo-form-label--upper-block">Phí Dịch Vụ Quản Lý (VNĐ/m²)</label>
        <input type="number" id="calc-service" value="120000" step="10000" min="0" oninput="calculateQuickQuoteDetail()" class="filament-input mo-input-full">
      </div>
      <div class="form-field">
        <label class="mo-form-label--upper-block">Miễn Phí Thi Công Ban Đầu</label>
        <select id="calc-fitout-days" class="filament-input mo-input-full">
          <option value="30" selected>30 ngày miễn phí</option>
          <option value="45">45 ngày miễn phí</option>
          <option value="60">60 ngày (Diện tích lớn)</option>
          <option value="15">15 ngày</option>
          <option value="0">Không áp dụng</option>
        </select>
      </div>
      <div class="form-field">
        <label class="mo-form-label--upper-block">Tiền Đặt Cọc Hợp Đồng</label>
        <select id="calc-deposit-months" onchange="calculateQuickQuoteDetail()" class="filament-input mo-input-full">
          <option value="3" selected>Đặt cọc 3 tháng</option>
          <option value="2">Đặt cọc 2 tháng</option>
          <option value="6">Đặt cọc 6 tháng</option>
        </select>
      </div>
    </div>

    <!-- Bảng Chi Tiết Dự Toán Ngân Sách Thuần VNĐ -->
    <div class="sales-quote-table-wrap">
      <table class="mo-table mba-table">
        <thead>
          <tr class="sales-quote-table-head-row">
            <th class="sales-quote-col-item">Hạng Mục Dự Toán Chi Phí</th>
            <th class="sales-quote-col-formula">Công Thức Tính Toán</th>
            <th class="sales-quote-col-total">Thành Tiền (VNĐ)</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>1. Tiền thuê văn phòng cơ bản</strong></td>
            <td id="quote-row-rent-formula">{{ $defaultQuoteEstimate['rent_formula'] ?? '200 m² × 600.000 đ/m²' }}</td>
            <td class="bms-td-right"><strong class="sales-price-val" id="quote-row-rent-vnd">{{ $defaultQuoteEstimate['rent_vnd_formatted'] ?? '120.000.000 đ' }}</strong></td>
          </tr>
          <tr>
            <td><strong>2. Phí dịch vụ quản lý tòa nhà</strong></td>
            <td id="quote-row-service-formula">{{ $defaultQuoteEstimate['service_formula'] ?? '200 m² × 120.000 đ/m²' }}</td>
            <td class="bms-td-right"><strong id="quote-row-service-vnd">{{ $defaultQuoteEstimate['service_vnd_formatted'] ?? '24.000.000 đ' }}</strong></td>
          </tr>
          <tr>
            <td><strong>3. Thuế GTGT (VAT 10%)</strong></td>
            <td id="quote-row-vat-formula">{{ $defaultQuoteEstimate['vat_formula'] ?? '(Tiền thuê + Phí quản lý) × 10%' }}</td>
            <td class="bms-td-right" id="quote-row-vat-vnd">{{ $defaultQuoteEstimate['vat_vnd_formatted'] ?? '14.400.000 đ' }}</td>
          </tr>
          <tr class="sales-quote-total-row">
            <td>TỔNG CHI PHÍ THUÊ / THÁNG (GỒM VAT)</td>
            <td>Tiền thanh toán định kỳ hàng tháng</td>
            <td class="sales-quote-total-val" id="calc-total-vnd">{{ $defaultQuoteEstimate['total_vnd_formatted'] ?? '158.400.000 đ / tháng' }}</td>
          </tr>
          <tr class="sales-quote-deposit-row">
            <td><strong class="sales-quote-deposit-text">4. Tiền đặt cọc bảo đảm hợp đồng</strong></td>
            <td id="quote-row-deposit-formula">{{ $defaultQuoteEstimate['deposit_formula'] ?? '3 tháng tiền thuê cơ sở' }}</td>
            <td class="bms-td-right"><strong class="sales-quote-deposit-text" id="quote-row-deposit-vnd">{{ $defaultQuoteEstimate['deposit_vnd_formatted'] ?? '360.000.000 đ' }}</strong></td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Banner Hành Động Xuất Báo Giá -->
    <div class="sales-quote-banner">
      <div class="sales-quote-banner-note">
        <i class="fa-solid fa-circle-check sales-quote-banner-icon"></i>
        Báo giá kèm điều khoản ưu đãi miễn phí thi công ban đầu, bảo vệ 24/7 và điều hòa trung tâm.
      </div>
      <div class="mo-modal-foot--10">
        <button class="btn-mo-primary bms-btn-primary" type="button" onclick="exportQuickQuoteCsv()">
          <i class="fa-solid fa-file-arrow-down"></i> Tải Bảng Báo Giá & Dự Toán (CSV)
        </button>
      </div>
    </div>
  </div>
</div>
