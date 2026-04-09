@extends('layouts.base')

@section('title', 'Tahun Akademik | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Akademik /</span> Tahun Akademik
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('tahun-akademik.create') }}" class="btn btn-primary">
            <i class='tf-icons bx bx-list-plus'></i>&nbsp; Tambah Tahun Akademik
        </a>
    </div>

    @component('components.data-table',
    ['columns' => ['#', 'Tahun Akademik', 'Status', 'Aksi'],
    'tableId' => 'table-target', 'tableName' => 'Tahun Akademik' ])
    @endcomponent
</div>
@endsection

@section('css')
@include('layouts.data-tables-css')
@endsection

@section('js')
@include('layouts.data-tables-js')
@include('data.academic-years.academic-year-js')
@stop
