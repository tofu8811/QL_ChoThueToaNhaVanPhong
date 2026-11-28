@extends('layouts.bms-master')

@section('title', 'Ký Duyệt Hợp Đồng & Bàn Giao Mặt Bằng | Ban Quản Lý (PM)')
@section('bms_tab', 'tab-admin-contracts')
@section('bms_role', 'pm')
@section('breadcrumb', 'Ký duyệt hợp đồng & Bàn giao')

@section('sidebar')
  @include('components.sidebars.pm-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.contracts')
@endsection
