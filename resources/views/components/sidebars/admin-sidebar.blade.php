<!-- VIETOFFICE BMS - SIDEBAR ADMIN -->
<aside class="filament-sidebar" id="bms-main-sidebar">
  <!-- Brand Header -->
  <div class="bms-brand-header">
    <a href="{{ route('admin.dashboard') }}" class="bms-brand-left" title="Về trang Tổng quan Admin">
      <div class="bms-brand-icon">
        <i class="fa-solid fa-building-shield"></i>
      </div>
      <div class="bms-brand-title">
        <span>Office</span>
      </div>
    </a>
    <div class="bms-brand-right">
      <span class="filament-badge-role filament-badge-role--admin">{{ $roleBadge ?? 'Admin' }}</span>
      <button type="button" class="bms-sidebar-close-btn" onclick="closeBmsMobileSidebar()" title="Đóng menu">&times;</button>
    </div>
  </div>

  <!-- Section 1: QUẢN TRỊ & VẬN HÀNH TOÀN CÔNG TY -->
  <div class="filament-nav-section bms-nav-section-top">
    <div class="filament-section-heading">QUẢN TRỊ VẬN HÀNH</div>

    <a href="{{ route('admin.dashboard') }}" class="filament-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-chart-pie"></i>
        <span>Tổng quan hệ thống</span>
      </div>
    </a>

    <a href="{{ route('admin.buildings') }}" class="filament-link {{ request()->routeIs('admin.buildings') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-building"></i>
        <span>Tài nguyên mặt bằng</span>
      </div>
      <span id="sidebar-badge-buildings" class="filament-nav-badge filament-nav-badge--slate">{{ $stats['total_buildings'] ?? 22 }}</span>
    </a>

    <a href="{{ route('admin.leads') }}" class="filament-link {{ request()->routeIs('admin.leads') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-filter-circle-dollar"></i>
        <span>Quản lý Leads CRM</span>
      </div>
      <span id="sidebar-badge-leads" data-hide-zero="1" class="filament-nav-badge filament-nav-badge--amber" style="{{ ($stats['pending_leads'] ?? 0) > 0 ? '' : 'display:none;' }}" title="{{ $stats['pending_leads'] ?? 0 }} leads đang chờ phân bổ">{{ $stats['pending_leads'] ?? 0 }}</span>
    </a>

    <a href="{{ route('admin.tenants') }}" class="filament-link {{ request()->routeIs('admin.tenants') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-building-user"></i>
        <span>Quản lý khách thuê</span>
      </div>
      <span id="sidebar-badge-tenants" class="filament-nav-badge filament-nav-badge--sky">{{ $stats['total_tenants'] ?? 10 }}</span>
    </a>

    <a href="{{ route('admin.billing') }}" class="filament-link {{ request()->routeIs('admin.billing') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-file-invoice-dollar"></i>
        <span>Doanh thu & Công nợ</span>
      </div>
    </a>
  </div>

  <!-- Section 2: HỆ THỐNG & CÀI ĐẶT -->
  <div class="filament-nav-section bms-nav-section-sub">
    <div class="filament-section-heading">HỆ THỐNG & CÀI ĐẶT</div>
    <a href="{{ route('admin.staff') }}" class="filament-link {{ request()->routeIs('admin.staff') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-sliders"></i>
        <span>Nhân sự & Phân quyền</span>
      </div>
    </a>
    <a href="{{ route('admin.mail-settings') }}" class="filament-link {{ request()->routeIs('admin.mail-settings') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-envelope-open-text"></i>
        <span>Thiết lập Email</span>
      </div>
    </a>
  </div>

  <!-- Sidebar Bottom Action -->
  <div class="bms-sidebar-footer">
    <a href="{{ route('home') }}" class="btn-mo-outline bms-sidebar-back-btn">
      <i class="fa-solid fa-arrow-left"></i> Về Cổng Thông Tin
    </a>
  </div>
</aside>
