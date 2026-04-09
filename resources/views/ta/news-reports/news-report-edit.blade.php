@extends('layouts.base')

@section('title', 'Berita Acara | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Jadwal / </span> Berita Acara / Edit Penilaian
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="row">
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header bg-primary mb-3">
                    <div class="d-flex justify-content-between">
                        <h6 class="mb-0 text-white">
                            Penilaian Akhir Berita Acara
                        </h6>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('data.berita-acara.update', $newsReport->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-2">
                            <label class="form-label">
                                Nilai Akhir Rata-Rata
                            </label>
                            <div class="input-group input-group-merge">
                                <input type="text" class="form-control" name="score"
                                value="{{ empty($newsReport->score) ? $newsReport->average_score : $newsReport->score }}" required>
                            </div>
                        </div>
                        @if (empty($newsReport->average_score))
                        <h6 class="mb-0 text-danger fst-italic">Berita Acara Belum Terisi Sama Sekali.</h6>
                        @endif
                        <div class="d-flex justify-content-end">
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
