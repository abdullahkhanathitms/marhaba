@extends('layouts.app')

@section('title', 'Invoices')
@section('page_title', 'Invoice & Billing Management')

@section('content')
@php
    $fmtMoney = fn ($v) => \App\Models\Setting::formatMoney($v);
    $isAdmin = auth()->user()->isAdmin();
@endphp

<div class="page-header">
    <div>
        <h5>Catering Invoices</h5>
        <div class="subtitle">Digital 25-row billing matching Marhaba Foods &amp; Catering invoice format.</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('quotations.create') }}" class="btn btn-soft-primary btn-sm"><i class="bi bi-file-earmark-plus-fill"></i>New Quotation</a>
        <a href="{{ route('invoices.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle-fill"></i>Create Invoice</a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card stat-card"><div><div class="stat-label">Total Billed</div><div class="stat-value">{{ $fmtMoney($totals['billed']) }}</div></div><div class="stat-icon stat-icon-teal"><i class="bi bi-receipt-cutoff"></i></div></div></div>
    <div class="col-md-4"><div class="card stat-card"><div><div class="stat-label">Total Collected</div><div class="stat-value text-success">{{ $fmtMoney($totals['paid']) }}</div></div><div class="stat-icon stat-icon-emerald"><i class="bi bi-check2-circle"></i></div></div></div>
    <div class="col-md-4"><div class="card stat-card"><div><div class="stat-label">Total Outstanding</div><div class="stat-value text-danger">{{ $fmtMoney($totals['outstanding']) }}</div></div><div class="stat-icon stat-icon-rose"><i class="bi bi-exclamation-circle"></i></div></div></div>
</div>

<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Search</label>
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Bill no, customer, phone, event...">
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Payment Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(\App\Models\Invoice::PAYMENT_STATUSES as $val => $label)
                        <option value="{{ $val }}" @selected($status === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Date From</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Date To</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-light border">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Bill No</th>
                    <th>Customer</th>
                    <th>Event</th>
                    <th>Invoice Date</th>
                    <th class="text-end">Sub Total</th>
                    <th class="text-end">Paid</th>
                    <th class="text-end">Balance</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                    <tr>
                        <td><a href="{{ route('invoices.show', $inv) }}" class="fw-semibold text-decoration-none">{{ $inv->invoice_number }}</a></td>
                        <td>
                            <a href="{{ route('customers.show', $inv->customer) }}" class="text-decoration-none">{{ $inv->customer?->name }}</a>
                            <div class="text-muted small">{{ $inv->customer?->phone }}</div>
                        </td>
                        <td class="small">
                            <div>{{ $inv->event_name ?: '—' }}</div>
                            @if($inv->event_date)<div class="text-muted">{{ $inv->event_date->format('d M Y') }}</div>@endif
                        </td>
                        <td class="small">{{ $inv->invoice_date?->format('d M Y') }}</td>
                        <td class="text-end money fw-medium">{{ $fmtMoney($inv->subtotal_amount) }}</td>
                        <td class="text-end money text-success">{{ $fmtMoney($inv->paid_amount) }}</td>
                        <td class="text-end money {{ $inv->balance_due > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">{{ $fmtMoney($inv->balance_due) }}</td>
                        <td><span class="badge {{ $inv->payment_status_badge_class }}">{{ $inv->payment_status_label }}</span></td>
                        <td class="text-end text-nowrap">
                            <div class="action-group">
                                @if($inv->balance_due > 0)
                                    <a href="{{ route('payments.create', ['invoice_id' => $inv->id]) }}" class="btn-icon btn-icon-pay" title="Record Payment"><i class="bi bi-cash-coin"></i></a>
                                @endif
                                <a href="{{ route('invoices.show', $inv) }}" class="btn-icon btn-icon-view" title="View"><i class="bi bi-eye-fill"></i></a>
                                <a href="{{ route('invoices.print', $inv) }}" target="_blank" class="btn-icon btn-icon-print" title="Print"><i class="bi bi-printer-fill"></i></a>
                                <a href="{{ route('invoices.pdf', $inv) }}" class="btn-icon btn-icon-pdf" title="PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                @if($isAdmin)
                                    <a href="{{ route('invoices.edit', $inv) }}" class="btn-icon btn-icon-edit" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                    <button type="button" class="btn-icon btn-icon-delete" data-delete-url="{{ route('invoices.destroy', $inv) }}" data-delete-message="Delete invoice '{{ $inv->invoice_number }}'?" title="Delete"><i class="bi bi-trash3-fill"></i></button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="empty-state"><i class="bi bi-receipt"></i>No invoices found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($invoices->hasPages())
        <div class="card-footer bg-white">{{ $invoices->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
