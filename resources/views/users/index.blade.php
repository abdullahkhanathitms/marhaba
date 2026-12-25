@extends('layouts.app')

@section('title', 'User Management')
@section('page_title', 'User Management')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0">System Users</h5>
        <div class="text-muted small">Manage administrator and staff accounts with role-based permissions.</div>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-person-plus me-1"></i>Add User</a>
</div>

<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-6">
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search by name, email, or phone...">
            </div>
            <div class="col-md-6 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search me-1"></i>Search</button>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-light border">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Last Login</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="fw-semibold">{{ $user->name }}</td>
                        <td class="small">{{ $user->email }}</td>
                        <td class="small text-muted">{{ $user->phone ?: '—' }}</td>
                        <td><span class="badge {{ $user->isAdmin() ? 'badge-soft-primary' : 'badge-soft-secondary' }}">{{ $user->role?->name }}</span></td>
                        <td><span class="badge {{ $user->is_active ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="small text-muted">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-light border py-0 px-2"><i class="bi bi-pencil"></i></a>
                            @if($user->id !== auth()->id())
                                <button type="button" class="btn btn-sm btn-light border text-danger py-0 px-2" data-delete-url="{{ route('users.destroy', $user) }}" data-delete-message="Delete user '{{ $user->name }}'?"><i class="bi bi-trash3"></i></button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty-state py-4">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
        <div class="card-footer bg-white">{{ $users->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
