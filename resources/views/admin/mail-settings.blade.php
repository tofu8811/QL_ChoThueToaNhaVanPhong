@extends('layouts.bms-master')

@section('title', 'Cấu Hình Email SMTP Hệ Thống | Super Admin Portal')
@section('bms_tab', 'tab-admin-mail-settings')
@section('bms_role', 'admin')
@section('breadcrumb', 'Thiết lập Email hệ thống')

@section('sidebar')
  @include('components.sidebars.admin-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.mail-settings')
@endsection
