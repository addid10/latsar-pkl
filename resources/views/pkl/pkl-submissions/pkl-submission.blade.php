@extends('layouts.base')

@section('title', 'Pendaftaran PKL | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">PKL /</span> Pendaftaran PKL</h4>

    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif
    <div class="row">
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

            @if (empty(Auth::user()->student->member) || empty($member->pkl))
            <div class="col-md-12">
                <div class="card mb-4">
                    <h5 class="card-header">Pendaftaran PKL</h5>
                    <div class="card-body">
                        <small class="text-danger fst-italic">* required</small>
                        <form action="{{ route('pendaftaran-pkl.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Jalur PKL *</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class='bx bx-street-view'></i></span>
                                    <select class="form-select select2 path" name="pkl_path_id" required>
                                        @foreach ($paths as $path)
                                        <option value="{{ $path->id }}">{{ $path->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mb-5">
                                <label class="form-label">Rencana PKL</label>
                                <div class="input-group input-group-merge">
                                    <textarea rows="3" class="form-control" name="description"></textarea>
                                </div>
                            </div>
                            <h6 class="mb-0">Profile Ketua PKL</h6>
                            <div class="form-text mb-1">
                                Pendaftar PKL dianggap sebagai Ketua PKL.
                            </div>
                            <div class="mb-4 row">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Ketua</label>
                                    <div class="input-group input-group-merge">
                                        <input type="text" class="form-control" value="{{ Auth::user()->full_name }}"
                                            disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">NIM Ketua</label>
                                    <div class="input-group input-group-merge">
                                        <input type="text" class="form-control" value="{{ Auth::user()->student->nim }}"
                                            disabled>
                                    </div>
                                </div>
                            </div>
                            <h6 class="mb-0">Anggota PKL</h6>
                            <div class="mb-4">
                                <div class="input-pkl-member">
                                    <div class="mb-3">
                                        <label class="form-label">Anggota ke-1</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class='bx bx-user'></i></span>
                                            <select class="form-select select2 non-pkl-student" name="student_ids[]"
                                                data-placeholder="Pilih Anggota" required>
                                                <option value=""></option>
                                                @foreach ($nonPklStudents as $student)
                                                <option value="{{ $student->id }}">
                                                    {{ $student->nim }} | {{ $student->user->full_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <span class="badge bg-info me-1 text-uppercase">NIM | NAMA MAHASISWA</span>
                                    </div>
                                </div>
                                <div class="d-flex flex-row-reverse gap-2">
                                    <div>
                                        <button type="button" class="btn rounded-pill btn-danger mt-2 reduce-member"
                                            disabled onclick="return confirm('Yakin ingin menghapusnya?')">
                                            <i class='tf-icons bx bx-minus'></i>&nbsp; Kurangi Anggota
                                        </button>
                                    </div>
                                    <div>
                                        <button type="button" class="btn rounded-pill btn-success mt-2 add-member">
                                            <i class='tf-icons bx bx-plus'></i>&nbsp; Tambah Anggota
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <h6 class="mb-0">Instansi Tempat PKL</h6>
                            <div class="mb-3 row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Nama Instansi *</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text"><i class='bx bx-street-view'></i></span>
                                        <input type="text" class="form-control" name="place_name" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Sektor Instansi</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text"><i class='bx bx-compass'></i></span>
                                        <input type="text" class="form-control" name="sector">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Telepon Instansi *</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text"><i class='bx bxs-phone'></i></span>
                                        <input type="text" class="form-control" name="place_phone" required>
                                    </div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Alamat Instansi *</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text"><i class='bx bxs-map'></i></span>
                                        <textarea rows="2" class="form-control" name="address" required></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Pembimbing Lapangan</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text"><i class='bx bx-user-voice'></i></span>
                                        <input type="text" class="form-control" name="person_in_charge">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jabatan Pembimbing Lapangan</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text"><i class='bx bxs-briefcase'></i></span>
                                        <input type="text" class="form-control" name="position_person_in_charge">
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn rounded-pill btn-primary mt-2"
                                    onclick="return confirm('Apakah anda yakin ingin mengajukannya?')">
                                    <i class='tf-icons bx bxs-save'></i>&nbsp; Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @else
                @if (Auth::user()->student->member->pkl->haveMemberNotApprove())

                    @if ($member->role === "Ketua")
                    <h2 class="mb-2 mx-2 text-center">Menunggu Persetujuan 😖</h2>
                    <p class="mb-4 mx-2 text-center">Silahkan menghubungi anggota PKL lain untuk meminta persetujuan.</p>

                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header">
                                <div class="d-flex justify-content-between">
                                    <h6>
                                        Kelompok PKL
                                    </h6>
                                    <form method="POST" action="{{ route('pendaftaran-pkl.destroy', $member->pkl->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger text-sm"
                                            onclick="return confirm('Apakah kamu yakin ingin membatalkannya?')">
                                            <i class='tf-icons bx bx-x'></i> Batalkan Pengajuan
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="table-responsive text-nowrap">
                                <table class="table">
                                    <thead>
                                        <tr class="text-nowrap">
                                            <th></th>
                                            <th>NIM</th>
                                            <th>
                                                <i class='tf-icons bx bx-user'></i>
                                                Nama Anggota
                                            </th>
                                            <th>Role</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($member->pkl->members as $member)
                                        <tr>
                                            <td>
                                                <div class="avatar avatar-sm pull-up">
                                                    <img src="{{ $member->student->user->image_profile }}" alt="Foto"
                                                        class="object-fit-cover rounded-circle" />
                                                </div>
                                            </td>
                                            <td>{{ $member->student->nim }}</td>
                                            <td>
                                                <strong>{{ $member->full_name }}</strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-label-info me-1">{{ $member->role }}</span>
                                            </td>
                                            <td>
                                                @if ($member->is_accepted === 0)
                                                <span class="badge rounded-pill bg-warning">Menunggu</span>
                                                @elseif ($member->is_accepted === 1)
                                                <span class="badge rounded-pill bg-success">Setuju</span>
                                                @else
                                                <span class="badge rounded-pill bg-danger">Ditolak</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($member->id !== auth()->user()->student->member->id)
                                                <a href="{{ route('pendaftaran-pkl.edit', $member->id) }}" data-bs-toggle="tooltip"
                                                    data-bs-offset="0,4" data-bs-placement="right" data-bs-html="true" title="Edit"
                                                    target="_blank" class="btn btn-icon btn-warning">
                                                    <i class='tf-icons bx bx-edit-alt'></i>
                                                </a>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @elseif ($member->role === "Anggota")
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <span class="tf-icons bx bx-envelope bx-sm"></span>
                                    Undangan PKL
                                </h6>
                                <p class="card-text">
                                    Kamu mendapatkan undangan untuk menjadi anggota kelompok PKL, yang diketuai oleh
                                    {{ $member->pkl->student_leader->full_name }}. Silahkan untuk menyetujui atau menolak
                                    undangannya. Setelah menyetujui, kamu akan terdaftar sebagai anggota kelompoknya.
                                </p>
                                <div class="alert alert-warning">
                                    <h6 class="alert-heading fw-bold mb-1">Apakah anda yakin dengan keputusannya?
                                    </h6>
                                    <p class="mb-0">Setelah memutuskan, anda tidak dapat mengulangi langkahnya. Tolong
                                        untuk berhati-hati.</p>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <div>
                                        <button id="{{ $member->id }}" type="button" class="btn btn-success accepted">
                                            <i class='tf-icons bx bx-check'></i> Terima
                                        </button>
                                        <button id="{{ $member->id }}" type="button" class="btn btn-danger rejected">
                                            <i class='tf-icons bx bx-x'></i> Tolak
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header">
                                <div class="d-flex justify-content-between">
                                    <h6>
                                        Informasi PKL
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
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Rencana PKL</label>
                                        <div class="input-group input-group-merge">
                                            <textarea rows="2" class="form-control" name="address"
                                                disabled>{{ $member->pkl->description }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    @if ($member->pkl->is_coordinator_approved === 0)
                        <div class="col-md-12">
                            <div class="card mb-4">
                                <div class="alert alert-primary mb-0" role="alert">
                                    <div class="d-flex justify-content-between">
                                        <div class="d-inline-block">
                                            Menunggu Persetujuan <b>Koordinator PKL</b>. Silahkan menghubunginya untuk info lebih
                                            lanjut.
                                        </div>
                                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif ($member->pkl->is_coordinator_approved === -1)
                        <div class="col-md-12 mb-4">
                            <div class="card mb-2">
                                <div class="alert alert-danger mb-0" role="alert">
                                    <div class="d-flex justify-content-between">
                                        <div class="d-inline-block">
                                            <b>Koordinator PKL</b> menolak pendaftaran PKL. Lakukan pendaftaran ulang dengan
                                            meng-<i>click</i> tombol Batalkan Pendaftaran.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center">
                                <form method="POST" action="{{ route('pendaftaran-pkl.destroy', $member->pkl->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger text-sm"
                                        onclick="return confirm('Apakah kamu yakin ingin membatalkannya?')">
                                        <i class='tf-icons bx bx-x'></i> Batalkan Pendaftaran
                                    </button>
                                </form>
                            </div>
                        </div>
                    @elseif ($member->pkl->is_coordinator_approved === 1)

                    @if (empty($member->pkl->title))
                    <div class="col-md-12 mb-4">
                        <div class="card">
                            <div class="alert alert-success mb-0" role="alert">
                                <div class="d-flex justify-content-between">
                                    <div class="d-inline-block">
                                        <b>Koordinator PKL</b> menerima pendaftaran PKL.
                                        Silahkan tentukan judul dan <i>upload</i> surat balasan tempat PKL.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
                    @else

                    @if ($member->path->name === "Reguler")
                        <div class="col-md-12 mb-2">
                            <div class="card">
                                <div class="alert alert-success small mb-0" role="alert">
                                    <div class="d-flex justify-content-between">
                                        <div class="d-inline-block">
                                            <b>Koordinator PKL</b> menerima pendaftaran PKL.
                                            Judul dan Surat Balasan telah diajukan. Silahkan untuk menuju ke Halaman PKL.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif ($member->path->name === "MBKM")
                    <div class="col-md-12 mb-2">
                        <div class="card">
                            <div class="alert alert-success small mb-0" role="alert">
                                <div class="d-flex justify-content-between">
                                    <div class="d-inline-block">
                                        Telah berhasil <b>melakukan pendaftaran PKL jalur MBKM</b>.
                                        Silahkan untuk menuju ke Halaman PKL.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="col-md-12 mb-5">
                        <div class="d-flex justify-content-center">
                            <a href="{{ route('pengerjaan-pkl.index') }}" class="btn btn-primary text-sm">
                                <i class='tf-icons bx bx-file'></i> Halaman Pengerjaan PKL
                            </a>
                        </div>
                    </div>
                    @endif

                @endif

                @if (empty($member->pkl->title))
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header bg-primary mb-3">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-0 text-white">
                                        Informasi PKL
                                    </h6>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="mb-3 row">
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Judul PKL</label>
                                        <div class="input-group input-group-merge">
                                            <input type="text" class="form-control" value="{{ $member->pkl->title }}" disabled>
                                        </div>
                                        <div class="form-text">Judul bisa ditentukan setelah koordinator menyetujui.</div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Rencana PKL</label>
                                        <div class="input-group input-group-merge">
                                            <textarea rows="4" class="form-control" name="address"
                                                disabled>{{ $member->pkl->description }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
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
                            <div class="table-responsive text-nowrap">
                                <table class="table">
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
                @endif

            @endif

        @endif

        @endif
    </div>
</div>

<div class="bs-toast toast toast-placement-ex m-2 bg-danger" role="alert" aria-live="assertive" aria-atomic="true"
    data-delay="2000">
    <div class="toast-header">
        <i class="bx bx-bell me-2"></i>
        <div class="me-auto fw-semibold">Bootstrap</div>
        <small>11 mins ago</small>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body">Fruitcake chocolate bar tootsie roll gummies gummies jelly beans
        cake.</div>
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

    function nonPklStudentFormat(data) {
        let r = data.text.split('| ')
        if (!data.id) {
            return $(`<div class="row">
                <div class="col-md-3 col-lg-3 text-weight-bold">NIM</div>
                <div class="col-md-3 col-lg-3 text-weight-bold">Nama</div>
            </div>`)
        }

        return $(
            `<div class="row">
                <div class="col-md-3 col-lg-3">${r[0]}</div>
                <div class="col-md-3 col-lg-3">${r[1]}</div>
            </div>`
        )
    }

    $('.select2.non-pkl-student').select2({
        theme: 'bootstrap-5',
        templateResult: nonPklStudentFormat,
    })

</script>
@include('pkl.pkl-submissions.pkl-submission-js')
@endsection
