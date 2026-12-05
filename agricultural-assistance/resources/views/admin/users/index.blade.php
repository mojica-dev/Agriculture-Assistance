
@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<div class="container-fluid py-4">
    {{-- Create User Modal --}}
    @include('admin.users.partials.create-modal-form')

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">User Management</h2>
            <p class="text-muted mb-0">
                Manage system accounts, roles, and account status.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.dashboard') }}"
               class="btn back-to-dashboard">
                <i class="bi bi-arrow-left me-1"></i>Dashboard
            </a>

            <button type="button"
                    class="btn btn-success px-4 py-2"
                    data-bs-toggle="modal"
                    data-bs-target="#createUserModal">
                <i class="bi bi-person-plus me-1"></i> Add New User
            </button>
        </div>
    </div>

    {{-- Page Navigation --}}
    <div class="mb-4">
        <nav class="d-flex flex-wrap gap-3">
            <a href="{{ route('admin.dashboard') }}"
               class="text-decoration-none text-muted">
                Dashboard
            </a>

            <span class="text-success fw-semibold">
                User Management
            </span>
        </nav>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- User Table Card --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            {{-- Search and Filters --}}
            <form method="GET" action="{{ route('admin.users.index') }}" class="mb-4">
                <div class="row g-3 align-items-end">

                    <div class="col-lg-5">
                        <label for="search" class="form-label fw-semibold">Search Users</label>
                        <input type="text" name="search" id="search"
                               class="form-control"
                               placeholder="Search name, email, or phone..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-lg-3">
                        <label for="role" class="form-label fw-semibold">Filter by Role</label>
                        <select name="role" id="role" class="form-select">
                            <option value="">All Roles</option>
                            <option value="farmer" {{ request('role') === 'farmer' ? 'selected' : '' }}>Farmer</option>
                            <option value="staff" {{ request('role') === 'staff' ? 'selected' : '' }}>Office Staff</option>
                            <option value="chief" {{ request('role') === 'chief' ? 'selected' : '' }}>Office Head</option>
                            <option value="administrator" {{ request('role') === 'administrator' ? 'selected' : '' }}>Administrator</option>
                        </select>
                    </div>

                    <div class="col-lg-2">
                        <label for="status" class="form-label fw-semibold">Account Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-lg-2 d-flex gap-2">
                        <button type="submit" class="btn btn-success w-100">Search</button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
                    </div>

                </div>
            </form>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email Address</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Date Created</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="fw-semibold">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?? '—' }}</td>

                                <td>
                                    @switch($user->role)
                                        @case('farmer')
                                            Farmer
                                            @break
                                        @case('staff')
                                            Office Staff
                                            @break
                                        @case('chief')
                                            Office Head
                                            @break
                                        @case('administrator')
                                            Administrator
                                            @break
                                        @default
                                            {{ ucfirst($user->role) }}
                                    @endswitch
                                </td>

                                <td>
                                    @if($user->status === 'active')
                                        <span class="badge bg-success-subtle text-success px-3 py-2">Active</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger px-3 py-2">Inactive</span>
                                    @endif
                                </td>

                                <td>{{ $user->created_at?->format('M d, Y') ?? '—' }}</td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center align-items-center gap-2 flex-wrap">
                                        <button type="button"
                                                class="btn btn-sm standard-edit-button"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editUserModal{{ $user->id }}">
                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                        </button>

                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.status', $user) }}"
                                                method="POST"
                                                data-confirm
                                                data-confirm-message="Are you sure you want to {{ $user->status === 'active' ? 'deactivate' : 'activate' }} this user account?"
                                                data-confirm-button="{{ $user->status === 'active' ? 'Deactivate Account' : 'Activate Account' }}"
                                                data-confirm-button-class="{{ $user->status === 'active' ? 'btn-danger' : 'btn-success' }}">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-sm {{ $user->status === 'active' ? 'standard-danger-button' : 'btn-outline-success' }}">
                                                    <i class="bi bi-{{ $user->status === 'active' ? 'person-x' : 'person-check' }} me-1"></i>
                                                    {{ $user->status === 'active' ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <h6 class="text-muted mb-1">No users found</h6>
                                    <p class="text-muted mb-0">Try changing your search or filters.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
                <p class="text-muted small mb-2">
                    Showing {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}
                    of {{ $users->total() }} users
                </p>

                <div>
                    {{ $users->links() }}
                </div>
            </div>

        </div>
    </div>

    {{-- Edit User Modals --}}
    @foreach($users as $user)
        @include('admin.users.partials.edit-modal-form', [
            'user' => $user,
            'updateRoute' => 'admin.users.update'
        ])
    @endforeach

</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalKey = @json(old('_modal'));

        if (!modalKey) {
            return;
        }

        let modalElement = null;

        if (modalKey === 'create-user') {
            modalElement = document.getElementById('createUserModal');
        } else if (modalKey.startsWith('edit-user-')) {
            const userId = modalKey.replace('edit-user-', '');
            modalElement = document.getElementById('editUserModal' + userId);
        }

        if (modalElement) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
    });
</script>
@endpush

@endsection
