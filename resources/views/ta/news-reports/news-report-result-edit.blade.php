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
                    <form method="POST" action="{{ route('data.berita-acara.hasil.update', $newsReport->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-2">
                            <label class="form-label">
                                Kesimpulan Seminar
                            </label>
                            <div class="input-group input-group-merge">
                                <select class="form-select select2" data-placeholder="Pilih Kesimpulan"
                                    name="is_passed" required>
                                    <option></option>
                                    <option value="1" {{ $newsReport->is_passed == 1 ? 'selected' : '' }}>LULUS</option>
                                    <option value="0" {{ $newsReport->is_passed == 0 ? 'selected' : '' }}>TIDAK LULUS</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">
                                Hasil Seminar
                            </label>
                                @foreach ($seminarResults as $seminarResult)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio"
                                    name="ta_seminar_result_id" id="seminarResult{{ $loop->iteration }}" value="{{ $seminarResult->id }}" required
                                    {{ $newsReport->ta_seminar_result_id == $seminarResult->id ? 'checked' : '' }}>
                                    <label class="form-check-label font-bold" for="seminarResult{{ $loop->iteration }}">{{ $seminarResult->name }}</label>
                                </div>
                                @endforeach
                        </div>
                        @if (empty($newsReport->is_passed))
                        <h6 class="mb-0 text-danger fst-italic">Kesimpulan Belum Ada.</h6>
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
