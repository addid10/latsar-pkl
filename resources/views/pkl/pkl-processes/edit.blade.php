@extends('layouts.base')

@section('title', 'Pendaftaran PKL | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">PKL /</span> Pendaftaran PKL</h4>

    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header bg-success mb-3">
                    <div class="d-flex justify-content-between">
                        <h5 class="mb-0 text-white">
                            Update PKL
                        </h5>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('pengerjaan-pkl.update', $pkl->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3 row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Judul PKL</label>
                                <div class="input-group input-group-merge">
                                    <input type="text" class="form-control" name="title" value="{{  $pkl->title }}" required>
                                </div>
                                <div class="form-text">Judul bisa ditentukan setelah koordinator menyetujui.</div>
                            </div>
                        </div>
                        @if (empty($pkl->document))
                        <div class="row mb-3">
                            <label class="form-label">Surat Balasan Tempat PKL *</label>
                            <div class="input-group">
                                <input type="file" class="form-control" name="file" accept=".doc,.docx,.pdf" />
                            </div>
                            <div class="form-text">
                                Maks. 5 MB | Format: .doc, .docx, .pdf
                            </div>
                        </div>
                        @endif

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn rounded-pill btn-primary mt-2"
                                onclick="return confirm('Anda yakin ingin mengajukannya?')">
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection
