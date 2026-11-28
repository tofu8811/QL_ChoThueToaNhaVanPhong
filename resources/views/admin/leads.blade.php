@extends('layouts.bms-master')

@section('title', 'Quản Lý Leads & Điều Phối Khách Hàng CRM | Admin Portal')
@section('bms_tab', 'tab-sales-leads')
@section('bms_role', 'admin')
@section('bms_loader', 'leads')
@section('breadcrumb', 'Quản lý Leads Khách hàng & Pipeline CRM')

@section('sidebar')
  @include('components.sidebars.admin-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.sales', ['bms_role' => 'admin'])
@endsection
