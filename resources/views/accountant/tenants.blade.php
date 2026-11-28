@extends('layouts.bms-master')

@section('title', 'Sổ Danh Bạ Khách Thuê Doanh Nghiệp | Kế Toán')
@section('bms_tab', 'tab-admin-tenants')
@section('bms_role', 'accountant')
@section('breadcrumb', 'Sổ danh bạ khách thuê doanh nghiệp')

@section('sidebar')
  @include('components.sidebars.accountant-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.tenants')
@endsection
