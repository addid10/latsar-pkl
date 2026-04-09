@extends('layouts.base')

@section('title', 'Update Dosen Pembimbing | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Tugas Akhir /</span> Dosen Pembimbing / Update
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif


    <!-- Basic Layout & Basic with Icons -->
    <div class="row">
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h6 class="mb-0">Update Dosen Pembimbing</h6>
                </div>
                @if ($supervisor->is_approved === 0)
                <div class="card-body">
                    <form method="POST" action="{{ route('pembimbing.update', $supervisor->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @if ($supervisor->role == 1)
                        <div class="mb-3">
                            <label class="form-label">Pembimbing</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class='bx bx-user'></i></span>
                                <select class="form-select select2" data-placeholder="Pilih pembimbing utama" required
                                    name="lecturer_id" required>
                                    <option></option>
                                    @foreach ($mainSupervisors as $mainSupervisor)
                                    <option value="{{ $mainSupervisor->id }}">{{ $mainSupervisor->user->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        @elseif ($supervisor->role == 2)
                        <div class="mb-3">
                            <label class="form-label">Pembimbing</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class='bx bx-user'></i></span>
                                <select class="form-select select2" data-placeholder="Pilih pembimbing pendamping"
                                    name="lecturer_id" required>
                                    <option></option>
                                    @foreach ($secondarySupervisors as $secondarySupervisor)
                                    <option value="{{ $secondarySupervisor->id }}" {{ $supervisor->lecturer_id === $secondarySupervisor->id ? 'selected' : '' }}>{{ $secondarySupervisor->user->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <div class="input-group input-group-merge">
                                <input type="text" class="form-control"
                                value="{{ $supervisor->is_approved === 1 ? 'Pembimbing Utama' : 'Pembimbing Pendamping' }}"
                                disabled>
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

                @endif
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
