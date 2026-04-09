@extends('layouts.base')

@section('title', 'Jadwal Kerja | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Akademik /</span> Jadwal Kerja / Update
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif


    <!-- Basic Layout & Basic with Icons -->
    <div class="row">
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Update Jadwal Kerja</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('jadwal-kerja.update', $schedule->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="row mb-3">
                            <label class="form-label">Perihal</label>
                            <div class="input-group input-group-merge">
                                <input type="text" class="form-control ml-1" name="name"
                                    placeholder="" value="{{ $schedule->name }}" readonly/>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-6 col-md-6">
                                <label class="form-label">Tanggal Mulai</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-calendar-alt"></i></span>
                                    <input type="number" class="form-control" name="start_date"
                                        placeholder="" value="{{ $schedule->start_date }}"/>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6">
                                <label class="form-label">Tanggal Selesai</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-calendar-alt"></i></span>
                                    <input type="number" class="form-control" name="end_date"
                                        placeholder="" value="{{ $schedule->end_date }}"/>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-6 col-md-6">
                                <label class="form-label">Jam Mulai</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-clock"></i></span>
                                    <input type="time" class="form-control" name="start_time"
                                        placeholder="" value="{{ $schedule->start_time }}"/>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6">
                                <label class="form-label">Jam Selesai</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-clock"></i></span>
                                    <input type="time" class="form-control" name="end_time"
                                        placeholder="" value="{{ $schedule->end_time }}"/>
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
@include('data.schedules.schedule-js')
@stop
