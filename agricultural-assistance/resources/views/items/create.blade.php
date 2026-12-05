@extends('layouts.app')

@section('title', 'Add Inventory Item')

@section('content')
@php
    $role = auth()->user()->role;

    $indexRoute = match ($role) {
        'administrator' => 'admin.items.index',
        'chief' => 'chief.items.index',
        default => 'staff.items.index',
    };

    $storeRoute = match ($role) {
        'administrator' => 'admin.items.store',
        'chief' => 'chief.items.store',
        default => 'staff.items.store',
    };
@endphp

<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Add Inventory Item</h2>
            <p class="text-muted mb-0">
                Register a new plant, seed, agricultural supply, or equipment item.
            </p>
        </div>

        <a href="{{ route($indexRoute) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Inventory
        </a>
    </div>

    {{-- Validation Errors --}}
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

    {{-- Add Item Form --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Inventory Item Information</h5>
        </div>

        <div class="card-body p-4">

            <form method="POST" action="{{ route($storeRoute) }}">

                @csrf

                <div class="row g-3">

                    {{-- Item Code --}}
                    <div class="col-md-6">
                        <label for="item_code" class="form-label fw-semibold">
                            Item Code <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="item_code"
                               id="item_code"
                               class="form-control @error('item_code') is-invalid @enderror"
                               value="{{ old('item_code') }}"
                               placeholder="e.g. SEED-001"
                               maxlength="50"
                               required>

                        @error('item_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Enter a unique identification code for this item.
                        </small>
                    </div>

                    {{-- Item Name --}}
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">
                            Item Name <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="Enter item name"
                               maxlength="150"
                               required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Category --}}
                    <div class="col-md-6">
                        <label for="category_id" class="form-label fw-semibold">
                            Category <span class="text-danger">*</span>
                        </label>

                        <select name="category_id"
                                id="category_id"
                                class="form-select @error('category_id') is-invalid @enderror"
                                required>

                            <option value="">Select Category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    {{-- Unit --}}
                    <div class="col-md-6">
                        <label for="unit" class="form-label fw-semibold">
                            Unit of Measurement <span class="text-danger">*</span>
                        </label>

                        <select name="unit"
                                id="unit"
                                class="form-select @error('unit') is-invalid @enderror"
                                required>
                            <option value="">Select unit</option>

                            @foreach (['KG', 'L', 'Packs', 'Bags'] as $unit)
                                <option value="{{ $unit }}"
                                    {{ old('unit') === $unit ? 'selected' : '' }}>
                                    {{ $unit }}
                                </option>
                            @endforeach

                            <option value="Other"
                                {{ old('unit') === 'Other' ? 'selected' : '' }}>
                                Other (Enter new unit)
                            </option>
                        </select>

                        <input type="text"
                            name="unit_custom"
                            id="unit_custom"
                            class="form-control mt-2 @error('unit_custom') is-invalid @enderror"
                            value="{{ old('unit_custom') }}"
                            placeholder="Enter new unit (e.g. Sacks)"
                            maxlength="30"
                            style="{{ old('unit') === 'Other' ? '' : 'display: none;' }}">

                        @error('unit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @error('unit_custom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    {{-- Reorder Level --}}
                    <div class="col-md-6">
                        <label for="reorder_level" class="form-label fw-semibold">
                            Reorder Level <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="reorder_level"
                               id="reorder_level"
                               class="form-control @error('reorder_level') is-invalid @enderror"
                               value="{{ old('reorder_level', 0) }}"
                               min="0"
                               step="0.01"
                               required>

                        @error('reorder_level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Minimum stock level used to identify items that need replenishment.
                        </small>
                    </div>

                    {{-- Initial Stock --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Initial Stock
                        </label>

                        <input type="text"
                               class="form-control"
                               value="0.00"
                               disabled>

                        <small class="text-muted">
                            New items start at zero. Stock will be recorded through stock transactions.
                        </small>
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">
                            Description
                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Enter additional information about this item">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="my-4">

                {{-- Form Actions --}}
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route($indexRoute) }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Save Item
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const unitSelect = document.getElementById('unit');
        const customUnitInput = document.getElementById('unit_custom');

        if (!unitSelect || !customUnitInput) {
            return;
        }

        function toggleCustomUnit() {
            const isOther = unitSelect.value === 'Other';

            customUnitInput.style.display = isOther ? '' : 'none';
            customUnitInput.required = isOther;

            if (!isOther) {
                customUnitInput.value = '';
            }
        }

        unitSelect.addEventListener('change', toggleCustomUnit);

        toggleCustomUnit();
    });
</script>

@endsection
