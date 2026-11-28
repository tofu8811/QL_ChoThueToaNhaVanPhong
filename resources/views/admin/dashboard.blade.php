@extends('layouts.bms-master')

@section('title', 'Tổng Quan Vận Hành Toàn Hệ Thống | Super Admin Portal')
@section('bms_tab', 'tab-admin-dashboard')
@section('bms_role', 'admin')
@section('breadcrumb', 'Tổng quan vận hành toàn hệ thống')

@section('sidebar')
  @include('components.sidebars.admin-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.dashboard')
@endsection
