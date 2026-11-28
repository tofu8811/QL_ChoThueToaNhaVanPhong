<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Quản Trị Vận Hành Tòa Nhà | Office BMS')</title>
  @yield('meta')
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

  <!-- Google Fonts: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  
  <!-- FontAwesome Icons CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- BMS & Portal Stylesheet -->
  <link rel="stylesheet" href="{{ asset('css/core.css') }}">
  <link rel="stylesheet" href="{{ asset('css/bms.css') }}">
  <link rel="stylesheet" href="{{ asset('css/bms-roles.css') }}">
  @livewireStyles
  @stack('styles')
  @vite('resources/js/app.js')

  <!-- Auth Guard Client-Side Sync -->
  <script src="{{ asset('js/guards/admin-guard.js') }}"></script>
</head>
<body style="margin: 0 !important; padding: 0 !important; background: #0f172a; color: #1e293b;">
  @yield('content')

  <!-- Modals Quản trị BMS -->
  @include('partials.modals')

  <!-- Core JavaScript & API Modules -->
  @include('partials.scripts.bootstrap')
  <script src="{{ asset('js/core/main.js') }}"></script>
  <script src="{{ asset('js/core/validation.js') }}"></script>
  <script src="{{ asset('js/core/notifications.js') }}"></script>
  <script src="{{ asset('js/core/auth.js') }}"></script>
  <script src="{{ asset('js/core/shell.js') }}"></script>
  <script src="{{ asset('js/bms/tickets.js') }}"></script>
  <script src="{{ asset('js/bms/staff.js') }}"></script>
  <script src="{{ asset('js/bms/assignments.js') }}"></script>
  <script src="{{ asset('js/bms/admin-buildings.js') }}"></script>
  <script src="{{ asset('js/bms/crm-leads.js') }}?v={{ filemtime(public_path('js/bms/crm-leads.js')) }}"></script>
  <script src="{{ asset('js/bms/tenants.js') }}?v={{ filemtime(public_path('js/bms/tenants.js')) }}"></script>
  <script src="{{ asset('js/bms/contracts.js') }}"></script>
  <script src="{{ asset('js/bms/mail-settings.js') }}"></script>
  <script src="{{ asset('js/bms/role-operations.js') }}"></script>
  <script src="{{ asset('js/core/realtime-notifications.js') }}"></script>
  <script src="{{ asset('js/core/init.js') }}"></script>
  <script src="{{ asset('js/bms/page-init.js') }}"></script>

  @livewireScripts
  @stack('scripts')
</body>
</html>
