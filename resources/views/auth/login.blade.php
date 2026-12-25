@extends('layouts.guest')

@section('title', 'Sign In')

@section('content')
<div class="login-card">
    <div class="p-4 text-center" style="background: #0f172a; color: #fff;">
        <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary fw-bold mb-2" style="width:48px;height:48px;font-size:1.35rem;">M</div>
        <h5 class="fw-bold mb-0">Marhaba Foods &amp; Catering</h5>
        <div class="small" style="color: #94a3b8;">Catering &amp; Billing Management System</div>
    </div>

    <div class="p-4">
        <h6 class="fw-bold mb-1">Welcome back</h6>
        <p class="text-muted small mb-4">Sign in with your account to manage bookings, invoices, and payments.</p>

        @if(session('success'))
            <div class="alert alert-success small py-2">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger small py-2">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="admin@catering.com" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label small fw-semibold">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>

            <div class="form-check mb-4">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label small text-muted" for="remember">Keep me signed in</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
            </button>
        </form>
    </div>

    <div class="px-4 py-3 text-center bg-light border-top small text-muted">
        {{ \App\Models\Setting::getValue('business_address', 'Marhaba Foods Unit # 05, Latifabad, Hyderabad') }}
    </div>
</div>
@endsection
