@extends('layouts.app')

@section('title', 'Agricultural Service Requests')

@section('content')
<div class="container-fluid py-4">
    @include('service-requests.partials.create-modal-form')

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Agricultural Service Requests</h2>
            <p class="text-muted mb-0">
                Manage and monitor submitted agricultural service requests.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ match (auth()->user()->role) {
                'staff' => route('staff.dashboard'),
                'chief' => route('chief.dashboard'),
                default => route('admin.dashboard'),
            } }}" class="btn back-to-dashboard">
                <i class="bi bi-arrow-left me-1"></i>
                Dashboard
            </a>

            <button type="button" class="btn btn-success"
                    data-bs-toggle="modal"
                    data-bs-target="#createServiceRequestModal">
                <i class="bi bi-plus-circle me-1"></i>
                Record Walk-In Request
            </button>
        </div>
    </div>

    {{-- Search and Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ url()->current() }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-5">
                        <label for="search" class="form-label fw-semibold">
                            Search
                        </label>
                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Request code or farmer name">
                    </div>

                    <div class="col-md-3">
                        <label for="status" class="form-label fw-semibold">
                            Status
                        </label>
                        <select name="status" id="status" class="form-select">
                            <option value="">All Statuses</option>
                            @foreach ([
                                'pending' => 'Pending',
                                'under_review' => 'Under Review',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                                'fulfilled' => 'Fulfilled',
                                'cancelled' => 'Cancelled',
                            ] as $value => $label)
                                <option value="{{ $value }}"
                                    {{ request('status') === $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="request_type" class="form-label fw-semibold">
                            Request Type
                        </label>
                        <select name="request_type"
                                id="request_type"
                                class="form-select">
                            <option value="">All Types</option>
                            <option value="online"
                                {{ request('request_type') === 'online' ? 'selected' : '' }}>
                                Online
                            </option>
                            <option value="walk_in"
                                {{ request('request_type') === 'walk_in' ? 'selected' : '' }}>
                                Walk-in
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-grow-1">
                            <i class="bi bi-search me-1"></i>
                            Filter
                        </button>

                        <a href="{{ url()->current() }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Service Requests Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Service Request Records</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Request Code</th>
                            <th>Farmer / Beneficiary</th>
                            <th>Agricultural Service</th>
                            <th>Machinery Type</th>
                            <th>Request Type</th>
                            <th>Date Submitted</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($serviceRequests as $serviceRequest)
                            <tr>
                                <td class="ps-3 fw-semibold">
                                    {{ $serviceRequest->request_code }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $serviceRequest->farmer->full_name }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $serviceRequest->farmer->farmer_code }}
                                    </small>
                                </td>

                                <td>
                                    {{ $serviceRequest->agriculturalService->name }}
                                </td>

                                <td>
                                    @if ($serviceRequest->machinery_type)
                                        {{ ucwords(str_replace('_', ' ', $serviceRequest->machinery_type)) }}
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($serviceRequest->request_type === 'walk_in')
                                        <span class="badge bg-info text-dark">Walk-in</span>
                                    @else
                                        <span class="badge bg-primary">Online</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $serviceRequest->created_at->format('M d, Y') }}
                                </td>

                                <td>
                                    @php
                                        $statusClasses = [
                                            'pending' => 'bg-warning text-dark',
                                            'under_review' => 'bg-info text-dark',
                                            'approved' => 'bg-success',
                                            'rejected' => 'bg-danger',
                                            'fulfilled' => 'bg-primary',
                                            'cancelled' => 'bg-secondary',
                                        ];

                                        $statusLabels = [
                                            'pending' => 'Pending',
                                            'under_review' => 'Under Review',
                                            'approved' => 'Approved',
                                            'rejected' => 'Rejected',
                                            'fulfilled' => 'Fulfilled',
                                            'cancelled' => 'Cancelled',
                                        ];
                                    @endphp

                                    <span class="badge {{ $statusClasses[$serviceRequest->status] ?? 'bg-secondary' }}">
                                        {{ $statusLabels[$serviceRequest->status] ?? ucfirst($serviceRequest->status) }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <button type="button"
                                            class="btn btn-sm standard-view-button"
                                            data-bs-toggle="modal"
                                            data-bs-target="#viewServiceRequestModal{{ $serviceRequest->id }}">
                                        <i class="bi bi-eye me-1"></i>
                                        View
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                    <h6 class="fw-semibold">No Service Requests Found</h6>
                                    <p class="text-muted mb-0">
                                        No agricultural service requests match your current filters.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($serviceRequests->hasPages())
            <div class="card-footer bg-white">
                {{ $serviceRequests->links() }}
            </div>
        @endif
    </div>
    
    {{-- Service Request Details Modals --}}
    @foreach ($serviceRequests as $serviceRequest)
        @include('service-requests.partials.view-modal', [
            'serviceRequest' => $serviceRequest
        ])
    @endforeach

</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if ($errors->any())
        const modalKey = @json(old('_modal'));

        if (modalKey === 'create-service-request') {
            const createModal = document.getElementById('createServiceRequestModal');

            if (createModal) {
                bootstrap.Modal.getOrCreateInstance(createModal).show();
            }
        }

        if (modalKey && modalKey.startsWith('view-service-request-')) {
            const requestId = modalKey.replace('view-service-request-', '');
            const viewModal = document.getElementById(
                'viewServiceRequestModal' + requestId
            );

            if (viewModal) {
                bootstrap.Modal.getOrCreateInstance(viewModal).show();
            }
        }
    @endif
});
</script>
@endpush
@endsection
