@extends('layouts.guest')

@section('title', __('messages.forgot_password') . ' — ÉCLORIA')

@section('content')
    <h2 class="auth-title">{{ __('messages.forgot_password') }}</h2>
    <p class="auth-subtitle">{{ __('messages.forgot_password_subtitle') }}</p>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label">{{ __('messages.email') }}</label>
            <input type="email"
                   class="form-control @error('email') is-invalid @enderror"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn btn-ecloria-primary btn-submit">
            {{ __('messages.send_reset_link') }}
        </button>
    </form>

    <div class="auth-footer">
        <a href="{{ route('login') }}">{{ __('messages.back_to_login') }}</a>
    </div>
@endsection
