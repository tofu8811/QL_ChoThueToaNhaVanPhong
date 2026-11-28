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

  <!-- Auth Guard Client-Side Sync -->
  <script src="{{ asset('js/guards/tenant-guard.js') }}"></script>
</head>
<body style="margin: 0 !important; padding: 0 !important; background: #f8fafc; color: #1e293b;">
  <!-- Tenant Workspace Header -->
  <header style="background: #ffffff; border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 1200; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; height: 64px;">
      <div style="display: flex; align-items: center; gap: 12px;">
        <a href="{{ route('home') }}" style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: #0f172a;" title="Về trang chủ Cổng thông tin">
          <div style="width: 36px; height: 36px; border-radius: 9px; background: linear-gradient(135deg, #2563eb, #1d4ed8); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 16px;">
            <i class="fa-solid fa-building"></i>
          </div>
          <div>
            <span style="font-size: 18px; font-weight: 800; letter-spacing: -0.3px; color: #0f172a;">Office</span>
            <span style="font-size: 11px; font-weight: 700; color: #2563eb; background: #eff6ff; padding: 2px 7px; border-radius: 6px; margin-left: 6px; text-transform: uppercase;">Tenant</span>
          </div>
        </a>
      </div>

      <div style="display: flex; align-items: center; gap: 16px;">
        <a href="{{ route('home') }}" style="font-size: 13.5px; font-weight: 600; color: #64748b; text-decoration: none; display: flex; align-items: center; gap: 6px;">
          <i class="fa-solid fa-globe"></i> Cổng thông tin
        </a>
        <!-- Chuông thông báo đồng bộ cho Khách thuê -->
        @include('components.notification-bell')
        <div style="height: 20px; width: 1px; background: #cbd5e1;"></div>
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
