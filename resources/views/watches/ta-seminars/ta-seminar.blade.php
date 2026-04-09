@extends('layouts.base')

@section('title', 'Nonton Seminar | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Nonton /</span> Seminar
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="alert alert-primary alert-dismissible" role="alert">
        <span class="fw-semibold">Pilih seminar yang ingin dilihat! 🤔</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @component('components.data-table',
    ['columns' => ['Foto', 'Nama', 'Judul', 'Jadwal Seminar', 'Kuota', 'Aksi'],
    'tableId' => 'table-target', 'tableName' => 'Seminar', 'tableWrap' => TRUE])
    @endcomponent

    @component('components.modal',
    ['modalId' => 'modal-target', 'modalSize' => 'modal-lg',
    'modalSubmit' => FALSE ])
    @endcomponent
</div>
@endsection

@section('css')
@include('layouts.data-tables-css')
@endsection

@section('js')
@include('layouts.data-tables-js')
@include('watches.ta-seminars.ta-seminar-js')
@stop
