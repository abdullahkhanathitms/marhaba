@extends('layouts.app')

@section('title', $customer->name)
@section('page_title', 'Customer Profile')

@section('content')
@php $fmtMoney = fn ($v) => \App\Models\Setting::formatMoney($v); @endphp

<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h5 class="fw-bold mb-0">{{ $customer->name }}</h5>
            <span class="badge {{ $customer->isRegular() ? 'badge-soft-primary' : 'badge-soft-secondary' }}">
                {{ $customer->isRegular() ? 'Regular Client' : 'Party' }}
            </span>
        </div>
        <div class="text-muted small mt-1">
            <i class="bi bi-telephone me-1"></i>{{ $customer->phone }}
            @if($customer->alternate_phone) / {{ $customer->alternate_phone }} @endif
            &middot; <i class="bi bi-geo-alt ms-1 me-1"></i>{{ $customer->address }}
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('customers.khata', $customer) }}" class="btn btn-sm btn-primary"><i class="bi bi-journal-bookmark-fill"></i>Khata / Ledger</a>
        <a href="{{ route('events.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-calendar-plus-fill"></i>New Event</a>
        <a href="{{ route('quotations.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-file-earmark-plus-fill"></i>New Quotation</a>
        <a href="{{ route('invoices.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-success"><i class="bi bi-receipt-cutoff"></i>New Invoice</a>
        <a href="{{ route('customers.edit', $customer) }}" class="btn-icon btn-icon-edit" style="width:36px;height:36px;" title="Edit Customer"><i class="bi bi-pencil-fill"></i></a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card stat-card"><div><div class="stat-label">Total Billed</div><div class="stat-value">{{ $fmtMoney($summary['total_billed']) }}</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card"><div><div class="stat-label">Total Paid</div><div class="stat-value text-success">{{ $fmtMoney($summary['total_paid']) }}</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card"><div><div class="stat-label">Outstanding</div><div class="stat-value text-danger">{{ $fmtMoney($summary['outstanding']) }}</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card"><div><div class="stat-label">Bills Status</div><div class="stat-value">{{ $summary['paid_invoices'] }} <span class="fs-6 text-muted fw-normal">/ {{ $summary['paid_invoices'] + $summary['pending_invoices'] }} cleared</span></div></div></div></div>
</div>

@if($customer->notes)
    <div class="card mb-3"><div class="card-body py-2 small"><strong>Notes:</strong> {{ $customer->notes }}</div></div>
@endif

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">Event History</div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Event</th><th>Date</th><th class="text-center">Guests</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($customer->events as $event)
                            <tr>
                                <td><a href="{{ route('events.show', $event) }}" class="fw-semibold text-decoration-none">{{ $event->event_type }}</a></td>
                                <td class="small">{{ $event->event_date?->format('d M Y') }}</td>
                                <td class="text-center">{{ $event->guests }}</td>
                                <td><span class="badge {{ $event->status_badge_class }}">{{ $event->status_label }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty-state py-3">No events yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Quotations</div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Quote No</th><th>Date</th><th class="text-end">Sub Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($customer->quotations as $quote)
                            <tr>
                                <td><a href="{{ route('quotations.show', $quote) }}" class="fw-semibold text-decoration-none">{{ $quote->quotation_number }}</a></td>
                                <td class="small">{{ $quote->quotation_date?->format('d M Y') }}</td>
                                <td class="text-end money">{{ $fmtMoney($quote->subtotal_amount) }}</td>
                                <td><span class="badge {{ $quote->status_badge_class }}">{{ $quote->status_label }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty-state py-3">No quotations yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">Invoice History</div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Bill No</th><th>Date</th><th class="text-end">Sub Total</th><th class="text-end">Balance</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($customer->invoices as $inv)
                            <tr>
                                <td><a href="{{ route('invoices.show', $inv) }}" class="fw-semibold text-decoration-none">{{ $inv->invoice_number }}</a></td>
                                <td class="small">{{ $inv->invoice_date?->format('d M Y') }}</td>
                                <td class="text-end money">{{ $fmtMoney($inv->subtotal_amount) }}</td>
                                <td class="text-end money {{ $inv->balance_due > 0 ? 'text-danger fw-semibold' : '' }}">{{ $fmtMoney($inv->balance_due) }}</td>
                                <td><span class="badge {{ $inv->payment_status_badge_class }}">{{ $inv->payment_status_label }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty-state py-3">No invoices yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Payment History</div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Receipt</th><th>Bill</th><th>Date</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @forelse($customer->payments as $pmt)
                            <tr>
                                <td><a href="{{ route('payments.receipt', $pmt) }}" class="fw-semibold text-decoration-none">{{ $pmt->receipt_number }}</a></td>
                                <td class="small">{{ $pmt->invoice?->invoice_number }}</td>
                                <td class="small">{{ $pmt->payment_date?->format('d M Y') }}</td>
                                <td class="text-end money text-success fw-semibold">{{ $fmtMoney($pmt->amount) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty-state py-3">No payments recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
