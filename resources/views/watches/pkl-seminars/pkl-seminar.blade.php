@extends('layouts.base')

@section('title', 'Nonton Seminar Praktik Kerja Lapangan | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Nonton /</span> Seminar PKL
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="alert alert-primary alert-dismissible small" role="alert">
        <span class="fw-semibold">Pilih seminar praktik kerja lapangan yang ingin dilihat! 🤔</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @component('components.data-table',
    ['columns' => ['Kelompok', 'Judul', 'Jadwal Seminar', 'Kuota', 'Aksi'],
    'tableId' => 'table-target', 'tableName' => 'Seminar', 'tableWrap' => TRUE])
    @endcomponent

    @component('components.modal',
    ['modalId' => 'modal-target', 'modalSize' => 'modal-sm',
    'modalSubmit' => FALSE ])
    @endcomponent
</div>
@endsection

@section('css')
@include('layouts.data-tables-css')
@endsection

@section('js')
@include('layouts.data-tables-js')
@include('watches.pkl-seminars.pkl-seminar-js')
@stop
