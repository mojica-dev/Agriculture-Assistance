@extends('layouts.app')

@section('title', __('messages.my_service_requests'))

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">{{ __('messages.my_service_requests') }}</h2>
            <p class="text-muted mb-0">
                {{ __('messages.services_description') }}
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('farmer.dashboard') }}" class="btn back-to-dashboard">
                <i class="bi bi-arrow-left me-1"></i>
                Dashboard
            </a>

            <button type="button"
                    class="btn btn-success"
                    data-bs-toggle="modal"
                    data-bs-target="#createServiceRequestModal">
                <i class="bi bi-plus-circle me-1"></i>
                {{ __('messages.submit_service_request') }}
            </button>
        </div>
    </div>

    {{-- Service Requests Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">{{ __('messages.service_request_history') }}</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">{{ __('messages.request_code') }}</th>
                            <th>{{ __('messages.available_services') }}</th>
                            <th>{{ __('messages.machinery_type') }}</th>
                            <th>{{ __('messages.date_submitted') }}</th>
                            <th>{{ __('messages.status') }}</th>
                            <th class="text-center">{{ __('messages.action') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($serviceRequests as $serviceRequest)
                            <tr>
                                <td class="ps-3 fw-semibold">
                                    {{ $serviceRequest->request_code }}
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
                                            'pending' => __('messages.pending'),
                                            'under_review' => __('messages.under_review'),
                                            'approved' => __('messages.approved'),
                                            'rejected' => __('messages.rejected'),
                                            'fulfilled' => __('messages.fulfilled'),
                                            'cancelled' => __('messages.cancelled'),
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
                                        {{ __('messages.view') }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                    <h6 class="fw-semibold">{{ __('messages.no_service_requests') }}</h6>
                                    <p class="text-muted mb-3">
                                        {{ __('messages.no_service_requests_description') }}
                                    </p>

                                    <button type="button"
                                            class="btn btn-success"
                                            data-bs-toggle="modal"
                                            data-bs-target="#createServiceRequestModal">
                                        <i class="bi bi-plus-circle me-1"></i>
                                        {{ __('messages.submit_first_service_request') }}
                                    </button>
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

</div>
@include('service-requests.partials.farmer-create-modal')

@foreach ($serviceRequests as $serviceRequest)
    @include('service-requests.partials.view-modal', [
        'serviceRequest' => $serviceRequest,
    ])
@endforeach

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if ($errors->any() && old('_modal') === 'create-service-request')
        const createModal = document.getElementById('createServiceRequestModal');

        if (createModal) {
            bootstrap.Modal.getOrCreateInstance(createModal).show();
        }
    @endif
});
</script>
@endpush
@endsection
