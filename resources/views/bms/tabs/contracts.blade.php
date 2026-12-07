<!-- TAB 4: QUẢN LÝ HỢP ĐỒNG THUÊ VĂN PHÒNG (RESTFUL API - MODULE 3) -->
<div id="tab-admin-contracts" class="filament-tab-pane" style="display:none;">
  <div class="filament-page-header bms-page-header">
    <div>
      <h1 class="filament-page-title bms-page-title">Quản Lý Hợp Đồng Thuê Văn Phòng</h1>
      <p class="bms-page-subtitle">Theo dõi vòng đời hợp đồng thuê, đặt cọc giữ chỗ, ký duyệt hiệu lực, gia hạn và thanh lý hoàn trả mặt bằng.</p>
    </div>
    <div class="bms-header-actions">
      <button class="btn-mo-outline bms-btn-white" onclick="loadContractsList()">
        <i class="fa-solid fa-arrows-rotate"></i> Làm mới
      </button>
      <button id="btn-reserve-contract" class="btn-mo-outline bms-btn-amber-outline" onclick="openReserveContractModal()">
        <i class="fa-solid fa-hourglass-half"></i> Giữ chỗ sàn
      </button>
      <button id="btn-create-contract" class="btn-mo-primary bms-btn-primary" onclick="openCreateContractModal()">
        <i class="fa-solid fa-plus"></i> Lập hợp đồng mới
      </button>
    </div>
  </div>

  <!-- Bộ lọc nhanh & Tìm kiếm -->
  <div class="filament-card bms-filter-card">
    <div class="bms-filter-row">
      <div class="bms-search-group--240">
        <div class="bms-search-wrap">
          <i class="fa-solid fa-magnifying-glass bms-search-icon"></i>
          <input type="text" id="contract-search-input" class="filament-input-sm bms-search-input" placeholder="Tìm theo Mã HĐ, Tên doanh nghiệp..." oninput="toggleSearchClearBtn(this)" onkeydown="if(event.key==='Enter'){ event.preventDefault(); doContractSearch(); }">
          <button type="button" class="bms-search-clear-btn" id="btn-clear-contract-search" onclick="handleClearSearchInput('contract-search-input', doContractSearch)" title="Xóa tìm kiếm">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <button type="button" class="btn-mo-primary bms-search-btn" onclick="doContractSearch()">
          <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
        </button>
      </div>
      <div class="bms-filter-controls">
        <div class="bms-filter-select-group">
          <label for="contract-status-select" class="bms-filter-label">Trạng thái:</label>
          <select id="contract-status-select" class="filament-input-sm bms-filter-select" onchange="handleContractStatusFilter(this.value)">
            <option value="ALL">-- Tất cả trạng thái --</option>
            <option value="DRAFT">Dự thảo</option>
            <option value="RESERVED">Giữ chỗ (RESERVED)</option>
            <option value="ACTIVE">Hiệu lực (ACTIVE)</option>
            <option value="EXPIRING_SOON">Sắp hết hạn (EXPIRING_SOON)</option>
            <option value="EXPIRED">Đã hết hạn (EXPIRED)</option>
            <option value="TERMINATED">Đã thanh lý (TERMINATED)</option>
          </select>
        </div>
        <button type="button" class="btn-mo-outline bms-filter-reset-btn" onclick="resetContractFilters()" title="Đặt lại bộ lọc & hiển thị toàn bộ Hợp đồng">
          <i class="fa-solid fa-rotate-left"></i> Đặt lại
        </button>
        <span class="bms-filter-count">Tổng cộng: <strong id="admin-contracts-count" class="bms-filter-count-val">0</strong> hợp đồng</span>
      </div>
    </div>
  </div>

  <!-- Bảng dữ liệu Hợp đồng -->
  <div class="filament-card">
    <div class="table-responsive">
      <table class="mo-table">
        <thead>
          <tr>
            <th>Mã Hợp Đồng</th>
            <th>Doanh Nghiệp Thuê</th>
            <th>Tòa Nhà & Sàn Thuê</th>
            <th>Thời Hạn Thuê</th>
            <th>Giá Thuê / Cọc</th>
            <th>Trạng Thái</th>
            <th class="bms-th-right">Thao Tác</th>
          </tr>
        </thead>
        <tbody id="admin-contracts-tbody">
          <!-- Rendered via JS contracts.blade.php -->
        </tbody>
      </table>
    </div>
  </div>
</div>