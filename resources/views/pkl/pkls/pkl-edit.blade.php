@extends('layouts.base')

@section('title', 'Edit PKL | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">PKL /</span> PKL / Edit
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="row">
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header bg-primary mb-3">
                    <div class="d-flex justify-content-between">
                        <h6 class="mb-0 text-white">
                            Edit PKL
                        </h6>
                    </div>
                </div>
                <div class="card-body">
                    <small class="text-danger fst-italic">* required</small>
                    <form method="POST" action="{{ route('pkl.update', $pkl->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label">Judul PKL</label>
                                <div class="input-group input-group-merge">
                                    <input type="text" class="form-control" name="title"
                                    value="{{ $pkl->title }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label">Rencana/Deskripsi</label>
                                <div class="input-group input-group-merge">
                                    <textarea rows="2" class="form-control" name="description" required>{{ $pkl->description }}</textarea>
                                </div>
                            </div>
                        </div>
                        <h6 class="mb-0">Instansi Tempat PKL</h6>
                        <div class="mb-3 row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Nama Instansi *</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class='bx bx-street-view'></i></span>
                                    <input type="text" class="form-control" name="place_name" required
                                    value="{{ $pkl->place->name }}">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Sektor Instansi</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class='bx bx-compass'></i></span>
                                    <input type="text" class="form-control" name="sector"
                                    value="{{ $pkl->place->sector }}">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Telepon Instansi *</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class='bx bxs-phone'></i></span>
                                    <input type="text" class="form-control" name="place_phone" required
                                    value="{{ $pkl->place->phone_number }}">
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Alamat Instansi *</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class='bx bxs-map'></i></span>
                                    <textarea rows="2" class="form-control" name="address" required>{{ $pkl->place->address }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pembimbing Lapangan</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class='bx bx-user-voice'></i></span>
                                    <input type="text" class="form-control" name="person_in_charge"
                                    value="{{ $pkl->place->person_in_charge }}">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jabatan Pembimbing Lapangan</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class='bx bxs-briefcase'></i></span>
                                    <input type="text" class="form-control" name="position_person_in_charge"
                                    value="{{ $pkl->place->position_person_in_charge }}">
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn rounded-pill btn-primary mt-2"
                                onclick="return confirm('Apakah anda yakin ingin menyimpannya?')">
                                <i class='tf-icons bx bxs-save'></i>&nbsp; Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header bg-primary mb-3">
                    <div class="d-flex justify-content-between">
                        <h6 class="mb-0 text-white">
                            Anggota PKL
                        </h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead>
                                <tr class="text-nowrap">
                                    <th>#</th>
                                    <th></th>
                                    <th>NIM</th>
                                    <th>
                                        <i class='tf-icons bx bx-user'></i>
                                        Nama Anggota
                                    </th>
                                    <th>Role</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pkl->members as $member)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="avatar avatar-sm pull-up mx-auto">
                                            <img src="{{ $member->student->user->image_profile }}" alt="Foto"
                                                class="object-fit-cover rounded-circle" />
                                        </div>
                                    </td>
                                    <td>{{ $member->student->nim }}</td>
                                    <td>{{ $member->full_name }}
                                    </td>
                                    <td>
                                        <select class="form-select member-role" id="{{ $member->id }}"
                                            data-placeholder="Pilih Peran" required>
                                            @foreach ($memberRoles as $memberRole)
                                            <option value="{{ $memberRole->id }}" {{ $member->pkl_member_role_id === $memberRole->id ? 'selected' : ''}}>{{ $memberRole->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="text-wrap">
                                        {{-- <a href="anggota-pkl/{{$member->id}}/edit" class="btn btn-icon btn-warning">
                                            <i class='tf-icons bx bx-edit-alt'></i>
                                        </a> --}}
                                        <form class="d-inline-block" method="POST" action="{{ route('anggota-pkl.destroy', $member->id) }}"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-icon btn-danger"
                                                onclick="return confirm('Apakah anda yakin ingin menghapusnya?')">
                                                <i class='tf-icons bx bxs-trash'></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header bg-primary mb-3">
                    <div class="d-flex justify-content-between">
                        <h6 class="mb-0 text-white">
                            Tambah Anggota PKL
                        </h6>
                    </div>
                </div>
                <div class="card-body">
                    <small class="text-danger fst-italic">* required</small>
                    <form method="POST" action="{{ route('anggota-pkl.store') }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <label class="form-label">Anggota *</label>
                        <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class='bx bx-user'></i></span>
                            <select class="form-select select2 non-pkl-student" name="student_id"
                                data-placeholder="Pilih Anggota" required>
                                <option value=""></option>
                                @foreach ($nonPklStudents as $student)
                                <option value="{{ $student->id }}">
                                    {{ $student->nim }} | {{ $student->user->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <span class="badge bg-info me-1 text-uppercase">NIM | NAMA MAHASISWA</span>
                        <div class="d-flex justify-content-end">
                            <input type="hidden" name="pkl_id" value="{{ $pkl->id }}">
                            <input type="hidden" name="pkl_path_id" value="{{ $pkl->path_id }}">
                            <button type="submit" class="btn rounded-pill btn-primary mt-2"
                                onclick="return confirm('Apakah anda yakin ingin menyimpannya?')">
                                <i class='tf-icons bx bxs-save'></i>&nbsp; Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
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

    $('.select2.member-role').select2({
        theme: 'bootstrap-5',
    })

</script>
@include('pkl.pkls.pkl-edit-js')
@endsection
