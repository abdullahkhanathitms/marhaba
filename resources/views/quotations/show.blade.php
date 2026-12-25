@extends('layouts.app')

@section('title', $quotation->quotation_number)
@section('page_title', "Quotation {$quotation->quotation_number}")

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-2">
        <h5 class="fw-bold mb-0">{{ $quotation->quotation_number }}</h5>
        <span class="badge {{ $quotation->status_badge_class }}">{{ $quotation->status_label }}</span>
        @if($quotation->invoice)
            <a href="{{ route('invoices.show', $quotation->invoice) }}" class="badge badge-soft-success text-decoration-none">
                <i class="bi bi-receipt me-1"></i>Linked: {{ $quotation->invoice->invoice_number }}
            </a>
        @endif
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('quotations.print', $quotation) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer-fill"></i>Print</a>
        <a href="{{ route('quotations.pdf', $quotation) }}" class="btn btn-sm btn-soft-danger"><i class="bi bi-file-earmark-pdf-fill"></i>Download PDF</a>
        @if(auth()->user()->isAdmin() && $quotation->status !== 'converted')
            <a href="{{ route('quotations.edit', $quotation) }}" class="btn btn-sm btn-soft-warning"><i class="bi bi-pencil-fill"></i>Edit</a>
        @endif
        @if(!in_array($quotation->status, ['converted', 'cancelled'], true))
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#convertModal">
                <i class="bi bi-arrow-right-circle-fill"></i>Finalize &amp; Convert to Invoice
            </button>
        @endif
    </div>
</div>

<div class="card p-3 p-md-4 mb-3">
    @include('partials.document-sheet', ['doc' => $quotation, 'docType' => 'QUOTATION'])
</div>

@if(!in_array($quotation->status, ['converted', 'cancelled'], true))
<div class="modal fade" id="convertModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Convert Quotation to Invoice</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('quotations.convert', $quotation) }}">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-light border small mb-3">
                        This creates a sequential Invoice for <strong>{{ $quotation->customer?->name }}</strong>
                        with subtotal <strong>{{ \App\Models\Setting::formatMoney($quotation->subtotal_amount) }}</strong>
                        and confirms the event booking.
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Invoice Date <span class="text-danger">*</span></label>
                            <input type="date" name="invoice_date" value="{{ now()->format('Y-m-d') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Advance Received Now</label>
                            <input type="number" step="0.01" min="0" max="{{ (float)$quotation->subtotal_amount }}" name="advance_amount" value="{{ $quotation->expected_advance > 0 ? $quotation->expected_advance : 0 }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-select">
                                @foreach(\App\Models\Payment::METHODS as $val => $label)
                                    <option value="{{ $val }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Reference No (Optional)</label>
                            <input type="text" name="reference_no" class="form-control" placeholder="Slip / transfer ref">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Convert to Invoice</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
