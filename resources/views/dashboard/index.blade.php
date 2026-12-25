@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')
@php $fmtMoney = fn ($v) => \App\Models\Setting::formatMoney($v); @endphp

<div class="page-header">
    <div>
        <h5>Welcome back, {{ auth()->user()->name }}</h5>
        <div class="subtitle">Real-time overview of Marhaba Foods &amp; Catering operations.</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('quotations.create') }}" class="btn btn-sm btn-soft-primary">
            <i class="bi bi-file-earmark-plus-fill"></i>New Quotation
        </a>
        <a href="{{ route('invoices.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-circle-fill"></i>Create Invoice
        </a>
        <a href="{{ route('payments.create') }}" class="btn btn-sm btn-accent">
            <i class="bi bi-cash-coin"></i>Record Payment
        </a>
        <a href="{{ route('customers.create') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-person-plus-fill"></i>Add Customer
        </a>
    </div>
</div>

{{-- Primary KPI Row --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
        <div class="card stat-card">
            <div>
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value text-success">{{ $fmtMoney($totalRevenue) }}</div>
                <div class="stat-sub">Billed: {{ $fmtMoney($totalBilled) }}</div>
            </div>
            <div class="stat-icon stat-icon-emerald"><i class="bi bi-cash-stack"></i></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card">
            <div>
                <div class="stat-label">Outstanding Amount</div>
                <div class="stat-value text-danger">{{ $fmtMoney($outstandingAmount) }}</div>
                <div class="stat-sub">{{ $pendingInvoicesCount }} pending {{ Str::plural('invoice', $pendingInvoicesCount) }}</div>
            </div>
            <div class="stat-icon stat-icon-rose"><i class="bi bi-hourglass-split"></i></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card">
            <div>
                <div class="stat-label">Advance Payments</div>
                <div class="stat-value">{{ $fmtMoney($advancePayments) }}</div>
                <div class="stat-sub">Recorded advances</div>
            </div>
            <div class="stat-icon stat-icon-amber"><i class="bi bi-wallet2"></i></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card">
            <div>
                <div class="stat-label">Total Invoices</div>
                <div class="stat-value">{{ number_format($totalInvoices) }}</div>
                <div class="stat-sub">{{ $totalQuotations }} open {{ Str::plural('quotation', $totalQuotations) }}</div>
            </div>
            <div class="stat-icon stat-icon-teal"><i class="bi bi-receipt-cutoff"></i></div>
        </div>
    </div>
</div>

{{-- Secondary KPI Row --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card stat-card">
            <div>
                <div class="stat-label">Total Customers</div>
                <div class="stat-value">{{ number_format($totalCustomers) }}</div>
            </div>
            <div class="stat-icon stat-icon-slate"><i class="bi bi-people-fill"></i></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card">
            <div>
                <div class="stat-label">Total Events</div>
                <div class="stat-value">{{ number_format($totalEvents) }}</div>
            </div>
            <div class="stat-icon stat-icon-sky"><i class="bi bi-calendar3"></i></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card">
            <div>
                <div class="stat-label">Upcoming Events</div>
                <div class="stat-value text-primary">{{ number_format($upcomingEventsCount) }}</div>
            </div>
            <div class="stat-icon stat-icon-teal"><i class="bi bi-calendar-event-fill"></i></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card">
            <div>
                <div class="stat-label">Completed Events</div>
                <div class="stat-value text-success">{{ number_format($completedEventsCount) }}</div>
            </div>
            <div class="stat-icon stat-icon-emerald"><i class="bi bi-patch-check-fill"></i></div>
        </div>
    </div>
</div>

{{-- Charts Row --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-graph-up-arrow text-primary me-2"></i>Revenue Overview (Last 6 Months)</span>
                <span class="badge badge-soft-primary">Billed vs Collected</span>
            </div>
            <div class="card-body">
                <div style="height: 265px;">
                    <canvas id="revenueOverviewChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart-fill text-primary me-2"></i>Payment Status Overview</div>
            <div class="card-body d-flex flex-column justify-content-center">
                @if($totalInvoices > 0)
                    <div style="height: 200px;" class="mb-3">
                        <canvas id="paymentStatusChart"></canvas>
                    </div>
                @else
                    <div class="empty-state py-4">
                        <i class="bi bi-pie-chart"></i>
                        <div class="small">No invoices created yet.</div>
                    </div>
                @endif
                <div class="d-flex justify-content-around small border-top pt-3">
                    <div class="text-center">
                        <div class="fw-bold text-success fs-6">{{ $paymentStatusCounts['paid'] }}</div>
                        <div class="text-muted">Paid</div>
                    </div>
                    <div class="text-center">
                        <div class="fw-bold text-warning fs-6">{{ $paymentStatusCounts['partially_paid'] }}</div>
                        <div class="text-muted">Partial</div>
                    </div>
                    <div class="text-center">
                        <div class="fw-bold text-danger fs-6">{{ $paymentStatusCounts['unpaid'] }}</div>
                        <div class="text-muted">Unpaid</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tables Row --}}
<div class="row g-3">
    <div class="col-xl-7">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt-cutoff text-primary me-2"></i>Recent Invoices</span>
                <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-soft-primary btn-pill-sm">View all <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Bill No</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th class="text-end">Sub Total</th>
                            <th class="text-end">Balance</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentInvoices as $inv)
                            <tr>
                                <td><a href="{{ route('invoices.show', $inv) }}" class="fw-semibold text-decoration-none">{{ $inv->invoice_number }}</a></td>
                                <td>{{ $inv->customer?->name }}</td>
                                <td class="text-muted small">{{ $inv->invoice_date?->format('d M Y') }}</td>
                                <td class="text-end money fw-medium">{{ $fmtMoney($inv->subtotal_amount) }}</td>
                                <td class="text-end money {{ $inv->balance_due > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">{{ $fmtMoney($inv->balance_due) }}</td>
                                <td><span class="badge {{ $inv->payment_status_badge_class }}">{{ $inv->payment_status_label }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="empty-state py-4"><i class="bi bi-receipt"></i>No invoices recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-people-fill text-primary me-2"></i>Recent Customer Registrations</span>
                <a href="{{ route('customers.index') }}" class="btn btn-sm btn-soft-primary btn-pill-sm">View all <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Contact</th>
                            <th>Type</th>
                            <th class="text-center">Events</th>
                            <th class="text-center">Bills</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentCustomers as $cust)
                            <tr>
                                <td><a href="{{ route('customers.show', $cust) }}" class="fw-semibold text-decoration-none">{{ $cust->name }}</a></td>
                                <td class="small">{{ $cust->phone }}</td>
                                <td>
                                    <span class="badge {{ $cust->isRegular() ? 'badge-soft-primary' : 'badge-soft-secondary' }}">
                                        {{ $cust->isRegular() ? 'Regular Client' : 'Party' }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $cust->events_count }}</td>
                                <td class="text-center">{{ $cust->invoices_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty-state py-4"><i class="bi bi-people"></i>No customers registered yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-event-fill text-primary me-2"></i>Upcoming Catering Events</span>
                <a href="{{ route('events.index') }}" class="btn btn-sm btn-soft-primary btn-pill-sm">View all <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($upcomingEvents as $event)
                    <a href="{{ route('events.show', $event) }}" class="list-group-item list-group-item-action px-3 py-3 border-light">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-semibold">{{ $event->event_type }}</div>
                                <div class="small text-muted">{{ $event->customer?->name }} &middot; {{ number_format($event->guests) }} guests</div>
                                <div class="small text-muted mt-1"><i class="bi bi-calendar3 text-primary me-1"></i>{{ $event->event_date?->format('D, d M Y') }} {{ $event->event_time ? '· '.$event->event_time : '' }}</div>
                            </div>
                            <span class="badge {{ $event->status_badge_class }}">{{ $event->status_label }}</span>
                        </div>
                    </a>
                @empty
                    <div class="empty-state py-5">
                        <i class="bi bi-calendar-event"></i>
                        <div class="small mb-3">No upcoming catering events scheduled.</div>
                        <a href="{{ route('events.create') }}" class="btn btn-sm btn-soft-primary">
                            <i class="bi bi-calendar-plus"></i>Schedule Event
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
(function () {
    const revData = @json($revenueChart);
    const revCanvas = document.getElementById('revenueOverviewChart');
    if (revCanvas && window.Chart) {
        new Chart(revCanvas, {
            type: 'bar',
            data: {
                labels: revData.labels,
                datasets: [
                    {
                        label: 'Billed',
                        data: revData.billed,
                        backgroundColor: 'rgba(217, 119, 6, 0.25)',
                        borderColor: '#d97706',
                        borderWidth: 1.5,
                        borderRadius: 8
                    },
                    {
                        label: 'Collected',
                        data: revData.collected,
                        backgroundColor: 'rgba(15, 118, 110, 0.85)',
                        borderColor: '#0f766e',
                        borderWidth: 1,
                        borderRadius: 8
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } },
                plugins: { legend: { position: 'top', align: 'end' } }
            }
        });
    }

    const statusData = @json($paymentStatusCounts);
    const statusCanvas = document.getElementById('paymentStatusChart');
    if (statusCanvas && window.Chart) {
        new Chart(statusCanvas, {
            type: 'doughnut',
            data: {
                labels: ['Paid', 'Partially Paid', 'Unpaid'],
                datasets: [{
                    data: [statusData.paid, statusData.partially_paid, statusData.unpaid],
                    backgroundColor: ['#059669', '#d97706', '#dc2626'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: { legend: { display: false } }
            }
        });
    }
})();
</script>
@endpush
