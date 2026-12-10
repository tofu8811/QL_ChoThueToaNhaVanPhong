<!-- TAB 2: QUẢN LÝ TÒA NHÀ & MẶT BẰNG (RESTFUL API - MODULE 1) -->
<div id="tab-admin-buildings" class="filament-tab-pane" style="display:none;">
  <div class="filament-page-header bms-page-header--wrap">
    <div>
      <h1 class="filament-page-title bms-page-title">Quản Lý Tòa Nhà & Mặt Bằng Văn Phòng</h1>
      <p class="bms-page-subtitle">Quản lý danh mục cao ốc văn phòng, biểu phí vận hành, cấu hình thanh toán và trạng thái sàn trống.</p>
    </div>
    <div class="bms-header-actions">
      <button class="btn-mo-outline bms-btn-white" onclick="loadAdminBuildingsList()">
        <i class="fa-solid fa-arrows-rotate"></i> Làm mới
      </button>
      @if(!isset($currentUserRoleLabel) || !in_array($currentUserRoleLabel, ['BAN QUẢN LÝ', 'CHUYÊN VIÊN SALES', 'KẾ TOÁN']))
      <button class="btn-mo-outline bms-btn-blue-outline" id="btn-top-building-assignments" onclick="goToBuildingAssignments()">
        <i class="fa-solid fa-users-gear"></i> Phân công nhân sự
      </button>
      <button class="btn-mo-primary bms-btn-primary" id="btn-create-building" onclick="openCreateBuildingModal()">
        <i class="fa-solid fa-plus"></i> Thêm tòa nhà mới
      </button>
      @endif
    </div>
  </div>

  <div class="filament-card">
    <div class="filament-card-header bms-card-header-padded">
      <div class="bms-filter-row--grow">
        <div class="bms-search-group">
          <div class="bms-search-wrap">
            <i class="fa-solid fa-magnifying-glass bms-search-icon"></i>
            <input type="text" id="admin-building-search" class="filament-input-sm bms-search-input" placeholder="Tìm theo tên tòa nhà, quận, mã..." oninput="toggleSearchClearBtn(this)" onkeydown="if(event.key==='Enter'){ event.preventDefault(); doBuildingSearch(); }">
            <button type="button" class="bms-search-clear-btn" id="btn-clear-building-search" onclick="handleClearSearchInput('admin-building-search', doBuildingSearch)" title="Xóa tìm kiếm">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <button type="button" class="btn-mo-primary bms-search-btn" onclick="doBuildingSearch()">
            <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
          </button>
        </div>
        <div class="bms-filter-controls">
          <div class="bms-filter-select-group">
            <label for="admin-building-grade-select" class="bms-filter-label">Phân hạng:</label>
            <select id="admin-building-grade-select" class="filament-input-sm bms-filter-select bms-filter-select--160" onchange="handleAdminBuildingGrade(this.value)">
              <option value="ALL">Tất cả Phân Hạng</option>
              <option value="A">Hạng A</option>
              <option value="B">Hạng B</option>
              <option value="C">Hạng C</option>
            </select>
          </div>
          <button type="button" class="btn-mo-outline bms-filter-reset-btn" onclick="resetBuildingFilters()" title="Đặt lại bộ lọc & tải lại danh sách">
            <i class="fa-solid fa-rotate-left"></i> Đặt lại
          </button>
        </div>
      </div>
      <span class="bms-filter-count bms-filter-count--12">Tổng cộng: <strong id="admin-buildings-total-count" class="bms-filter-count-val">0</strong> tòa nhà</span>
    </div>

    <div class="table-responsive">
      <table class="mo-table">
        <thead>
          <tr>
            <th>Tên Tòa Nhà / Mã</th>
            <th>Địa Chỉ / Khu Vực</th>
            <th>Phân Hạng</th>
            <th>Tổng Diện Tích</th>
            <th>Đơn Giá Niêm Yết</th>
            <th>Phát Hành</th>
            <th class="bms-th-right">Thao tác</th>
          </tr>
        </thead>
        <tbody id="admin-buildings-tbody">
          <!-- Rendered via JS admin-buildings.blade.php -->
        </tbody>
      </table>
    </div>

    <!-- Thanh phân trang danh sách tài nguyên mặt bằng tòa nhà -->
    <div id="admin-buildings-pagination" class="bms-pagination-bar">
      <!-- Dynamic Pagination Controls rendered by renderAdminBuildingPagination() -->
    </div>
  </div>
</div>
