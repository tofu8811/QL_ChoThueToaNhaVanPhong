<!-- TAB 3: ADMIN TICKETS & BẢO TRÌ (Ban quản lý xử lý yêu cầu khách thuê - Module 4) -->
<div id="tab-admin-tickets" class="filament-tab-pane" style="display:none;">
  <div class="filament-page-header bms-page-header">
    <div>
      <h1 class="filament-page-title bms-page-title">Quản Lý Bảo Trì & Điều Phối Ticket Kỹ Thuật</h1>
      <p class="bms-page-subtitle">Tiếp nhận yêu cầu sửa chữa từ khách thuê, phân công kỹ thuật viên BQL xử lý và nghiệm thu chất lượng vận hành.</p>
    </div>
    <div class="bms-header-actions">
      <button class="btn-mo-outline bms-btn-white" onclick="loadTicketsList('admin')">
        <i class="fa-solid fa-arrows-rotate"></i> Làm mới
      </button>
      <button class="btn-mo-primary bms-btn-primary" onclick="window.print()">
        <i class="fa-solid fa-print"></i> In phiếu kỹ thuật
      </button>
    </div>
  </div>

  <!-- Thanh lọc Ticket BQL (Endpoint 57) -->
  <div class="filament-card bms-filter-card--sm">
    <div class="bms-filter-row--simple">
      <div class="bms-search-wrap--300">
        <i class="fa-solid fa-magnifying-glass bms-search-icon"></i>
        <input type="text" id="ticket-filter-keyword" class="filament-input-sm bms-search-input" placeholder="Tìm theo mã ticket, tiêu đề, phòng, tòa nhà, công ty..." oninput="toggleSearchClearBtn(this)" onkeyup="if(event.key==='Enter') loadTicketsList('admin')">
        <button type="button" class="bms-search-clear-btn" id="btn-clear-ticket-search" onclick="handleClearSearchInput('ticket-filter-keyword', () => loadTicketsList('admin'))" title="Xóa tìm kiếm">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <div>
        <select id="ticket-filter-status" class="filament-input-sm bms-filter-select bms-filter-select--170" onchange="loadTicketsList('admin')">
          <option value="">Tất cả Trạng thái</option>
          <option value="OPEN">Mới tiếp nhận (OPEN)</option>
          <option value="IN_PROGRESS">Đang xử lý (IN_PROGRESS)</option>
          <option value="ON_HOLD">Tạm hoãn (ON_HOLD)</option>
          <option value="RESOLVED">Chờ nghiệm thu (RESOLVED)</option>
          <option value="CLOSED">Hoàn tất (CLOSED)</option>
        </select>
      </div>
      <div>
        <select id="ticket-filter-priority" class="filament-input-sm bms-filter-select bms-filter-select--160" onchange="loadTicketsList('admin')">
          <option value="">Tất cả Mức ưu tiên</option>
          <option value="URGENT">Khẩn cấp</option>
          <option value="HIGH">Cao</option>
          <option value="NORMAL">Bình thường</option>
          <option value="LOW">Thấp</option>
        </select>
      </div>
      <button type="button" class="btn-mo-primary bms-search-btn" onclick="loadTicketsList('admin')">
        <i class="fa-solid fa-filter"></i> Lọc Ticket
      </button>
      <button type="button" class="btn-mo-outline bms-filter-reset-btn" onclick="resetTicketFilters('admin')" title="Đặt lại bộ lọc & tải lại danh sách">
        <i class="fa-solid fa-rotate-left"></i> Đặt lại
      </button>
    </div>
  </div>

  <div class="filament-card">
    <div class="table-responsive">
      <table class="mo-table">
        <thead>
          <tr>
            <th>Mã Ticket</th>
            <th>Khách Thuê / Doanh Nghiệp</th>
            <th>Tòa Nhà & Vị Trí</th>
            <th>Nội Dung Yêu Cầu</th>
            <th>Mức Ưu Tiên</th>
            <th>Kỹ Thuật Viên</th>
            <th>Trạng Thái</th>
            <th class="bms-th-right">Hành Động</th>
          </tr>
        </thead>
        <tbody id="admin-tickets-tbody">
          <!-- Rendered via JS -->
        </tbody>
      </table>
    </div>
  </div>
</div>
