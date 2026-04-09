@extends('layouts.base')

@section('title', 'Penilaian | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Pengujian /</span> Perbaikan & Penilaian
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="row">
        <div class="col-xxl">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-3">
                            <ul class="list-unstyled users-list m-0 avatar-group d-flex align-items-center">
                                @foreach ($examiner->pkl->members as $member)
                                <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                    class="avatar avatar-md pull-up" title=""
                                    data-bs-original-title="{{ $member->full_name }}">
                                        <img src="{{ $member->student->user->image_profile}}" alt="Avatar" class="rounded-circle">
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="col-sm-9">
                            <div class="mt-1">
                                <small>Judul Praktik Kerja Lapangan:</small>
                                <h6 class="mb-0 fw-normal">{{ $examiner->pkl->title }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <form action="{{ route('penilaian-pkl.update', $examiner->pkl->seminar->newsReport->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="pkl_news_report_id" value="{{ $examiner->pkl->seminar->newsReport->id }}">
                <input type="hidden" name="pkl_examiner_id" value="{{ $examiner->id }}">
                <input type="hidden" name="pkl_examiner_role" value="{{ $examiner->role }}">
                <div class="nav-align-top mb-4">
                    <ul class="nav nav-pills mb-3" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                                data-bs-target="#navs-pills-recap" aria-controls="navs-pills-recap"
                                aria-selected="true">
                                <i class="tf-icons bx bx-book"></i>
                                Rekapitulasi Penilaian
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                                data-bs-target="#navs-pills-result" aria-controls="navs-pills-result"
                                aria-selected="true">
                                <i class="tf-icons bx bxs-graduation"></i>
                                Hasil Seminar PKL
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content p-0">
                        <div class="tab-pane fade active show" id="navs-pills-recap" role="tabpanel">
                            <div class="row m-3">
                                <div class="col-sm-12">
                                    <small class="text-danger fst-italic">* required</small>
                                    <div class="mb-3">
                                        <div class="table-responsive text-wrap">
                                            <table class="table small">
                                                <thead>
                                                    <tr>
                                                        <th rowspan="2">No.</th>
                                                        <th rowspan="2">Nama Anggota</th>
                                                        <th colspan="4" class="text-center">Nilai (Akumulasi)</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Nilai Kelompok</th>
                                                        <th>Nilai Individu</th>
                                                        <th>Nilai Rata-Rata</th>
                                                        <th>Nilai Akhir</th>
                                                    </tr>
                                                </thead>
                                                @foreach ($examiner->pkl->members as $member)
                                                <tbody>
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $member->full_name }}</td>
                                                        <td>{{ $examiner->pkl->seminar->newsReport->group_score }}</td>
                                                        <td>{{ $member->individual_score }}</td>
                                                        <td>{{ $member->final_score }}</td>
                                                        <td>{{ $member->grade }}</td>
                                                    </tr>
                                                </tbody>
                                                @endforeach
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end mx-3 my-2">
                                <button type="button" class="next-step btn rounded-pill btn-primary mb-3">
                                    Selanjutnya
                                </button>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="navs-pills-result" role="tabpanel">
                            <div class="row m-3">
                                <small class="text-danger fst-italic">* required</small>
                                <div class="mb-3">
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <label class="form-label">
                                                <b>Hasil Seminar PKL *</b>
                                            </label>
                                        </div>
                                        <div class="col-sm-9">
                                            @foreach ($seminarResults as $seminarResult)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio"
                                                name="pkl_seminar_result_id" id="seminarResult{{ $loop->iteration }}" value="{{ $seminarResult->id }}" required>
                                                <label class="form-check-label font-bold" for="seminarResult{{ $loop->iteration }}">{{ $seminarResult->name }}</label>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="alert alert-warning">
                                    <h6 class="alert-heading fw-bold mb-1">Apakah anda yakin dengan penilaiannya?
                                    </h6>
                                    <p class="mb-0">Setelah mengajukannya, anda tidak dapat memperbaharuinya. Tolong
                                        untuk berhati-hati.</p>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mx-3 my-2">
                                <button type="button" class="previous-step btn rounded-pill btn-outline-secondary mb-3">
                                    Kembali
                                </button>
                                <button type="submit" class="btn rounded-pill btn-primary mb-3"
                                    onclick="return confirm('Apakah anda yakin ingin mengajukannya?')">
                                    <i class='tf-icons bx bxs-save'></i>&nbsp; Simpan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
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
@include('pkl.assessments.assessment-edit-js')
@stop
