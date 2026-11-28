@extends('layouts.bms-master')

@section('title', 'Hợp Đồng & Lịch Trình Thanh Toán Tiền Thuê | Kế Toán')
@section('bms_tab', 'tab-admin-contracts')
@section('bms_role', 'accountant')
@section('breadcrumb', 'Hợp đồng & Lịch thanh toán tiền thuê')

@section('sidebar')
  @include('components.sidebars.accountant-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.contracts')
@endsection
