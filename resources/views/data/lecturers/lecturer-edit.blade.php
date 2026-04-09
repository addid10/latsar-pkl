@extends('layouts.base')

@section('title', 'Dosen | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Data /</span> Dosen / Update
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif


    <!-- Basic Layout & Basic with Icons -->
    <div class="row">
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Update Dosen</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('dosen.update', $lecturer->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-sm-4 col-md-4">
                                <div class="w-100 mt-2">
                                    <img src="{{ $lecturer->user->image_profile }}" alt="Foto"
                                        class="rounded-circle w-px-150 h-px-150 object-fit-cover rounded mx-auto d-block" />
                                </div>
                                <div class="row mb-3">
                                    <label class="form-label">Upload Foto</label>
                                    <div class="input-group">
                                        <input type="file" class="form-control" name="image" />
                                        <input type="hidden" name="old_image" value="{{ $lecturer->user->image }}">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="form-label">Bidang Keahlian</label>
                                    <div class="input-group input-group-merge">
                                        <select class="form-select select2" data-placeholder="Pilih Bidang Keahlian" required
                                            name="areas[]" multiple>
                                            <option></option>
                                            @foreach ($areas as $area)
                                            <option value="{{ $area->id }}" {{ (in_array($area->id, $areaOfInterests) ? 'selected' : '')}}>{{ $area->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-8 col-md-8">
                                <div class="row mb-3">
                                    <div class="col-sm-6 col-md-6">
                                        <label class="form-label">NIP</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="bx bx-id-card"></i></span>
                                            <input type="text" class="form-control" name="nip" placeholder=""
                                                value="{{ $lecturer->nip }}" />
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6">
                                        <label class="form-label">NIDN</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="bx bx-id-card"></i></span>
                                            <input type="text" class="form-control" name="nidn" placeholder=""
                                                value="{{ $lecturer->nidn }}"  />
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="form-label">Nama Dosen</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text">
                                            <i class="bx bx-user"></i></span>
                                        <input type="text" class="form-control ml-1" name="full_name" placeholder=""
                                            value="{{ $lecturer->user->full_name }}" required />
                                    </div>
                                    <div class="form-text">
                                        Nama lengkap digunakan dalam berita acara.
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="form-label">Username</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text">
                                            <i class="bx bx-user"></i></span>
                                        <input type="text" class="form-control ml-1" name="name" placeholder=""
                                            value="{{ $lecturer->user->name }}" required />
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
                                            value="{{ $lecturer->user->email }}" required />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-6 col-md-6">
                                        <label class="form-label">Posisi</label>
                                        <div class="input-group input-group-merge">
                                            <select class="form-select select2" data-placeholder="Pilih Posisi"
                                                name="position_id">
                                                <option></option>
                                                @foreach ($positions as $position)
                                                <option value="{{ $position->id }}"
                                                    {{ $position->id == $lecturer->position_id ? 'selected' : '' }}>
                                                    {{ $position->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6">
                                        <label class="form-label">Golongan</label>
                                        <div class="input-group input-group-merge">
                                            <select class="form-select select2" data-placeholder="Pilih Golongan"
                                                name="rank_id">
                                                <option></option>
                                                @foreach ($ranks as $rank)
                                                <option value="{{ $rank->id }}"
                                                    {{ $rank->id == $lecturer->rank_id ? 'selected' : '' }}>
                                                    {{ $rank->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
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

</script>
@endsection
