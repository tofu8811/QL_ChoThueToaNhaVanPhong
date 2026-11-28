@extends('layouts.bms-master')

@section('title', 'Quản Lý Leads Khách Hàng & Pipeline CRM | Chuyên Viên Sales')
@section('bms_tab', 'tab-sales-leads')
@section('bms_role', 'sales')
@section('bms_loader', 'leads')
@section('breadcrumb', 'Quản lý Leads Khách hàng & Pipeline CRM')

@section('sidebar')
  @include('components.sidebars.sales-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.sales')
@endsection
