@extends('layouts.guest')

@section('content')
<div class="text-center mb-4">
    <h4 class="fw-bold">Confirm Password</h4>
    <p class="text-muted">This is a secure area. Please confirm your password before continuing.</p>
</div>

<form method="POST" action="{{ route('password.confirm') }}">
    @csrf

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

    <!-- Confirm Button -->
    <div class="d-grid">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-shield-alt me-2"></i>Confirm Password
        </button>
    </div>
</form>
@endsection
