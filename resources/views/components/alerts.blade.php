@props(['messages'])

@if ($messages)
<div class="alert alert-{{ $type == 'error' ? 'danger' : 'success' }}" role="alert">
    <span {{ $attributes->merge(['class' => 'text-sm']) }}>
        @foreach ((array) $messages as $message)
            @if ($message === 'validation.captcha')
                Terjadi kesalahan saat verifikasi CAPTCHA.
            @else
                {{ $message }}
            @endif
        @endforeach
    </span>
</div>
@endif
