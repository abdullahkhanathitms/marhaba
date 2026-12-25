@extends('layouts.app')

@section('title', "Khata — {$customer->name}")
@section('page_title', 'Customer Khata (Bill-to-Bill Ledger)')

@section('content')
@php $fmtMoney = fn ($v) => \App\Models\Setting::formatMoney($v); @endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <div>
        <h5 class="fw-bold mb-0">{{ $customer->name }} — Bill-to-Bill Khata</h5>
        <div class="text-muted small">{{ $customer->phone }} &middot; {{ $customer->address }}</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i>Back</a>
        <a href="{{ route('customers.khata.pdf', $customer) }}" class="btn btn-sm btn-soft-danger"><i class="bi bi-file-earmark-pdf-fill"></i>Download PDF</a>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-primary"><i class="bi bi-printer-fill"></i>Print Khata</button>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3"><div class="card stat-card"><div><div class="stat-label">Total Bills</div><div class="stat-value">{{ $summary['total_bills'] }}</div><div class="stat-sub">{{ $summary['cleared_bills'] }} cleared &middot; {{ $summary['pending_bills'] }} pending</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card"><div><div class="stat-label">Total Billed</div><div class="stat-value">{{ $fmtMoney($summary['total_billed']) }}</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card"><div><div class="stat-label">Total Received</div><div class="stat-value text-success">{{ $fmtMoney($summary['total_paid']) }}</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card"><div><div class="stat-label">Net Balance Due</div><div class="stat-value {{ $summary['outstanding'] > 0 ? 'text-danger' : 'text-success' }}">{{ $fmtMoney($summary['outstanding']) }}</div></div></div></div>
</div>

<div class="card mb-3">
    <div class="card-header">Bill-to-Bill Summary</div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Bill No</th>
                    <th>Invoice Date</th>
                    <th>Event</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Discount</th>
                    <th class="text-end">Sub Total</th>
                    <th class="text-end">Paid</th>
                    <th class="text-end">Balance</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                    <tr>
                        <td><a href="{{ route('invoices.show', $inv) }}" class="fw-semibold text-decoration-none">{{ $inv->invoice_number }}</a></td>
                        <td class="small">{{ $inv->invoice_date?->format('d M Y') }}</td>
                        <td class="small">{{ $inv->event_name ?: 'Catering Order' }}</td>
                        <td class="text-end money">{{ $fmtMoney($inv->total_amount) }}</td>
                        <td class="text-end money">{{ $fmtMoney($inv->discount_amount) }}</td>
                        <td class="text-end money fw-medium">{{ $fmtMoney($inv->subtotal_amount) }}</td>
                        <td class="text-end money text-success">{{ $fmtMoney($inv->paid_amount) }}</td>
                        <td class="text-end money {{ $inv->balance_due > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">{{ $fmtMoney($inv->balance_due) }}</td>
                        <td><span class="badge {{ $inv->payment_status_badge_class }}">{{ $inv->payment_status_label }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="empty-state py-4">No bills in this customer's khata yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">Chronological Account Ledger</div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Ref No</th>
                    <th>Particulars</th>
                    <th>Method</th>
                    <th class="text-end">Debit (Bill)</th>
                    <th class="text-end">Credit (Paid)</th>
                    <th class="text-end">Running Balance</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ledger as $entry)
                    <tr>
                        <td class="small text-nowrap">{{ $entry['date']->format('d M Y') }}</td>
                        <td class="fw-medium small">{{ $entry['reference'] }}</td>
                        <td class="small">{{ $entry['description'] }}</td>
                        <td class="small text-muted">{{ $entry['payment_method'] ?? '—' }}</td>
                        <td class="text-end money">{{ $entry['debit'] > 0 ? $fmtMoney($entry['debit']) : '—' }}</td>
                        <td class="text-end money text-success">{{ $entry['credit'] > 0 ? $fmtMoney($entry['credit']) : '—' }}</td>
                        <td class="text-end money fw-semibold {{ $entry['balance'] > 0 ? 'text-danger' : 'text-success' }}">{{ $fmtMoney($entry['balance']) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty-state py-4">No ledger transactions yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
