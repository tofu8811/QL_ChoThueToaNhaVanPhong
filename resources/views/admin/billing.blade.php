@extends('layouts.bms-master')

@section('title', 'Kế Toán & Quản Lý Công Nợ Tòa Nhà | Admin Portal')
@section('bms_tab', 'tab-admin-billing')
@section('bms_role', 'admin')
@section('breadcrumb', 'Kế toán & Công nợ tòa nhà')

@section('sidebar')
  @include('components.sidebars.admin-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.billing')
@endsection
