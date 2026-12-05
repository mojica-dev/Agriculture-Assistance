@extends('layouts.app')

@section('title', 'Agricultural Service Management')

@section('content')

@php
    $role = auth()->user()->role;

    $dashboardRoute = match($role) {
        'administrator' => 'admin.dashboard',
        'chief' => 'chief.dashboard',
        default => 'staff.dashboard',
    };

    $indexRoute = match($role) {
        'administrator' => 'admin.services.index',
        'chief' => 'chief.services.index',
        default => 'staff.services.index',
    };

    $createRoute = match($role) {
        'administrator' => 'admin.services.create',
        'chief' => 'chief.services.create',
        default => 'staff.services.create',
    };

    $editRoute = match($role) {
        'administrator' => 'admin.services.edit',
        'chief' => 'chief.services.edit',
        default => 'staff.services.edit',
    };

    $deleteRoute = match($role) {
        'administrator' => 'admin.services.destroy',
        'chief' => 'chief.services.destroy',
        default => 'staff.services.destroy',
    };

    $toggleStatusRoute = match($role) {
        'administrator' => 'admin.services.toggle-status',
        'chief' => 'chief.services.toggle-status',
        default => 'staff.services.toggle-status',
    };
@endphp

<div class="container-fluid py-4">
    {{-- Create Agricultural Service Modal --}}
    @php
        $storeRoute = match($role) {
            'administrator' => 'admin.services.store',
            'chief' => 'chief.services.store',
            default => 'staff.services.store',
        };
    @endphp

    <div class="modal fade"
        id="createServiceModal"
        tabindex="-1"
        aria-labelledby="createServiceModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold" id="createServiceModalLabel">
                        <i class="bi bi-plus-circle me-2"></i>
                        Add Agricultural Service
                    </h5>

                    <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                    </button>
                </div>

                @include('services.partials.create-modal-form')

            </div>
        </div>
    </div>
    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                Agricultural Service Management
            </h2>
            <p class="text-muted mb-0">
                Manage agricultural services and their availability.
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
                data-bs-target="#createServiceModal">
            <i class="bi bi-plus-circle"></i> Add Service
        </button>
        </div>
    </div>


    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Service Summary --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Total Services</p>
                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\AgriculturalService::count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Published Services</p>
                    <h3 class="fw-bold text-success mb-0">
                        {{ \App\Models\AgriculturalService::where('status', 'published')->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Draft Services</p>
                    <h3 class="fw-bold text-warning mb-0">
                        {{ \App\Models\AgriculturalService::where('status', 'draft')->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Archived Services</p>
                    <h3 class="fw-bold text-secondary mb-0">
                        {{ \App\Models\AgriculturalService::where('status', 'archived')->count() }}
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
                            Search Services
                        </label>
                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control"
                               placeholder="Service name or description..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label for="status" class="form-label fw-semibold">
                            Service Status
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

                    <div class="col-md-3 d-flex gap-2">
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

    {{-- Services Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                Agricultural Services
            </h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Service Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Service Requests</th>
                            <th>Created By</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($services as $service)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $service->name }}
                                </td>

                                <td>
                                    {{ \Illuminate\Support\Str::limit($service->description, 70) ?: '—' }}
                                </td>

                                <td>
                                    @php
                                        $statusClass = match($service->status) {
                                            'published' => 'success',
                                            'draft' => 'warning',
                                            'archived' => 'secondary',
                                            default => 'light',
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ ucfirst($service->status) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $service->requests_count }}
                                </td>

                                <td>
                                    {{ $service->creator?->name ?? '—' }}
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap justify-content-center gap-1">

                                        <button type="button"
                                                class="btn btn-sm standard-edit-button"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editServiceModal{{ $service->id }}">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>

                                        @if(in_array($service->status, ['published', 'archived'], true))
                                            <form method="POST"
                                                action="{{ route($toggleStatusRoute, $service) }}"
                                                data-confirm
                                                data-confirm-message="{{ $service->status === 'published'
                                                    ? 'Archive this agricultural service? It will no longer be available for new requests.'
                                                    : 'Publish this agricultural service? It will become available for new requests.' }}"
                                                data-confirm-button="{{ $service->status === 'published' ? 'Archive Service' : 'Publish Service' }}"
                                                data-confirm-button-class="{{ $service->status === 'published' ? 'btn-danger' : 'btn-success' }}">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-sm btn-{{ $service->status === 'published' ? 'danger' : 'success' }}">
                                                    <i class="bi bi-{{ $service->status === 'published' ? 'archive' : 'cloud-upload' }}"></i>
                                                    {{ $service->status === 'published' ? 'Archive' : 'Publish' }}
                                                </button>
                                            </form>
                                        @endif

                                        @if($service->requests_count == 0)
                                            <form method="POST"
                                                action="{{ route($deleteRoute, $service) }}"
                                                data-confirm
                                                data-confirm-message="Permanently delete this agricultural service? This action cannot be undone."
                                                data-confirm-button="Delete Service"
                                                data-confirm-button-class="btn-danger">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm standard-danger-button">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6"
                                    class="text-center py-4 text-muted">
                                    No agricultural services found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $services->links() }}
            </div>
        </div>
    </div>
        {{-- Edit Agricultural Service Modals --}}
    @php
        $updateRoute = match($role) {
            'administrator' => 'admin.services.update',
            'chief' => 'chief.services.update',
            default => 'staff.services.update',
        };
    @endphp

    @foreach($services as $service)
        <div class="modal fade"
             id="editServiceModal{{ $service->id }}"
             tabindex="-1"
             aria-labelledby="editServiceModalLabel{{ $service->id }}"
             aria-hidden="true">

            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">

                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title fw-bold"
                            id="editServiceModalLabel{{ $service->id }}">
                            <i class="bi bi-pencil-square me-2"></i>
                            Edit Agricultural Service
                        </h5>

                        <button type="button"
                                class="btn-close btn-close-white"
                                data-bs-dismiss="modal"
                                aria-label="Close">
                        </button>
                    </div>

                    @include('services.partials.edit-modal-form', [
                        'service' => $service,
                        'updateRoute' => $updateRoute
                    ])

                </div>
            </div>
        </div>
    @endforeach
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalKey = @json(old('_modal'));

    if (!modalKey) {
        return;
    }

    if (modalKey === 'create-service') {
        const createModal = document.getElementById('createServiceModal');

        if (createModal) {
            bootstrap.Modal.getOrCreateInstance(createModal).show();
        }

        return;
    }

    const editMatch = modalKey.match(/^edit-service-(\d+)$/);

    if (editMatch) {
        const editModal = document.getElementById('editServiceModal' + editMatch[1]);

        if (editModal) {
            bootstrap.Modal.getOrCreateInstance(editModal).show();
        }
    }
});
</script>
@endpush
@endsection
