@extends('layouts.bms-master')

@section('title', 'Báo Cáo Hiệu Suất Kinh Doanh Cá Nhân | Chuyên Viên Sales')
@section('bms_tab', 'tab-sales-performance')
@section('bms_role', 'sales')
@section('breadcrumb', 'Báo cáo hiệu suất kinh doanh cá nhân')

@section('sidebar')
  @include('components.sidebars.sales-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.sales')
@endsection
