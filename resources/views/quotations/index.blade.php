@extends('layouts.app')

@section('title', 'Quotations')
@section('page_title', 'Quotations Management')

@section('content')
@php
    $fmtMoney = fn ($v) => \App\Models\Setting::formatMoney($v);
    $isAdmin = auth()->user()->isAdmin();
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0">Catering Quotations</h5>
        <div class="text-muted small">Prepare estimates for new parties and convert finalized quotations directly into invoices.</div>
    </div>
    <a href="{{ route('quotations.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-file-earmark-plus me-1"></i>New Quotation</a>
</div>

<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small mb-1">Search</label>
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Quote no, customer name, phone, event...">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(\App\Models\Quotation::STATUSES as $val => $label)
                        <option value="{{ $val }}" @selected($status === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('quotations.index') }}" class="btn btn-sm btn-light border">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Quote No</th>
                    <th>Customer</th>
                    <th>Event</th>
                    <th>Quote Date</th>
                    <th class="text-end">Sub Total</th>
                    <th>Status</th>
                    <th>Invoice</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($quotations as $quote)
                    <tr>
                        <td><a href="{{ route('quotations.show', $quote) }}" class="fw-semibold text-decoration-none">{{ $quote->quotation_number }}</a></td>
                        <td>
                            <a href="{{ route('customers.show', $quote->customer) }}" class="text-decoration-none">{{ $quote->customer?->name }}</a>
                            <div class="text-muted small">{{ $quote->customer?->phone }}</div>
                        </td>
                        <td class="small">
                            <div>{{ $quote->event_name ?: '—' }}</div>
                            @if($quote->event_date)<div class="text-muted">{{ $quote->event_date->format('d M Y') }}</div>@endif
                        </td>
                        <td class="small">{{ $quote->quotation_date?->format('d M Y') }}</td>
                        <td class="text-end money fw-semibold">{{ $fmtMoney($quote->subtotal_amount) }}</td>
                        <td><span class="badge {{ $quote->status_badge_class }}">{{ $quote->status_label }}</span></td>
                        <td class="small">
                            @if($quote->invoice)
                                <a href="{{ route('invoices.show', $quote->invoice) }}" class="fw-medium text-decoration-none">{{ $quote->invoice->invoice_number }}</a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('quotations.show', $quote) }}" class="btn btn-sm btn-light border py-0 px-2" title="View"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('quotations.print', $quote) }}" target="_blank" class="btn btn-sm btn-light border py-0 px-2" title="Print"><i class="bi bi-printer"></i></a>
                            <a href="{{ route('quotations.pdf', $quote) }}" class="btn btn-sm btn-light border text-danger py-0 px-2" title="PDF"><i class="bi bi-file-pdf"></i></a>
                            @if($isAdmin && $quote->status !== 'converted')
                                <a href="{{ route('quotations.edit', $quote) }}" class="btn btn-sm btn-light border py-0 px-2" title="Edit"><i class="bi bi-pencil"></i></a>
                                <button type="button" class="btn btn-sm btn-light border text-danger py-0 px-2" data-delete-url="{{ route('quotations.destroy', $quote) }}" data-delete-message="Delete quotation '{{ $quote->quotation_number }}'?" title="Delete"><i class="bi bi-trash3"></i></button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty-state"><i class="bi bi-file-earmark-text"></i>No quotations created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($quotations->hasPages())
        <div class="card-footer bg-white">{{ $quotations->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
