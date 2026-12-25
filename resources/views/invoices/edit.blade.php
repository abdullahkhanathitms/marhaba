@extends('layouts.app')

@section('title', "Edit {$invoice->invoice_number}")
@section('page_title', "Edit Invoice {$invoice->invoice_number}")

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">Edit Invoice {{ $invoice->invoice_number }}</h5>
        <div class="text-muted small">Payments already recorded remain linked and balances adjust automatically.</div>
    </div>
    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-light border">Back</a>
</div>

<form method="POST" action="{{ route('invoices.update', $invoice) }}">
    @csrf
    @method('PUT')
    @include('partials.billing-form', ['mode' => 'invoice', 'doc' => $invoice])
    <div class="d-flex justify-content-end gap-2 mt-3">
        <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-light border">Cancel</a>
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Update Invoice</button>
    </div>
</form>
@endsection
