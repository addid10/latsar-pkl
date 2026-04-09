@extends('layouts.base')

@section('title', 'User | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Data /</span> User
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('user.create') }}" class="btn btn-primary">
            <i class='tf-icons bx bx-user-plus'></i>&nbsp; Tambah User
        </a>
    </div>

    @component('components.data-table',
    ['columns' => ['Foto', 'Nama', 'Role', 'Status', 'Aksi'],
    'tableId' => 'table-target', 'tableName' => 'User' ])
    @endcomponent
</div>
@endsection

@section('css')
@include('layouts.data-tables-css')
@endsection

@section('js')
@include('layouts.data-tables-js')
@include('data.users.user-js')
@stop
