@extends('layouts.app')

@section('title', 'Catering Events')
@section('page_title', 'Catering Event Management')

@section('content')
<div class="page-header">
    <div>
        <h5>Catering Events</h5>
        <div class="subtitle">Track upcoming, confirmed, in-progress, and completed catering bookings.</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <div class="btn-group btn-group-sm btn-group-pill" role="group">
            <a href="{{ route('events.index', array_merge(request()->query(), ['view' => 'table'])) }}" class="btn {{ $viewMode === 'table' ? 'btn-primary' : 'btn-outline-secondary' }}"><i class="bi bi-table"></i>Table</a>
            <a href="{{ route('events.index', array_merge(request()->query(), ['view' => 'calendar'])) }}" class="btn {{ $viewMode === 'calendar' ? 'btn-primary' : 'btn-outline-secondary' }}"><i class="bi bi-calendar3"></i>Calendar</a>
        </div>
        <a href="{{ route('events.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-calendar-plus-fill"></i>Create Event</a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <input type="hidden" name="view" value="{{ $viewMode }}">
            <div class="col-md-3">
                <label class="form-label small mb-1">Search</label>
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Event, customer, venue...">
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="upcoming" @selected($status === 'upcoming')>Upcoming</option>
                    @foreach(\App\Models\Event::STATUSES as $val => $label)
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
                <a href="{{ route('events.index', ['view' => $viewMode]) }}" class="btn btn-sm btn-light border">Reset</a>
            </div>
        </form>
    </div>
</div>

@if($viewMode === 'calendar')
    @php
        $prevMonth = $calendarMonth->copy()->subMonth()->format('Y-m');
        $nextMonth = $calendarMonth->copy()->addMonth()->format('Y-m');
        $startDayOfWeek = $calendarMonth->dayOfWeek;
        $daysInMonth = $calendarMonth->daysInMonth;
    @endphp
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <a href="{{ route('events.index', array_merge(request()->query(), ['view' => 'calendar', 'month' => $prevMonth])) }}" class="btn btn-sm btn-light border"><i class="bi bi-chevron-left"></i> Prev</a>
            <span class="fw-bold fs-6">{{ $calendarMonth->format('F Y') }}</span>
            <a href="{{ route('events.index', array_merge(request()->query(), ['view' => 'calendar', 'month' => $nextMonth])) }}" class="btn btn-sm btn-light border">Next <i class="bi bi-chevron-right"></i></a>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered mb-0" style="table-layout: fixed;">
                <thead>
                    <tr class="text-center">
                        <th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th>
                    </tr>
                </thead>
                <tbody>
                    @php $day = 1; @endphp
                    @for($week = 0; $week < 6 && $day <= $daysInMonth; $week++)
                        <tr>
                            @for($dow = 0; $dow < 7; $dow++)
                                @if(($week === 0 && $dow < $startDayOfWeek) || $day > $daysInMonth)
                                    <td class="bg-light" style="height: 105px;"></td>
                                @else
                                    @php
                                        $dateKey = $calendarMonth->copy()->day($day)->format('Y-m-d');
                                        $dayEvents = $calendarEvents->get($dateKey, collect());
                                        $isToday = $dateKey === now()->format('Y-m-d');
                                    @endphp
                                    <td style="height: 105px; vertical-align: top; padding: 6px; {{ $isToday ? 'background:#f0fdfa;' : '' }}">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="small fw-bold {{ $isToday ? 'text-primary' : 'text-muted' }}">{{ $day }}</span>
                                        </div>
                                        @foreach($dayEvents as $ev)
                                            <a href="{{ route('events.show', $ev) }}" class="d-block text-decoration-none rounded px-1 py-0 mb-1 text-truncate {{ $ev->status_badge_class }}" style="font-size: 0.7rem;" title="{{ $ev->event_type }} — {{ $ev->customer?->name }}">
                                                {{ $ev->event_type }} ({{ $ev->guests }})
                                            </a>
                                        @endforeach
                                    </td>
                                    @php $day++; @endphp
                                @endif
                            @endfor
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Customer</th>
                        <th>Date &amp; Day</th>
                        <th>Time</th>
                        <th class="text-center">Guests</th>
                        <th>Status</th>
                        <th class="text-center">Invoices</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td>
                                <a href="{{ route('events.show', $event) }}" class="fw-semibold text-decoration-none">{{ $event->event_type }}</a>
                                <div class="text-muted small text-truncate" style="max-width: 220px;">{{ $event->address }}</div>
                            </td>
                            <td>
                                <a href="{{ route('customers.show', $event->customer) }}" class="text-decoration-none">{{ $event->customer?->name }}</a>
                                <div class="text-muted small">{{ $event->customer?->phone }}</div>
                            </td>
                            <td class="small">
                                <div class="fw-medium">{{ $event->event_date?->format('d M Y') }}</div>
                                <div class="text-muted">{{ $event->event_day }}</div>
                            </td>
                            <td class="small">{{ $event->event_time ?: '—' }}</td>
                            <td class="text-center">{{ number_format($event->guests) }}</td>
                            <td><span class="badge {{ $event->status_badge_class }}">{{ $event->status_label }}</span></td>
                            <td class="text-center">{{ $event->invoices_count }}</td>
                            <td class="text-end text-nowrap">
                                <div class="action-group">
                                    <a href="{{ route('invoices.create', ['event_id' => $event->id]) }}" class="btn-icon btn-icon-pay" title="Create Invoice"><i class="bi bi-receipt-cutoff"></i></a>
                                    <a href="{{ route('events.show', $event) }}" class="btn-icon btn-icon-view" title="View"><i class="bi bi-eye-fill"></i></a>
                                    <a href="{{ route('events.edit', $event) }}" class="btn-icon btn-icon-edit" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                    <button type="button" class="btn-icon btn-icon-delete" data-delete-url="{{ route('events.destroy', $event) }}" data-delete-message="Delete event '{{ $event->event_type }}'?" title="Delete"><i class="bi bi-trash3-fill"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="empty-state"><i class="bi bi-calendar-event"></i>No catering events found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($events->hasPages())
            <div class="card-footer bg-white">{{ $events->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
@endif
@endsection
