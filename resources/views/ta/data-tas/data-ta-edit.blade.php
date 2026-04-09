@extends('layouts.base')

@section('title', 'Update Tugas Akhir | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Tugas Akhir /</span> Data Tugas Akhir / Update
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif


    <div class="row">
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Update Tugas Akhir</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('data.tugas-akhir.update', $ta->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="row mb-3">
                                    <label class="form-label">Judul</label>
                                    <div class="input-group input-group-merge">
                                        <textarea rows="3" name="title" class="form-control ml-1">{{ $ta->title }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="form-label">Topik Penelitian</label>
                            <div class="input-group input-group-merge">
                                <select class="form-select select2" data-placeholder="Pilih Topik Penelitian" required
                                    name="areas[]" multiple>
                                    <option></option>
                                    @foreach ($areas as $area)
                                    <option value="{{ $area->id }}" {{ (in_array($area->id, $topics) ? 'selected' : '')}}>{{ $area->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pembimbing Utama*</label>
                            <div class="input-group input-group-merge">
                                <select class="form-select select2" data-placeholder="Pilih pembimbing utama" required
                                    name="supervisors[]">
                                    <option></option>
                                    @foreach ($mainSupervisors as $mainSupervisor)
                                    <option value="{{ $mainSupervisor->id }}" {{ $ta->main_supervisor_id === $mainSupervisor->id ? 'selected' : '' }}>{{ $mainSupervisor->user->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pembimbing Pendamping</label>
                            <div class="input-group input-group-merge">
                                <select class="form-select select2" data-placeholder="Pilih pembimbing pendamping"
                                    name="supervisors[]">
                                    <option></option>
                                    @foreach ($secondarySupervisors as $secondarySupervisor)
                                    <option value="{{ $secondarySupervisor->id }}" {{ $ta->secondary_supervisor_id === $secondarySupervisor->id ? 'selected' : '' }}>{{ $secondarySupervisor->user->full_name }}</option>
                                    @endforeach
                                </select>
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
