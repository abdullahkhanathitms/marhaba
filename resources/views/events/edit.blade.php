@extends('layouts.app')

@section('title', 'Edit Event')
@section('page_title', 'Edit Catering Event')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Edit: {{ $event->event_type }}</span>
                <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-light border">Back</a>
            </div>
            <form method="POST" action="{{ route('events.update', $event) }}">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Customer <span class="text-danger">*</span></label>
                            <select name="customer_id" class="form-select" required>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" @selected((string)old('customer_id', $event->customer_id) === (string)$customer->id)>
                                        {{ $customer->name }} ({{ $customer->phone }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Event Name / Type <span class="text-danger">*</span></label>
                            <input type="text" name="event_type" value="{{ old('event_type', $event->event_type) }}" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Event Date <span class="text-danger">*</span></label>
                            <input type="date" name="event_date" id="eventDateInput" value="{{ old('event_date', $event->event_date?->format('Y-m-d')) }}" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Event Day</label>
                            <input type="text" id="eventDayOutput" value="{{ $event->event_day }}" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Event Time</label>
                            <input type="text" name="event_time" value="{{ old('event_time', $event->event_time) }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Number of Guests <span class="text-danger">*</span></label>
                            <input type="number" name="guests" min="0" value="{{ old('guests', $event->guests) }}" class="form-control" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Event Address / Venue <span class="text-danger">*</span></label>
                            <input type="text" name="address" value="{{ old('address', $event->address) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                @foreach(\App\Models\Event::STATUSES as $val => $label)
                                    <option value="{{ $val }}" @selected(old('status', $event->status) === $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Event Description</label>
                            <textarea name="description" rows="3" class="form-control">{{ old('description', $event->description) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Special Instructions</label>
                            <textarea name="special_instructions" rows="3" class="form-control">{{ old('special_instructions', $event->special_instructions) }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a href="{{ route('events.show', $event) }}" class="btn btn-light border">Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Update Event</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const dInput = document.getElementById('eventDateInput');
    const dOut = document.getElementById('eventDayOutput');
    dInput.addEventListener('change', () => {
        if (!dInput.value) { dOut.value = ''; return; }
        const [y, m, d] = dInput.value.split('-').map(Number);
        dOut.value = new Date(y, m - 1, d).toLocaleDateString('en-US', { weekday: 'long' });
    });
</script>
@endpush
