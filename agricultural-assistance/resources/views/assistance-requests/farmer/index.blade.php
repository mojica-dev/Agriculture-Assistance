@extends('layouts.app')

@section('title', __('messages.my_assistance_requests'))

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">{{ __('messages.my_assistance_requests') }}</h2>
            <p class="text-muted mb-0">
                {{ __('messages.assistance_requests_description') }}
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('farmer.dashboard') }}"
               class="btn back-to-dashboard">
                <i class="bi bi-arrow-left me-1"></i>
                {{ __('messages.back_to_dashboard') }}
            </a>

            <button type="button"
                    class="btn btn-success"
                    data-bs-toggle="modal"
                    data-bs-target="#createAssistanceRequestModal">
                <i class="bi bi-plus-circle me-1"></i>
                {{ __('messages.submit_new_request') }}
            </button>
        </div>
    </div>

    {{-- Request Summary --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">{{ __('messages.total_requests') }}</p>
                    <h3 class="fw-bold mb-0">{{ $requests->total() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">{{ __('messages.pending_requests') }}</p>
                    <h3 class="fw-bold text-warning mb-0">
                        {{ $requests->getCollection()->where('status', 'pending')->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">{{ __('messages.approved_requests') }}</p>
                    <h3 class="fw-bold text-success mb-0">
                        {{ $requests->getCollection()->where('status', 'approved')->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">{{ __('messages.rejected_requests') }}</p>
                    <h3 class="fw-bold text-danger mb-0">
                        {{ $requests->getCollection()->where('status', 'rejected')->count() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Request History --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">{{ __('messages.request_history') }}</h5>
        </div>

        <div class="card-body p-0">
            @if ($requests->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">{{ __('messages.request_code') }}</th>
                                <th>{{ __('messages.program') }}</th>
                                <th>{{ __('messages.request_date') }}</th>
                                <th>{{ __('messages.items') }}</th>
                                <th>{{ __('messages.status') }}</th>
                                <th class="text-center">{{ __('messages.action') }}</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($requests as $request)
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-warning text-dark',
                                        'under_review' => 'bg-info text-dark',
                                        'approved' => 'bg-success',
                                        'rejected' => 'bg-danger',
                                        'partially_fulfilled' => 'bg-primary',
                                        'fulfilled' => 'bg-success',
                                        'cancelled' => 'bg-secondary',
                                        'pending_stock' => 'bg-warning text-dark',
                                    ];
                                @endphp

                                <tr>
                                    <td class="ps-3 fw-semibold">
                                        {{ $request->request_code }}
                                    </td>

                                    <td>
                                        {{ $request->program?->name ?? __('messages.not_specified') }}
                                    </td>

                                    <td>
                                        {{ $request->request_date?->format('M d, Y') }}
                                    </td>

                                    <td>
                                        {{ $request->items->count() }}
                                        {{ $request->items->count() === 1
                                            ? __('messages.item')
                                            : __('messages.item_plural') }}
                                    </td>

                                    <td>
                                        <span class="badge {{ $statusClasses[$request->status] ?? 'bg-secondary' }}">
                                            {{ __('messages.' . $request->status) }}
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

                {{-- Pagination --}}
                <div class="p-3">
                    {{ $requests->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-4 text-muted"></i>
                    <h5 class="fw-semibold mt-3">
                        {{ __('messages.no_assistance_requests') }}
                    </h5>
                    <p class="text-muted mb-3">
                        {{ __('messages.no_requests_description') }}
                    </p>

                    <button type="button"
                            class="btn btn-success"
                            data-bs-toggle="modal"
                            data-bs-target="#createAssistanceRequestModal">
                        {{ __('messages.submit_first_request') }}
                    </button>
                </div>
            @endif
        </div>
    </div>

    {{-- Create Assistance Request Modal --}}
    @include('assistance-requests.partials.farmer-create-modal')

    {{-- Request Details Modals --}}
    @foreach ($requests as $request)
        @include('assistance-requests.partials.view-modal', [
            'assistanceRequest' => $request,
            'role' => 'farmer',
        ])
    @endforeach

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if ($errors->any() && old('_modal') === 'create-assistance-request')
        const createModal = document.getElementById('createAssistanceRequestModal');

        if (createModal) {
            bootstrap.Modal.getOrCreateInstance(createModal).show();
        }
    @endif
});
</script>
@endpush
