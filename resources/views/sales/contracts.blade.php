@extends('layouts.bms-master')

@section('title', 'Hợp Đồng & Lập HĐ Dự Thảo | Chuyên Viên Sales')
@section('bms_tab', 'tab-admin-contracts')
@section('bms_role', 'sales')
@section('bms_is_sales', '1')
@section('bms_sync_storage', '1')
@section('bms_nav_link', '1')
@section('bms_loader', 'contracts')
@section('breadcrumb', 'Hợp đồng & Lập HĐ dự thảo')

@section('sidebar')
  @include('components.sidebars.sales-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.contracts')
@endsection
