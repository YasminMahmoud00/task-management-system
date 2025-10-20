@extends('layouts.guest')

@section('content')
<div class="text-center mb-4">
    <h4 class="fw-bold">Welcome Back!</h4>
    <p class="text-muted">Sign in to manage your tasks</p>
</div>

<form method="POST" action="{{ route('login') }}">
    @csrf

    <!-- Email Address -->
    <div class="mb-3">
        <label for="email" class="form-label">
            <i class="fas fa-envelope me-1"></i>Email Address
        </label>
        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
               name="email" value="{{ old('email') }}" required autofocus
               placeholder="Enter your email">
        @error('email')
            <div class="invalid-feedback">
                <strong>{{ $message }}</strong>
            </div>
        @enderror
    </div>

    <!-- Password -->
    <div class="mb-3">
        <label for="password" class="form-label">
            <i class="fas fa-lock me-1"></i>Password
        </label>
        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
               name="password" required autocomplete="current-password"
               placeholder="Enter your password">
        @error('password')
            <div class="invalid-feedback">
                <strong>{{ $message }}</strong>
            </div>
        @enderror
    </div>

    <!-- Remember Me -->
    <div class="mb-3 form-check">
        <input class="form-check-input" type="checkbox" name="remember" id="remember">
        <label class="form-check-label" for="remember">
            Remember me
        </label>
    </div>

    <!-- Login Button -->
    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-sign-in-alt me-2"></i>Sign In
        </button>
    </div>

    <!-- Forgot Password -->
    @if (Route::has('password.request'))
        <div class="text-center">
            <a class="text-decoration-none" href="{{ route('password.request') }}">
                Forgot your password?
            </a>
        </div>
    @endif

    <!-- Register Link -->
    <div class="text-center mt-4">
        <p class="text-muted">Don't have an account?
            <a href="{{ route('register') }}" class="text-decoration-none fw-bold">
                Create one here
            </a>
        </p>
    </div>
</form>
@endsection
