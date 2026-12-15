@extends('layouts.guest')

@section('title', __('messages.reset_password') . ' — ÉCLORIA')

@section('content')
    <h2 class="auth-title">{{ __('messages.reset_password') }}</h2>
    <p class="auth-subtitle">{{ __('messages.reset_password_subtitle') }}</p>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label">{{ __('messages.email') }}</label>
            <input type="email"
                   class="form-control @error('email') is-invalid @enderror"
                   id="email"
                   name="email"
                   value="{{ old('email', $email) }}"
                   required
                   autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Password --}}
        <div class="mb-3">
            <label for="password" class="form-label">{{ __('messages.password') }}</label>
            <input type="password"
                   class="form-control @error('password') is-invalid @enderror"
                   id="password"
                   name="password"
                   required
                   autocomplete="new-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div class="mb-4">
            <label for="password_confirmation" class="form-label">{{ __('messages.confirm_password') }}</label>
            <input type="password"
                   class="form-control"
                   id="password_confirmation"
                   name="password_confirmation"
                   required
                   autocomplete="new-password">
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn btn-ecloria-primary btn-submit">
            {{ __('messages.reset_password_btn') }}
        </button>
    </form>

    <div class="auth-footer">
        <a href="{{ route('login') }}">{{ __('messages.back_to_login') }}</a>
    </div>
@endsection
