@extends('layouts.base')
@section('title', 'Update Jadwal Sertifikasi | ' . config('app.name'))
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Sertifikasi /</span> Jadwal Sertifikasi / Update
    </h4>
    @if(session()->has('message'))
        <x-alert status="{{ session('status') }}"
            message="{{ session('message') }}" />
    @endif

    <div class="row">
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Update Jadwal Sertifikasi</h5>
                </div>
                <div class="card-body">
                    <small class="text-danger fst-italic">* required</small>
                    <form method="POST" action="{{ route('jadwal-sertifikasi.update', $schedule->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="row mb-3">
                            <label class="form-label">Nama Sertifikasi *</label>
                            <div class="input-group input-group-merge">
                                <select class="form-select select2" data-placeholder="Pilih Sertifikasi" required
                                    name="certification_id">
                                    <option></option>
                                    @foreach($certifications as $certification)
                                        <option value="{{ $certification->id }}" {{ $certification->id === $schedule->certification_id ? 'selected' : ''}}>{{ $certification->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    Tanggal Mulai *
                                </label>
                                <div class="input-group input-group-merge">
                                    <input type="date" class="form-control" name="start_date"
                                    value="{{ $schedule->start_date }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    Tanggal Selesai
                                </label>
                                <div class="input-group input-group-merge">
                                    <input type="date" class="form-control" name="end_date"
                                    value="{{ $schedule->end_date }}">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    Jam Mulai
                                </label>
                                <div class="input-group input-group-merge">
                                    <input type="time" class="form-control" name="start_time"
                                    value="{{ $schedule->start_time }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    Tanggal Selesai
                                </label>
                                <div class="input-group input-group-merge">
                                    <input type="time" class="form-control" name="end_time"
                                    value="{{ $schedule->end_time }}">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Tempat
                            </label>
                            <div class="input-group input-group-merge">
                                <input type="text" class="form-control" name="place"
                                value="{{ $schedule->place }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Kuota Pendaftar *
                            </label>
                            <div class="input-group input-group-merge">
                                <input type="number" class="form-control" name="quota" required
                                value="{{ $schedule->quota }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Deskripsi Sertifikasi
                            </label>
                            <div class="input-group input-group-merge">
                                <textarea rows="2" class="form-control" name="description">{{ $schedule->description }}</textarea>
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
        theme: 'bootstrap-5',
    })
</script>
@endsection
