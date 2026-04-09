@extends('layouts.base')

@section('title', 'PKL Progress | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">PKL /</span> Progress</h4>

    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="row">
        <div class="col-xxl">
            <div class="card shadow-md mb-3">
                <div class="card-header bg-dark mb-3">
                    <div class="d-flex justify-content-between">
                        <h6 class="mb-0 text-white">
                            <i class="tf-icons bx bx-list-check"></i>
                            Daftar Progress
                        </h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive text-wrap">
                        <table class="table table-borderless small">
                            <thead class="small">
                                <tr>
                                    <th></th>
                                    <th>Penginput</th>
                                    <th>Tanggal</th>
                                    <th>Judul</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($progresses->isEmpty())
                                    <td class="text-danger fst-italic text-center" colspan="5">Belum Ada Progress</td>
                                @endif
                                @foreach ($progresses as $progress)
                                <tr>
                                    <td>{{ $loop->iteration }}.</td>
                                    <td class="fw-semibold">{{ $progress->member->full_name }}</td>
                                    <td>{{ $progress->date_convert }}</td>
                                    <td>{{ $progress->title }}</td>
                                    <td>{{ $progress->content }}</td>
                                </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card shadow-md">
                <div class="card-header bg-info mb-3">
                    <div class="d-flex justify-content-between">
                        <h6 class="mb-0 text-white">
                            Tambah Progress PKL
                        </h6>
                    </div>
                </div>
                <div class="card-body">
                    <small class="text-danger fst-italic">* required</small>
                    <form method="POST" action="{{ route('progress-pkl.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Judul *</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-edit-alt"></i></span>
                                <input class="form-control" name="title" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Isi</label>
                            <div class="input-group input-group-merge">
                                <textarea rows="3" class="form-control" name="content"></textarea>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <input type="hidden" name="pkl_id" value="{{ $pklId }}">
                            <button type="submit" class="btn rounded-pill btn-primary mt-2">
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
