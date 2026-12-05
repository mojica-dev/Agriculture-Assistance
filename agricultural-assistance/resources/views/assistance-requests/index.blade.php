@extends('layouts.app')

@section('title', 'Assistance Request Management')

@section('content')
<div class="container-fluid py-4">
    {{-- Create Assistance Request Modal --}}
    @include('assistance-requests.partials.create-modal-form')

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Assistance Request Management</h2>
            <p class="text-muted mb-0">
                View and manage recorded agricultural assistance requests.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ match ($role) {
                'staff' => route('staff.dashboard'),
                'administrator' => route('admin.dashboard'),
                'chief' => route('chief.dashboard'),
                default => route('dashboard'),
            } }}"
               class="btn back-to-dashboard">
                <i class="bi bi-arrow-left me-1"></i>Dashboard
            </a>

            <button type="button"
                    class="btn btn-success"
                    data-bs-toggle="modal"
                    data-bs-target="#createAssistanceRequestModal">
                <i class="bi bi-plus-circle me-1"></i> Create Assistance Request
            </button>
        </div>
    </div>

    {{-- Error Message --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Request Summary --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Requests</p>
                    <h3 class="fw-bold mb-0">{{ $requests->total() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Pending Requests</p>
                    <h3 class="fw-bold text-warning mb-0">
                        {{ $requests->getCollection()->where('status', 'pending')->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Approved Requests</p>
                    <h3 class="fw-bold text-success mb-0">
                        {{ $requests->getCollection()->where('status', 'approved')->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Rejected Requests</p>
                    <h3 class="fw-bold text-danger mb-0">
                        {{ $requests->getCollection()->where('status', 'rejected')->count() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Request Records --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Assistance Request Records</h5>
        </div>

        <div class="card-body p-0">
            @if ($requests->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Request Code</th>
                                <th>Farmer / Beneficiary</th>
                                <th>Request Type</th>
                                <th>Program</th>
                                <th>Request Date</th>
                                <th>Items</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($requests as $request)
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-warning text-dark',
                                        'pending_stock' => 'bg-warning text-dark',
                                        'under_review' => 'bg-info text-dark',
                                        'approved' => 'bg-success',
                                        'rejected' => 'bg-danger',
                                        'partially_fulfilled' => 'bg-primary',
                                        'fulfilled' => 'bg-success',
                                        'cancelled' => 'bg-secondary',
                                    ];

                                    $statusLabels = [
                                        'pending_stock' => 'Pending Stock',
                                        'under_review' => 'Under Review',
                                        'partially_fulfilled' => 'Partially Fulfilled',
                                    ];
                                @endphp

                                <tr>
                                    <td class="ps-3 fw-semibold">
                                        {{ $request->request_code }}
                                    </td>

                                    <td>
                                        <div class="fw-semibold">
                                            {{ $request->farmer?->full_name ?? 'Unavailable' }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $request->farmer?->farmer_code ?? 'No farmer code' }}
                                        </small>
                                    </td>

                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ ucfirst(str_replace('_', ' ', $request->request_type)) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $request->program?->name ?? 'Not specified' }}
                                    </td>

                                    <td>
                                        {{ $request->request_date?->format('M d, Y') }}
                                    </td>

                                    <td>
                                        {{ $request->items->count() }}
                                        {{ $request->items->count() === 1 ? 'item' : 'items' }}
                                    </td>

                                    <td>
                                        <span class="badge {{ $statusClasses[$request->status] ?? 'bg-secondary' }}">
                                            {{ $statusLabels[$request->status] ?? ucfirst(str_replace('_', ' ', $request->status)) }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm standard-view-button"
                                                data-bs-toggle="modal"
                                                data-bs-target="#viewAssistanceRequestModal{{ $request->id }}">
                                            <i class="bi bi-eye me-1"></i>View
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>


                {{-- View Assistance Request and Distribution Modals --}}
                @foreach ($requests as $request)
                    @include('assistance-requests.partials.view-modal', [
                        'assistanceRequest' => $request
                    ])

                    @if (
                        in_array($role, ['staff', 'chief', 'administrator'], true) &&
                        in_array($request->status, ['approved', 'partially_fulfilled'], true) &&
                        $request->release_items->isNotEmpty()
                    )
                        @include('distributions.partials.create-modal-form', [
                            'assistanceRequest' => $request
                        ])
                    @endif
                @endforeach

                {{-- Pagination --}}
                <div class="p-3">
                    {{ $requests->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-4 text-muted"></i>
                    <h5 class="fw-semibold mt-3">No Assistance Requests Found</h5>
                    <p class="text-muted mb-3">
                        No assistance requests have been recorded yet.
                    </p>

                    <button type="button"
                            class="btn btn-success"
                            data-bs-toggle="modal"
                            data-bs-target="#createAssistanceRequestModal">
                        Create First Request
                    </button>
                </div>
            @endif
        </div>
    </div>

</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    @if ($errors->any() && old('_modal') === 'create-assistance-request')

        const modalElement = document.getElementById('createAssistanceRequestModal');

        if (modalElement && window.bootstrap) {
            bootstrap.Modal.getOrCreateInstance(modalElement).show();
        }

    @endif

});
</script>
@endpush
@endsection
