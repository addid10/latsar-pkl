@extends('layouts.base')

@section('title', 'Jadwal Sertifikasi | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Sertifikasi /</span> Jadwal Sertifikasi
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('jadwal-sertifikasi.create') }}" class="btn btn-primary">
            <i class='tf-icons bx bx-list-plus'></i>&nbsp; Tambah Jadwal Sertifikasi
        </a>
    </div>

    @component('components.data-table',
    ['columns' => ['Nama', 'Jadwal', 'Jumlah Pendaftar', 'Aksi'],
    'tableId' => 'table-target', 'tableName' => 'Jadwal Sertifikasi' ])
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
@include('certifications.schedules.schedule-js')
@stop
