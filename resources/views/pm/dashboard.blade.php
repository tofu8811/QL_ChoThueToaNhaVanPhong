@extends('layouts.bms-master')

@section('title', 'Tổng Quan Vận Hành Cao Ốc | Ban Quản Lý (PM)')
@section('bms_tab', 'tab-admin-dashboard')
@section('bms_role', 'pm')
@section('breadcrumb', 'Tổng quan vận hành tòa nhà phụ trách')

@section('sidebar')
  @include('components.sidebars.pm-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.dashboard')
@endsection
