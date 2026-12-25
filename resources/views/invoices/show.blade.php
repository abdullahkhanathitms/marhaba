@extends('layouts.app')

@section('title', $invoice->invoice_number)
@section('page_title', "Invoice {$invoice->invoice_number}")

@section('content')
@php $fmtMoney = fn ($v) => \App\Models\Setting::formatMoney($v); @endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-2">
        <h5 class="fw-bold mb-0">{{ $invoice->invoice_number }}</h5>
        <span class="badge {{ $invoice->payment_status_badge_class }}">{{ $invoice->payment_status_label }}</span>
        @if($invoice->customer)
            <a href="{{ route('customers.khata', $invoice->customer) }}" class="badge badge-soft-primary text-decoration-none">
                <i class="bi bi-journal-bookmark me-1"></i>Customer Khata
            </a>
        @endif
    </div>
    <div class="d-flex flex-wrap gap-2">
        @if($invoice->balance_due > 0)
            <a href="{{ route('payments.create', ['invoice_id' => $invoice->id]) }}" class="btn btn-sm btn-accent"><i class="bi bi-cash-coin"></i>Record Payment</a>
        @endif
        <a href="{{ route('invoices.print', $invoice) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer-fill"></i>Print Invoice</a>
        <a href="{{ route('invoices.pdf', $invoice) }}" class="btn btn-sm btn-soft-danger"><i class="bi bi-file-earmark-pdf-fill"></i>Download PDF</a>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-sm btn-soft-warning"><i class="bi bi-pencil-fill"></i>Edit</a>
            <button type="button" class="btn-icon btn-icon-delete" style="width:36px;height:36px;" data-delete-url="{{ route('invoices.destroy', $invoice) }}" data-delete-message="Delete invoice '{{ $invoice->invoice_number }}'?" title="Delete Invoice"><i class="bi bi-trash3-fill"></i></button>
        @endif
    </div>
</div>

<div class="card p-3 p-md-4 mb-3">
    @include('partials.document-sheet', ['doc' => $invoice, 'docType' => 'INVOICE'])
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-cash-stack text-success me-2"></i>Payment History for {{ $invoice->invoice_number }}</span>
        @if($invoice->balance_due > 0)
            <span class="text-danger fw-semibold small">Remaining Balance: {{ $fmtMoney($invoice->balance_due) }}</span>
        @else
            <span class="text-success fw-semibold small"><i class="bi bi-check-circle-fill me-1"></i>Fully Paid</span>
        @endif
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Receipt No</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Method</th>
                    <th>Reference</th>
                    <th>Received By</th>
                    <th class="text-end">Amount</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoice->payments as $pmt)
                    <tr>
                        <td><a href="{{ route('payments.receipt', $pmt) }}" class="fw-semibold text-decoration-none">{{ $pmt->receipt_number }}</a></td>
                        <td class="small">{{ $pmt->payment_date?->format('d M Y') }}</td>
                        <td><span class="badge badge-soft-info">{{ $pmt->type_label }}</span></td>
                        <td class="small">{{ $pmt->method_label }}</td>
                        <td class="small text-muted">{{ $pmt->reference_no ?: '—' }}</td>
                        <td class="small">{{ $pmt->receiver?->name ?? '—' }}</td>
                        <td class="text-end money text-success fw-semibold">{{ $fmtMoney($pmt->amount) }}</td>
                        <td class="text-end text-nowrap">
                            <div class="action-group">
                                <a href="{{ route('payments.receipt', $pmt) }}" class="btn-icon btn-icon-view" title="Receipt"><i class="bi bi-receipt-cutoff"></i></a>
                                @if(auth()->user()->isAdmin())
                                    <button type="button" class="btn-icon btn-icon-delete" data-delete-url="{{ route('payments.destroy', $pmt) }}" data-delete-message="Delete payment '{{ $pmt->receipt_number }}' and recalculate balance?" title="Delete"><i class="bi bi-trash3-fill"></i></button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty-state py-4">No payments recorded for this invoice yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
