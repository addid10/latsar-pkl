@extends('layouts.base')

@section('title', 'Penilaian Hasil | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Pengujian /</span> Penilaian / Hasil
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="row">
        <div class="col-xxl">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-2">
                            <img src="{{ asset($examiner->log->ta->student->user->image_profile) }}"
                                class="d-block rounded mx-auto" height="100" width="100" id="uploadedAvatar">
                        </div>
                        <div class="col-sm-10">
                            <div class="mt-2">
                                <div class="input-group input-group-merge">
                                    <input class="form-control"
                                        value="{{ $examiner->log->ta->student->user->full_name }}" disabled>
                                </div>
                            </div>
                            <div class="mt-2">
                                <div class="input-group input-group-merge">
                                    <input class="form-control" value="{{ $examiner->log->ta->title }}"
                                        disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if ($examiner->role === "Penguji 1")
            <form action="{{ route('penilaian.update', $examiner->log->seminar->newsReport->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="ta_news_report_id" value="{{ $examiner->log->seminar->newsReport->id }}">
                <input type="hidden" name="ta_examiner_id" value="{{ $examiner->id }}">
                <input type="hidden" name="examiner_role" value="{{ $examiner->role }}">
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
                                Hasil {{ $examiner->log->status->name === "Tugas Akhir" ? 'Sidang' : 'Seminar' }}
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
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>Nama Penilai</th>
                                                        <th>Jabatan</th>
                                                        <th>TTD</th>
                                                        <th>Nilai</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($examiner->log->examiners as $examinerScore)
                                                        <tr>
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td>{{ $examinerScore->lecturer->user->full_name }}</td>
                                                            <td>{{ $examinerScore->role }}</td>
                                                            <td class="py-0">
                                                                {{-- <img width="50" src="{{ $examinerScore->signature_file }}" alt=""> --}}
                                                            </td>
                                                            <td>
                                                                {{ $examinerScore->score }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    <tr>
                                                        <td colspan="5">
                                                            URUTAN NILAI (@foreach ($examiner->log->examiners as $examinerScore) {{ empty($examinerScore->score) ? 0 : $examinerScore->score }}{{ $loop->last ? '' : ', ' }} @endforeach)
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="4">
                                                            NILAI RATA-RATA
                                                        </td>
                                                        <td>
                                                            {{ $examiner->log->seminar->newsReport->average_score }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="4">
                                                            NILAI AKHIR
                                                        </td>
                                                        <td>
                                                            {{ $examiner->log->seminar->newsReport->grade }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-center">
                                            <div class="font-semibold">
                                                Berdasarkan NILAI AKHIR tersebut di atas maka yang bersangkutan dinyatakan:
                                                *
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center">
                                            <div class="font-bold">
                                                <div class="form-check form-check-inline mt-3">
                                                    <input class="form-check-input" type="radio" name="is_passed" id="isPassed1" value="1" required>
                                                    <label class="form-check-label font-bold" for="isPassed1"><b>LULUS</b></label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="is_passed" id="isPassed0" value="0" required>
                                                    <label class="form-check-label font-bold" for="isPassed0"><b>TIDAK LULUS</b></label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mx-3 my-2">
                                <button type="button" class="previous-step btn rounded-pill btn-outline-secondary mb-3">
                                    Kembali
                                </button>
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
                                                <b>Hasil {{ $examiner->log->status->name === "Tugas Akhir" ? 'Sidang' : 'Seminar' }} *</b>
                                            </label>
                                        </div>
                                        <div class="col-sm-9">
                                            @foreach ($seminarResults as $seminarResult)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio"
                                                name="ta_seminar_result_id" id="seminarResult{{ $loop->iteration }}" value="{{ $seminarResult->id }}" required>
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
            @endif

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
@include('ta.assessments.assessment-edit-js')
@stop
