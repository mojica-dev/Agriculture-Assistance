
@php
    $role = auth()->user()->role;

    $storeRoute = match ($role) {
        'administrator' => 'admin.distributions.store',
        'chief' => 'chief.distributions.store',
        default => 'staff.distributions.store',
    };

    $modalId = 'recordDistributionModal-' . $assistanceRequest->id;
@endphp

<div class="modal fade"
     id="{{ $modalId }}"
     tabindex="-1"
     aria-labelledby="{{ $modalId }}Label"
     aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">

            <form action="{{ route($storeRoute, $assistanceRequest) }}"
                  method="POST">

                @csrf

                <input type="hidden"
                       name="_modal"
                       value="record-distribution-{{ $assistanceRequest->id }}">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold" id="{{ $modalId }}Label">
                            Record Distribution
                        </h5>
                        <small class="text-muted">
                            {{ $assistanceRequest->request_code }}
                            — {{ $assistanceRequest->farmer->full_name ?? 'N/A' }}
                        </small>
                    </div>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"></button>
                </div>

                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">

                    <div class="alert alert-info">
                        Enter only the quantities actually released today.
                        Leave an item at zero if it is not included in this release.
                        You cannot exceed the remaining approved quantity or available stock.
                    </div>

                    {{-- Approved Assistance Request --}}
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-0">Approved Assistance Request</h6>
                        </div>

                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <strong class="text-muted d-block mb-1">Request Code</strong>
                                    {{ $assistanceRequest->request_code }}
                                </div>

                                <div class="col-md-6">
                                    <strong class="text-muted d-block mb-1">Beneficiary</strong>
                                    {{ $assistanceRequest->farmer->full_name ?? 'N/A' }}
                                </div>

                                <div class="col-md-6">
                                    <strong class="text-muted d-block mb-1">Request Date</strong>
                                    {{ $assistanceRequest->request_date?->format('F d, Y') ?? 'N/A' }}
                                </div>

                                <div class="col-md-6">
                                    <strong class="text-muted d-block mb-1">Request Type</strong>
                                    {{ ucfirst(str_replace('_', ' ', $assistanceRequest->request_type)) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Release Information --}}
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-0">Release Information</h6>
                        </div>

                        <div class="card-body">
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label for="release_date_{{ $assistanceRequest->id }}"
                                           class="form-label fw-semibold">
                                        Release Date <span class="text-danger">*</span>
                                    </label>

                                    <input type="date"
                                           name="release_date"
                                           id="release_date_{{ $assistanceRequest->id }}"
                                           class="form-control @error('release_date') is-invalid @enderror"
                                           value="{{ old('release_date', now()->toDateString()) }}"
                                           required>

                                    @error('release_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="receipt_reference_{{ $assistanceRequest->id }}"
                                           class="form-label fw-semibold">
                                        Receipt Reference
                                    </label>

                                    <input type="text"
                                           name="receipt_reference"
                                           id="receipt_reference_{{ $assistanceRequest->id }}"
                                           class="form-control @error('receipt_reference') is-invalid @enderror"
                                           value="{{ old('receipt_reference') }}"
                                           maxlength="100"
                                           placeholder="Enter receipt or document reference">

                                    @error('receipt_reference')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="remarks_{{ $assistanceRequest->id }}"
                                           class="form-label fw-semibold">
                                        Remarks
                                    </label>

                                    <textarea name="remarks"
                                              id="remarks_{{ $assistanceRequest->id }}"
                                              rows="3"
                                              class="form-control @error('remarks') is-invalid @enderror"
                                              placeholder="Optional distribution remarks">{{ old('remarks') }}</textarea>

                                    @error('remarks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Items Available for Release --}}
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-0">Items Available for Release</h6>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Item</th>
                                            <th class="text-center">Unit</th>
                                            <th class="text-end">Approved</th>
                                            <th class="text-end">Previously Released</th>
                                            <th class="text-end">Remaining Approved</th>
                                            <th class="text-end">Current Stock</th>
                                            <th class="text-center" style="min-width: 140px;">Release Now</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($assistanceRequest->release_items as $releaseItem)
                                            @php
                                                $item = $releaseItem['item'];

                                                $oldItems = old('items', []);

                                                $oldItemQuantity = is_array($oldItems)
                                                    ? ($oldItems[$item->id] ?? 0)
                                                    : 0;

                                                $oldItemQuantity = is_scalar($oldItemQuantity)
                                                    ? $oldItemQuantity
                                                    : 0;
                                            @endphp

                                            <tr>
                                                <td>
                                                    <strong>{{ $item->name }}</strong>
                                                    <div class="small text-muted">
                                                        {{ $item->item_code }}
                                                    </div>
                                                </td>

                                                <td class="text-center">{{ $item->unit }}</td>

                                                <td class="text-end">
                                                    {{ number_format($releaseItem['quantity_approved'], 2) }}
                                                    {{ $item->unit }}
                                                </td>

                                                <td class="text-end">
                                                    {{ number_format($releaseItem['quantity_released'], 2) }}
                                                    {{ $item->unit }}
                                                </td>

                                                <td class="text-end">
                                                    {{ number_format($releaseItem['remaining_quantity'], 2) }}
                                                    {{ $item->unit }}
                                                </td>

                                                <td class="text-end">
                                                    {{ number_format($releaseItem['current_stock'], 2) }}
                                                    {{ $item->unit }}
                                                </td>

                                                <td class="text-center">
                                                    <input type="number"
                                                           name="items[{{ $item->id }}]"
                                                           class="form-control"
                                                           min="0"
                                                           max="{{ min($releaseItem['remaining_quantity'], $releaseItem['current_stock']) }}"
                                                           step="0.01"
                                                           value="{{ $oldItemQuantity }}">

                                                    @error('items.' . $item->id)
                                                        <div class="text-danger small mt-1">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-3">
                                                    No remaining approved quantities are available for release.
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
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="btn btn-primary"
                            data-confirm
                            data-confirm-message="Are you sure you want to record this actual distribution? Inventory will be deducted for the quantities entered."
                            data-confirm-button="Record Distribution"
                            data-confirm-button-class="btn-primary">
                        <i class="bi bi-box-arrow-up-right me-1"></i>
                        Record Distribution
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
