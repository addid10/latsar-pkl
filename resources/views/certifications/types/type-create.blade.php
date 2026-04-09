@extends('layouts.base')

@section('title', 'Tambah Jenis Sertifikasi | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Sertifikasi /</span> Jenis Sertifikasi / Tambah
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif


    <!-- Basic Layout & Basic with Icons -->
    <div class="row">
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Tambah Jenis Sertifikasi</h5>
                </div>
                <div class="card-body">
                    <small class="text-danger fst-italic">* required</small>
                    <form method="POST" action="{{ route('jenis-sertifikasi.store') }}">
                        @csrf
                        <div class="row mb-3">
                            <label class="form-label">Jenis Sertifikasi *</label>
                            <div class="input-group input-group-merge">
                                <input type="text" class="form-control ml-1" name="name"
                                    placeholder="(Contoh:BNSP)" required/>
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
