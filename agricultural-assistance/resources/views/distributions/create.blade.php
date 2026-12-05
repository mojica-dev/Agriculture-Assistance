@extends('layouts.app')

@section('title', 'Record Distribution')

@section('content')
@php
    $role = auth()->user()->role;

    $requestShowRoute = match ($role) {
        'administrator' => 'admin.assistance-requests.show',
        'chief' => 'chief.assistance-requests.show',
        default => 'staff.assistance-requests.show',
    };

    $storeRoute = match ($role) {
        'administrator' => 'admin.distributions.store',
        'chief' => 'chief.distributions.store',
        default => 'staff.distributions.store',
    };
@endphp

<div class="container py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">Record Distribution</h2>
            <p class="text-muted mb-0">
                Record the actual agricultural assistance released to the beneficiary.
            </p>
        </div>

        <a href="{{ route($requestShowRoute, $assistanceRequest) }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Request
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Request Information --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Approved Assistance Request</h5>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <strong class="text-muted d-block mb-1">Request Code</strong>
                    <p class="mb-0">{{ $assistanceRequest->request_code }}</p>
                </div>

                <div class="col-md-6">
                    <strong class="text-muted d-block mb-1">Beneficiary</strong>
                    <p class="mb-0">{{ $assistanceRequest->farmer->full_name }}</p>
                </div>

                <div class="col-md-6">
                    <strong class="text-muted d-block mb-1">Request Date</strong>
                    <p class="mb-0">
                        {{ $assistanceRequest->request_date?->format('F d, Y') ?? 'N/A' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <strong class="text-muted d-block mb-1">Request Type</strong>
                    <p class="mb-0">
                        {{ ucfirst(str_replace('_', ' ', $assistanceRequest->request_type)) }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Distribution Form --}}
    <form action="{{ route($storeRoute, $assistanceRequest) }}"
          method="POST">

        @csrf

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Release Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="release_date" class="form-label fw-semibold">
                            Release Date <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="release_date"
                               id="release_date"
                               class="form-control @error('release_date') is-invalid @enderror"
                               value="{{ old('release_date', now()->toDateString()) }}"
                               required>

                        @error('release_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="receipt_reference" class="form-label fw-semibold">
                            Receipt Reference
                        </label>

                        <input type="text"
                               name="receipt_reference"
                               id="receipt_reference"
                               class="form-control @error('receipt_reference') is-invalid @enderror"
                               value="{{ old('receipt_reference') }}"
                               maxlength="100"
                               placeholder="Enter receipt or document reference">

                        @error('receipt_reference')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="remarks" class="form-label fw-semibold">
                            Remarks
                        </label>

                        <textarea name="remarks"
                                  id="remarks"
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

        {{-- Approved Items --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Items Available for Release</h5>
            </div>

            <div class="card-body">

                <div class="alert alert-info">
                    Enter only the quantities actually released today.
                    Leave an item at zero if it is not included in this release.
                    You cannot exceed the remaining approved quantity or available stock.
                </div>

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
                            @foreach ($releaseItems as $releaseItem)
                                @php
                                    $requestItem = $releaseItem['request_item'];
                                    $item = $releaseItem['item'];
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
                                               value="{{ old('items.' . $item->id, 0) }}">

                                        @error('items.' . $item->id)
                                            <div class="text-danger small mt-1">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-end gap-2">
            <a href="{{ route($requestShowRoute, $assistanceRequest) }}"
               class="btn btn-secondary">
                Cancel
            </a>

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
@endsection
