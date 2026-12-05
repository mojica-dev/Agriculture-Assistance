@extends('layouts.app')

@section('title', __('messages.request_form_title'))

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">{{ __('messages.request_form_title') }}</h2>
            <p class="text-muted mb-0">
                {{ __('messages.request_form_description') }}
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if (auth()->user()->role === 'farmer')
                <a href="{{ route('farmer.dashboard') }}"
                   class="btn back-to-dashboard">
                    <i class="bi bi-arrow-left me-1"></i>
                    {{ __('messages.back_to_dashboard') }}
                </a>
            @endif

            <a href="{{ match (auth()->user()->role) {
                'farmer' => route('farmer.assistance-requests.index'),
                'staff' => route('staff.assistance-requests.index'),
                'chief' => route('chief.assistance-requests.index'),
                default => route('admin.assistance-requests.index'),
            } }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                {{ __('messages.back_to_requests') }}
            </a>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>{{ __('messages.correct_errors') }}</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
        action="{{ match (auth()->user()->role) {
            'farmer' => route('farmer.assistance-requests.store'),
            'staff' => route('staff.assistance-requests.store'),
            'chief' => route('chief.assistance-requests.store'),
            default => route('admin.assistance-requests.store'),
        } }}">
        @csrf

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    {{ __('messages.request_information') }}
                </h5>
            </div>

            <div class="card-body">
                @if (auth()->user()->role !== 'farmer')
                    <div class="mb-3">
                        <label for="farmer_id" class="form-label fw-semibold">
                            {{ __('messages.farmer_beneficiary') }}
                            <span class="text-danger">*</span>
                        </label>

                        <select name="farmer_id"
                                id="farmer_id"
                                class="form-select @error('farmer_id') is-invalid @enderror"
                                required>
                            <option value="">
                                {{ __('messages.select_farmer_beneficiary') }}
                            </option>

                            @foreach ($farmers as $farmer)
                                <option value="{{ $farmer->id }}"
                                    {{ old('farmer_id') == $farmer->id ? 'selected' : '' }}>
                                    {{ $farmer->full_name }} — {{ $farmer->farmer_code }}
                                </option>
                            @endforeach
                        </select>

                        @error('farmer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                <div class="mb-3">
                    <label for="program_id" class="form-label fw-semibold">
                        {{ __('messages.agricultural_assistance_program') }}
                    </label>

                    <select name="program_id"
                            id="program_id"
                            class="form-select @error('program_id') is-invalid @enderror">
                        <option value="">
                            {{ __('messages.no_specific_program') }}
                        </option>

                        @foreach ($programs as $program)
                            <option value="{{ $program->id }}"
                                {{ old('program_id') == $program->id ? 'selected' : '' }}>
                                {{ $program->name }} ({{ $program->program_code }})
                            </option>
                        @endforeach
                    </select>

                    @error('program_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-0">
                    <label for="purpose" class="form-label fw-semibold">
                        {{ __('messages.purpose_description') }}
                    </label>

                    <textarea name="purpose"
                              id="purpose"
                              rows="4"
                              class="form-control @error('purpose') is-invalid @enderror"
                              placeholder="{{ __('messages.purpose_placeholder') }}">{{ old('purpose') }}</textarea>

                    @error('purpose')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Requested Items --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    {{ __('messages.requested_agricultural_items') }}
                </h5>
                <small class="text-muted">
                    {{ __('messages.select_at_least_one_item') }}
                </small>
            </div>

            <div class="card-body">
                <div id="request-items-container">
                    @php
                        $oldItems = old('items', [
                            ['item_id' => '', 'quantity_requested' => '', 'remarks' => '']
                        ]);
                    @endphp

                    @foreach ($oldItems as $index => $oldItem)
                        <div class="request-item border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-semibold mb-0">
                                    {{ __('messages.item') }}
                                    <span class="item-number">{{ $index + 1 }}</span>
                                </h6>

                                <button type="button"
                                        class="btn btn-sm btn-outline-danger remove-item"
                                        {{ count($oldItems) === 1 ? 'disabled' : '' }}>
                                    {{ __('messages.remove') }}
                                </button>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold">
                                        {{ __('messages.agricultural_item') }}
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select name="items[{{ $index }}][item_id]"
                                            class="form-select"
                                            required>
                                        <option value="">
                                            {{ __('messages.select_an_item') }}
                                        </option>

                                        @foreach ($items as $item)
                                            <option value="{{ $item->id }}"
                                                    data-unit="{{ $item->unit }}"
                                                {{ ($oldItem['item_id'] ?? '') == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }} ({{ $item->item_code }}) — {{ $item->unit }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">
                                        {{ __('messages.requested_quantity') }}
                                        <span class="text-danger">*</span>
                                        <span class="text-success item-unit-label"></span>
                                    </label>

                                    <input type="number"
                                           name="items[{{ $index }}][quantity_requested]"
                                           class="form-control"
                                           min="0.01"
                                           max="9999999999.99"
                                           step="0.01"
                                           value="{{ $oldItem['quantity_requested'] ?? '' }}"
                                           required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        {{ __('messages.remarks') }}
                                    </label>

                                    <input type="text"
                                           name="items[{{ $index }}][remarks]"
                                           class="form-control"
                                           maxlength="255"
                                           value="{{ $oldItem['remarks'] ?? '' }}"
                                           placeholder="{{ __('messages.optional_remarks') }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" id="add-item"
                        class="btn btn-outline-success">
                    <i class="bi bi-plus-circle me-1"></i>
                    {{ __('messages.add_another_item') }}
                </button>
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ url()->previous() }}"
               class="btn btn-light border">
                {{ __('messages.cancel') }}
            </a>

            <button type="submit" class="btn btn-success">
                <i class="bi bi-send me-1"></i>
                {{ __('messages.submit_request') }}
            </button>
        </div>
    </form>
</div>

<style>
    @media (min-width: 768px) {
        .request-item .row > div > label.form-label {
            display: flex !important;
            align-items: flex-start;
            height: 48px;
            margin-bottom: 8px;
        }
    }
</style>

{{-- Item Selection Template --}}
<template id="request-item-template">
    <div class="request-item border rounded p-3 mb-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-semibold mb-0">
                {{ __('messages.item') }}
                <span class="item-number"></span>
            </h6>

            <button type="button"
                    class="btn btn-sm btn-outline-danger remove-item">
                {{ __('messages.remove') }}
            </button>
        </div>

        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label fw-semibold">
                    {{ __('messages.agricultural_item') }}
                    <span class="text-danger">*</span>
                </label>

                <select class="form-select item-select" required>
                    <option value="">
                        {{ __('messages.select_an_item') }}
                    </option>

                    @foreach ($items as $item)
                        <option value="{{ $item->id }}"
                                data-unit="{{ $item->unit }}">
                            {{ $item->name }} ({{ $item->item_code }}) — {{ $item->unit }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">
                    {{ __('messages.requested_quantity') }}
                    <span class="text-danger">*</span>
                    <span class="text-success item-unit-label"></span>
                </label>

                <input type="number"
                       class="form-control item-quantity"
                       min="0.01"
                       max="9999999999.99"
                       step="0.01"
                       required>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">
                    {{ __('messages.remarks') }}
                </label>

                <input type="text"
                       class="form-control item-remarks"
                       maxlength="255"
                       placeholder="{{ __('messages.optional_remarks') }}">
            </div>
        </div>
    </div>
</template>

@push('scripts')
<script>

document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('request-items-container');
    const addButton = document.getElementById('add-item');
    const template = document.getElementById('request-item-template');

    function updateItemNumbers() {
        const rows = container.querySelectorAll('.request-item');

        rows.forEach((row, index) => {
            row.querySelector('.item-number').textContent = index + 1;

            const removeButton = row.querySelector('.remove-item');
            removeButton.disabled = rows.length === 1;
        });
    }

    function updateItemNames() {
        const rows = container.querySelectorAll('.request-item');

        rows.forEach((row, index) => {
            row.querySelector('select').name =
                `items[${index}][item_id]`;

            row.querySelector('input[type="number"]').name =
                `items[${index}][quantity_requested]`;

            row.querySelector('input[type="text"]').name =
                `items[${index}][remarks]`;
        });

        updateItemNumbers();
    }

    function updateUnitLabel(row) {
        const select = row.querySelector('select');
        const unitLabel = row.querySelector('.item-unit-label');
        const selectedOption = select.options[select.selectedIndex];

        const unit = selectedOption
            ? selectedOption.dataset.unit || ''
            : '';

        unitLabel.textContent = unit ? `(${unit})` : '';
    }

    container.addEventListener('change', function (event) {
        if (event.target.matches('select')) {
            updateUnitLabel(event.target.closest('.request-item'));
        }
    });

    addButton.addEventListener('click', function () {
        const newItem = template.content.cloneNode(true);
        container.appendChild(newItem);

        updateItemNames();

        const rows = container.querySelectorAll('.request-item');
        updateUnitLabel(rows[rows.length - 1]);
    });

    container.addEventListener('click', function (event) {
        if (event.target.closest('.remove-item')) {
            const rows = container.querySelectorAll('.request-item');

            if (rows.length > 1) {
                event.target.closest('.request-item').remove();
                updateItemNames();
            }
        }
    });

    container.querySelectorAll('.request-item').forEach(function (row) {
        updateUnitLabel(row);
    });

    updateItemNames();
});

</script>
@endpush
@endsection
