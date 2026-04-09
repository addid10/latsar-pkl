@extends('layouts.base')

@section('title', 'Sertifikasi | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Sertifikasi /</span> Sertifikasi
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('sertifikasi.create') }}" class="btn btn-primary">
            <i class='tf-icons bx bx-list-plus'></i>&nbsp; Tambah Sertifikasi
        </a>
    </div>

    @component('components.data-table',
    ['columns' => ['Nama Sertifikasi', 'Jenis', 'Aksi'],
    'tableId' => 'table-target', 'tableName' => 'Sertifikasi' ])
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
@include('certifications.certifications.certification-js')
@stop
