@extends('layouts.base')

@section('title', 'Pendaftaran PKL | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">PKL /</span> Pendaftaran PKL MBKM</h4>

    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif
    <div class="row">
        @if(Auth::user()->student->is_finished_pkl === 1)
        <div class="d-flex justify-content-center">
            <div class="misc-wrapper">
                <h2 class="mb-2 mx-2 text-center">Telah Melaksanakan PKL</h2>
                <p class="mb-4 mx-2 text-center">Kerja bagus! 😊</p>
                <div class="mt-4">
                    <img src="{{ asset('img/illustrations/progress.png') }}" width="500"
                        class="img-fluid mx-auto d-block">
                </div>
            </div>
        </div>
        @else

        @if (empty(Auth::user()->student->member))
        <div class="col-md-12">
            <div class="card mb-4">
                <h5 class="card-header">Pendaftaran PKL versi MBKM</h5>
                <div class="card-body">
                    <small class="text-danger fst-italic">* required</small>
                    <form action="{{ route('pendaftaran-pkl-mbkm.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3 row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Tema/Program MBKM.</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class='bx bx-edit-alt'></i></span>
                                    <input type="text" class="form-control" name="title" required>
                                </div>
                                <div class="form-text">Tuliskan tema kampus merdeka yang diambil.</div>
                            </div>
                        </div>
                        <h6 class="mb-0">Profile Pendaftar</h6>
                        <div class="mb-4 row">
                            <div class="col-md-6">
                                <label class="form-label">Nama</label>
                                <div class="input-group input-group-merge">
                                    <input type="text" class="form-control" value="{{ Auth::user()->full_name }}"
                                        disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIM</label>
                                <div class="input-group input-group-merge">
                                    <input type="text" class="form-control" value="{{ Auth::user()->student->nim }}"
                                        disabled>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn rounded-pill btn-primary mt-2"
                                onclick="return confirm('Apakah anda yakin ingin mengajukannya?')">
                                <i class='tf-icons bx bxs-save'></i>&nbsp; Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @else
        @endif

        @endif
    </div>
</div>

<div class="bs-toast toast toast-placement-ex m-2 bg-danger" role="alert" aria-live="assertive" aria-atomic="true"
    data-delay="2000">
    <div class="toast-header">
        <i class="bx bx-bell me-2"></i>
        <div class="me-auto fw-semibold">Bootstrap</div>
        <small>11 mins ago</small>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body">Fruitcake chocolate bar tootsie roll gummies gummies jelly beans
        cake.</div>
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
<script>
    $('.select2.path').select2({
        theme: 'bootstrap-5'
    })

    function nonPklStudentFormat(data) {
        let r = data.text.split('| ')
        if (!data.id) {
            return $(`<div class="row">
                <div class="col-md-3 col-lg-3 text-weight-bold">NIM</div>
                <div class="col-md-3 col-lg-3 text-weight-bold">Nama</div>
            </div>`)
        }

        return $(
            `<div class="row">
                <div class="col-md-3 col-lg-3">${r[0]}</div>
                <div class="col-md-3 col-lg-3">${r[1]}</div>
            </div>`
        )
    }

    $('.select2.non-pkl-student').select2({
        theme: 'bootstrap-5',
        templateResult: nonPklStudentFormat,
    })

</script>
@endsection
