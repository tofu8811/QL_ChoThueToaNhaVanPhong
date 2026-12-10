<!-- TAB ADMIN: QUẢN LÝ KHÁCH THUÊ DOANH NGHIỆP (RESTFUL API - MODULE 3) -->
<div id="tab-admin-tenants" class="filament-tab-pane" style="display:none;">
  <div class="filament-page-header bms-page-header">
    <div>
      <h1 class="filament-page-title bms-page-title">Quản Lý Hồ Sơ Doanh Nghiệp Khách Thuê</h1>
      <p class="bms-page-subtitle">Quản lý thông tin pháp nhân, mã số thuế, người đại diện pháp luật và giấy phép đăng ký kinh doanh của khách thuê.</p>
    </div>
    <div class="bms-header-actions">
      <button class="btn-mo-outline bms-btn-white" onclick="loadTenantsList()">
        <i class="fa-solid fa-arrows-rotate"></i> Làm mới
      </button>
      @if(!request()->is('admin*') && ($bms_role ?? '') !== 'admin' && ($currentUserRoleLabel ?? '') !== 'ADMIN')
      <button class="btn-mo-primary bms-btn-primary" onclick="openCreateTenantModal()">
        <i class="fa-solid fa-plus"></i> Thêm khách thuê mới
      </button>
      @endif
    </div>
  </div>

  <!-- Bộ lọc nhanh & Tìm kiếm MST -->
  <div class="filament-card bms-filter-card">
    <div class="bms-filter-row">
      <div class="bms-search-group">
        <div class="bms-search-wrap">
          <i class="fa-solid fa-magnifying-glass bms-search-icon"></i>
          <input type="text" id="tenant-search-input" class="filament-input-sm bms-search-input" placeholder="Tìm kiếm theo Mã số thuế (MST), Tên công ty, Đại diện..." oninput="toggleSearchClearBtn(this)" onkeydown="if(event.key==='Enter'){ event.preventDefault(); doTenantSearch(); }">
          <button type="button" class="bms-search-clear-btn" id="btn-clear-tenant-search" onclick="handleClearSearchInput('tenant-search-input', doTenantSearch)" title="Xóa tìm kiếm">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <button type="button" class="btn-mo-primary bms-search-btn" onclick="doTenantSearch()">
          <i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm
        </button>
      </div>
      <div class="bms-filter-controls">
        <div class="bms-filter-select-group">
          <label for="tenant-status-select" class="bms-filter-label">Trạng thái:</label>
          <select id="tenant-status-select" class="filament-input-sm bms-filter-select" onchange="handleTenantStatusFilter(this.value)">
            <option value="ALL">-- Tất cả trạng thái --</option>
            <option value="ACTIVE">Đang hoạt động (ACTIVE)</option>
            <option value="LOCKED">Tạm khóa / Ngừng hoạt động (LOCKED)</option>
          </select>
        </div>
        <button type="button" class="btn-mo-outline bms-filter-reset-btn" onclick="resetTenantFilters()" title="Đặt lại bộ lọc & hiển thị toàn bộ Khách thuê">
          <i class="fa-solid fa-rotate-left"></i> Đặt lại
        </button>
        <span class="bms-filter-count">Tổng cộng: <strong id="admin-tenants-count" class="bms-filter-count-val">0</strong> doanh nghiệp</span>
      </div>
    </div>
  </div>

  <!-- Bảng dữ liệu Khách thuê -->
  <div class="filament-card">
    <div class="table-responsive">
      <table class="mo-table">
        <thead>
          <tr>
            <th>Mã Doanh Nghiệp</th>
            <th>Tên Công Ty / MST</th>
            <th>Đại Diện / Liên Hệ</th>
            <th>Địa Chỉ ĐKKD</th>
            <th>Trạng Thái</th>
            <th>Hồ Sơ GPKD</th>
            <th class="bms-th-right">Thao Tác</th>
          </tr>
        </thead>
        <tbody id="admin-tenants-tbody">
          <!-- Rendered via JS tenants.blade.php -->
        </tbody>
      </table>
    </div>
  </div>
</div>
