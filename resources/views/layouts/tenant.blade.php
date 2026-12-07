<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Cổng Khách Thuê Doanh Nghiệp | Tenant Portal')</title>
  @yield('meta')
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

  <!-- Google Fonts: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  
  <!-- FontAwesome Icons CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Portal & Tenant Stylesheet -->
  <link rel="stylesheet" href="{{ asset('css/core.css') }}">
  <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
  <link rel="stylesheet" href="{{ asset('css/bms.css') }}">
  @livewireStyles
  @stack('styles')
  @vite('resources/css/views-shared.css')

  <!-- Auth Guard Client-Side Sync -->
  <script src="{{ asset('js/guards/tenant-guard.js') }}"></script>
</head>
<body class="layout-body-reset layout-body-tenant">
  <!-- Tenant Workspace Header -->
  <header class="tenant-header">
    <div class="container tenant-header-inner">
      <div class="tenant-header-brand-wrap">
        <a href="{{ route('home') }}" class="tenant-header-brand-link" title="Về trang chủ Cổng thông tin">
          <div class="tenant-header-logo-box">
            <i class="fa-solid fa-building"></i>
          </div>
          <div>
            <span class="tenant-header-brand-name">Office</span>
            <span class="tenant-header-role-tag">Tenant</span>
          </div>
        </a>
      </div>

      <div class="tenant-header-actions">
        <a href="{{ route('home') }}" class="tenant-header-portal-link">
          <i class="fa-solid fa-globe"></i> Cổng thông tin
        </a>
        <!-- Chuông thông báo đồng bộ cho Khách thuê -->
        @include('components.notification-bell')
        <div class="tenant-header-divider"></div>
        @include('components.user-dropdown-menu')
      </div>
    </div>
  </header>

  @yield('content')

  <!-- Modals -->
  @include('partials.modals')

  <!-- Core JavaScript & API Modules -->
  @include('partials.scripts.bootstrap')
  <script src="{{ asset('js/core/main.js') }}"></script>
  <script src="{{ asset('js/core/validation.js') }}"></script>
  <script src="{{ asset('js/core/notifications.js') }}"></script>
  <script src="{{ asset('js/core/auth.js') }}"></script>
  <script src="{{ asset('js/core/shell.js') }}"></script>
  <script src="{{ asset('js/bms/tickets.js') }}"></script>
  <script src="{{ asset('js/bms/role-operations.js') }}"></script>
  <script src="{{ asset('js/core/realtime-notifications.js') }}"></script>
  <script src="{{ asset('js/core/init.js') }}"></script>

  @livewireScripts
  @stack('scripts')
</body>
</html>
