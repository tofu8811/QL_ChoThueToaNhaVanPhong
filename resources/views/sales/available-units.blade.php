@extends('layouts.bms-master')

@section('title', 'Danh Mục Mặt Bằng Trống Chào Thuê | Chuyên Viên Sales')
@section('bms_tab', 'tab-admin-buildings')
@section('bms_role', 'sales')
@section('breadcrumb', 'Danh mục mặt bằng trống chào thuê')

@section('sidebar')
  @include('components.sidebars.sales-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.buildings')
@endsection
