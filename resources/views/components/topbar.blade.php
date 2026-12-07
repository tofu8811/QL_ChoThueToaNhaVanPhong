<!-- Topbar (Breadcrumb động bên trái + Tìm kiếm + Thông báo + Hồ sơ User bên phải) -->
<header class="filament-topbar">
  <div class="bms-topbar-left">
    <!-- Nút Hamburger Menu Sidebar trên màn hình nhỏ -->
    <button type="button" class="bms-mobile-menu-btn" onclick="toggleBmsMobileSidebar()" title="Mở danh mục điều hướng (Sidebar)">
      <i class="fa-solid fa-bars"></i>
    </button>
    <a href="{{ route('home') }}" class="bms-topbar-home-link" title="Về trang chủ Portal">Cổng thông tin</a>
    <i class="fa-solid fa-chevron-right bms-topbar-sep"></i>
    <span class="bms-bc-current" id="topbar-current-breadcrumb">@yield('breadcrumb', 'Tổng quan hệ thống')</span>
  </div>

  <div class="filament-topbar-actions">
    <!-- Ô tìm kiếm nhanh đồng bộ toàn cục trên Topbar -->
    <div class="bms-topbar-search-wrapper" id="bms-topbar-search-wrapper">
      <div class="filament-search-mock bms-topbar-search-box">
        <i class="fa-solid fa-magnifying-glass bms-topbar-search-icon"></i>
        <input type="text" id="bms-topbar-search-input" class="bms-topbar-search-input" placeholder="Tìm tòa nhà, khách thuê, HĐ, ticket..." oninput="toggleSearchClearBtn(this); handleTopbarQuickSearch(this.value)" onfocus="if(this.value.trim()) handleTopbarQuickSearch(this.value)">
        <button type="button" class="bms-search-clear-btn" id="btn-clear-topbar-search" onclick="handleClearSearchInput('bms-topbar-search-input', () => handleTopbarQuickSearch(''))" title="Xóa tìm kiếm">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <!-- Dropdown kết quả tìm kiếm nhanh toàn cục -->
      <div id="bms-topbar-search-results" class="bms-topbar-search-results" style="display:none;"></div>
    </div>

    <!-- Nút chuông & Trung tâm Thông báo Vận hành (Shared Bell Component) -->
    @include('components.notification-bell')

    <!-- Thông tin tài khoản đang đăng nhập & Dropdown Menu -->
    <div id="admin-user-box" class="bms-admin-user-box">
      <div class="filament-user-pill bms-admin-user-pill" id="admin-user-profile-trigger" onclick="toggleAdminUserDropdown(event)" title="Tài khoản & Thiết lập">
        <div class="filament-avatar bms-admin-avatar" id="filament-user-avatar">{{ $avatarInitial ?? 'US' }}</div>
        <div class="bms-admin-user-meta">
          <div class="bms-admin-user-name" id="filament-user-name">{{ $currentUserName ?? 'Người Dùng Hệ Thống' }}</div>
          <div class="bms-admin-user-sub" id="filament-user-sub">{{ $currentUserSub ?? 'Phân hệ quản trị' }}</div>
        </div>
        <i class="fa-solid fa-chevron-down admin-user-dropdown-caret bms-admin-user-caret" id="admin-user-caret"></i>
      </div>

      <!-- Admin User Dropdown Menu -->
      <div id="admin-user-dropdown-menu" class="user-nav-dropdown bms-admin-dropdown">
        <div class="user-dropdown-header">
          <div class="bms-admin-dropdown-name" id="admin-dropdown-full-name">{{ $currentUserName ?? 'Người Dùng' }}</div>
          <div class="bms-admin-dropdown-email" style="display:none;" id="admin-dropdown-email"></div>
          <div class="bms-admin-dropdown-role-wrap"><span class="badge-role-pill" id="admin-dropdown-role-badge">{{ strtoupper($currentUserRoleLabel ?? 'USER') }}</span></div>
        </div>
        <div class="user-dropdown-divider"></div>
        <a href="#" class="user-dropdown-item" onclick="openProfileModal('tab-profile-password'); closeAdminUserDropdown(); return false;">
          <i class="fa-solid fa-key dropdown-icon--amber"></i> Đổi Mật Khẩu Cá Nhân
        </a>
        <div class="user-dropdown-divider"></div>
        <a href="{{ route('web.logout') }}" class="user-dropdown-item text-danger" onclick="event.preventDefault(); handleAdminLogout();">
          <i class="fa-solid fa-arrow-right-from-bracket dropdown-icon--danger"></i> Đăng Xuất (Thoát)
        </a>
        <form id="web-logout-form" action="{{ route('web.logout') }}" method="POST" style="display:none;">
          @csrf
          <input type="hidden" name="auth_token" id="web-logout-token" value="">
        </form>
      </div>
    </div>
  </div>
</header>
