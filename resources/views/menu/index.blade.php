@extends('layouts.app')

@section('title', 'Menu Management')
@section('page_title', 'Menu & Food Item Management')

@section('content')
@php
    $fmtMoney = fn ($v) => \App\Models\Setting::formatMoney($v);
    $isAdmin = auth()->user()->isAdmin();
@endphp

<div class="page-header">
    <div>
        <h5>Menu Catalog</h5>
        <div class="subtitle">Default food items and prices used when preparing quotations and invoices.</div>
    </div>
    @if($isAdmin)
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-sm btn-soft-warning" data-bs-toggle="modal" data-bs-target="#categoriesModal">
                <i class="bi bi-tags-fill"></i>Manage Categories
            </button>
            <a href="{{ route('menu.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-circle-fill"></i>Add Food Item</a>
        </div>
    @endif
</div>

<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small mb-1">Search</label>
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Item name, description, unit...">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Category</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }} ({{ $category->items_count }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    <option value="active" @selected($status === 'active')>Active</option>
                    <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('menu.index') }}" class="btn btn-sm btn-light border">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Unit</th>
                    <th class="text-end">Default Price</th>
                    <th>Status</th>
                    @if($isAdmin)<th class="text-end">Actions</th>@endif
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $item->name }}</div>
                            @if($item->description)<div class="text-muted small">{{ $item->description }}</div>@endif
                        </td>
                        <td><span class="badge badge-soft-secondary">{{ $item->category?->name }}</span></td>
                        <td class="small">{{ $item->unit }}</td>
                        <td class="text-end money fw-semibold">{{ $fmtMoney($item->default_price) }}</td>
                        <td>
                            <span class="badge {{ $item->is_active ? 'badge-soft-success' : 'badge-soft-danger' }}">
                                {{ $item->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        @if($isAdmin)
                            <td class="text-end text-nowrap">
                                <div class="action-group">
                                    <a href="{{ route('menu.edit', $item) }}" class="btn-icon btn-icon-edit" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                    <button type="button" class="btn-icon btn-icon-delete" data-delete-url="{{ route('menu.destroy', $item) }}" data-delete-message="Delete menu item '{{ $item->name }}'?" title="Delete"><i class="bi bi-trash3-fill"></i></button>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ $isAdmin ? 6 : 5 }}" class="empty-state"><i class="bi bi-journal-richtext"></i>No menu items found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($items->hasPages())
        <div class="card-footer bg-white">{{ $items->links('pagination::bootstrap-5') }}</div>
    @endif
</div>

@if($isAdmin)
<div class="modal fade" id="categoriesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Manage Menu Categories</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('menu-categories.store') }}" class="row g-2 mb-4 pb-3 border-bottom">
                    @csrf
                    <div class="col-md-5">
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="New category name" required>
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="description" class="form-control form-control-sm" placeholder="Optional description">
                    </div>
                    <div class="col-md-2">
                        <input type="hidden" name="is_active" value="1">
                        <button type="submit" class="btn btn-sm btn-primary w-100">Add</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead><tr><th>Category</th><th class="text-center">Items</th><th class="text-end">Action</th></tr></thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr>
                                    <td>
                                        <form method="POST" action="{{ route('menu-categories.update', $category) }}" class="d-flex gap-2 align-items-center">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" name="name" value="{{ $category->name }}" class="form-control form-control-sm" required>
                                            <input type="hidden" name="is_active" value="{{ $category->is_active ? 1 : 0 }}">
                                            <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
                                        </form>
                                    </td>
                                    <td class="text-center">{{ $category->items_count }}</td>
                                    <td class="text-end">
                                        <button type="button" class="btn-icon btn-icon-delete" data-delete-url="{{ route('menu-categories.destroy', $category) }}" data-delete-message="Delete category '{{ $category->name }}'?" title="Delete"><i class="bi bi-trash3-fill"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
