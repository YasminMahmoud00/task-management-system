@extends('layouts.guest')

@section('content')
<div class="text-center mb-4">
    <h4 class="fw-bold">Create Account</h4>
    <p class="text-muted">Join us to start managing your tasks</p>
</div>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <!-- Name -->
    <div class="mb-3">
        <label for="name" class="form-label">
            <i class="fas fa-user me-1"></i>Full Name
        </label>
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
               name="name" value="{{ old('name') }}" required autofocus
               placeholder="Enter your full name">
        @error('name')
            <div class="invalid-feedback">
                <strong>{{ $message }}</strong>
            </div>
        @enderror
    </div>

    <!-- Email Address -->
    <div class="mb-3">
        <label for="email" class="form-label">
            <i class="fas fa-envelope me-1"></i>Email Address
        </label>
        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
               name="email" value="{{ old('email') }}" required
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
               name="password" required autocomplete="new-password"
               placeholder="Create a password">
        @error('password')
            <div class="invalid-feedback">
                <strong>{{ $message }}</strong>
            </div>
        @enderror
        <div class="form-text">
            Password must be at least 8 characters long.
        </div>
    </div>

    <!-- Confirm Password -->
    <div class="mb-4">
        <label for="password_confirmation" class="form-label">
            <i class="fas fa-lock me-1"></i>Confirm Password
        </label>
        <input id="password_confirmation" type="password" class="form-control"
               name="password_confirmation" required
               placeholder="Confirm your password">
    </div>

    <!-- Register Button -->
    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-user-plus me-2"></i>Create Account
        </button>
    </div>

    <!-- Login Link -->
    <div class="text-center">
        <p class="text-muted">Already have an account?
            <a href="{{ route('login') }}" class="text-decoration-none fw-bold">
                Sign in here
            </a>
        </p>
    </div>
</form>
@endsection
