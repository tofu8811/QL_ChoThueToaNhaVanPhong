<!-- VIETOFFICE BMS - SIDEBAR KẾ TOÁN & TÀI CHÍNH TÒA NHÀ -->
<aside class="filament-sidebar" id="bms-main-sidebar">
  <!-- Brand Header -->
  <div class="bms-brand-header">
    <a href="{{ route('accountant.dashboard') }}" class="bms-brand-left" title="Về trang Tổng quan Kế toán">
      <div class="bms-brand-icon bms-brand-icon--accountant">
        <i class="fa-solid fa-file-invoice-dollar"></i>
      </div>
      <div class="bms-brand-title">
        <span>Office</span>
      </div>
    </a>
    <div class="bms-brand-right">
      <span class="filament-badge-role filament-badge-role--accountant">Kế Toán</span>
      <button type="button" class="bms-sidebar-close-btn" onclick="closeBmsMobileSidebar()" title="Đóng menu">&times;</button>
    </div>
  </div>

  <!-- Section: PHÂN HỆ TÀI CHÍNH & CÔNG NỢ -->
  <div class="filament-nav-section bms-nav-section-top">
    <div class="filament-section-heading">TÀI CHÍNH & CÔNG NỢ</div>

    <a href="{{ route('accountant.dashboard') }}" class="filament-link {{ request()->routeIs('accountant.dashboard') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-chart-pie"></i>
        <span>Tổng quan công nợ</span>
      </div>
    </a>

    <a href="{{ route('accountant.billing') }}" class="filament-link {{ request()->routeIs('accountant.billing') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-file-invoice"></i>
        <span>Thông báo cước (Debit Notes)</span>
      </div>
      <span id="sidebar-badge-billing" data-hide-zero="1" class="filament-nav-badge filament-nav-badge--amber" style="{{ ($stats['pending_debit_notes'] ?? 0) > 0 ? '' : 'display:none;' }}">{{ $stats['pending_debit_notes'] ?? 0 }}</span>
    </a>

    <a href="{{ route('accountant.contracts') }}" class="filament-link {{ request()->routeIs('accountant.contracts') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-file-contract"></i>
        <span>Hợp đồng & Bảng kê thanh toán</span>
      </div>
    </a>

    <a href="{{ route('accountant.tenants') }}" class="filament-link {{ request()->routeIs('accountant.tenants') ? 'active' : '' }}">
      <div class="filament-link-content">
        <i class="fa-solid fa-building-user"></i>
        <span>Sổ danh bạ khách thuê</span>
      </div>
      <span id="sidebar-badge-tenants" class="filament-nav-badge filament-nav-badge--sky">{{ $stats['total_tenants'] ?? 10 }}</span>
    </a>
  </div>

  <!-- Sidebar Bottom Action -->
  <div class="bms-sidebar-footer">
    <a href="{{ route('home') }}" class="btn-mo-outline bms-sidebar-back-btn">
      <i class="fa-solid fa-arrow-left"></i> Về Cổng Thông Tin
    </a>
  </div>
</aside>
