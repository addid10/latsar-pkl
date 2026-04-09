@extends('layouts.base')

@section('title', 'SK PKL | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">PKL /</span> SK PKL
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header bg-primary mb-3">
                    <div class="d-flex justify-content-between">
                        <h6 class="mb-0 text-white">
                            SK Pembimbing Praktik Kerja Lapangan
                        </h6>
                    </div>
                </div>
                <div class="card-body">
                    <small class="text-danger fst-italic">* required</small>
                    <form action="{{ route('sk-pkl.create') }}" method="GET" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Tahun Akademik *</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class='bx bx-street-view'></i></span>
                                <select class="form-select select2 path" name="academic_year_id" required>
                                    @foreach ($academicYears as $academicYear)
                                    <option value="{{ $academicYear->id }}">{{ $academicYear->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn rounded-pill btn-primary mt-2">
                                <i class='tf-icons bx bxs-printer'></i>&nbsp; Cetak SK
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
@include('layouts.data-tables-css')
@endsection

@section('js')
@include('layouts.data-tables-js')
@stop
