<!-- VIETOFFICE BMS - SIDEBAR CHUYÊN VIÊN KINH DOANH (SALES) -->
<aside class="filament-sidebar" id="bms-main-sidebar">
  <!-- Brand Header -->
  <div class="bms-brand-header">
    <a href="{{ route('sales.dashboard') }}" class="bms-brand-left" title="Về trang Hiệu suất Sales">
      <div class="bms-brand-icon bms-brand-icon--sales">
        <i class="fa-solid fa-chart-line"></i>
      </div>
      <div class="bms-brand-title">
        <span>Office</span>
      </div>
    </a>
    <div class="bms-brand-right">
      <span class="filament-badge-role filament-badge-role--sales">Sales Rep</span>
      <button type="button" class="bms-sidebar-close-btn" onclick="closeBmsMobileSidebar()" title="Đóng menu">&times;</button>
    </div>
  </div>

  <!-- Section: PHÂN HỆ KINH DOANH & CRM -->
  <div class="filament-nav-section bms-nav-section-top">
    <div class="filament-section-heading">KINH DOANH & CRM</div>

    <a href="{{ route('sales.dashboard') }}" class="filament-link {{ request()->routeIs('sales.dashboard') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-chart-pie"></i>
        <span>Báo cáo hiệu suất cá nhân</span>
      </div>
    </a>

    <a href="{{ route('sales.leads') }}" class="filament-link {{ request()->routeIs('sales.leads') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-filter-circle-dollar"></i>
        <span>Quản lý Leads Khách hàng</span>
      </div>
      <span id="sidebar-badge-leads" class="filament-nav-badge filament-nav-badge--amber-soft">{{ $activeLeadsCount ?? (count($leads ?? []) ?: 3) }}</span>
    </a>

    <a href="{{ route('sales.quotes') }}" class="filament-link {{ request()->routeIs('sales.quotes') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-calculator"></i>
        <span>Lập Báo giá & Thư ngỏ (LOI)</span>
      </div>
    </a>

    <a href="{{ route('sales.contracts') }}" class="filament-link {{ request()->routeIs('sales.contracts') || request()->routeIs('admin.contracts') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-file-signature"></i>
        <span>Hợp đồng & Lập HĐ dự thảo</span>
      </div>
      <span id="sidebar-badge-contracts" data-hide-zero="1" class="filament-nav-badge filament-nav-badge--amber" style="{{ ($stats['pending_contracts'] ?? 0) > 0 ? '' : 'display:none;' }}" title="{{ $stats['pending_contracts'] ?? 0 }} hợp đồng mới chờ xử lý">{{ $stats['pending_contracts'] ?? 0 }}</span>
    </a>

    <a href="{{ route('sales.available-units') }}" class="filament-link {{ request()->routeIs('sales.available-units') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-city"></i>
        <span>Mặt bằng trống chào thuê</span>
      </div>
      <span id="sidebar-badge-units" data-hide-zero="1" class="filament-nav-badge filament-nav-badge--slate" style="{{ ($stats['available_units'] ?? 0) > 0 ? '' : 'display:none;' }}">{{ $stats['available_units'] ?? 0 }}</span>
    </a>
  </div>

  <!-- Sidebar Bottom Action -->
  <div class="bms-sidebar-footer">
    <a href="{{ route('home') }}" class="btn-mo-outline bms-sidebar-back-btn">
      <i class="fa-solid fa-arrow-left"></i> Về Cổng Thông Tin
    </a>
  </div>
</aside>
