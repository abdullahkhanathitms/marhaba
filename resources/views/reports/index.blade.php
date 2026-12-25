@extends('layouts.app')

@section('title', 'Reports')
@section('page_title', 'Business Reports')

@section('content')
@php $fmtMoney = fn ($v) => \App\Models\Setting::formatMoney($v); @endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <div>
        <h5 class="fw-bold mb-0">Reports &amp; Analytics</h5>
        <div class="text-muted small">Real-time database reports with date filters and print support.</div>
    </div>
    <button type="button" onclick="window.print()" class="btn btn-sm btn-primary"><i class="bi bi-printer me-1"></i>Print Report</button>
</div>

<div class="card mb-3 no-print">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small mb-1">Report Type</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="daily" @selected($reportType === 'daily')>Daily Revenue</option>
                    <option value="monthly" @selected($reportType === 'monthly')>Monthly Revenue</option>
                    <option value="yearly" @selected($reportType === 'yearly')>Yearly Revenue</option>
                    <option value="events" @selected($reportType === 'events')>Catering Events</option>
                    <option value="customers" @selected($reportType === 'customers')>Customer-wise Report (Khata Summary)</option>
                    <option value="invoices" @selected($reportType === 'invoices')>Invoice Report</option>
                    <option value="pending" @selected($reportType === 'pending')>Pending Payments</option>
                    <option value="completed" @selected($reportType === 'completed')>Completed Payments</option>
                    <option value="outstanding" @selected($reportType === 'outstanding')>Outstanding Balances</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Date From</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Date To</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-funnel me-1"></i>Generate</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-4 col-xl-2"><div class="card stat-card"><div><div class="stat-label">Revenue</div><div class="stat-value fs-6 text-success">{{ $fmtMoney($overview['revenue_in_range']) }}</div></div></div></div>
    <div class="col-6 col-md-4 col-xl-2"><div class="card stat-card"><div><div class="stat-label">Billed</div><div class="stat-value fs-6">{{ $fmtMoney($overview['billed_in_range']) }}</div></div></div></div>
    <div class="col-6 col-md-4 col-xl-2"><div class="card stat-card"><div><div class="stat-label">Advances</div><div class="stat-value fs-6 text-primary">{{ $fmtMoney($overview['advance_in_range']) }}</div></div></div></div>
    <div class="col-6 col-md-4 col-xl-2"><div class="card stat-card"><div><div class="stat-label">Outstanding</div><div class="stat-value fs-6 text-danger">{{ $fmtMoney($overview['total_outstanding']) }}</div></div></div></div>
    <div class="col-6 col-md-4 col-xl-2"><div class="card stat-card"><div><div class="stat-label">Events</div><div class="stat-value fs-6">{{ $overview['events_in_range'] }}</div></div></div></div>
    <div class="col-6 col-md-4 col-xl-2"><div class="card stat-card"><div><div class="stat-label">Invoices</div><div class="stat-value fs-6">{{ $overview['invoices_in_range'] }}</div></div></div></div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="text-capitalize">{{ str_replace('_', ' ', $reportType) }} Report</span>
        <span class="small text-muted">{{ $dateFrom }} to {{ $dateTo }}</span>
    </div>
    <div class="table-responsive">
        @if(in_array($reportType, ['daily', 'monthly', 'yearly'], true))
            <table class="table table-hover">
                <thead><tr><th>Period</th><th class="text-center">Payments Count</th><th class="text-end">Total Revenue</th></tr></thead>
                <tbody>
                    @forelse($data as $row)
                        <tr>
                            <td class="fw-medium">{{ $reportType === 'daily' ? \Illuminate\Support\Carbon::parse($row->period)->format('d M Y') : $row->period }}</td>
                            <td class="text-center">{{ $row->payment_count }}</td>
                            <td class="text-end money fw-semibold text-success">{{ $fmtMoney($row->total_amount) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="empty-state py-4">No revenue records for selected period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif($reportType === 'events')
            <table class="table table-hover">
                <thead><tr><th>Date</th><th>Event</th><th>Customer</th><th class="text-center">Guests</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($data as $event)
                        <tr>
                            <td class="small">{{ $event->event_date?->format('d M Y') }}</td>
                            <td class="fw-medium">{{ $event->event_type }}</td>
                            <td>{{ $event->customer?->name }}</td>
                            <td class="text-center">{{ number_format($event->guests) }}</td>
                            <td><span class="badge {{ $event->status_badge_class }}">{{ $event->status_label }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-state py-4">No events found in this date range.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif($reportType === 'customers')
            <table class="table table-hover">
                <thead><tr><th>Customer</th><th>Phone</th><th class="text-center">Events</th><th class="text-center">Bills</th><th class="text-end">Billed</th><th class="text-end">Paid</th><th class="text-end">Balance</th></tr></thead>
                <tbody>
                    @forelse($data as $cust)
                        <tr>
                            <td><a href="{{ route('customers.khata', $cust) }}" class="fw-medium text-decoration-none">{{ $cust->name }}</a></td>
                            <td class="small">{{ $cust->phone }}</td>
                            <td class="text-center">{{ $cust->events_count }}</td>
                            <td class="text-center">{{ $cust->invoices_count }}</td>
                            <td class="text-end money">{{ $fmtMoney($cust->billed_sum ?? 0) }}</td>
                            <td class="text-end money text-success">{{ $fmtMoney($cust->paid_sum ?? 0) }}</td>
                            <td class="text-end money {{ ($cust->balance_sum ?? 0) > 0 ? 'text-danger fw-semibold' : '' }}">{{ $fmtMoney($cust->balance_sum ?? 0) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-state py-4">No customers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif(in_array($reportType, ['invoices', 'pending', 'outstanding'], true))
            <table class="table table-hover">
                <thead><tr><th>Bill No</th><th>Date</th><th>Customer</th><th class="text-end">Sub Total</th><th class="text-end">Paid</th><th class="text-end">Balance</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($data as $inv)
                        <tr>
                            <td><a href="{{ route('invoices.show', $inv) }}" class="fw-medium text-decoration-none">{{ $inv->invoice_number }}</a></td>
                            <td class="small">{{ $inv->invoice_date?->format('d M Y') }}</td>
                            <td>{{ $inv->customer?->name }}</td>
                            <td class="text-end money">{{ $fmtMoney($inv->subtotal_amount) }}</td>
                            <td class="text-end money text-success">{{ $fmtMoney($inv->paid_amount) }}</td>
                            <td class="text-end money {{ $inv->balance_due > 0 ? 'text-danger fw-semibold' : '' }}">{{ $fmtMoney($inv->balance_due) }}</td>
                            <td><span class="badge {{ $inv->payment_status_badge_class }}">{{ $inv->payment_status_label }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-state py-4">No matching invoices found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif($reportType === 'completed')
            <table class="table table-hover">
                <thead><tr><th>Receipt</th><th>Date</th><th>Invoice</th><th>Customer</th><th>Method</th><th>Type</th><th class="text-end">Amount</th></tr></thead>
                <tbody>
                    @forelse($data as $pmt)
                        <tr>
                            <td><a href="{{ route('payments.receipt', $pmt) }}" class="fw-medium text-decoration-none">{{ $pmt->receipt_number }}</a></td>
                            <td class="small">{{ $pmt->payment_date?->format('d M Y') }}</td>
                            <td class="small">{{ $pmt->invoice?->invoice_number }}</td>
                            <td>{{ $pmt->customer?->name }}</td>
                            <td class="small">{{ $pmt->method_label }}</td>
                            <td class="small">{{ $pmt->type_label }}</td>
                            <td class="text-end money text-success fw-semibold">{{ $fmtMoney($pmt->amount) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-state py-4">No completed payments in this date range.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
