@extends('layouts.base')

@section('title', 'PKL | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">PKL /</span> Daftar PKL
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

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
    ['columns' => ['Anggota', 'Anggota', 'Status', 'Judul', 'Lama', 'Aksi'],
    'tableId' => 'table-target', 'tableName' => 'Daftar PKL', 'tableWrap' => TRUE])
    @endcomponent

    @component('components.modal',
    ['modalId' => 'modal-target', 'modalTitle' => 'Detail', 'modalSize' => 'modal-lg', 'modalSubmit' => FALSE ])
    @endcomponent

</div>
@endsection

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
@include('layouts.data-tables-css')
<style>
.select2-container--open {
    z-index: 999998 !important;
}
.swal2-container {
    z-index: 999999 !important;
}
</style>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@include('layouts.data-tables-js')
@include('pkl.pkls.pkl-js')
@stop
