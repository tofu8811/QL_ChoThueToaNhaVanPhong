<!-- VIETOFFICE BMS - SIDEBAR BAN QUẢN LÝ (PROPERTY MANAGER - PM) -->
<aside class="filament-sidebar" id="bms-main-sidebar">
  <!-- Brand Header -->
  <div class="bms-brand-header">
    <a href="{{ route('pm.dashboard') }}" class="bms-brand-left" title="Về trang Tổng quan Ban Quản Lý">
      <div class="bms-brand-icon bms-brand-icon--pm">
        <i class="fa-solid fa-city"></i>
      </div>
      <div class="bms-brand-title">
        <span>Office</span>
      </div>
    </a>
    <div class="bms-brand-right">
      <span class="filament-badge-role filament-badge-role--pm">Ban Quản Lý</span>
      <button type="button" class="bms-sidebar-close-btn" onclick="closeBmsMobileSidebar()" title="Đóng menu">&times;</button>
    </div>
  </div>

  <!-- Section: BAN QUẢN LÝ TÒA NHÀ & VẬN HÀNH KỸ THUẬT -->
  <div class="filament-nav-section bms-nav-section-top">
    <div class="filament-section-heading">VẬN HÀNH & KỸ THUẬT</div>

    <a href="{{ route('pm.dashboard') }}" class="filament-link {{ request()->routeIs('pm.dashboard') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-chart-pie"></i>
        <span>Tổng quan vận hành</span>
      </div>
    </a>

    <a href="{{ route('pm.buildings') }}" class="filament-link {{ request()->routeIs('pm.buildings') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-building"></i>
        <span>Tài nguyên mặt bằng</span>
      </div>
      <span id="sidebar-badge-buildings" class="filament-nav-badge filament-nav-badge--slate">{{ $assignedBuildingsCount ?? ($stats['total_buildings'] ?? 1) }}</span>
    </a>

    <a href="{{ route('pm.contracts') }}" class="filament-link {{ request()->routeIs('pm.contracts') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-file-signature"></i>
        <span>Duyệt Hợp đồng & Bàn giao</span>
      </div>
      <span id="sidebar-badge-contracts" data-hide-zero="1" class="filament-nav-badge filament-nav-badge--amber" style="{{ ($stats['pending_contracts'] ?? 0) > 0 ? '' : 'display:none;' }}" title="{{ $stats['pending_contracts'] ?? 0 }} hợp đồng mới chờ xử lý">{{ $stats['pending_contracts'] ?? 0 }}</span>
    </a>

    <a href="{{ route('pm.tickets') }}" class="filament-link {{ request()->routeIs('pm.tickets') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-screwdriver-wrench"></i>
        <span>Sự cố kỹ thuật & Thi công</span>
      </div>
      <span id="sidebar-badge-tickets" class="filament-nav-badge filament-nav-badge--danger">{{ $stats['open_tickets'] ?? 1 }}</span>
    </a>

    {{-- Ẩn chức năng Chỉ số Điện Nước & Dịch vụ trên sidebar PM
    <a href="{{ route('pm.utilities') }}" class="filament-link {{ request()->routeIs('pm.utilities') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-bolt"></i>
        <span>Chỉ số Điện Nước & Dịch vụ</span>
      </div>
      <span id="sidebar-badge-billing" data-hide-zero="1" class="filament-nav-badge filament-nav-badge--sky-strong" style="{{ ($stats['pending_debit_notes'] ?? 0) > 0 ? '' : 'display:none;' }}">{{ $stats['pending_debit_notes'] ?? 0 }}</span>
    </a>
    --}}
  </div>

  <!-- Sidebar Bottom Action -->
  <div class="bms-sidebar-footer">
    <a href="{{ route('home') }}" class="btn-mo-outline bms-sidebar-back-btn">
      <i class="fa-solid fa-arrow-left"></i> Về Cổng Thông Tin
    </a>
  </div>
</aside>
