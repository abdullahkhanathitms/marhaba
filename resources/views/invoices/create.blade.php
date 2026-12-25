@extends('layouts.app')

@section('title', 'Create Invoice')
@section('page_title', 'Create Catering Invoice')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">New Catering Invoice</h5>
        <div class="text-muted small">Fill in event details and up to 25 menu items. Totals recalculate automatically on server.</div>
    </div>
    <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-light border">Back to Invoices</a>
</div>

<form method="POST" action="{{ route('invoices.store') }}">
    @csrf
    @include('partials.billing-form', ['mode' => 'invoice'])
    <div class="d-flex justify-content-end gap-2 mt-3">
        <a href="{{ route('invoices.index') }}" class="btn btn-light border">Cancel</a>
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Save Invoice</button>
    </div>
</form>
@endsection
