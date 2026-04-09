@extends('layouts.base')

@section('title', 'Penjadwalan Seminar PKL | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Bimbingan /</span> Penjadwalan Seminar PKL
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif
    <div class="alert alert-primary alert-dismissible fw-normal small" role="alert">
        Tentukan jadwal untuk seminar dengan <i>menekan</i> tombol icon <b>Atur Jadwal</b>.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <div class="alert alert-dark alert-dismissible fw-normal small" role="alert">
        Dosen pembimbing dapat melakukan <b>Atur Jadwal</b>.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    @component('components.data-table',
    ['columns' => ['Anggota', 'Judul', 'Jadwal', 'Aksi'],
    'tableId' => 'table-target', 'tableName' => 'Jadwal Seminar PKL', 'tableWrap' => TRUE ])
    @endcomponent

    @component('components.modal',
    ['modalId' => 'modal-target', 'modalTitle' => 'Detail', 'modalSize' => 'modal-lg', 'modalSubmit' => FALSE ])
    @endcomponent

@endsection

@section('css')
@include('layouts.data-tables-css')
@endsection

@section('js')
@include('layouts.data-tables-js')
@include('pkl.seminar-schedules.seminar-schedule-js')
@stop
