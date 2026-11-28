@extends('layouts.bms-master')

@section('title', 'Chỉ Số Tiêu Thụ Điện Nước & Dịch Vụ | Ban Quản Lý (PM)')
@section('bms_tab', 'tab-admin-billing')
@section('bms_role', 'pm')
@section('breadcrumb', 'Chỉ số điện nước & Dịch vụ tòa nhà')

@section('sidebar')
  @include('components.sidebars.pm-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.billing')
@endsection
