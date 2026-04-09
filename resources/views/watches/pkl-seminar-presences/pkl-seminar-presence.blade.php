@extends('layouts.base')

@section('title', 'Nonton Seminar PKL | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Nonton /</span> Presensi Kehadiran Seminar PKL
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    @component('components.data-table',
    ['columns' => ['Anggota', 'Judul', 'Jadwal Seminar', 'Presensi'],
    'tableId' => 'table-target', 'tableName' => 'Seminar', 'tableWrap' => TRUE])
    @endcomponent

    @component('components.modal',
    ['modalId' => 'modal-target', 'modalSize' => 'modal-lg',
    'modalSubmit' => FALSE ])
    @endcomponent
</div>
@endsection

@section('css')
@include('layouts.data-tables-css')
@endsection

@section('js')
@include('layouts.data-tables-js')
@include('watches.pkl-seminar-presences.pkl-seminar-presence-js')
@stop
