@extends('layouts.base')

@section('title', 'Dashboard | ' . config('app.name'))

@section('content')

@if (auth()->user()->isStudent())

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="alert alert-info alert-dismissible fw-normal" role="alert">
        Masuk ke Halaman <a href="{{ route('daftar-sertifikasi.index') }}"><b>Daftar Sertifikasi</b></a> untuk mendaftar sertifikasi.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif

@endsection
