@extends('layouts.base')

@section('title', 'Mahasiswa | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Data /</span> Mahasiswa
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="d-flex justify-content-end mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-target">
            <i class='tf-icons bx bx-list-plus'></i>&nbsp; Import Mahasiswa
        </button>
        <a href="{{ asset('templates/template-import-mahasiswa.xls') }}" target="_blank" class="mx-1 btn btn-info">Download Format Excel</a>
    </div>

    @component('components.data-table',
    ['columns' => ['Foto', 'NIM', 'Nama', 'Email', 'IPK', 'Status', 'Aksi'],
    'tableId' => 'table-target', 'tableName' => 'Mahasiswa' ])
    @endcomponent

    {{-- Modal --}}
    <div class="modal fade" id="modal-target" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" action="{{ route('mahasiswa-import.store') }}"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-primary mb-3 pb-4">
                    <h6 class="modal-title text-white" id="backDropModalTitle">Import Mahasiswa</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="file" class="form-control" name="file"/>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Keluar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class='tf-icons bx bxs-save'></i>&nbsp; Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
    {{-- Modal End --}}

</div>
@endsection

@section('css')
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
@include('layouts.data-tables-js')
@include('data.students.student-js')
@stop
