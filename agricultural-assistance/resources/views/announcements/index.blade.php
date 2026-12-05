@extends('layouts.app')

@section('title', 'Announcement Management')

@section('content')

@php
    $role = auth()->user()->role;

    $dashboardRoute = match ($role) {
        'administrator' => 'admin.dashboard',
        'chief' => 'chief.dashboard',
        'staff' => 'staff.dashboard',
        default => abort(403),
    };

    $indexRoute = match ($role) {
        'administrator' => 'admin.announcements.index',
        'chief' => 'chief.announcements.index',
        'staff' => 'staff.announcements.index',
        default => abort(403),
    };

    $storeRoute = match ($role) {
        'administrator' => 'admin.announcements.store',
        'chief' => 'chief.announcements.store',
        'staff' => 'staff.announcements.store',
        default => abort(403),
    };

    $updateRoute = match ($role) {
        'administrator' => 'admin.announcements.update',
        'chief' => 'chief.announcements.update',
        'staff' => 'staff.announcements.update',
        default => abort(403),
    };

    $deleteRoute = match ($role) {
        'administrator' => 'admin.announcements.destroy',
        'chief' => 'chief.announcements.destroy',
        'staff' => 'staff.announcements.destroy',
        default => abort(403),
    };
@endphp

<div class="container-fluid py-4">
    {{-- Create Announcement Modal --}}
    @include('announcements.partials.create-modal-form', [
        'storeRoute' => $storeRoute
    ])

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Announcement Management</h2>
            <p class="text-muted mb-0">
                Create, publish, and manage office announcements.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route($dashboardRoute) }}"
               class="btn back-to-dashboard">
                <i class="bi bi-arrow-left"></i> Dashboard
            </a>

            <button type="button"
                    class="btn btn-success"
                    data-bs-toggle="modal"
                    data-bs-target="#createAnnouncementModal">
                <i class="bi bi-plus-circle me-1"></i> Add Announcement
            </button>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Announcement Summary --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Total Announcements</p>
                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\Announcement::count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Published Announcements</p>
                    <h3 class="fw-bold text-success mb-0">
                        {{ \App\Models\Announcement::where('status', 'published')->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Draft Announcements</p>
                    <h3 class="fw-bold text-warning mb-0">
                        {{ \App\Models\Announcement::where('status', 'draft')->count() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Search and Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route($indexRoute) }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-6">
                        <label for="search" class="form-label fw-semibold">
                            Search Announcements
                        </label>

                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control"
                               placeholder="Announcement title or content..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label for="status" class="form-label fw-semibold">
                            Announcement Status
                        </label>

                        <select name="status" id="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="draft" @selected(request('status') === 'draft')>
                                Draft
                            </option>
                            <option value="published" @selected(request('status') === 'published')>
                                Published
                            </option>
                            <option value="archived" @selected(request('status') === 'archived')>
                                Archived
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-success flex-grow-1">
                            <i class="bi bi-search"></i> Search
                        </button>

                        <a href="{{ route($indexRoute) }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Announcements Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Office Announcements</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Published Date</th>
                            <th>Created By</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($announcements as $announcement)
                            <tr>
                                <td>
                                    <div class="fw-semibold">
                                        {{ $announcement->title }}
                                    </div>

                                    <small class="text-muted">
                                        {{ \Illuminate\Support\Str::limit($announcement->content, 80) }}
                                    </small>
                                </td>

                                <td>
                                    @php
                                        $statusClass = match($announcement->status) {
                                            'published' => 'success',
                                            'draft' => 'warning',
                                            'archived' => 'secondary',
                                            default => 'light',
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ ucfirst($announcement->status) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $announcement->published_at?->format('M d, Y h:i A') ?? '—' }}
                                </td>

                                <td>
                                    {{ $announcement->creator?->name ?? '—' }}
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center align-items-center flex-wrap gap-2">
                                        <button type="button"
                                                class="btn btn-sm standard-edit-button"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editAnnouncementModal{{ $announcement->id }}">
                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                        </button>

                                        <form method="POST"
                                              action="{{ route($deleteRoute, $announcement) }}"
                                              class="mb-0"
                                              data-confirm
                                              data-confirm-message="Are you sure you want to delete this announcement? This action cannot be undone."
                                              data-confirm-button="Delete Announcement"
                                              data-confirm-button-class="btn-danger">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm standard-danger-button">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    No announcements found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $announcements->links() }}
            </div>
        </div>
    </div>

        {{-- Edit Announcement Modals --}}
    @foreach($announcements as $announcement)
        @include('announcements.partials.edit-modal-form', [
            'announcement' => $announcement,
            'updateRoute' => $updateRoute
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

        if (modalKey === 'create-announcement') {
            modalElement = document.getElementById('createAnnouncementModal');
        } else if (modalKey.startsWith('edit-announcement-')) {
            const announcementId = modalKey.replace('edit-announcement-', '');
            modalElement = document.getElementById('editAnnouncementModal' + announcementId);
        }

        if (modalElement) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
    });
</script>
@endpush
@endsection
