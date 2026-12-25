@extends('layouts.app')

@section('title', 'Payments')
@section('page_title', 'Payment Management')

@section('content')
@php
    $fmtMoney = fn ($v) => \App\Models\Setting::formatMoney($v);
    $isAdmin = auth()->user()->isAdmin();
@endphp

<div class="page-header">
    <div>
        <h5>Payments &amp; Receipts</h5>
        <div class="subtitle">Track advance, partial, and final settlements linked to customer invoices.</div>
    </div>
    <a href="{{ route('payments.create') }}" class="btn btn-accent btn-sm"><i class="bi bi-cash-coin"></i>Record Payment</a>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card stat-card"><div><div class="stat-label">Total Received</div><div class="stat-value text-success">{{ $fmtMoney($summary['total_received']) }}</div></div><div class="stat-icon stat-icon-emerald"><i class="bi bi-cash-stack"></i></div></div></div>
    <div class="col-md-4"><div class="card stat-card"><div><div class="stat-label">Advance Payments</div><div class="stat-value text-primary">{{ $fmtMoney($summary['advance_total']) }}</div></div><div class="stat-icon stat-icon-amber"><i class="bi bi-wallet2"></i></div></div></div>
    <div class="col-md-4"><div class="card stat-card"><div><div class="stat-label">Total Outstanding</div><div class="stat-value text-danger">{{ $fmtMoney($summary['outstanding_total']) }}</div></div><div class="stat-icon stat-icon-rose"><i class="bi bi-hourglass-split"></i></div></div></div>
</div>

<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Search</label>
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Receipt, bill no, customer...">
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Method</label>
                <select name="method" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach(\App\Models\Payment::METHODS as $val => $label)
                        <option value="{{ $val }}" @selected($method === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Type</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach(\App\Models\Payment::TYPES as $val => $label)
                        <option value="{{ $val }}" @selected($type === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">From</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm" title="To date">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
                <a href="{{ route('payments.index') }}" class="btn btn-sm btn-light border">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Receipt No</th>
                    <th>Invoice</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Method</th>
                    <th>Ref</th>
                    <th class="text-end">Amount</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $pmt)
                    <tr>
                        <td><a href="{{ route('payments.receipt', $pmt) }}" class="fw-semibold text-decoration-none">{{ $pmt->receipt_number }}</a></td>
                        <td><a href="{{ route('invoices.show', $pmt->invoice) }}" class="text-decoration-none">{{ $pmt->invoice?->invoice_number }}</a></td>
                        <td><a href="{{ route('customers.show', $pmt->customer) }}" class="text-decoration-none">{{ $pmt->customer?->name }}</a></td>
                        <td class="small">{{ $pmt->payment_date?->format('d M Y') }}</td>
                        <td><span class="badge badge-soft-info">{{ $pmt->type_label }}</span></td>
                        <td class="small">{{ $pmt->method_label }}</td>
                        <td class="small text-muted">{{ $pmt->reference_no ?: '—' }}</td>
                        <td class="text-end money text-success fw-semibold">{{ $fmtMoney($pmt->amount) }}</td>
                        <td class="text-end text-nowrap">
                            <div class="action-group">
                                <a href="{{ route('payments.receipt', $pmt) }}" class="btn-icon btn-icon-view" title="Receipt"><i class="bi bi-receipt-cutoff"></i></a>
                                <a href="{{ route('payments.receipt.pdf', $pmt) }}" class="btn-icon btn-icon-pdf" title="PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                @if($isAdmin)
                                    <button type="button" class="btn-icon btn-icon-delete" data-delete-url="{{ route('payments.destroy', $pmt) }}" data-delete-message="Delete payment '{{ $pmt->receipt_number }}' and recalculate balance?" title="Delete"><i class="bi bi-trash3-fill"></i></button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="empty-state"><i class="bi bi-cash-stack"></i>No payments recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())
        <div class="card-footer bg-white">{{ $payments->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
