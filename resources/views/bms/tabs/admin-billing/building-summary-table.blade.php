  <!-- Bảng 1: Tổng hợp Doanh thu & Công nợ theo Tòa nhà -->
  <div class="filament-card bms-card-mt20">
    <div class="bms-card-head bms-ab-card-head-wrap">
      <div>
        <h3 class="bms-ab-card-h3">
          <i class="fa-solid fa-building-columns bms-kpi-number--blue"></i> Tổng Hợp Doanh Thu &amp; Công Nợ Theo Tòa Nhà
        </h3>
        <p class="bms-ab-card-p">Nhấn vào một tòa nhà để lọc danh sách phiếu báo cước và hợp đồng tương ứng bên dưới.</p>
      </div>
    </div>

    <!-- Thanh tìm kiếm chuẩn Quản lý mặt bằng (Kéo dài + nút Tìm kiếm + Đặt lại) -->
    <div class="bms-ab-search-bar">
      <div class="bms-ab-search-left">
        <div class="bms-ab-search-box">
          <i class="fa-solid fa-magnifying-glass bms-ab-search-icon"></i>
          <input type="text" id="billing-building-summary-search" class="filament-input-sm bms-ab-search-input" placeholder="Tìm theo tên tòa nhà, quận..." oninput="toggleSearchClearBtn(this)" onkeydown="if(event.key==='Enter'){ event.preventDefault(); doAdminBuildingSummarySearch(); }">
          <button type="button" class="bms-search-clear-btn" id="btn-clear-bld-summary-search" onclick="handleClearSearchInput('billing-building-summary-search', () => doAdminBuildingSummarySearch())" title="Xóa tìm kiếm">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <button type="button" class="btn-mo-primary bms-ab-search-btn" onclick="doAdminBuildingSummarySearch()">
          <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
        </button>
      </div>
      <div class="bms-ab-controls-right">
        <button type="button" class="btn-mo-outline bms-ab-reset-btn" onclick="clearAdminBuildingSummarySearch()" title="Đặt lại tìm kiếm & hiển thị toàn bộ tòa nhà">
          <i class="fa-solid fa-rotate-left"></i> Đặt lại
        </button>
        <span class="bms-ab-total-label">Tổng cộng: <strong id="admin-bld-summary-visible-count" class="bms-ab-count-val">{{ count($buildingRevenueSummary ?? []) }}</strong> tòa nhà</span>
      </div>
    </div>

    <div class="table-responsive">
      <table class="mo-table">
        <thead>
          <tr>
            <th>Tòa Nhà</th>
            <th class="bms-th-center">HĐ Hiệu Lực</th>
            <th class="bms-ab-th-nowrap">Giá Trị Thuê / Tháng</th>
            <th class="bms-ab-th-nowrap">Tiền Cọc Đang Giữ</th>
            <th class="bms-ab-th-nowrap">Tổng Phải Thu (DN)</th>
            <th class="bms-ab-th-nowrap">Đã Thu</th>
            <th class="bms-ab-th-nowrap">Còn Nợ</th>
            <th class="bms-ab-th-rate">Tỷ Lệ Thu Hồi</th>
          </tr>
        </thead>
        <tbody id="admin-bld-summary-tbody">
          @forelse($buildingRevenueSummary ?? [] as $bRow)
            <tr class="admin-billing-bld-row bms-ab-row-clickable" data-building-search="{{ mb_strtolower(($bRow['building_name'] ?? '') . ' ' . ($bRow['district'] ?? '')) }}" onclick="selectAdminBillingBuilding('{{ $bRow['building_id'] }}')" title="Nhấn để lọc chi tiết của {{ $bRow['building_name'] }}">
              <td>
                <strong class="bms-ab-bld-name">{{ $bRow['building_name'] }}</strong>
                @if(!empty($bRow['district']))
                  <div class="bms-ab-sub-sm">{{ $bRow['district'] }}</div>
                @endif
              </td>
              <td class="bms-ab-cell-center">
                <span class="mo-badge info">{{ $bRow['active_contracts_count'] }} HĐ</span>
              </td>
              <td class="bms-ab-val-rent">{{ number_format($bRow['monthly_rent_total'], 0, ',', '.') }} đ</td>
              <td class="bms-ab-val-dep">{{ number_format($bRow['deposit_held_total'], 0, ',', '.') }} đ</td>
              <td class="bms-ab-val-billed">
                {{ number_format($bRow['billed_total'], 0, ',', '.') }} đ
                <div class="bms-ab-sub-xs">{{ $bRow['debit_notes_count'] }} phiếu</div>
              </td>
              <td class="bms-ab-val-paid">{{ number_format($bRow['paid_total'], 0, ',', '.') }} đ</td>
              <td class="bms-ab-val-rem {{ $bRow['remaining_total'] > 0 ? 'bms-ab-val-rem--has-debt' : '' }}">
                {{ number_format($bRow['remaining_total'], 0, ',', '.') }} đ
                @if($bRow['overdue_count'] > 0)
                  <div class="bms-ab-overdue-sub">{{ $bRow['overdue_count'] }} quá hạn</div>
                @endif
              </td>
              <td>
                @php
                  $pct = (float) ($bRow['collection_pct'] ?? 0);
                  $barClr = $pct >= 80 ? '#10b981' : ($pct >= 40 ? '#2563eb' : '#f59e0b');
                @endphp
                <div class="bms-ab-progress-wrap">
                  <div class="bms-ab-progress-track">
                    <div class="bms-ab-progress-fill" style="width:{{ min(100, max(0, $pct)) }}%;background:{{ $barClr }};"></div>
                  </div>
                  <span class="bms-ab-progress-pct">{{ number_format($pct, 1, ',', '.') }}%</span>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="bms-ab-empty-td">Chưa có dữ liệu doanh thu hoặc công nợ phát sinh theo tòa nhà.</td>
            </tr>
          @endforelse
          <tr id="admin-bld-summary-empty-row" style="display:none;">
            <td colspan="8" class="bms-ab-empty-td bms-ab-empty-td--sm">Không tìm thấy tòa nhà phù hợp với từ khóa tìm kiếm.</td>
          </tr>
        </tbody>
      </table>
    </div>
    <div id="admin-bld-summary-pagination" class="bms-ab-pagination" style="display:none;"></div>
  </div>

  <!-- Thanh lọc chung cho Phiếu báo cước & Hợp đồng -->
  <div class="filament-card bms-ab-filter-card">
    <div class="bms-ab-filter-wrap">
      <div class="bms-ab-search-left">
        <div class="bms-ab-search-box">
          <i class="fa-solid fa-magnifying-glass bms-ab-search-icon"></i>
          <input type="text" id="billing-search-input" class="filament-input-sm bms-ab-search-input" placeholder="Tìm theo Mã phiếu, Mã HĐ, Khách thuê, Tòa nhà..." oninput="toggleSearchClearBtn(this)" onkeydown="if(event.key==='Enter'){ event.preventDefault(); filterAdminBillingRows(true); }">
          <button type="button" class="bms-search-clear-btn" id="btn-clear-billing-search" onclick="handleClearSearchInput('billing-search-input', () => filterAdminBillingRows(true))" title="Xóa tìm kiếm">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <button type="button" class="btn-mo-primary bms-ab-search-btn" onclick="filterAdminBillingRows(true)">
          <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
        </button>
      </div>
      <div class="bms-ab-controls-right">
        <select id="billing-building-filter" class="filament-input-sm bms-ab-select bms-ab-select--bld" onchange="filterAdminBillingRows(true)">
          <option value="ALL">-- Tất cả tòa nhà --</option>
          @foreach($buildingRevenueSummary ?? [] as $bRow)
            <option value="{{ $bRow['building_id'] }}">{{ $bRow['building_name'] }}</option>
          @endforeach
        </select>
        <select id="billing-status-filter" class="filament-input-sm bms-ab-select bms-ab-select--status" onchange="filterAdminBillingRows(true)">
          <option value="ALL">-- Tất cả trạng thái DN --</option>
          <option value="PAID">Đã thanh toán</option>
          <option value="PENDING">Chờ thanh toán</option>
          <option value="OVERDUE">Quá hạn</option>
        </select>
        <button type="button" class="btn-mo-outline bms-ab-reset-btn" onclick="resetAdminBillingFilters()">
          <i class="fa-solid fa-rotate-left"></i> Đặt lại
        </button>
      </div>
    </div>
  </div>

