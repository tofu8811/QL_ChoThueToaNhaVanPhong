@extends('layouts.bms-master')

@section('title', 'Báo Cáo Doanh Thu & Công Nợ Tổng Quan | Admin Portal')
@section('bms_tab', 'tab-admin-billing')
@section('bms_role', 'admin')
@section('breadcrumb', 'Báo cáo Doanh thu & Công nợ')

@section('sidebar')
  @include('components.sidebars.admin-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.admin-billing')
@endsection
