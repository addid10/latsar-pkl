@extends('layouts.base')

@section('title', 'Pengerjaan Tugas Akhir | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Tugas Akhir /</span> Pengerjaan {{ $proposal->status->name ?? 'Proposal' }}</h4>

    <div class="row">
        @if(Auth::user()->student->is_finished_ta === 1)
        <div class="d-flex justify-content-center">
            <div class="misc-wrapper">
                <h5 class="mb-2 mx-2 text-center">Telah Melaksanakan Tugas Akhir</h5>
                <p class="mb-2 mx-2 text-center">Kerja bagus! 😊</p>
                <div class="mt-4">
                    <img src="{{ asset('img/illustrations/progress.png') }}" width="500"
                        class="img-fluid mx-auto d-block">
                </div>
            </div>
        </div>
        @else
            @if (session()->has('message'))
            <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
            @endif

            @if (! empty(Auth::user()->student->ta))

                @if(Auth::user()->student->ta->isProgressQualify())
                    <div class="col-md-12">
                        <div class="card mb-5 bg-info">
                            <div class="d-flex justify-content-center py-3">
                                <div class="misc-wrapper">
                                    <h5 class="mb-1 mx-2 text-center text-white fw-semibold">Kemajuan {{ $proposal->status->name }} telah memenuhi syarat untuk mengajukan {{ $proposal->status->name === 'Proposal' ? 'seminar' : 'sidang'}}. 👍</h3>
                                    <p class="mb-3 mx-2 text-center text-white">Silahkan menuju ke Halaman Pengajuan Sidang Seminar.</p>
                                    <div class="d-flex justify-content-center mb-2">
                                        <a href="{{ route('seminar-sidang.index') }}" class="btn btn-primary shadow">
                                            <span class="tf-icons bx bx-log-in"></span>&nbsp; Halaman {{ $proposal->status->name === 'Proposal' ? 'Seminar Proposal' : 'Sidang Tugas Akhir'}}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if(!Auth::user()->student->ta->isPraProposal())
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header bg-primary mb-3">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-0 text-white">
                                    {{ $proposal->status->name }}
                                </h6>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive text-wrap">
                                <table class="table table-borderless small">
                                    <thead>
                                        <tr>
                                            <th>Judul</th>
                                            <th>Status</th>
                                            <th>Tanggal Mulai</th>
                                            <th>Lama Waktu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $proposal->title }}</td>
                                            <td>
                                                <span class="badge bg-primary me-1 text-uppercase">{{ $proposal->status->name }}</span>
                                            </td>
                                            <td>{{ $proposal->start_date_convert }}</td>
                                            <td>
                                                <span class="badge bg-{{ $proposal->life_time > 90 ? 'warning' : 'success'}} me-1 text-uppercase">{{ $proposal->life_time }} hari</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="table-responsive text-wrap">
                                <table class="table table-borderless small">
                                    <thead>
                                        <tr>
                                            <th colspan="2">Pembimbing Tugas Akhir</th>
                                        </tr>
                                        <tbody>
                                            @foreach ($proposal->supervisors as $supervisor)
                                            <tr>
                                                <td>{{ $supervisor->lecturer->user->full_name }}</td>
                                                <td>
                                                    @if ($supervisor->role == 1)
                                                    <span class="badge bg-primary me-1 text-uppercase">Pembimbing Utama</span>
                                                    @elseif ($supervisor->role == 2)
                                                    <span class="badge bg-info me-1 text-uppercase">Pembimbing Pendamping</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header bg-info mb-3">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-0 text-white">
                                    Progress Tugas Akhir
                                </h6>
                                <a href="{{ route('progress.create', $proposal->log->id) }}"
                                    class="btn btn-success btn-sm"
                                    data-bs-toggle="tooltip" data-bs-offset="0,4"
                                    data-bs-placement="top" data-bs-html="true" title="Tambah Progress">
                                    <span class="tf-icons bx bxs-plus-circle"></span> &nbsp; Tambah Kemajuan
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info alert-dismissible fw-semibold small" role="alert">
                                Silahkan untuk terus menuliskan progress untuk bisa mengajukan seminar PKL.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <div class="table-responsive text-wrap">
                                <table class="table table-borderless small">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Tanggal</th>
                                            <th>Judul</th>
                                            <th>Deskripsi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($proposal->log->progresses->isEmpty())
                                            <td class="text-danger fst-italic text-center" colspan="4">Belum Ada Progress</td>
                                        @else
                                            @foreach ($proposal->log->progresses as $progress)
                                            <tr>
                                                <td>{{ $loop->iteration }}.</td>
                                                <td>{{ $progress->date_convert }}</td>
                                                <td class="fw-semibold">{{ $progress->title }}</td>
                                                <td>{{ $progress->content }}</td>
                                            </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                @else
                    <div class="d-flex justify-content-center mb-4">
                        <div class="misc-wrapper">
                            <h4 class="mb-2 mx-2 text-center">
                                <span class="tf-icons bx bx-x text-danger bx-md"></span>&nbsp; Anda Belum Selesai Mengajukan Judul!</h4>
                            <p class="mb-2 mx-2 text-center">Silahkan menuju ke <b>Halaman Pengajuan Judul</b>.</p>

                            <div class="d-flex justify-content-center mb-3">
                                <a href="{{ route('pengajuan-judul.index') }}" class="btn btn-secondary">
                                    <span class="tf-icons bx bx-log-in"></span>&nbsp; Halaman Pengajuan Judul
                                </a>
                            </div>
                            <div class="mt-4">
                                <img src="{{ asset('img/illustrations/page-error.png') }}"
                                    width="400" class="img-fluid mx-auto d-block">
                            </div>
                        </div>
                    </div>
                @endif

            @else
                <div class="d-flex justify-content-center mb-4">
                    <div class="misc-wrapper">
                        <h4 class="mb-2 mx-2 text-center">
                            <span class="tf-icons bx bx-x text-danger bx-md"></span>&nbsp; Anda Belum Mengajukan Judul!</h4>
                        <p class="mb-2 mx-2 text-center">Silahkan menuju ke <b>Halaman Pengajuan Judul</b>.</p>

                        <div class="d-flex justify-content-center mb-3">
                            <a href="{{ route('pengajuan-judul.index') }}" class="btn btn-secondary">
                                <span class="tf-icons bx bx-log-in"></span>&nbsp; Halaman Pengajuan Judul
                            </a>
                        </div>
                        <div class="mt-4">
                            <img src="{{ asset('img/illustrations/page-error.png') }}"
                                width="400" class="img-fluid mx-auto d-block">
                        </div>
                    </div>
                </div>
            @endif

        @endif
    </div>
</div>
@endsection

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<link rel="stylesheet" href="{{ asset('css/custom.css') }}" />
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $('.select2').select2({
        theme: 'bootstrap-5'
    })

</script>
@include('ta.ta-processes.ta-process-js')
@endsection
