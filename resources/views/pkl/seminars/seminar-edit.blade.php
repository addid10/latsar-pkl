@extends('layouts.base')

@section('title', 'Update Seminar PKL | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">PKL /</span> Seminar PKL / Update
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="row mt-5">
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Update Jadwal PKL</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">
                            Anggota
                        </label>
                        <ul class="list-unstyled users-list m-0 avatar-group d-flex align-items-center">
                            @foreach ($seminar->pkl->members as $member)
                            <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                            class="avatar avatar-lg pull-up" data-bs-original-title="{{ $member->full_name }}">
                                <img src="{{ $member->student->user->image_profile }}" alt="Avatar" class="rounded-circle">
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    <form method="POST" action="{{ route('jadwal-seminar-pkl.update', $seminar->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">
                                        Tanggal
                                    </label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text"><i class="bx bx-calendar"></i></span>
                                        <input type="date" class="form-control" name="date" required
                                            value="{{ $seminar->date }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">
                                        Waktu
                                    </label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text"><i class="bx bx-time"></i></span>
                                        <select class="form-select select2" data-placeholder="Pilih Waktu"
                                            name="seminar_hour_id" required>
                                            <option></option>
                                            @foreach ($seminarHours as $seminarHour)
                                            <option value="{{ $seminarHour->id }}"
                                                {{ $seminar->seminar_hour_id === $seminarHour->id ? 'selected' : '' }}>
                                                {{ $seminarHour->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Tempat
                            </label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-map"></i></span>
                                <select class="form-select select2" data-placeholder="Pilih Tempat"
                                    name="seminar_place_id" required>
                                    <option></option>
                                    @foreach ($seminarPlaces as $seminarPlace)
                                    <option value="{{ $seminarPlace->id }}"
                                        {{ $seminar->seminar_place_id === $seminarPlace->id ? 'selected' : '' }}>
                                        {{ $seminarPlace->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Jumlah Kuota Penonton
                            </label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-tv"></i></span>
                                <input type="number" class="form-control" name="watcher_quota" required
                                    value="{{ $seminar->watcher_quota }}">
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
@include('layouts.data-tables-css')
@endsection

@section('js')
@include('layouts.data-tables-js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $('.select2').select2({
        theme: 'bootstrap-5'
    })

</script>
@stop
