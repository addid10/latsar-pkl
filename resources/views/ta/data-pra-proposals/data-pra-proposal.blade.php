@extends('layouts.base')

@section('title', 'Pra-Proposal Mahasiswa | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Tugas Akhir /</span> Data Pra-Proposal
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    @component('components.data-table',
    ['columns' => ['Nama', 'Judul', 'Pembimbing Utama', 'Pembimbing Pendamping', 'Aksi'],
    'tableId' => 'table-target', 'tableName' => 'Pra-Proposal' ])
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
@include('ta.data-pra-proposals.data-pra-proposal-js')

@stop
