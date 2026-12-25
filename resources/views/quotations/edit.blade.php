@extends('layouts.app')

@section('title', "Edit {$quotation->quotation_number}")
@section('page_title', 'Edit Quotation')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">Edit Quotation {{ $quotation->quotation_number }}</h5>
        <div class="text-muted small">Changes recalculate line amounts and totals automatically on save.</div>
    </div>
    <a href="{{ route('quotations.show', $quotation) }}" class="btn btn-sm btn-light border">Back</a>
</div>

<form method="POST" action="{{ route('quotations.update', $quotation) }}">
    @csrf
    @method('PUT')
    @include('partials.billing-form', ['mode' => 'quotation', 'doc' => $quotation])
    <div class="d-flex justify-content-end gap-2 mt-3">
        <a href="{{ route('quotations.show', $quotation) }}" class="btn btn-light border">Cancel</a>
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Update Quotation</button>
    </div>
</form>
@endsection
