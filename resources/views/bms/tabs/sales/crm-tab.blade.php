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

