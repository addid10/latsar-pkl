@extends('layouts.base')

@section('title', 'Penguji | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Tugas Akhir /</span> Penguji / Atur
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="row">
        <div class="col-xxl">
            @if (! $log->examiners->isEmpty())
            <div class="alert alert-danger alert-dismissible" role="alert">
                <div class="d-flex justify-content-between">
                    <div>
                        <i class='tf-icons bx bx-info-circle bx-md'></i>&nbsp;
                    </div>
                    <div class="m-2">
                        <span class="fw-semibold">Penguji telah diatur.</span>
                        <span>
                            Mengatur ulang penguji sama dengan mereset penguji.
                            Setiap tindakan penguji sebelumnya akan terhapus.
                        </span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            <div class="card mb-4">
                <div class="card-header bg-primary mb-3">
                    <div class="d-flex justify-content-between">
                        <h6 class="mb-0 text-white">
                            Penguji
                        </h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">
                            Nama Mahasiswa
                        </label>
                        <div class="input-group input-group-merge">
                            <input type="text" class="form-control" value="{{ $log->ta->student->user->full_name }}"
                                disabled>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            Judul {{ $log->status->name }}
                        </label>
                        <div class="input-group input-group-merge">
                            <textarea rows="2" type="text" class="form-control"
                                disabled>{{ $log->ta->title }}</textarea>
                        </div>
                    </div>
                    @if ($log->examiners->isEmpty())
                    <form method="POST" action="{{ $route }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">
                                Penguji 1
                            </label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class='bx bx-user'></i></span>
                                <select class="form-select select2" data-placeholder="Pilih Penguji" required
                                    name="examiners[]">
                                    <option></option>
                                    @foreach ($lecturers as $lecturer)
                                    <option value="{{ $lecturer->id }}"
                                        @if ($log->status->name === "Tugas Akhir")
                                            @if (!$log->ta->previousLog->examiners->isEmpty())
                                                {{ $log->ta->previousLog->examiners[0]->lecturer_id === $lecturer->id ? 'selected' : '' }}
                                            @endif
                                        @endif>
                                        {{ $lecturer->user->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Penguji 2
                            </label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class='bx bx-user'></i></span>
                                <select class="form-select select2" data-placeholder="Pilih Penguji" required
                                    name="examiners[]">
                                    <option></option>
                                    @foreach ($lecturers as $lecturer)
                                    <option value="{{ $lecturer->id }}"
                                        @if ($log->status->name === "Tugas Akhir")
                                            @if (!$log->ta->previousLog->examiners->isEmpty())
                                                {{ $log->ta->previousLog->examiners[1]->lecturer_id === $lecturer->id ? 'selected' : '' }} @endif
                                            @endif>
                                        {{ $lecturer->user->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Penguji 3
                            </label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class='bx bx-user'></i></span>
                                <select class="form-select select2" data-placeholder="Pilih Penguji" required
                                    name="examiners[]">
                                    <option></option>
                                    @foreach ($lecturers as $lecturer)
                                    <option value="{{ $lecturer->id }}"
                                        @if ($log->status->name === "Tugas Akhir")
                                            @if (!$log->ta->previousLog->examiners->isEmpty())
                                                {{ $log->ta->previousLog->examiners[2]->lecturer_id === $lecturer->id ? 'selected' : '' }}
                                            @endif
                                        @else
                                            {{ $log->ta->main_supervisor_id === $lecturer->id ? 'selected' : '' }}
                                        @endif>
                                        {{ $lecturer->user->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Penguji 4
                            </label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class='bx bx-user'></i></span>
                                <select class="form-select select2" data-placeholder="Pilih Penguji"
                                    name="examiners[]">
                                    <option></option>
                                    @foreach ($lecturers as $lecturer)
                                    <option value="{{ $lecturer->id }}"
                                        @if ($log->status->name === "Tugas Akhir")
                                            @if (!$log->ta->previousLog->examiners->isEmpty())
                                                {{ $log->ta->previousLog->examiners[3]->lecturer_id === $lecturer->id ? 'selected' : '' }}
                                            @endif
                                        @else
                                            @if($log->ta->supervisor_count === 2)
                                                {{ $log->ta->secondary_supervisor_id === $lecturer->id ? 'selected' : '' }}
                                            @endif
                                        @endif>
                                        {{ $lecturer->user->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @if ($log->status->name === "Tugas Akhir")
                        <div class="mb-3">
                            <label class="form-label">
                                Penguji 5
                            </label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class='bx bx-user'></i></span>
                                <select class="form-select select2" data-placeholder="Pilih Penguji" required
                                    name="examiners[]">
                                    <option></option>
                                    @foreach ($lecturers as $lecturer)
                                    <option value="{{ $lecturer->id }}">{{ $lecturer->user->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @endif
                        <div class="d-flex justify-content-end">
                            <input type="hidden" name="log_id" value="{{ $log->id }}">
                            <input type="hidden" name="status" value="{{ $log->status->name }}">
                            <button type="submit" class="btn rounded-pill btn-primary mt-2"
                                onclick="return confirm('Apakah anda yakin ingin menyimpannya?')">
                                <i class='tf-icons bx bxs-save'></i>&nbsp; Simpan
                            </button>
                        </div>
                    </form>

                    @else
                    <form method="POST" action="{{ $route }}">
                        @csrf
                        @method('PUT')
                        @foreach ($log->examiners as $examiner)
                        <div class="mb-3">
                            <label class="form-label">
                                {{ $examiner->role }}
                            </label>
                            <div class="input-group input-group-merge">
                                <select class="form-select select2" data-placeholder="Pilih Penguji" required
                                    name="examiners[]">
                                    <option></option>
                                    @foreach ($lecturers as $lecturer)
                                    <option value="{{ $lecturer->id }}"
                                        {{ $examiner->lecturer_id === $lecturer->id ? 'selected' : '' }}>
                                        {{ $lecturer->user->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @endforeach
                        <div class="d-flex justify-content-end">
                            <input type="hidden" name="log_id" value="{{ $log->id }}">
                            <input type="hidden" name="status" value="{{ $log->status->name }}">
                            <button type="submit" class="btn rounded-pill btn-primary mt-2"
                                onclick="return confirm('Apakah anda yakin ingin melakukan reset terhadap penguji?')">
                                <i class='tf-icons bx bx-reset'></i>&nbsp; Reset Penguji
                            </button>
                        </div>
                    </form>
                    @endif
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
@stop
