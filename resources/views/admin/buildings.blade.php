@extends('layouts.bms-master')

@section('title', 'Quản Lý Tài Nguyên Mặt Bằng Tòa Nhà | Admin Portal')
@section('bms_tab', 'tab-admin-buildings')
@section('bms_role', 'admin')
@section('breadcrumb', 'Quản lý tài nguyên mặt bằng tòa nhà')

@section('sidebar')
  @include('components.sidebars.admin-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.buildings')
@endsection
