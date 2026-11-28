@extends('layouts.bms-master')

@section('title', 'Tổng Quan Tài Chính & Công Nợ Tòa Nhà | Kế Toán')
@section('bms_tab', 'tab-admin-billing')
@section('bms_role', 'accountant')
@section('breadcrumb', 'Tổng quan tài chính & công nợ tòa nhà')

@section('sidebar')
  @include('components.sidebars.accountant-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.billing')
@endsection
