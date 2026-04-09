@extends('layouts.base')

@section('title', 'Penilaian PKL | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Pengujian /</span> Daftar Seminar PKL
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif
    <div class="alert alert-dark alert-dismissible fw-semibold small" role="alert">
        Penilaian dilakukan sesuai waktu seminar.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    @component('components.data-table',
    ['columns' => ['Anggota', 'Judul', 'Jadwal', 'Peran', 'Penilaian'],
    'tableId' => 'table-target', 'tableName' => 'Seminar Aktif', 'tableWrap' => TRUE ])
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
@include('pkl.assessments.assessment-js')
@stop
