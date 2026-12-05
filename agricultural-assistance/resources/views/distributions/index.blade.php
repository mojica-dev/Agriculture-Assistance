@extends('layouts.app')

@section('title', 'Distribution History')

@section('content')
@php
    $dashboardRoute = match ($role) {
        'administrator' => 'admin.dashboard',
        'chief' => 'chief.dashboard',
        default => 'staff.dashboard',
    };

    $createRoute = match ($role) {
        'administrator' => 'admin.distributions.create',
        'chief' => 'chief.distributions.create',
        default => 'staff.distributions.create',
    };
@endphp

<div class="container py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h2>Distribution History</h2>
            <p class="text-muted mb-0">
                View and monitor actual agricultural assistance releases.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route($dashboardRoute) }}"
               class="btn back-to-dashboard">
                <i class="bi bi-arrow-left me-1"></i>Dashboard
            </a>
        </div>
    </div>

    @if (in_array($role, ['staff', 'chief', 'administrator'], true))
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">Requests Ready for Distribution</h5>
            </div>

            <div class="card-body">

                <p class="text-muted">
                    Approved requests with remaining quantities available for release.
                </p>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Request Date</th>
                                <th>Request Code</th>
                                <th>Beneficiary</th>
                                <th>Approved Items</th>
                                <th>Items Remaining for Release</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($eligibleRequests as $assistanceRequest)
                                <tr>
                                    <td>
                                        {{ $assistanceRequest->request_date?->format('M d, Y') ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $assistanceRequest->request_code }}
                                    </td>

                                    <td>
                                        {{ $assistanceRequest->farmer->full_name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $assistanceRequest->items->filter(function ($item) {
                                            return (float) $item->quantity_approved > 0;
                                        })->count() }}
                                    </td>

                                    <td>
                                        {{ number_format($assistanceRequest->remaining_release_quantity, 2) }}
                                    </td>

                                    <td>
                                        @if ($assistanceRequest->status === 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Partially Fulfilled</span>
                                        @endif
                                    </td>

                                    <td>
                                        <button type="button"
                                                class="btn btn-sm btn-success"
                                                data-bs-toggle="modal"
                                                data-bs-target="#recordDistributionModal-{{ $assistanceRequest->id }}">
                                            Record Release
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        No requests are currently ready for distribution.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $eligibleRequests->links() }}
                </div>

            </div>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h5 class="mb-0">Recorded Distribution History</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Release Date</th>
                            <th>Distribution Code</th>
                            <th>Beneficiary</th>
                            <th>Request Code</th>
                            <th>Items Released</th>
                            <th>Released By</th>
                            <th>Receipt Reference</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($distributions as $distribution)
                            <tr>
                                <td>
                                    {{ $distribution->release_date?->format('M d, Y') ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $distribution->distribution_code }}
                                </td>

                                <td>
                                    {{ $distribution->farmer->full_name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $distribution->assistanceRequest->request_code ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $distribution->items->count() }}
                                </td>

                                <td>
                                    {{ $distribution->releasedBy->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $distribution->receipt_reference ?? '—' }}
                                </td>

                                <td>
                                    <button type="button"
                                            class="btn btn-sm standard-view-button"
                                            data-bs-toggle="modal"
                                            data-bs-target="#viewDistributionModal-{{ $distribution->id }}">
                                        <i class="bi bi-eye me-1"></i>View
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No distribution records have been recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $distributions->links() }}
            </div>

        </div>
    </div>
    
    {{-- Record Release Modals --}}
    @if (in_array($role, ['staff', 'chief', 'administrator'], true))
        @foreach ($eligibleRequests as $assistanceRequest)
            @include('distributions.partials.create-modal-form', [
                'assistanceRequest' => $assistanceRequest,
            ])
        @endforeach
    @endif
        {{-- Distribution Details Modals --}}
    @foreach ($distributions as $distribution)
        @include('distributions.partials.view-modal', [
            'distribution' => $distribution,
        ])
    @endforeach

</div>
@php
    $modalToOpen = null;
    $oldModal = old('_modal');

    if (is_string($oldModal)) {
        if (preg_match('/^record-distribution-(\d+)$/', $oldModal, $matches)) {
            $modalToOpen = 'recordDistributionModal-' . $matches[1];
        } elseif (preg_match('/^view-distribution-(\d+)$/', $oldModal, $matches)) {
            $modalToOpen = 'viewDistributionModal-' . $matches[1];
        }
    }
@endphp

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalId = @json($modalToOpen);

        if (!modalId) {
            return;
        }

        const modalElement = document.getElementById(modalId);

        if (modalElement && window.bootstrap) {
            bootstrap.Modal.getOrCreateInstance(modalElement).show();
        }
    });
</script>
@endpush
@endsection
