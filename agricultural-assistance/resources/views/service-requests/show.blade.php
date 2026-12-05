@extends('layouts.app')

@section('title', 'Agricultural Service Request Details')

@section('content')
<div class="container-fluid py-4">

    @php
        $role = auth()->user()->role;

        $indexRoute = match ($role) {
            'farmer' => route('farmer.service-requests.index'),
            'staff' => route('staff.service-requests.index'),
            'chief' => route('chief.service-requests.index'),
            default => route('admin.service-requests.index'),
        };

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

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Agricultural Service Request Details</h2>
            <p class="text-muted mb-0">
                Request Code: {{ $serviceRequest->request_code }}
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ $indexRoute }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Back to Service Requests
            </a>

        </div>
    </div>

    {{-- Request Information --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">Request Information</h5>

            <span class="badge {{ $statusClasses[$serviceRequest->status] ?? 'bg-secondary' }}">
                {{ $statusLabels[$serviceRequest->status] ?? ucfirst($serviceRequest->status) }}
            </span>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <label class="text-muted small">Request Code</label>
                    <div class="fw-semibold">{{ $serviceRequest->request_code }}</div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Agricultural Service</label>
                    <div class="fw-semibold">
                        {{ $serviceRequest->agriculturalService->name }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Farmer / Beneficiary</label>
                    <div class="fw-semibold">
                        {{ $serviceRequest->farmer->full_name }}
                    </div>
                    <small class="text-muted">
                        {{ $serviceRequest->farmer->farmer_code }}
                    </small>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Machinery Type</label>
                    <div class="fw-semibold">
                        @if ($serviceRequest->machinery_type)
                            {{ ucwords(str_replace('_', ' ', $serviceRequest->machinery_type)) }}
                        @else
                            N/A
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Request Type</label>
                    <div class="fw-semibold">
                        {{ $serviceRequest->request_type === 'walk_in' ? 'Walk-in' : 'Online' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Date Submitted</label>
                    <div class="fw-semibold">
                        {{ $serviceRequest->created_at->format('F d, Y h:i A') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Recorded By</label>
                    <div class="fw-semibold">
                        {{ $serviceRequest->creator?->name ?? 'Farmer Account' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Last Updated</label>
                    <div class="fw-semibold">
                        {{ $serviceRequest->updated_at->format('F d, Y h:i A') }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Review Information --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Review Information</h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-6">
                    <label class="text-muted small">Reviewed By</label>
                    <div class="fw-semibold">
                        {{ $serviceRequest->reviewer?->name ?? 'Not yet reviewed' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Review Date</label>
                    <div class="fw-semibold">
                        {{ $serviceRequest->reviewed_at
                            ? $serviceRequest->reviewed_at->format('F d, Y h:i A')
                            : 'Not yet reviewed' }}
                    </div>
                </div>

                <div class="col-12">
                    <label class="text-muted small">Review Remarks</label>
                    <div class="border rounded p-3 bg-light">
                        {{ $serviceRequest->review_remarks ?: 'No review remarks available.' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Staff Review --}}
    @if ($role === 'staff' && $serviceRequest->status === 'pending')
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Review Service Request</h5>
            </div>

            <div class="card-body">
                <form method="POST"
                      action="{{ route('staff.service-requests.review', $serviceRequest) }}">
                    @csrf

                    <div class="mb-3">
                        <label for="review_remarks" class="form-label fw-semibold">
                            Review Remarks <span class="text-danger">*</span>
                        </label>

                        <textarea name="review_remarks"
                                  id="review_remarks"
                                  rows="3"
                                  maxlength="2000"
                                  class="form-control @error('review_remarks') is-invalid @enderror"
                                  required>{{ old('review_remarks') }}</textarea>

                        @error('review_remarks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-clipboard-check me-1"></i>
                        Mark as Under Review
                    </button>
                </form>
            </div>
        </div>
    @endif

    {{-- Chief Review --}}
    @if ($role === 'chief' && $serviceRequest->status === 'pending')
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Review Service Request</h5>
            </div>

            <div class="card-body">
                <form method="POST"
                      action="{{ route('chief.service-requests.review', $serviceRequest) }}">
                    @csrf

                    <div class="mb-3">
                        <label for="review_remarks" class="form-label fw-semibold">
                            Review Remarks <span class="text-danger">*</span>
                        </label>

                        <textarea name="review_remarks"
                                  id="review_remarks"
                                  rows="3"
                                  maxlength="2000"
                                  class="form-control @error('review_remarks') is-invalid @enderror"
                                  required>{{ old('review_remarks') }}</textarea>

                        @error('review_remarks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-clipboard-check me-1"></i>
                        Mark as Under Review
                    </button>
                </form>
            </div>
        </div>
    @endif


    {{-- Chief / Administrator Approval / Rejection --}}
    @if (
        in_array($role, ['chief', 'administrator'], true) &&
        in_array($serviceRequest->status, ['pending', 'under_review'], true)
    )
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Request Decision</h5>
            </div>

            <div class="card-body">
                <form method="POST"
                    action="{{ $role === 'administrator'
                        ? route('admin.service-requests.decision', $serviceRequest)
                        : route('chief.service-requests.decision', $serviceRequest) }}">
                    @csrf

                    <div class="mb-3">
                        <label for="decision" class="form-label fw-semibold">
                            Decision <span class="text-danger">*</span>
                        </label>

                        <select name="decision"
                                id="decision"
                                class="form-select @error('decision') is-invalid @enderror"
                                required>
                            <option value="">Select Decision</option>
                            <option value="approved"
                                {{ old('decision') === 'approved' ? 'selected' : '' }}>
                                Approve
                            </option>
                            <option value="rejected"
                                {{ old('decision') === 'rejected' ? 'selected' : '' }}>
                                Reject
                            </option>
                        </select>

                        @error('decision')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="decision_remarks" class="form-label fw-semibold">
                            Decision Remarks <span class="text-danger">*</span>
                        </label>

                        <textarea name="remarks"
                                id="decision_remarks"
                                rows="3"
                                maxlength="2000"
                                class="form-control @error('remarks') is-invalid @enderror"
                                required>{{ old('remarks') }}</textarea>

                        @error('remarks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i>
                        Submit Decision
                    </button>
                </form>
            </div>
        </div>
    @endif


    {{-- Status History --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Status History</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Previous Status</th>
                            <th>New Status</th>
                            <th>Changed By</th>
                            <th>Remarks</th>
                            <th>Date and Time</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($serviceRequest->statusHistories->sortByDesc('created_at') as $history)
                            <tr>
                                <td class="ps-3">
                                    {{ $history->previous_status
                                        ? ($statusLabels[$history->previous_status] ?? ucfirst($history->previous_status))
                                        : 'Initial Status' }}
                                </td>

                                <td>
                                    <span class="badge {{ $statusClasses[$history->new_status] ?? 'bg-secondary' }}">
                                        {{ $statusLabels[$history->new_status] ?? ucfirst($history->new_status) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $history->changedBy?->name ?? 'System / Farmer Account' }}
                                </td>

                                <td>
                                    {{ $history->remarks ?: '—' }}
                                </td>

                                <td>
                                    {{ $history->created_at->format('M d, Y h:i A') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    No status history available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
