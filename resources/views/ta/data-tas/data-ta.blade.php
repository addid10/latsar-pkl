@extends('layouts.base')

@section('title', 'Tugas Akhir Mahasiswa | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Tugas Akhir /</span> Data Tugas Akhir
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="mb-3">
        <div class="input-group input-group-merge">
            <span class="input-group-text"><i class='bx bx-user'></i></span>
            <select id="academic-year" class="form-select select2" data-placeholder="Tahun Ajaran" name="academic_year_id">
                @foreach ($academicYears as $academicYear)
                <option value="{{ $academicYear->id }}" {{ $academicYear->id === $activeAcademicYear ? 'selected' : '' }}>{{ $academicYear->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    @component('components.data-table',
    ['columns' => ['', 'Tanggal Mulai', 'NIM', 'Nama', 'Status', 'Judul', 'Pembimbing Utama', 'Pembimbing Pendamping', 'Penguji', 'Lama', 'Syarat Seminar', 'Aksi', 'Penguji 1', 'Penguji 2', 'Penguji 3'],
    'tableId' => 'table-target', 'tableName' => 'Tugas Akhir', 'tableWrap' => TRUE ])
    @endcomponent

    <div class="modal fade" id="modal-form-target" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="backDropModalTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex justify-content-end mb-3">
                        <a href="" class="btn btn-primary">
                            <i class='tf-icons bx bx-cog'></i>&nbsp; Atur Penguji
                        </a>
                    </div>
                    <div class="modal-body-content">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Keluar
                    </button>
                </div>
            </div>
        </div>
    </div>

    @component('components.modal',
    ['modalId' => 'modal-target', 'modalTitle' => 'Detail', 'modalSize' => 'modal-lg', 'modalSubmit' => FALSE ])
    @endcomponent

</div>
@endsection

@section('css')
@include('layouts.data-tables-css')
<link rel="stylesheet" href="{{ asset('css/custom.css') }}" />
@endsection

@section('js')

@include('layouts.data-tables-js')
@include('ta.data-tas.data-ta-js')

@stop
