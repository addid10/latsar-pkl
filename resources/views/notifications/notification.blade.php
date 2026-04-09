@extends('layouts.base')

@section('title', 'Notifikasi | ' . config('app.name'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Notifikasi /</span> Daftar Notifikasi</h4>

    <div class="card mb-4">
            @foreach ($notifications as $notification)
            <a id="{{ $notification->id }}" href="{{ $notification->url }}" class="dropdown-item read-notification">
                <div class="d-flex">
                    <div class="flex-shrink-0 me-3">
                            <img src="{{ $notification->user->image_profile }}" alt
                                class="w-px-30 h-px-30 object-fit-cover rounded-circle" />
                    </div>
                    @if ($notification->is_read === 0)
                    <div class="position-absolute">
                        <div class="spinner-grow spinner-grow-sm text-warning" role="status">
                        </div>
                    </div>
                    @endif
                    <div class="flex-grow-1">
                        <span class="d-block fw-semibold">{{ $notification->title }}</span>
                        <span class="d-block text-muted text-wrap small">
                            {{ $notification->content }}
                        </span>
                        <span class="d-block text-muted text-xxs">{{ $notification->created_at }}</span>
                    </div>
                </div>
            </a>
            @endforeach
    </div>
</div>
@endsection
