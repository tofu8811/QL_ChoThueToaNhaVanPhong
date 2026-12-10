@extends('layouts.admin')

@section('content')
<div id="admin-wrapper" class="bms-admin-wrapper" data-bms-tab="@yield('bms_tab')" data-bms-role="@yield('bms_role')" data-bms-is-sales="@yield('bms_is_sales', '0')" data-bms-push="@yield('bms_push', '0')" data-bms-nav-link="@yield('bms_nav_link', '0')" data-bms-sync-storage="@yield('bms_sync_storage', '0')" data-bms-loader="@yield('bms_loader')">
  <div class="filament-shell">
    @yield('sidebar')
    <!-- Backdrop làm mờ khi mở mobile sidebar -->
    <div id="bms-sidebar-backdrop" class="bms-sidebar-backdrop" onclick="closeBmsMobileSidebar()"></div>

    <div class="filament-main">
      @include('components.topbar')

      <div class="filament-body bms-filament-body">
        @if(session('warning'))
          <div class="bms-session-alert bms-session-alert--warning">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <span>{{ session('warning') }}</span>
          </div>
        @endif

        @if(session('info'))
          <div class="bms-session-alert bms-session-alert--info">
            <i class="fa-solid fa-circle-info"></i>
            <span>{{ session('info') }}</span>
          </div>
        @endif

        @yield('portal-content')
      </div>
    </div>
  </div>
</div>
@endsection
