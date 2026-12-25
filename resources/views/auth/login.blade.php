@extends('layouts.guest')

@section('title', 'Sign In')

@section('content')
<div class="login-card">
    <div class="login-header">
        <div class="login-logo">M</div>
        <h5 class="fw-bold mb-1">Marhaba Foods &amp; Catering</h5>
        <div class="small" style="color: #9cc4be;">Catering &amp; Billing Management System</div>
    </div>

    <div class="p-4">
        <h6 class="fw-bold mb-1">Welcome back</h6>
        <p class="text-muted small mb-4">Sign in to manage bookings, quotations, invoices, and payments.</p>

        @if(session('success'))
            <div class="alert alert-success small py-2 rounded-3"><i class="bi bi-check-circle-fill me-1"></i>{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger small py-2 rounded-3"><i class="bi bi-exclamation-circle-fill me-1"></i>{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="admin@catering.com" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label small fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
            </div>

            <div class="form-check mb-4">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label small text-muted" for="remember">Keep me signed in</label>
            </div>

            <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-box-arrow-in-right fs-6"></i><span>Sign In to Dashboard</span>
            </button>
        </form>
    </div>

    <div class="px-4 py-3 text-center border-top small text-muted" style="background: #f6f9f8;">
        <i class="bi bi-geo-alt-fill text-warning me-1"></i>{{ \App\Models\Setting::getValue('business_address', 'Marhaba Foods Unit # 05, Latifabad, Hyderabad') }}
    </div>
</div>
@endsection
