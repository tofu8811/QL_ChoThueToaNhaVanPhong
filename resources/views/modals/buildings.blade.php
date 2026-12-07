@php
  $modalProvinces = $provinces ?? \App\Models\Province::orderBy('name')->get();
@endphp

@include('modals.buildings.create')
@include('modals.buildings.edit')
@include('modals.buildings.media')
@include('modals.buildings.manage-units')
@include('modals.buildings.unit-media')
