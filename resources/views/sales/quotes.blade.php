@extends('layouts.bms-master')

@section('title', 'Lập Báo Giá & Thư Ngỏ Thuê (LOI) | Chuyên Viên Sales')
@section('bms_tab', 'tab-sales-quotes')
@section('bms_role', 'sales')
@section('breadcrumb', 'Lập báo giá & Thư ngỏ (LOI)')

@section('sidebar')
  @include('components.sidebars.sales-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.sales')
@endsection
