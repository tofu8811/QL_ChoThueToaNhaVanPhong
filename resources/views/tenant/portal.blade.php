@extends('layouts.tenant')

@section('title', 'Cổng Khách Thuê Doanh Nghiệp | Tenant Portal')

@section('meta')
  <meta name="description" content="Cổng thông tin tự phục vụ dành cho doanh nghiệp thuê văn phòng: theo dõi hợp đồng, xem chi tiết mặt bằng, nhận thông báo cước phí và tra cứu công nợ.">
@endsection

@section('content')
  <main class="page-section active tenant-portal-main">
    <div class="container">
      <div class="mo-breadcrumbs tenant-breadcrumbs">
        <a href="{{ route('home') }}" class="tenant-breadcrumb-home"><i class="fa-solid fa-globe"></i> Trang chủ</a>
        <i class="fa-solid fa-chevron-right mo-breadcrumb-sep--muted"></i>
        <span class="tenant-breadcrumb-current">Cổng khách thuê (Tenant Workspace)</span>
      </div>

      <!-- Nhúng Livewire 3 TenantPortalWorkspace Component -->
      <livewire:tenant-portal-workspace :tenant-id="$tenantId ?? request('tenant_id')" />
    </div>
  </main>
@endsection
