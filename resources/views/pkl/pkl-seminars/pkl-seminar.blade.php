@extends('layouts.base')

@section('title', 'Seminar PKL | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">PKL /</span> Seminar PKL</h4>

    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    @if(Auth::user()->student->is_finished_pkl === 1)
        <div class="d-flex justify-content-center">
            <div class="misc-wrapper">
                <h2 class="mb-2 mx-2 text-center">Telah Melaksanakan PKL</h2>
                <p class="mb-4 mx-2 text-center">Kerja bagus! 😊</p>
                <div class="mt-4">
                    <img src="{{ asset('img/illustrations/progress.png') }}" width="500"
                        class="img-fluid mx-auto d-block">
                </div>
            </div>
        </div>
    @else
        @if(! empty(Auth::user()->student->member))

            @if (empty($member->pkl))
            <div class="col-md-12">
                <div class="card mb-5">
                    <div class="d-flex justify-content-center py-3">
                        <div class="misc-wrapper">
                            <h5 class="mb-1 mx-2 text-center fw-semibold">PKL dinyatakan gagal. 😟</h3>
                            <p class="mb-3 mx-2 text-center">Silahkan kembali ke halaman pendaftaran PKL.</p>
                            <div class="d-flex justify-content-center mb-2">

                                <a href="{{ route('pendaftaran-pkl.index') }}" class="btn btn-danger shadow">
                                    Halaman Pendaftaran PKL
                                </a>
                            </div>
                            <div class="mt-4">
                                <img src="{{ asset('img/illustrations/reconstruction.png') }}" alt="girl-doing-yoga-light"
                                    width="400" class="img-fluid mx-auto d-block">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @else

            @if ($member->path->name === "Reguler")
                @if(Auth::user()->student->member->pkl->isProgressQualify())

                    @if(Auth::user()->student->member->pkl->hasSubmittedSeminar())
                    <div class="alert alert-primary alert-dismissible fw-semibold small" role="alert">
                        Jadwal seminar ditentukan oleh dosen pembimbing.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <div class="card mb-3">
                        <div class="card-header bg-primary mb-3">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-0 text-white">
                                    Jadwal Seminar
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
                                            @if (!empty($member->pkl->examiners))
                                                @foreach ($member->pkl->examiners as $examiner)
                                                    <th>{{ $examiner->role }}</th>
                                                @endforeach
                                            @endif
                                            @if (!empty($member->pkl->seminar->newsReport))
                                            <th>Berita Acara</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (empty($member->pkl->seminar))
                                        <tr>
                                            <td class="text-danger fst-italic text-center" colspan="5">Jadwal seminar belum ditentukan</td>
                                        </tr>
                                        @else
                                        <tr class="text-nowrap">
                                            <td>{{ $member->pkl->title }}</td>
                                            <td>{{ $member->pkl->seminar->seminarPlace->name }} </br>
                                                {{ $member->pkl->seminar->start_date_convert }} </br>
                                                <span class="badge bg-primary">{{ $member->pkl->seminar->seminarHour->name }}</span>
                                            </td>
                                            @if (!empty($member->pkl->examiners))
                                                @foreach ($member->pkl->examiners as $examiner)
                                                    <td>{{ $examiner->lecturer->user->full_name }}</td>
                                                @endforeach
                                            @endif
                                            @if (!empty($member->pkl->seminar->newsReport))
                                            <td>
                                                <a href="berita-acara-pkl/{{ $member->pkl->seminar->newsReport->id }}" class="btn btn-primary mb-3 text-white">
                                                    <i class='tf-icons bx bxs-download'></i>&nbsp; Download Berita Acara
                                                </a>
                                            </td>
                                            @endif
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                        @if(! empty($member->pkl->seminar))
                        <div class="card mb-3">
                            <h5 class="card-header">Daftar Revisi</h5>
                            <div class="card-body">
                                @foreach ($member->pkl->seminar->newsReport->revisions as $revision)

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

                    @else
                    <div class="card mb-4">
                        <div class="card-header bg-primary mb-3">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-0 text-white">
                                    Pengajuan Seminar
                                </h6>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-12 col-md-12">
                                    <div class="alert alert-info alert-dismissible small" role="alert">
                                        <span class="fw-semibold">Penuhi syarat berikut untuk bisa mengajukan seminar.</span>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                </div>
                            </div>
                            <small class="text-danger fst-italic">* required</small>
                            @if ($member->pkl->can_submit_seminar)
                            <form action="{{ route('seminar-pkl.store') }}" method="POST" enctype="multipart/form-data">
                                @endif
                                @csrf
                                <div class="row mb-3">
                                    <label class="form-label">Berkas PKL *</label>
                                    <div class="input-group">
                                        <input type="file" class="form-control" name="file" accept=".doc,.docx,.pdf" required
                                            {{ $member->pkl->can_submit_seminar ? '' : 'disabled' }} />
                                    </div>
                                    <div class="form-text">
                                        Maks. 5 MB | Format: .doc, .docx, .pdf
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <input type="hidden" name="pkl_id" value="{{ $member->pkl->id }}">
                                    <button type="submit" class="btn rounded-pill btn-primary mt-2" @if ($member->pkl->can_submit_seminar)
                                        onclick="return confirm('Apakah anda yakin ingin mengajukannya?')" @else disabled @endif>
                                        <i class='tf-icons bx bxs-save'></i>&nbsp; Simpan
                                    </button>
                                </div>
                                @if ($member->pkl->can_submit_seminar)
                            </form>
                            @endif
                        </div>
                    </div>
                    @endif

                @else
                <div class="col-md-12">
                    <div class="card mb-5">
                        <div class="d-flex justify-content-center py-3">
                            <div class="misc-wrapper">
                                <h5 class="mb-1 mx-2 text-center fw-semibold">Belum bisa mengajukan seminar. 😟</h3>
                                <p class="mb-3 mx-2 text-center">Silahkan kembali ke halaman pengerjaan PKL.</p>
                                <div class="d-flex justify-content-center mb-2">

                                    <a href="{{ route('pengerjaan-pkl.index') }}" class="btn btn-danger shadow">
                                        Halaman Pengerjaan PKL
                                    </a>
                                </div>
                                <div class="mt-4">
                                    <img src="{{ asset('img/illustrations/page-misc-error-light.png') }}" alt="girl-doing-yoga-light"
                                        width="400" class="img-fluid mx-auto d-block">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @endif

            @elseif ($member->path->name === "MBKM")
                <div class="col-md-12">
                    <div class="card mb-5">
                        <div class="d-flex justify-content-center py-3">
                            <div class="misc-wrapper">
                                <h5 class="mb-1 mx-2 text-center fw-semibold">MBKM tidak bisa mengajukan seminar. 😟</h3>
                                <p class="mb-3 mx-2 text-center">Silahkan kembali ke halaman pengerjaan PKL.</p>
                                <div class="d-flex justify-content-center mb-2">

                                    <a href="{{ route('pengerjaan-pkl.index') }}" class="btn btn-danger shadow">
                                        Halaman Pengerjaan PKL
                                    </a>
                                </div>
                                <div class="mt-4">
                                    <img src="{{ asset('img/illustrations/page-misc-error-light.png') }}" alt="girl-doing-yoga-light"
                                        width="400" class="img-fluid mx-auto d-block">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @endif
        @else

        <div class="col-md-12">
            <div class="card mb-5">
                <div class="d-flex justify-content-center py-3">
                    <div class="misc-wrapper">
                        <h5 class="mb-1 mx-2 text-center fw-semibold">Belum mengajukan PKL. 😟</h3>
                        <p class="mb-3 mx-2 text-center">Silahkan kembali ke halaman pendaftaran PKL.</p>
                        <div class="d-flex justify-content-center mb-2">

                            <a href="{{ route('pendaftaran-pkl.index') }}" class="btn btn-danger shadow">
                                Halaman Pendaftaran PKL
                            </a>
                        </div>
                        <div class="mt-4">
                            <img src="{{ asset('img/illustrations/reconstruction.png') }}" alt="girl-doing-yoga-light"
                                width="400" class="img-fluid mx-auto d-block">
                        </div>
                    </div>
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
