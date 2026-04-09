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
            <form action="{{ route('penilaian-pkl.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="pkl_news_report_id" value="{{ $examiner->pkl->seminar->newsReport->id }}">
                <input type="hidden" name="pkl_examiner_id" value="{{ $examiner->id }}">
                <input type="hidden" name="pkl_examiner_role" value="{{ $examiner->role }}">
                <div class="nav-align-top mb-4">
                    <ul class="nav nav-pills mb-3" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                                data-bs-target="#navs-pills-revision" aria-controls="navs-pills-revision"
                                aria-selected="true">
                                <i class="tf-icons bx bx-notepad"></i>
                                Catatan Revisi
                            </button>
                        </li>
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
                        <div class="tab-pane fade" id="navs-pills-assessment" role="tabpanel">
                            <div class="row m-3">
                                <div class="col-sm-12">
                                    <small class="text-danger fst-italic">* required</small>
                                    <div class="mb-3">
                                        <label class="form-label">Penilaian Kelompok*</label>
                                        <div class="table-responsive text-wrap">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>Kriteria Penilaian</th>
                                                        <th>Range Nilai</th>
                                                        <th>Nilai</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>
                                                            Kualitas Solusi Hasil dan Kerjasama Tim
                                                        </td>
                                                        <td>30-50</td>
                                                        <td>
                                                            <input type="text" class="form-control score"
                                                                name="solution" required>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td>
                                                            Kualitas Penulisan Laporan
                                                        </td>
                                                        <td>
                                                            20-30
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control score"
                                                                name="literature" required>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td>
                                                            Kualitas Presentasi
                                                        </td>
                                                        <td>
                                                            10-20
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control score"
                                                                name="presentation" required>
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
                                    <div class="mb-3">
                                        <label class="form-label">Penilaian Individu*</label>
                                        <div class="table-responsive text-wrap">
                                            <table class="table table-bordered individual-table-score">
                                                <thead>
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>Nama</th>
                                                        <th>Kriteria Penilaian</th>
                                                        <th>Range Nilai</th>
                                                        <th>Nilai</th>
                                                        <th>Total Nilai</th>
                                                    </tr>
                                                </thead>
                                                @foreach ($examiner->pkl->members as $member)
                                                    <tbody>
                                                    <tr>
                                                        <td rowspan="2">{{ $loop->iteration }}</td>
                                                        <td rowspan="2">{{ $member->full_name }} </td>
                                                        <td>
                                                            Kualitas Pelaksanaan Tugas
                                                        </td>
                                                        <td>10-50</td>
                                                        <td>
                                                            <input type="text" class="form-control individual-score"
                                                                name="task_scores[]" required>
                                                        </td>
                                                        <td rowspan="2">
                                                            <input type="text" class="form-control total-individual-score" readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            Kualitas <em>Role</em> dalam Tim
                                                        </td>
                                                        <td>10-50</td>
                                                        <td>
                                                            <input type="text" class="form-control individual-score"
                                                                name="role_scores[]" required>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                                @endforeach
                                            </table>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">File TTD Digital (QR Code) *</label>
                                        <div class="input-group">
                                            <input type="file" class="form-control" name="signature_file"
                                                accept=".jpg,.jpeg,.png" required>
                                        </div>
                                        <div class="form-text">
                                            Maks. 5 MB | Format: .jpg, .jpeg, .png
                                        </div>
                                    </div>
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
@include('pkl.assessments.assessment-create-js')
@stop
