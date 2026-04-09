@extends('layouts.base')

@section('title', 'Pengerjaan PKL | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">PKL /</span> Pengerjaan PKL</h4>

    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif
    <div class="row">
        @if(Auth::user()->student->is_finished_pkl === 1)
        <div class="d-flex justify-content-center">
            <div class="misc-wrapper">
                <h5 class="mb-1 mx-2 text-center fw-semibold">Telah melaksanakan PKL</h5>
                <p class="mb-3 mx-2 text-center">Kerja bagus! 😊</p>
                <div class="mt-4">
                    <img src="{{ asset('img/illustrations/progress.png') }}" width="500"
                        class="img-fluid mx-auto d-block">
                </div>
            </div>
        </div>
        @else

        @if (empty(Auth::user()->student->member))
        <div class="col-md-12">
            <div class="card mb-5">
                <div class="d-flex justify-content-center py-3">
                    <div class="misc-wrapper">
                        <h5 class="mb-1 mx-2 text-center fw-semibold">Belum melakukan pendaftaran PKL. 😟</h3>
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
            @if(empty($member->pkl))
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
                @if ($member->pkl->is_coordinator_approved === 1)
                @if (empty($member->pkl->title))
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header bg-success mb-3">
                            <div class="d-flex justify-content-between">
                                <h5 class="mb-0 text-white">
                                    Update PKL
                                </h5>
                                <form method="POST" action="{{ route('pendaftaran-pkl.destroy', $member->pkl->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger text-sm"
                                        onclick="return confirm('Apakah kamu yakin ingin menghapusnya?')">
                                        <i class='tf-icons bx bx-x'></i> Hapus Pendaftaran
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('pengerjaan-pkl.update', $member->pkl->id) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="mb-3 row">
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Judul PKL</label>
                                        <div class="input-group input-group-merge">
                                            <input type="text" class="form-control" name="title" required>
                                        </div>
                                        <div class="form-text">Judul bisa ditentukan setelah koordinator menyetujui.</div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="form-label">Surat Balasan Tempat PKL *</label>
                                    <div class="input-group">
                                        <input type="file" class="form-control" name="file" accept=".doc,.docx,.pdf" required />
                                    </div>
                                    <div class="form-text">
                                        Maks. 5 MB | Format: .doc, .docx, .pdf
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn rounded-pill btn-primary mt-2"
                                        onclick="return confirm('Anda yakin ingin mengajukannya?')">
                                        <i class='tf-icons bx bxs-save'></i>&nbsp; Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif

                @if ($member->path->name === "Reguler")
                    @if($member->pkl->isProgressQualify())
                    <div class="col-md-12">
                        <div class="card mb-5 bg-info">
                            <div class="d-flex justify-content-center py-3">
                                <div class="misc-wrapper">
                                    <h5 class="mb-1 mx-2 text-center text-white fw-semibold">Kemajuan telah memenuhi syarat pengajuan seminar. 👍</h3>
                                    <p class="mb-3 mx-2 text-center text-white">Silahkan menuju ke Halaman Pengajuan Seminar PKL.</p>
                                    <div class="d-flex justify-content-center mb-2">

                                        <a href="{{ route('seminar-pkl.index') }}" class="btn btn-success shadow">
                                            Halaman Seminar PKL
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary mb-3">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-0 text-white">
                                        Informasi PKL
                                    </h6>
                                    <a href="{{ route('pengerjaan-pkl.edit', ['pengerjaan_pkl' => $member->pkl->id ]) }}" class="btn btn-warning text-sm">
                                        <i class='tf-icons bx bx-edit-alt'></i> Edit
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive text-wrap">
                                    <table class="table table-borderless">
                                        <thead>
                                            <tr>
                                                <th>Judul</th>
                                                <th>Lama Waktu</th>
                                                <th>Tanggal Mulai</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>{{ $member->pkl->title }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $member->pkl->life_time > 90 ? 'warning' : 'success'}} me-1 text-uppercase">{{ $member->pkl->life_time }} hari</span>
                                                </td>
                                                <td>{{ $member->pkl->start_date_convert }}</td>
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
                                    <table class="table table-borderless">
                                        <thead>
                                            <tr>
                                                <th colspan="3">Pembimbing PKL</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (empty($member->pkl->supervisor))
                                            <tr>
                                                <td class="text-danger fst-italic">Pembimbing Belum Ditentukan</td>
                                            </tr>
                                            @else
                                            <tr>
                                                <td width="5%">
                                                    <div class="d-inline-block avatar avatar-md pull-up">
                                                        <img src="{{ $member->pkl->supervisor->lecturer->user->image_profile }}" alt="Foto"
                                                            class="object-fit-cover rounded-circle" />
                                                    </div>
                                                </td>
                                                <td>
                                                    {{ $member->pkl->supervisor->lecturer->user->full_name }} <br>
                                                    <span class="badge bg-primary me-1">Pembimbing Utama</span>
                                                </td>
                                            </tr>
                                            @endif
                                        </tbody>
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
                                        Progress PKL
                                    </h6>
                                    <a href="{{ route('pkl.progress.create', $member->pkl->id) }}"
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
                                                <th>Penginput</th>
                                                <th>Tanggal</th>
                                                <th>Judul</th>
                                                <th>Deskripsi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($member->pkl->progresses->isEmpty())
                                            <tr>
                                                <td colspan="4">
                                                <img src="{{ asset('img/illustrations/page-misc-error-light.png') }}"
                                                    width="300" class="img-fluid mx-auto d-block">
                                                </td>
                                            </tr>
                                            @else

                                            @foreach ($member->pkl->progresses as $progress)
                                            <tr>
                                                <td>{{ $loop->iteration }}.</td>
                                                <td class="fw-semibold">{{ $progress->member->full_name }}</td>
                                                <td>{{ $progress->date_convert }}</td>
                                                <td>{{ $progress->title }}</td>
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

                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary mb-3">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-0 text-white">
                                        Tempat PKL
                                    </h6>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="mb-3 row">
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Nama Instansi</label>
                                        <div class="input-group input-group-merge">
                                            <input type="text" class="form-control" value="{{ $member->pkl->place->name }}"
                                                disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Sektor</label>
                                        <div class="input-group input-group-merge">
                                            <input type="text" class="form-control" value="{{ $member->pkl->place->sector }}"
                                                disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Telepon</label>
                                        <div class="input-group input-group-merge">
                                            <input type="text" class="form-control" value="{{ $member->pkl->place->phone_number }}"
                                                disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Pembimbing Lapangan</label>
                                        <div class="input-group input-group-merge">
                                            <input type="text" class="form-control"
                                                value="{{ $member->pkl->place->person_in_charge }}" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Jabatan Pembimbing Lapangan</label>
                                        <div class="input-group input-group-merge">
                                            <input type="text" class="form-control"
                                                value="{{ $member->pkl->place->position_person_in_charge }}" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary mb-3">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-0 text-white">
                                        Kelompok PKL
                                    </h6>
                                </div>
                            </div>
                            <div class="card-body">

                                <div class="table-responsive text-nowrap">
                                    <table class="table table-borderless small">
                                        <thead>
                                            <tr class="text-nowrap">
                                                <th></th>
                                                <th>NIM</th>
                                                <th>
                                                    <i class='tf-icons bx bx-user'></i>
                                                    Nama Anggota
                                                </th>
                                                <th>Role</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($member->pkl->members as $member)
                                            <tr>
                                                <td>
                                                    <div class="avatar avatar-sm pull-up mx-auto">
                                                        <img src="{{ $member->student->user->image_profile }}" alt="Foto"
                                                            class="object-fit-cover rounded-circle" />
                                                    </div>
                                                </td>
                                                <td>{{ $member->student->nim }}</td>
                                                <td>
                                                    <strong>{{ $member->full_name }}</strong>
                                                </td>
                                                <td>
                                                    @if ($member->role === "Ketua")
                                                    <span class="badge bg-label-primary me-1">{{ $member->role }}</span>
                                                    @else
                                                    <span class="badge bg-label-info me-1">{{ $member->role }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif ($member->path->name === "MBKM")
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header bg-info mb-3">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-0 text-white">
                                    Progress Program Merdeka Belajar – Kampus Merdeka
                                </h6>
                                <a href="{{ route('pkl.progress.create', $member->pkl->id) }}"
                                    class="btn btn-success btn-sm"
                                    data-bs-toggle="tooltip" data-bs-offset="0,4"
                                    data-bs-placement="top" data-bs-html="true" title="Tambah Progress">
                                    <span class="tf-icons bx bxs-plus-circle"></span> &nbsp; Tambah Kemajuan
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info alert-dismissible fw-semibold small" role="alert">
                                Silahkan untuk terus menuliskan progress.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <div class="table-responsive text-wrap">
                                <table class="table table-borderless small">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Penginput</th>
                                            <th>Tanggal</th>
                                            <th>Judul</th>
                                            <th>Deskripsi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($member->pkl->progresses->isEmpty())
                                        <tr>
                                            <td colspan="5">
                                            <img src="{{ asset('img/illustrations/page-misc-error-light.png') }}"
                                                width="300" class="img-fluid mx-auto d-block">
                                            </td>
                                        </tr>
                                        @else

                                        @foreach ($member->pkl->progresses as $progress)
                                        <tr>
                                            <td>{{ $loop->iteration }}.</td>
                                            <td class="fw-semibold">{{ $progress->member->full_name }}</td>
                                            <td>{{ $progress->date_convert }}</td>
                                            <td>{{ $progress->title }}</td>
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
                @endif
                @endif
            @endif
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $('.select2.path').select2({
        theme: 'bootstrap-5'
    })

</script>
@endsection
