@extends('layouts.base')

@section('title', 'Ganti Password | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Password /</span> Ganti Password
    </h4>
    @if (session()->has('message'))
    <x-alert status="{{ session('status') }}" message="{{ session('message') }}" />
    @endif


    <!-- Basic Layout & Basic with Icons -->
    <div class="row">
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-body">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')
                        <div class="row">
                            <div class="col-sm-12 col-md-12">
                                <div class="mb-3 form-password-toggle">
                                    <label class="form-label">Password Saat Ini</label>
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text"><i class="bx bx-key"></i></span>
                                        <input type="password" class="form-control ml-1" name="current_password" required />
                                    </div>
                                    <div class="form-text">
                                        Masukkan Password Saat Ini.
                                    </div>
                                    <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1" />
                                </div>
                                <div class="mb-3 form-password-toggle">
                                    <label class="form-label">Password Baru</label>
                                    <div class="input-group input-group-merge">
                                        <input type="password" id="password" class="form-control ml-1" name="password" required>
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    </div>
                                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1" />
                                </div>
                                <div class="mb-3 form-password-toggle">
                                    <label class="form-label">Konfirmasi Password Baru</label>
                                    <div class="input-group input-group-merge">
                                        <input id="password" type="password" class="form-control ml-1" name="password_confirmation" required>
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    </div>
                                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1" />
                                </div>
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
<link rel="stylesheet" href="{{ asset('css/custom.css') }}" />
@endsection

@section('js')
<script>
    $('.select2').select2({
        theme: 'bootstrap-5'
    })

</script>
@endsection
