@extends('layouts.base')

@section('title', 'Tahun Akademik | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Akademik /</span> Tahun Akademik / Update
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif


    <!-- Basic Layout & Basic with Icons -->
    <div class="row">
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Update Tahun Akademik</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('tahun-akademik.update', $academicYear->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="row mb-3">
                            <label class="form-label">Tahun Akademik</label>
                            <div class="input-group input-group-merge">
                                <input type="text" class="form-control ml-1" name="name"
                                    placeholder="" value="{{ $academicYear->name }}"/>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="form-label">Status</label>
                            <div class="input-group input-group-merge">
                                <select class="form-select" name="status">
                                    <option value="berjalan" {{ $academicYear->status == 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                                    <option value="selesai" {{ $academicYear->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                        </div>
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
@endsection

@section('js')
@stop
