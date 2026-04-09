@extends('layouts.base')

@section('title', 'Penilaian | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Pengujian /</span> Daftar
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif
    <div class="alert alert-dark alert-dismissible fw-semibold" role="alert">
        Penilaian dilakukan sesuai waktu seminar atau sidang.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    @component('components.data-table',
    ['columns' => ['Nama','Status', 'Judul', 'Jadwal', 'Peran', 'Penilaian'],
    'tableId' => 'table-target', 'tableName' => 'Seminar Sidang Aktif', 'tableWrap' => TRUE ])
    @endcomponent

    @component('components.modal',
    ['modalId' => 'modal-target', 'modalTitle' => 'Detail', 'modalSize' => 'modal-lg', 'modalSubmit' => FALSE ])
    @endcomponent

</div>
@endsection

@section('css')
@include('layouts.data-tables-css')
@endsection

@section('js')
@include('layouts.data-tables-js')
@include('ta.assessments.assessment-js')
@stop
