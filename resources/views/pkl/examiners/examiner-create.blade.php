@extends('layouts.base')

@section('title', 'Penguji PKL | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">PKL /</span> Penguji / Atur
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="row">
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Penguji</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('penguji-pkl.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">
                                Ketua
                            </label>
                            <div class="input-group input-group-merge">
                                <select class="form-select select2" data-placeholder="Pilih Penguji" required
                                    name="examiners[]">
                                    <option></option>
                                    @foreach ($lecturers as $lecturer)
                                    <option value="{{ $lecturer->id }}">{{ $lecturer->user->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Penguji 1
                            </label>
                            <div class="input-group input-group-merge">
                                <select class="form-select select2" data-placeholder="Pilih Penguji" required
                                    name="examiners[]">
                                    <option></option>
                                    @foreach ($lecturers as $lecturer)
                                    <option value="{{ $lecturer->id }}">{{ $lecturer->user->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Pembimbing
                            </label>
                            <div class="input-group input-group-merge">
                                <select class="form-select select2" data-placeholder="Pilih Pembimbing" required
                                    name="examiners[]">
                                    <option></option>
                                    @foreach ($lecturers as $lecturer)
                                    <option value="{{ $lecturer->id }}" {{ $pkl->supervisor->lecturer_id === $lecturer->id ? 'selected' : '' }} >{{ $lecturer->user->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <input type="hidden" name="pkl_id" value="{{ $pkl->id }}">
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
@stop
