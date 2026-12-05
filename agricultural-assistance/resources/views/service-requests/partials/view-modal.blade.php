{{-- View Agricultural Service Request Modal --}}

@php
    $role = auth()->user()->role;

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

<div class="modal fade"
     id="viewServiceRequestModal{{ $serviceRequest->id }}"
     tabindex="-1"
     aria-labelledby="viewServiceRequestModalLabel{{ $serviceRequest->id }}"
     aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold"
                        id="viewServiceRequestModalLabel{{ $serviceRequest->id }}">
                        Agricultural Service Request Details
                    </h5>

                    <small class="text-muted">
                        Request Code: {{ $serviceRequest->request_code }}
                    </small>
                </div>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                {{-- Request Information --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">Request Information</h6>

                        <span class="badge {{ $statusClasses[$serviceRequest->status] ?? 'bg-secondary' }}">
                            {{ $statusLabels[$serviceRequest->status] ?? ucfirst($serviceRequest->status) }}
                        </span>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="text-muted small">Request Code</label>
                                <div class="fw-semibold">
                                    {{ $serviceRequest->request_code }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted small">Agricultural Service</label>
                                <div class="fw-semibold">
                                    {{ $serviceRequest->agriculturalService->name }}
                                </div>
                            </div>

                            @if ($role !== 'farmer')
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
                                    <label class="text-muted small">RSBSA Number</label>
                                    <div class="fw-semibold">
                                        {{ $serviceRequest->farmer->rsbsa_number ?: 'N/A' }}
                                    </div>
                                </div>
                            @endif

                            <div class="col-md-6">
                                <label class="text-muted small">Machinery Type</label>
                                <div class="fw-semibold">
                                    {{ $serviceRequest->machinery_type
                                        ? ucwords(str_replace('_', ' ', $serviceRequest->machinery_type))
                                        : 'N/A' }}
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
                        <h6 class="fw-bold mb-0">Review Information</h6>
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
                            <h6 class="fw-bold mb-0">Review Service Request</h6>
                        </div>

                        <div class="card-body">
                            <form method="POST"
                                  action="{{ route('staff.service-requests.review', $serviceRequest) }}">
                                @csrf
                                <input type="hidden" name="_modal"
                                    value="view-service-request-{{ $serviceRequest->id }}">                                

                                <div class="mb-3">
                                    <label for="staffReviewRemarks{{ $serviceRequest->id }}"
                                           class="form-label fw-semibold">
                                        Review Remarks <span class="text-danger">*</span>
                                    </label>

                                    <textarea name="review_remarks"
                                              id="staffReviewRemarks{{ $serviceRequest->id }}"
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
                            <h6 class="fw-bold mb-0">Review Service Request</h6>
                        </div>

                        <div class="card-body">
                            <form method="POST"
                                  action="{{ route('chief.service-requests.review', $serviceRequest) }}">
                                @csrf
                                <input type="hidden" name="_modal"
                                    value="view-service-request-{{ $serviceRequest->id }}">
                                <div class="mb-3">
                                    <label for="chiefReviewRemarks{{ $serviceRequest->id }}"
                                           class="form-label fw-semibold">
                                        Review Remarks <span class="text-danger">*</span>
                                    </label>

                                    <textarea name="review_remarks"
                                              id="chiefReviewRemarks{{ $serviceRequest->id }}"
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
                            <h6 class="fw-bold mb-0">Request Evaluation</h6>
                        </div>

                        <div class="card-body">

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-1"></i>

                                Review the request information and Staff processing
                                findings before making your decision. Your decision
                                and remarks will be recorded in the request history.
                            </div>

                            <form
                                action="{{ $role === 'administrator'
                                    ? route('admin.service-requests.decision', $serviceRequest)
                                    : route('chief.service-requests.decision', $serviceRequest) }}"
                                method="POST">

                                @csrf

                                <div class="mb-3">

                                    <label for="service-decision-remarks-{{ $serviceRequest->id }}"
                                        class="form-label fw-semibold">

                                        Decision Remarks
                                        <span class="text-danger">*</span>

                                    </label>

                                    <textarea
                                        name="remarks"
                                        id="service-decision-remarks-{{ $serviceRequest->id }}"
                                        rows="4"
                                        class="form-control @error('remarks') is-invalid @enderror"
                                        placeholder="Enter the reason or explanation for your decision..."
                                        required
                                    >{{ old('remarks') }}</textarea>

                                    @error('remarks')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                @error('decision')
                                    <div class="alert alert-danger">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="d-flex flex-wrap align-items-center gap-2">

                                    <button
                                        type="submit"
                                        name="decision"
                                        value="approved"
                                        class="btn btn-success"
                                        data-confirm
                                        data-confirm-message="Are you sure you want to approve this service request?"
                                        data-confirm-button="Approve Request"
                                        data-confirm-button-class="btn-success">

                                        <i class="bi bi-check-circle me-1"></i>
                                        Approve Request

                                    </button>

                                    <button
                                        type="submit"
                                        name="decision"
                                        value="rejected"
                                        class="btn btn-danger"
                                        data-confirm
                                        data-confirm-message="Are you sure you want to reject this service request?"
                                        data-confirm-button="Reject Request"
                                        data-confirm-button-class="btn-danger">

                                        <i class="bi bi-x-circle me-1"></i>
                                        Reject Request

                                    </button>

                                </div>

                            </form>

                        </div>
                    </div>
                @endif


                {{-- Status History --}}
                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">Status History</h6>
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

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>