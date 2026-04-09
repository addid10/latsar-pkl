@extends('layouts.base')

@section('title', 'Dashboard | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold pt-3"><span class="text-muted fw-light">Dashboard</h4>
    <h6 class="text-muted pt-2 mb-4">Pedoman Pra-Skripsi dan Skripsi</h6>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title">Pedoman Pra-Skripsi dan Skripsi</h5>
                    <h6 class="card-subtitle text-muted">Program Studi Teknologi Informasi 2025</h6>
                </div>
                <img class="w-100 h-px-200 object-fit-cover" src="{{ asset('img/elements/ta-1.webp') }}" />
                <div class="card-body">
                    <a href="{{ asset('file/PEDOMAN PRA-SKRIPSI DAN SKRIPSI PSTI 2025.pdf') }}" target="_blank" class="btn btn-outline-primary w-100" download>
                        Download
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title">Template Penulisan Proposal Skripsi</h5>
                    <h6 class="card-subtitle text-muted">Program Studi Teknologi Informasi 2025</h6>
                </div>
                <img class="w-100 h-px-200 object-fit-cover" src="{{ asset('img/elements/ta-2.webp') }}" />
                <div class="card-body">
                    <a href="{{ asset('file/template Penulisan  Proposal skripsi TI ULM 2025.docx') }}" target="_blank" class="btn btn-outline-primary w-100" download>
                        Download
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title">Template Penulisan Skripsi</h5>
                    <h6 class="card-subtitle text-muted">Program Studi Teknologi Informasi 2025</h6>
                </div>
                <img class="w-100 h-px-200 object-fit-cover" src="{{ asset('img/elements/ta-3.webp') }}" />
                <div class="card-body">
                    <a href="{{ asset('file/template Penulisan Skripsi TI ULM 2025.docx') }}" target="_blank" class="btn btn-outline-primary w-100" download>
                        Download
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
