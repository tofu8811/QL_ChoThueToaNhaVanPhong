@extends('layouts.bms-master')

@section('title', 'Xử Lý Ticket Sự Cố Kỹ Thuật & Thi Công | Admin Portal')
@section('bms_tab', 'tab-admin-tickets')
@section('bms_role', 'admin')
@section('breadcrumb', 'Tiếp nhận & Xử lý Ticket sự cố, thi công')

@section('sidebar')
  @include('components.sidebars.admin-sidebar')
@endsection

@section('portal-content')
  @include('bms.tabs.tickets')
@endsection
