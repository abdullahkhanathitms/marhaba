@extends('layouts.app')

@section('title', $event->event_type)
@section('page_title', 'Event Details')

@section('content')
@php $fmtMoney = fn ($v) => \App\Models\Setting::formatMoney($v); @endphp

<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h5 class="fw-bold mb-0">{{ $event->event_type }}</h5>
            <span class="badge {{ $event->status_badge_class }}">{{ $event->status_label }}</span>
        </div>
        <div class="text-muted small mt-1">
            Customer: <a href="{{ route('customers.show', $event->customer) }}" class="fw-semibold text-decoration-none">{{ $event->customer?->name }}</a>
            ({{ $event->customer?->phone }})
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('quotations.create', ['event_id' => $event->id]) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-file-earmark-plus me-1"></i>Create Quotation</a>
        <a href="{{ route('invoices.create', ['event_id' => $event->id]) }}" class="btn btn-sm btn-success"><i class="bi bi-receipt me-1"></i>Create Invoice</a>
        <a href="{{ route('events.edit', $event) }}" class="btn btn-sm btn-light border"><i class="bi bi-pencil me-1"></i>Edit</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">Event Schedule &amp; Details</div>
            <div class="card-body">
                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted">Date</dt>
                    <dd class="col-7 fw-semibold">{{ $event->event_date?->format('d M Y') }}</dd>
                    <dt class="col-5 text-muted">Day</dt>
                    <dd class="col-7">{{ $event->event_day }}</dd>
                    <dt class="col-5 text-muted">Time</dt>
                    <dd class="col-7">{{ $event->event_time ?: '—' }}</dd>
                    <dt class="col-5 text-muted">Guests</dt>
                    <dd class="col-7 fw-semibold">{{ number_format($event->guests) }}</dd>
                    <dt class="col-5 text-muted">Venue / Address</dt>
                    <dd class="col-7">{{ $event->address }}</dd>
                    @if($event->description)
                        <dt class="col-5 text-muted">Description</dt>
                        <dd class="col-7">{{ $event->description }}</dd>
                    @endif
                    @if($event->special_instructions)
                        <dt class="col-5 text-muted">Instructions</dt>
                        <dd class="col-7">{{ $event->special_instructions }}</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header">Linked Invoices</div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Bill No</th><th>Date</th><th class="text-end">Sub Total</th><th class="text-end">Balance</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($event->invoices as $inv)
                            <tr>
                                <td><a href="{{ route('invoices.show', $inv) }}" class="fw-semibold text-decoration-none">{{ $inv->invoice_number }}</a></td>
                                <td class="small">{{ $inv->invoice_date?->format('d M Y') }}</td>
                                <td class="text-end money">{{ $fmtMoney($inv->subtotal_amount) }}</td>
                                <td class="text-end money text-danger">{{ $fmtMoney($inv->balance_due) }}</td>
                                <td><span class="badge {{ $inv->payment_status_badge_class }}">{{ $inv->payment_status_label }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty-state py-3">No invoices linked to this event.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Linked Quotations</div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Quote No</th><th>Date</th><th class="text-end">Sub Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($event->quotations as $quote)
                            <tr>
                                <td><a href="{{ route('quotations.show', $quote) }}" class="fw-semibold text-decoration-none">{{ $quote->quotation_number }}</a></td>
                                <td class="small">{{ $quote->quotation_date?->format('d M Y') }}</td>
                                <td class="text-end money">{{ $fmtMoney($quote->subtotal_amount) }}</td>
                                <td><span class="badge {{ $quote->status_badge_class }}">{{ $quote->status_label }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty-state py-3">No quotations linked to this event.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
