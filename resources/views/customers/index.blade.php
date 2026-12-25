@extends('layouts.app')

@section('title', 'Customers')
@section('page_title', 'Customer Management')

@section('content')
@php $fmtMoney = fn ($v) => \App\Models\Setting::formatMoney($v); @endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0">Customers &amp; Khata</h5>
        <div class="text-muted small">Manage party clients and regular catering partners with bill-to-bill ledgers.</div>
    </div>
    <a href="{{ route('customers.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-person-plus me-1"></i>Add Customer
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small mb-1">Search</label>
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Name, phone number, or address...">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Client Type</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">All Customers</option>
                    <option value="regular" @selected($type === 'regular')>Regular Catering Clients</option>
                    <option value="party" @selected($type === 'party')>New / Event Parties</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('customers.index') }}" class="btn btn-sm btn-light border">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Contact</th>
                    <th>Type</th>
                    <th class="text-center">Events</th>
                    <th class="text-center">Bills</th>
                    <th class="text-end">Total Billed</th>
                    <th class="text-end">Paid</th>
                    <th class="text-end">Outstanding</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td>
                            <a href="{{ route('customers.show', $customer) }}" class="fw-semibold text-decoration-none">{{ $customer->name }}</a>
                            <div class="text-muted small text-truncate" style="max-width: 220px;">{{ $customer->address }}</div>
                        </td>
                        <td class="small">
                            <div>{{ $customer->phone }}</div>
                            @if($customer->alternate_phone)<div class="text-muted">{{ $customer->alternate_phone }}</div>@endif
                        </td>
                        <td>
                            <span class="badge {{ $customer->isRegular() ? 'badge-soft-primary' : 'badge-soft-secondary' }}">
                                {{ $customer->isRegular() ? 'Regular' : 'Party' }}
                            </span>
                        </td>
                        <td class="text-center">{{ $customer->events_count }}</td>
                        <td class="text-center">{{ $customer->invoices_count }}</td>
                        <td class="text-end money">{{ $fmtMoney($customer->total_billed_sum ?? 0) }}</td>
                        <td class="text-end money text-success">{{ $fmtMoney($customer->total_paid_sum ?? 0) }}</td>
                        <td class="text-end money {{ ($customer->outstanding_sum ?? 0) > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">{{ $fmtMoney($customer->outstanding_sum ?? 0) }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('customers.khata', $customer) }}" class="btn btn-sm btn-outline-primary py-0 px-2" title="Bill-to-Bill Khata">Khata</a>
                            <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-light border py-0 px-2" title="View"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-light border py-0 px-2" title="Edit"><i class="bi bi-pencil"></i></a>
                            <button type="button" class="btn btn-sm btn-light border text-danger py-0 px-2" data-delete-url="{{ route('customers.destroy', $customer) }}" data-delete-message="Delete customer '{{ $customer->name }}'?" title="Delete"><i class="bi bi-trash3"></i></button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="empty-state"><i class="bi bi-people"></i>No customers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($customers->hasPages())
        <div class="card-footer bg-white">{{ $customers->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
