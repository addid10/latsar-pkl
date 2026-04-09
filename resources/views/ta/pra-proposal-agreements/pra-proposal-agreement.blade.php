@extends('layouts.base')

@section('title', 'Persetujuan Bimbingan | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Bimbingan /</span> Persetujuan Bimbingan
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    @component('components.data-table',
    ['columns' => ['#', 'Nama', 'Judul', 'Status', 'Pembimbing Utama', 'Pembimbing Pendamping', 'Aksi'],
    'tableId' => 'table-target', 'tableName' => 'Daftar Pra Proposal', 'tableWrap' => TRUE])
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
@include('ta.pra-proposal-agreements.pra-proposal-agreement-js')
@stop
