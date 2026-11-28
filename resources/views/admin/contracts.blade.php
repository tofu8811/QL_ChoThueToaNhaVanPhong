@extends('layouts.bms-master')

@php
  $currentRole = request()->attributes->get('current_web_role');
  $user = auth()->user() ?? request()->attributes->get('current_web_user');
  $resolvedRole = ($currentRole === 'sales' || $user instanceof \App\Models\Sale)
    ? 'sales'
    : (($currentRole === 'pm' || $user instanceof \App\Models\PropertyManager) ? 'pm' : 'admin');
@endphp

@section('title', 'Quản Lý Hợp Đồng Thuê & Bàn Giao | Admin Portal')
@section('breadcrumb', 'Hợp đồng thuê & Biên bản bàn giao')
@section('bms_tab', 'tab-admin-contracts')
@section('bms_role', $resolvedRole)
@section('bms_is_sales', $resolvedRole === 'sales' ? '1' : '0')
@section('bms_push', '0')
@section('bms_nav_link', '1')
@section('bms_loader', 'contracts')

@section('sidebar')
  @if($resolvedRole === 'sales')
    @include('components.sidebars.sales-sidebar')
  @elseif($resolvedRole === 'pm')
    @include('components.sidebars.pm-sidebar')
  @else
    @include('components.sidebars.admin-sidebar')
  @endif
@endsection

@section('portal-content')
  @include('bms.tabs.contracts')
@endsection
