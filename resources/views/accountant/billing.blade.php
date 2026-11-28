@extends('layouts.bms-master')

@section('title', 'Thông Báo Phí (Debit Notes) & Đối Soát UNC | Kế Toán')
@section('bms_tab', 'tab-admin-billing')
@section('bms_role', 'accountant')
@section('breadcrumb', 'Thông báo phí & Đối soát UNC')

@section('sidebar')
  @include('components.sidebars.accountant-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.billing')
@endsection
