<div class="modal fade"
     id="viewAssistanceRequestModal{{ $assistanceRequest->id }}"
     tabindex="-1"
     aria-labelledby="viewAssistanceRequestModalLabel{{ $assistanceRequest->id }}"
     aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">

            {{-- Modal Header --}}
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold"
                        id="viewAssistanceRequestModalLabel{{ $assistanceRequest->id }}">
                        {{ __('messages.assistance_request_details') }}
                    </h5>

                    <small class="text-muted">
                        Request #{{ $assistanceRequest->request_code }}
                    </small>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>
            </div>

            @php
                $statusClasses = [
                    'pending' => 'bg-warning text-dark',
                    'under_review' => 'bg-info text-dark',
                    'pending_stock' => 'bg-warning text-dark',
                    'approved' => 'bg-success',
                    'rejected' => 'bg-danger',
                    'partially_fulfilled' => 'bg-primary',
                    'fulfilled' => 'bg-success',
                    'cancelled' => 'bg-secondary',
                ];

                $currentStatusClass = $statusClasses[$assistanceRequest->status] ?? 'bg-secondary';
                $currentStatusLabel = __('messages.' . $assistanceRequest->status);
                $modalId = $assistanceRequest->id;
            @endphp

            <div class="modal-body">

                {{-- Request Overview --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h6 class="fw-bold mb-0">
                            Request #{{ $assistanceRequest->request_code }}
                        </h6>

                        <span class="badge {{ $currentStatusClass }} fs-6">
                            {{ $currentStatusLabel }}
                        </span>
                    </div>

                    <div class="card-body">
                        <div class="row g-4">

                            <div class="col-md-4">
                                <small class="text-muted d-block">
                                    {{ __('messages.request_date') }}
                                </small>

                                <strong>
                                    {{ $assistanceRequest->request_date?->format('F d, Y') }}
                                </strong>
                            </div>

                            <div class="col-md-4">
                                <small class="text-muted d-block">
                                    {{ __('messages.request_type') }}
                                </small>

                                <strong>
                                    {{ ucfirst(str_replace('_', ' ', $assistanceRequest->request_type)) }}
                                </strong>
                            </div>

                            <div class="col-md-4">
                                <small class="text-muted d-block">
                                    {{ __('messages.agricultural_assistance_program') }}
                                </small>

                                <strong>
                                    {{ $assistanceRequest->program?->name ?? __('messages.not_specified') }}
                                </strong>
                            </div>

                            @if ($role !== 'farmer')
                                <div class="col-md-6">
                                    <small class="text-muted d-block">
                                        {{ __('messages.farmer_beneficiary') }}
                                    </small>

                                    <strong>
                                        {{ $assistanceRequest->farmer->full_name }}
                                    </strong>
                                </div>

                                <div class="col-md-6">
                                    <small class="text-muted d-block">
                                        {{ __('messages.farmer_code') }}
                                    </small>

                                    <strong>
                                        {{ $assistanceRequest->farmer->farmer_code }}
                                    </strong>
                                </div>

                                <div class="col-md-6">
                                    <small class="text-muted d-block">
                                        RSBSA Number
                                    </small>

                                    <strong>
                                        {{ $assistanceRequest->farmer->rsbsa_number ?: 'N/A' }}
                                    </strong>
                                </div>
                                @endif

                            <div class="col-12">
                                <small class="text-muted d-block">
                                    {{ __('messages.purpose_description') }}
                                </small>

                                <p class="mb-0">
                                    {{ $assistanceRequest->purpose ?: __('messages.no_purpose_description') }}
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
                {{-- Review Information --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            Review Information
                        </h6>
                    </div>

                    <div class="card-body">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <small class="text-muted d-block">
                                    Reviewed By
                                </small>

                                <strong>
                                    {{ $assistanceRequest->reviewer?->role === 'staff'
                                        ? $assistanceRequest->reviewer->name
                                        : 'Not yet reviewed' }}
                                </strong>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted d-block">
                                    Review Date
                                </small>

                                <strong>
                                    {{ $assistanceRequest->reviewer?->role === 'staff'
                                        ? ($assistanceRequest->reviewed_at?->format('F d, Y h:i A') ?? 'Not yet reviewed')
                                        : 'Not yet reviewed' }}
                                </strong>
                            </div>

                            <div class="col-12">
                                <small class="text-muted d-block">
                                    Review Remarks
                                </small>

                                <p class="mb-0">
                                    {{ $assistanceRequest->reviewer?->role === 'staff'
                                        ? ($assistanceRequest->review_remarks ?: 'No remarks available.')
                                        : 'No remarks available.' }}
                                </p>
                            </div>

                        </div>

                    </div>
                </div>
                {{-- Requested Items --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            {{ __('messages.requested_agricultural_items') }}
                        </h6>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">

                            <table class="table table-hover align-middle mb-0">

                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">
                                            {{ __('messages.agricultural_item') }}
                                        </th>

                                        <th>
                                            {{ __('messages.item_code') }}
                                        </th>

                                        <th>
                                            {{ __('messages.quantity_requested') }}
                                        </th>

                                        @if (in_array($role, ['staff', 'chief', 'administrator'], true))
                                            <th>
                                                {{ __('messages.available_stock') }}
                                            </th>
                                        @endif

                                        <th>
                                            {{ __('messages.quantity_approved') }}
                                        </th>

                                        <th>
                                            {{ __('messages.remarks') }}
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($assistanceRequest->items as $requestItem)

                                        <tr>
                                            <td class="ps-3 fw-semibold">
                                                {{ $requestItem->item?->name ?? __('messages.item_unavailable') }}
                                            </td>

                                            <td>
                                                {{ $requestItem->item?->item_code ?? '—' }}
                                            </td>

                                            <td>
                                                {{ number_format((float) $requestItem->quantity_requested, 2) }}
                                                {{ $requestItem->item?->unit ?? '' }}
                                            </td>

                                            @if (in_array($role, ['staff', 'chief', 'administrator'], true))
                                                <td>
                                                    @if ($requestItem->item)
                                                        <span class="{{ (float) $requestItem->item->current_stock < (float) $requestItem->quantity_requested ? 'text-danger fw-bold' : 'text-success fw-semibold' }}">
                                                            {{ number_format((float) $requestItem->item->current_stock, 2) }}
                                                            {{ $requestItem->item->unit ?? '' }}
                                                        </span>
                                                    @else
                                                        —
                                                    @endif
                                                </td>
                                            @endif

                                            <td>
                                                {{ number_format((float) $requestItem->quantity_approved, 2) }}
                                                {{ $requestItem->item?->unit ?? '' }}
                                            </td>

                                            <td>
                                                {{ $requestItem->remarks ?: '—' }}
                                            </td>
                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="{{ in_array($role, ['staff', 'chief', 'administrator'], true) ? 6 : 5 }}"
                                                class="text-center text-muted py-4">
                                                {{ __('messages.no_requested_items') }}
                                            </td>
                                        </tr>

                                    @endforelse
                                </tbody>

                            </table>

                        </div>
                    </div>
                </div>
                {{-- Distribution Release Management --}}
                @if (
                    in_array($role, ['staff', 'chief', 'administrator'], true) &&
                    in_array($assistanceRequest->status, ['approved', 'partially_fulfilled'], true)
                )
                    <div class="card border-0 shadow-sm mb-4">

                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-0">
                                Distribution and Release Management
                            </h6>
                        </div>

                        <div class="card-body">

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-1"></i>

                                This request has been approved. You may now record the actual
                                quantities released to the beneficiary. Inventory will only
                                be deducted when a distribution is recorded.
                            </div>

                            <button type="button"
                                    class="btn btn-primary"
                                    data-bs-dismiss="modal"
                                    data-bs-toggle="modal"
                                    data-bs-target="#recordDistributionModal-{{ $assistanceRequest->id }}">

                                <i class="bi bi-box-arrow-up-right me-1"></i>
                                Record Distribution / Release

                            </button>

                        </div>
                    </div>
                @endif
                {{-- Staff Review Form --}}
                @if (
                    $role === 'staff' &&
                    in_array($assistanceRequest->status, ['pending', 'pending_stock'], true)
                )
                    <div class="card border-0 shadow-sm mb-4">

                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-0">
                                Initial Request Review
                            </h6>
                        </div>

                        <div class="card-body">

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-1"></i>

                                Review the requested items and their available stock before
                                submitting your assessment. If stock is insufficient, the
                                request will be marked as Pending Stock.
                            </div>

                            <form action="{{ route('staff.assistance-requests.review', $assistanceRequest) }}"
                                method="POST">

                                @csrf

                                <div class="mb-3">

                                    <label for="review-remarks-{{ $modalId }}"
                                           class="form-label fw-semibold">

                                        Review Remarks
                                        <span class="text-danger">*</span>

                                    </label>

                                    <textarea
                                        name="remarks"
                                        id="review-remarks-{{ $modalId }}"
                                        rows="4"
                                        class="form-control @error('remarks') is-invalid @enderror"
                                        placeholder="Enter your review findings and processing remarks..."
                                        required
                                    >{{ old('remarks') }}</textarea>

                                    @error('remarks')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-clipboard-check me-1"></i>
                                    Submit Review
                                </button>

                            </form>

                        </div>
                    </div>
                @endif

                {{-- Chief / Administrator Decision Form --}}
                @if (
                    in_array($role, ['chief', 'administrator'], true) &&
                    in_array($assistanceRequest->status, [
                        'pending',
                        'pending_stock',
                        'under_review',
                    ], true)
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
                                    ? route('admin.assistance-requests.decision', $assistanceRequest)
                                    : route('chief.assistance-requests.decision', $assistanceRequest) }}"
                                method="POST">

                                @csrf

                                <div class="mb-3">

                                    <label for="decision-remarks-{{ $modalId }}"
                                        class="form-label fw-semibold">

                                        Decision Remarks
                                        <span class="text-danger">*</span>

                                    </label>

                                    <textarea
                                        name="remarks"
                                        id="decision-remarks-{{ $modalId }}"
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
                                        data-confirm-message="Are you sure you want to approve this assistance request?"
                                        data-confirm-warning-message="{{ $assistanceRequest->status === 'pending_stock'
                                            ? 'WARNING: One or more requested items have insufficient available stock. Approving this request does not guarantee immediate availability or release of the requested items. Do you still want to approve?'
                                            : '' }}"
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
                                        data-confirm-message="Are you sure you want to reject this assistance request?"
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

                {{-- Request Processing Information --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            {{ __('messages.processing_information') }}
                        </h6>
                    </div>

                    <div class="card-body">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <small class="text-muted d-block">
                                    {{ __('messages.encoded_by') }}
                                </small>

                                <strong>
                                    {{ $assistanceRequest->creator?->name ?? __('messages.not_available') }}
                                </strong>
                            </div>

                        </div>

                    </div>
                </div>
                {{-- Request Status History --}}
                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            {{ __('messages.request_status_history') }}
                        </h6>
                    </div>

                    <div class="card-body">

                        @if ($assistanceRequest->statusHistories->count() > 0)

                            <div class="table-responsive">

                                <table class="table table-hover align-middle mb-0">

                                    <thead class="table-light">
                                        <tr>
                                            <th>{{ __('messages.date_and_time') }}</th>
                                            <th>{{ __('messages.previous_status') }}</th>
                                            <th>{{ __('messages.new_status') }}</th>
                                            <th>{{ __('messages.changed_by') }}</th>
                                            <th>{{ __('messages.remarks') }}</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @foreach ($assistanceRequest->statusHistories->sortByDesc('created_at') as $history)

                                            <tr>
                                                <td>
                                                    {{ $history->created_at?->format('M d, Y h:i A') }}
                                                </td>

                                                <td>
                                                    {{ $history->previous_status
                                                        ? __('messages.' . $history->previous_status)
                                                        : __('messages.initial_status') }}
                                                </td>

                                                <td>
                                                    <span class="badge {{ $statusClasses[$history->new_status] ?? 'bg-secondary' }}">
                                                        {{ __('messages.' . $history->new_status) }}
                                                    </span>
                                                </td>

                                                <td>
                                                    {{ $history->changedBy?->name ?? __('messages.not_available') }}
                                                </td>

                                                <td>
                                                    {{ $history->remarks ?: '—' }}
                                                </td>
                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                        @else

                            <p class="text-muted text-center mb-0 py-3">
                                {{ __('messages.no_status_history') }}
                            </p>

                        @endif

                    </div>
                </div>

            </div>

            {{-- Modal Footer --}}
            <div class="modal-footer">
                <button type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>