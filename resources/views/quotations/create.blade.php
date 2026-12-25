@extends('layouts.app')

@section('title', 'New Quotation')
@section('page_title', 'Create Catering Quotation')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">New Quotation</h5>
        <div class="text-muted small">Prepare a 25-row price estimate matching Marhaba Foods &amp; Catering format.</div>
    </div>
    <a href="{{ route('quotations.index') }}" class="btn btn-sm btn-light border">Back to Quotations</a>
</div>

<form method="POST" action="{{ route('quotations.store') }}">
    @csrf
    @include('partials.billing-form', ['mode' => 'quotation'])
    <div class="d-flex justify-content-end gap-2 mt-3">
        <a href="{{ route('quotations.index') }}" class="btn btn-light border">Cancel</a>
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Save Quotation</button>
    </div>
</form>
@endsection
