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
            <form action="{{ route('penilaian.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="ta_news_report_id" value="{{ $examiner->log->seminar->newsReport->id }}">
                <input type="hidden" name="ta_examiner_id" value="{{ $examiner->id }}">
                <input type="hidden" name="examiner_role" value="{{ $examiner->role }}">
                <div class="nav-align-top mb-4">
                    <ul class="nav nav-pills mb-3" role="tablist">
                        @if ($examiner->role == "Penguji 3" || $examiner->role == "Penguji 4")
                        <li class="nav-item">
                            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                                data-bs-target="#navs-pills-revision" aria-controls="navs-pills-revision"
                                aria-selected="true">
                                <i class="tf-icons bx bx-notepad"></i>
                                Catatan Revisi
                            </button>
                        </li>
                        @endif
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                                data-bs-target="#navs-pills-assessment" aria-controls="navs-pills-assessment"
                                aria-selected="true">
                                <i class="tf-icons bx bx-list-check"></i>
                                Rincian Penilaian
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content p-0">
                        @if ($examiner->role == "Penguji 3" || $examiner->role == "Penguji 4")
                        <div class="tab-pane fade active show" id="navs-pills-revision" role="tabpanel">
                            <div class="row m-3">
                                <div class="col-sm-12">
                                    <small class="text-danger fst-italic">* required</small>
                                    <div class="mb-3">
                                        <label class="form-label">Catatan Revisi *</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="bx bx-edit-alt"></i></span>
                                            <textarea rows="6" class="form-control" name="content" required></textarea>
                                        </div>
                                        <div class="form-text">
                                            Pastikan tidak ada penulisan yang salah.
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
                        @endif
                        <div class="tab-pane fade @if ($examiner->role == "Penguji 1" || $examiner->role == "Penguji 2" || $examiner->role == "Penguji 5") active show @endif " id="navs-pills-assessment" role="tabpanel">
                            <div class="row m-3">
                                <div class="col-sm-12">
                                    <small class="text-danger fst-italic">* required</small>
                                    <div class="mb-3">
                                        <label class="form-label">Format Penilaian *</label>
                                        <div class="table-responsive text-wrap">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>Kriteria Penilaian</th>
                                                        <th>Range Nilai</th>
                                                        <th>Nilai</th>
                                                        <th>Keterangan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>
                                                            PENYAJIAN
                                                            <ol type="a">
                                                                <li>Sistematika Penyajian</li>
                                                                <li>Penggunaan Bahasa</li>
                                                                <li>Alat Bantu</li>
                                                                <li>Ketepatan Waktu</li>
                                                                <li>Penampilan</li>
                                                            </ol>
                                                        </td>
                                                        <td>0-25</td>
                                                        <td>
                                                            <input type="text" class="form-control score"
                                                                name="presentation" required>
                                                        </td>
                                                        <td rowspan="3">
                                                            <textarea rows="10" class="form-control"
                                                                name="description"></textarea>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td>
                                                            TANYA JAWAB
                                                            <ol type="a">
                                                                <li>Ketepatan Jawaban</li>
                                                                <li>Teknik Jawaban</li>
                                                                <li>Keterbukaan (Kepustakaan)</li>
                                                            </ol>
                                                        </td>
                                                        <td>
                                                            0-25 <br />
                                                            0-25 <br />
                                                            0-25
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control score"
                                                                name="answer_accuracy" required>
                                                            <input type="text" class="form-control score"
                                                                name="answer_technique" required>
                                                            <input type="text" class="form-control score" name="literature"
                                                                required>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th colspan="3">Total Nilai</th>
                                                        <td>
                                                            <input type="text" class="form-control total-score" readonly></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    {{-- <div class="mb-3">
                                        <label class="form-label">File TTD Digital (QR Code) *</label>
                                        <div class="input-group">
                                            <input type="file" class="form-control" name="signature_file"
                                                accept=".jpg,.jpeg,.png" required>
                                        </div>
                                        <div class="form-text">
                                            Maks. 5 MB | Format: .jpg, .jpeg, .png
                                        </div>
                                    </div> --}}
                                </div>
                            </div>
                            <div class="row m-3">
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
@include('ta.assessments.assessment-create-js')
@stop
