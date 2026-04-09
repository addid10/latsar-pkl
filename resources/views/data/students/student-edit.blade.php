@extends('layouts.base')

@section('title', 'Mahasiswa | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Data /</span> Mahasiswa / Update
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif


    <!-- Basic Layout & Basic with Icons -->
    <div class="row">
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Update Mahasiswa</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('mahasiswa.update', $student->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-sm-4 col-md-4">
                                <div class="w-100 mt-2">
                                    <img src="{{ $student->user->image_profile }}" alt="Foto"
                                    class="rounded-circle w-px-150 h-px-150 object-fit-cover rounded mx-auto d-block" />
                                </div>
                                <div class="row mb-3">
                                    <label class="form-label">Upload Foto</label>
                                    <div class="input-group">
                                        <input type="file" class="form-control" name="image"/>
                                        <input type="hidden" name="old_image" value="{{ $student->user->image }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-8 col-md-8">
                                <div class="row mb-3">
                                    <label class="form-label">NIM</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text">
                                            <i class='bx bxs-id-card'></i></span>
                                        <input type="text" class="form-control ml-1" name="nim" placeholder=""
                                            value="{{ $student->nim }}" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="form-label">Nama Mahasiswa</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text">
                                            <i class="bx bx-user"></i></span>
                                        <input type="text" class="form-control ml-1" name="full_name" placeholder=""
                                            value="{{ $student->user->full_name }}" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="form-label">Username</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text">
                                            <i class="bx bx-user"></i></span>
                                        <input type="text" class="form-control ml-1" name="name" placeholder=""
                                            value="{{ $student->user->name }}" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="form-label">Email</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text">
                                            <i class='bx bx-envelope'></i></span>
                                        <input type="text" class="form-control ml-1" name="email" placeholder=""
                                            value="{{ $student->user->email }}" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="form-label">IPK</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text"><i class='bx bx-star'></i></span>
                                        <input type="text" class="form-control ml-1" name="ipk" placeholder=""
                                            value="{{ $student->ipk }}" />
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
@endsection

@section('js')
@stop
