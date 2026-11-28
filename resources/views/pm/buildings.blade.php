@extends('layouts.bms-master')

@section('title', 'Tài Nguyên Mặt Bằng Tòa Nhà Phụ Trách | Ban Quản Lý (PM)')
@section('bms_tab', 'tab-admin-buildings')
@section('bms_role', 'pm')
@section('breadcrumb', 'Mặt bằng các tòa nhà phụ trách')

@section('sidebar')
  @include('components.sidebars.pm-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.buildings')
@endsection
