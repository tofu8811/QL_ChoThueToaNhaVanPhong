@extends('layouts.bms-master')

@section('title', 'Quản Lý Danh Bạ Khách Thuê | Admin Portal')
@section('bms_tab', 'tab-admin-tenants')
@section('bms_role', 'admin')
@section('breadcrumb', 'Quản lý khách hàng thuê')

@section('sidebar')
  @include('components.sidebars.admin-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.tenants', ['bms_role' => 'admin'])
@endsection
