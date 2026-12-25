@extends('layouts.app')

@section('title', 'Edit Food Item')
@section('page_title', 'Edit Menu Item')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Edit: {{ $menuItem->name }}</span>
                <a href="{{ route('menu.index') }}" class="btn btn-sm btn-light border">Back</a>
            </div>
            <form method="POST" action="{{ route('menu.update', $menuItem) }}">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Item Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $menuItem->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="menu_category_id" class="form-select" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string)old('menu_category_id', $menuItem->menu_category_id) === (string)$category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Unit <span class="text-danger">*</span></label>
                            <select name="unit" class="form-select" required>
                                @foreach(\App\Models\MenuItem::UNITS as $unit)
                                    <option value="{{ $unit }}" @selected(old('unit', $menuItem->unit) === $unit)>{{ $unit }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Default Unit Price ({{ \App\Models\Setting::getValue('currency_symbol', 'Rs.') }}) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="default_price" value="{{ old('default_price', $menuItem->default_price) }}" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="2" class="form-control">{{ old('description', $menuItem->description) }}</textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $menuItem->is_active))>
                                <label class="form-check-label small" for="is_active">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a href="{{ route('menu.index') }}" class="btn btn-light border">Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Update Item</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
