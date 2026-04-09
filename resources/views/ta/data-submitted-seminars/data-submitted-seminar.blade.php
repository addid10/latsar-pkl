@extends('layouts.base')

@section('title', 'Penjadwalan Seminar Sidang | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Tugas Akhir /</span> Penjadwalan Seminar Sidang
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif
    <div class="alert alert-primary alert-dismissible fw-semibold" role="alert">
        Tentukan jadwal untuk seminar-sidang mahasiswa dengan <i>menekan</i> tombol icon <b>Atur Jadwal</b>.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    @component('components.data-table',
    ['columns' => ['Nama', 'Status', 'Judul', 'Aksi'],
    'tableId' => 'table-target', 'tableName' => 'Daftar Pengajuan Seminar Sidang', 'tableWrap' => TRUE ])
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
@include('ta.data-submitted-seminars.data-submitted-seminar-js')
@stop
