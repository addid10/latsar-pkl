@extends('layouts.base')

@section('title', 'Seminar PKL | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">PKL /</span> Seminar PKL
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif
    <div class="alert alert-primary alert-dismissible fw-semibold small" role="alert">
        Tentukan jadwal untuk seminar dengan <i>menekan</i> tombol icon <b>Atur Jadwal</b>.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <div class="input-group mb-3">
        <span class="input-group-text"><i class="bx bx-time"></i></span>
        <select class="form-select select2" data-placeholder="Pilih Tahun" id="year-active" required>
            <option></option>
            @for ($year = 2023; $year <= 2028; $year++)
                <option value="{{ $year }}" {{ $year == date('Y') ? "selected" : ""}}>{{ $year }}</option>
            @endfor
        </select>
    </div>

    @component('components.data-table',
    ['columns' => ['Anggota', '', 'Judul', 'Tempat & Jadwal', 'Hasil', 'Aksi'],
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
@include('pkl.seminars.seminar-js')
@stop
