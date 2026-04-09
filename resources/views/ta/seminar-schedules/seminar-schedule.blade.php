@extends('layouts.base')

@section('title', 'Penjadwalan Seminar/Sidang | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Bimbingan /</span> Penjadwalan Seminar/Sidang
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif
    <div class="alert alert-primary alert-dismissible fw-normal small" role="alert">
        Tentukan jadwal untuk seminar-sidang mahasiswa dengan <i>menekan</i> tombol icon <b>Atur Jadwal</b>.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <div class="alert alert-dark alert-dismissible fw-normal small" role="alert">
        Hanya dosen pembimbing utama yang dapat melakukan <b>Atur Jadwal</b>.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <div class="alert alert-info alert-dismissible fw-normal small" role="alert">
        Dosen pembimbing pendamping melakukan validasi terhadap jadwal yang diatur oleh pembimbing utama.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    @component('components.data-table',
    ['columns' => ['Nama', 'Status', 'Judul', 'Jadwal', 'Aksi'],
    'tableId' => 'table-target', 'tableName' => 'Daftar Pengajuan Seminar-Sidang', 'tableWrap' => TRUE ])
    @endcomponent

    @component('components.modal',
    ['modalId' => 'modal-target', 'modalTitle' => 'Detail', 'modalSize' => 'modal-lg', 'modalSubmit' => FALSE ])
    @endcomponent

    {{-- Modal Schedule Agreement --}}
    <div class="modal fade" id="modal-seminar" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Feedback Penolakan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="modal-body-content">
                        <form method="POST" action="{{ route('persetujuan-jadwal-seminar.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">
                                    Feedback
                                </label>
                                <div class="input-group input-group-merge">
                                    <textarea rows="4" class="form-control" name="feedback"
                                    placeholder="Masukkan feedback, alasan mengapa jadwal ditolak"
                                    required></textarea>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <input id="ta-seminar-id" type="hidden" name="ta_seminar_id">
                                <button type="submit" class="btn rounded-pill btn-danger mt-2"
                                    onclick="return confirm('Apakah anda yakin ingin?')">
                                    <i class='tf-icons bx bxs-save'></i>&nbsp; Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
@include('layouts.data-tables-css')
@endsection

@section('js')
@include('layouts.data-tables-js')
@include('ta.seminar-schedules.seminar-schedule-js')
@stop
