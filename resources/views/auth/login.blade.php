@extends('layouts.base-login')

@section('title', 'Login | ' . config('app.name'))

@section('content')
<div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
            <div class="card">
                <div class="card-body">
                    <div class="app-brand justify-content-center">
                        <a href="index.html" class="app-brand-link gap-2">
                            <span class="app-brand-logo demo">
                            </span>
                            <span class="app-brand-text demo text-body fw-bolder text-capitalize">{{ config('app.name') }}</span>
                        </a>
                    </div>
                    <x-alerts type="error" :messages="$errors->all()" />

                    <h4 class="mb-2">Selamat Datang! 👋</h4>
                    <p class="mb-4">Silahkan masuk terlebih dahulu.</p>

                    <form id="formAuthentication" class="mb-3" method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="name"
                                placeholder="Masukkan username" value="{{ old('name') }}" autofocus required>
                            {{-- <x-input-error :messages="$errors->get('name')" class="mt-1" /> --}}
                        </div>
                        <div class="mb-3 form-password-toggle">
                            <div class="d-flex justify-content-between">
                                <label class="form-label" for="password">Password</label>
                            </div>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password" class="form-control" name="password"
                                    placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                    aria-describedby="password" />
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                            {{-- <x-input-error :messages="$errors->get('password')" class="mt-1" /> --}}
                        </div>
                        <div class="mb-3">
                            <div class="form-group">
                                <div class="captcha">
                                    <span>{!! captcha_img() !!}</span>
                                    <button type="button" class="btn btn-danger" class="reload" id="reload">
                                        &#x21bb;
                                    </button>
                                </div>
                            </div>
                            {{-- <x-input-error :messages="$errors->get('captcha')" class="mt-1" /> --}}
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" id="captcha" name="captcha"
                                placeholder="Masukkan Captcha" required>
                        </div>
                        {{-- <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember-me" name="r" />
                                <label class="form-check-label" for="remember-me"> Remember Me </label>
                            </div>
                        </div> --}}
                        <div class="mb-3">
                            <button class="btn btn-primary d-grid w-100" type="submit">Masuk</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('vendor/css/pages/page-auth.css') }}" />
@endsection

@section('js')
<script type="text/javascript">
    $('#reload').click(function () {
        $.ajax({
            type: 'GET',
            url: 'reload-captcha',
            success: function (data) {
                $(".captcha span").html(data.captcha);
            }
        });
    });
</script>
@endsection
