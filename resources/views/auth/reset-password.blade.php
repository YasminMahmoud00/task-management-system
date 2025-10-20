@extends('layouts.guest')

@section('content')
<div class="text-center mb-4">
    <h4 class="fw-bold">Reset Password</h4>
    <p class="text-muted">Create a new password for your account</p>
</div>

<form method="POST" action="{{ route('password.update') }}">
    @csrf

    <!-- Password Reset Token -->
    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <!-- Email Address -->
    <div class="mb-3">
        <label for="email" class="form-label">
            <i class="fas fa-envelope me-1"></i>Email Address
        </label>
        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
               name="email" value="{{ old('email', $request->email) }}" required autofocus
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
            <i class="fas fa-lock me-1"></i>New Password
        </label>
        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
               name="password" required autocomplete="new-password"
               placeholder="Enter new password">
        @error('password')
            <div class="invalid-feedback">
                <strong>{{ $message }}</strong>
            </div>
        @enderror
    </div>

    <!-- Confirm Password -->
    <div class="mb-4">
        <label for="password_confirmation" class="form-label">
            <i class="fas fa-lock me-1"></i>Confirm Password
        </label>
        <input id="password_confirmation" type="password" class="form-control"
               name="password_confirmation" required
               placeholder="Confirm new password">
    </div>

    <!-- Reset Button -->
    <div class="d-grid">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-sync-alt me-2"></i>Reset Password
        </button>
    </div>
</form>
@endsection
