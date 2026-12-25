@extends('layouts.app')

@section('title', 'Add Customer')
@section('page_title', 'Add Customer')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>New Customer Details</span>
                <a href="{{ route('customers.index') }}" class="btn btn-sm btn-light border">Back</a>
            </div>
            <form method="POST" action="{{ route('customers.store') }}">
                @csrf
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Customer Type <span class="text-danger">*</span></label>
                            <select name="customer_type" class="form-select" required>
                                <option value="party" @selected(old('customer_type', 'party') === 'party')>New / Event Party</option>
                                <option value="regular" @selected(old('customer_type') === 'regular')>Regular Catering Client (Khata)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="03XX-XXXXXXX" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alternative Contact</label>
                            <input type="text" name="alternate_phone" value="{{ old('alternate_phone') }}" class="form-control" placeholder="Optional">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address <span class="text-danger">*</span></label>
                            <textarea name="address" rows="2" class="form-control" required>{{ old('address') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" rows="2" class="form-control" placeholder="Optional client preferences or notes">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a href="{{ route('customers.index') }}" class="btn btn-light border">Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
