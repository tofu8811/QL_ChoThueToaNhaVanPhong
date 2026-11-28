@extends('layouts.bms-master')

@section('title', 'Xử Lý Sự Cố Kỹ Thuật & Thi Công Ngoài Giờ | Ban Quản Lý (PM)')
@section('bms_tab', 'tab-admin-tickets')
@section('bms_role', 'pm')
@section('breadcrumb', 'Tiếp nhận & Xử lý Ticket sự cố')

@section('sidebar')
  @include('components.sidebars.pm-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.tickets')
@endsection
