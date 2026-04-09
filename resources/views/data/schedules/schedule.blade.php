@extends('layouts.base')

@section('title', 'Jadwal Kerja | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Akademik /</span> Jadwal Kerja
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    @component('components.data-table',
    ['columns' => ['#', 'Perihal', 'Role', 'Tanggal', 'Waktu', 'Aksi'],
    'tableId' => 'table-target', 'tableName' => 'Jadwal Kerja' ])
    @endcomponent
</div>
@endsection

@section('css')
@include('layouts.data-tables-css')
@endsection

@section('js')
@include('layouts.data-tables-js')
@include('data.schedules.schedule-js')
@stop
