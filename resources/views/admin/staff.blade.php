@extends('layouts.bms-master')

@section('title', 'Quản Trị Nhân Sự & Phân Quyền RBAC | Super Admin Portal')
@section('bms_tab', 'tab-admin-staff')
@section('bms_role', 'admin')
@section('breadcrumb', 'Quản trị nhân sự & Phân quyền RBAC')

@section('sidebar')
  @include('components.sidebars.admin-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.staff-rbac')
@endsection
