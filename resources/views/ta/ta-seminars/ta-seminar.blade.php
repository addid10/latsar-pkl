@extends('layouts.base')

@section('title', 'Seminar-Sidang Tugas Akhir | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Tugas Akhir /</span> Seminar-Sidang</h4>

    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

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

        @if (! empty(Auth::user()->student->ta))

            @if(Auth::user()->student->ta->isProgressQualify())

                @if(Auth::user()->student->ta->hasSubmittedSeminar())
                <div class="alert alert-primary alert-dismissible fw-semibold small" role="alert">
                    Jadwal {{ $ta->status->name === 'Proposal' ? 'seminar' : 'sidang'}} ditentukan oleh dosen pembimbing.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <div class="card mb-3">
                    <div class="card-header bg-primary mb-3">
                        <div class="d-flex justify-content-between">
                            <h6 class="mb-0 text-white">
                                Jadwal {{ $ta->status->name === 'Proposal' ? 'Seminar Proposal' : 'Sidang Tugas Akhir'}}
                            </h6>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive text-nowrap">
                            <table class="table table-borderless">
                                <thead>
                                    <tr>
                                        <th>Judul</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(empty($ta->log->seminar))
                                        <tr>
                                            <td class="text-danger fst-italic text-center" colspan="2">Belum Ada Jadwal</td>
                                        </tr>
                                    @else

                                    @if($ta->log->seminar->seminarStatus->name !== 'Terjadwal')
                                        <tr>
                                            <td class="text-danger fst-italic text-center" colspan="2">{{ $ta->log->seminar->seminarStatus->name }}</td>
                                        </tr>
                                    @else
                                        <tr class="text-nowrap">
                                            <td>{{ $ta->title }}</td>
                                            <td>{{ $ta->log->seminar->seminarPlace->name }} </br>
                                                {{ $ta->log->seminar->start_date_convert }} </br>

                                                <span class="badge bg-dark">{{ $ta->log->seminar->seminarHour->name }}</span>

                                            </td>
                                        </tr>
                                    @endif

                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                @if(! empty($ta->log->seminar))
                @if($ta->log->seminar->seminarStatus->name === 'Terjadwal')
                <div class="card mb-3">
                    <div class="card-header bg-info mb-3">
                        <div class="d-flex justify-content-between">
                            <h6 class="mb-0 text-white">
                                Daftar Revisi
                            </h6>
                        </div>
                    </div>
                    <div class="card-body">
                        @foreach ($ta->log->seminar->newsReport->revisions as $revision)

                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0">
                                <img src="{{ asset($revision->examiner->lecturer->user->image_profile) }}" class="me-3" height="30">
                            </div>
                            <div class="flex-grow-1 row">
                                <div class="col-sm-4 mb-sm-0 mb-2">
                                    <h6 class="mb-0">{{ $revision->examiner->lecturer->user->full_name }}</h6>
                                    <small class="text-muted">{{ $revision->examiner->role }}</small>
                                </div>
                                <div class="col-sm-8">
                                    <div>
                                        {{ $revision->content }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                @endif

            @else
                <div class="card mb-4">
                    <div class="card-header bg-primary mb-3">
                        <div class="d-flex justify-content-between">
                            <h6 class="mb-0 text-white">
                                Pengajuan {{ $ta->status->name === 'Proposal' ? 'Seminar Proposal' : 'Sidang Tugas Akhir'}}
                            </h6>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row small">
                            <div class="col-sm-12 col-md-12">
                                <div class="alert alert-primary alert-dismissible " role="alert">
                                    <span class="fw-semibold">Penuhi syarat berikut untuk bisa mengajukan
                                        {{ $ta->status->name === 'Proposal' ? 'seminar' : 'sidang'}}.</span>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                            @if ($ta->status->name === 'Proposal')
                                <div class="col-sm-6 col-md-6 mb-2 fw-semibold s">
                                    <a target="_blank" href="{{ route('pengerjaan-pkl.index') }}">Telah Menyelesaikan PKL</a>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    @if ($ta->student->is_finished_pkl == 1 || $ta->can_submit_seminar)
                                    <span class="badge rounded-pill bg-success">Memenuhi Syarat</span>
                                    @else
                                    <span class="badge rounded-pill bg-danger">Belum Memenuhi Syarat</span>
                                    @endif
                                </div>
                                <div class="col-sm-6 col-md-6 mb-4 fw-semibold">
                                    Telah Menonton Seminar PKL <small>x2</small>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    @if ($ta->student->pkl_watch_count >= 1 || $ta->can_submit_seminar)
                                    <span class="badge rounded-pill bg-success">Memenuhi Syarat</span>
                                    @else
                                    <span class="badge rounded-pill bg-danger">Belum Memenuhi Syarat</span>
                                    @endif
                                </div>
                            @elseif ($ta->status->name === 'Tugas Akhir')
                                <div class="col-sm-6 col-md-6 mb-2 fw-semibold s">
                                    <a target="_blank" href="{{ route('sertifikasi-saya.index') }}">Telah Menyelesaikan Sertifikasi</a>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    @if ($ta->student->is_certified >= 1 || $ta->can_submit_seminar)
                                    <span class="badge rounded-pill bg-success">Memenuhi Syarat</span>
                                    @else
                                    <span class="badge rounded-pill bg-danger">Belum Memenuhi Syarat</span>
                                    @endif
                                </div>
                                <div class="col-sm-6 col-md-6 mb-4 fw-semibold">
                                    <a target="_blank" href="{{ route('nonton.sertifikat-seminar.index') }}">Telah Menonton Seminar Tugas Akhir</a> <small>x2</small>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    @if ($ta->student->ta_watch_count >= 1 || $ta->can_submit_seminar)
                                    <span class="badge rounded-pill bg-success">Memenuhi Syarat</span>
                                    @else
                                    <span class="badge rounded-pill bg-danger">Belum Memenuhi Syarat</span>
                                    @endif
                                </div>
                            @endif

                        </div>
                        <small class="text-danger fst-italic">* required</small>
                        @if ($ta->can_submit_seminar)
                        <form action="{{ route('seminar-sidang.store') }}" method="POST" enctype="multipart/form-data">
                            @endif
                            @csrf
                            <div class="row mb-3">
                                <label class="form-label mb-0">Berkas {{ $ta->status->name }} *</label>
                                <div class="input-group">
                                    <input type="file" class="form-control" name="file" accept=".doc,.docx,.pdf" required
                                        {{ $ta->can_submit_seminar ? '' : 'disabled' }} />
                                </div>
                                <div class="form-text">
                                    Maks. 5 MB | Format: .doc, .docx, .pdf
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <input type="hidden" name="log_id" value="{{ $ta->log->id }}">
                                <button type="submit" class="btn rounded-pill btn-primary mt-2" @if ($ta->can_submit_seminar)
                                    onclick="return confirm('Apakah anda yakin ingin mengajukannya?')" @else disabled @endif>
                                    <i class='tf-icons bx bxs-save'></i>&nbsp; Simpan
                                </button>
                            </div>
                            @if ($ta->can_submit_seminar)
                        </form>
                        @endif
                    </div>
                </div>
            @endif

            @else
                <div class="d-flex justify-content-center mb-4">
                    <div class="misc-wrapper">
                        <h4 class="mb-2 mx-2 text-center">
                            Belum Bisa Mengajukan!</h4>
                        <p class="mb-2 mx-2 text-center">Silahkan kembali ke <b>Halaman Tugas Akhir</b>.</p>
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
@endsection
