@extends('layouts.base')

@section('title', 'User | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Data /</span> User / Tambah
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif


    <div class="row">
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Tambah Role ke User</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('peran-user.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row mb-3">
                            <label class="form-label">Nama User</label>
                            <div class="input-group input-group-merge">
                                <select id="user-select" class="form-select select2" data-placeholder="Pilih User"
                                    name="user_id">
                                    <option></option>
                                    @foreach ($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="form-label">Role</label>
                            <div class="input-group input-group-merge">
                                <select id="role-select" class="form-select select2" data-placeholder="Pilih Role"
                                    name="roles[]" multiple>
                                    <option></option>
                                    @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn rounded-pill btn-primary mt-2"
                                onclick="confirm('Apakah anda yakin ingin menyimpannya?')">
                                <i class='tf-icons bx bxs-save'></i>&nbsp; Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Tambah User</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('user.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-sm-12 col-md-12">
                                <div class="row mb-3">
                                    <label class="form-label">Nama User</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text">
                                            <i class="bx bx-user"></i></span>
                                        <input type="text" class="form-control ml-1" name="full_name"
                                            placeholder="Nama Lengkap Dengan Gelar" value="{{ old('full_name') }}" required />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="form-label">Username</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text">
                                            <i class="bx bx-user"></i></span>
                                        <input type="text" class="form-control ml-1" name="name" placeholder="" value="{{ old('name') }}"
                                            required />
                                    </div>
                                    <div class="form-text">
                                        Username digunakan untuk login.
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="form-label">Email</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text">
                                            <i class='bx bx-envelope'></i></span>
                                        <input type="text" class="form-control ml-1" name="email" placeholder=""
                                            value="{{ old('email') }}" required />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="form-label">Password</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text">
                                            <i class='bx bx-key'></i></span>
                                        <input type="password" class="form-control ml-1" name="password" placeholder=""
                                            value="" required minlength="6" />
                                    </div>
                                    <div class="form-text">
                                        Minimal 6.
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="form-label">Konfirmasi Password</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text">
                                            <i class='bx bx-key'></i></span>
                                        <input type="password" class="form-control ml-1" name="confirm_password" placeholder=""
                                            value="" required />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="form-label">Upload Foto</label>
                                    <div class="input-group">
                                        <input type="file" class="form-control" name="image" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="form-label">Role</label>
                                    <div class="input-group input-group-merge">
                                        <select class="form-select select2" data-placeholder="Pilih Role"
                                            name="roles[]" value="{{ old('roles') }}" multiple>
                                            <option></option>
                                            @foreach ($roles as $role)
                                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn rounded-pill btn-primary mt-2"
                                onclick="confirm('Apakah anda yakin ingin menyimpannya?')">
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
<script>
    $('.select2').select2({
        theme: 'bootstrap-5'
    })

    $('#user-select').change( function() {
        $('#role-select').val('')

        let id = $(this).val()

        $.ajax({
            url: "peran/" + id,
            success: function(selectedRoles) {
                $('#role-select').select2('val', [selectedRoles])
            }
        })
    })

</script>
@endsection
