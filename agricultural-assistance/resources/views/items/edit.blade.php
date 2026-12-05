@extends('layouts.app')

@section('title', 'Edit Inventory Item')

@section('content')
@php
    $role = auth()->user()->role;

    $indexRoute = match ($role) {
        'administrator' => 'admin.items.index',
        'chief' => 'chief.items.index',
        default => 'staff.items.index',
    };

    $updateRoute = match ($role) {
        'administrator' => 'admin.items.update',
        'chief' => 'chief.items.update',
        default => 'staff.items.update',
    };
@endphp

<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Edit Inventory Item</h2>
            <p class="text-muted mb-0">
                Update the information of an existing agricultural inventory item.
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

    {{-- Edit Item Form --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Inventory Item Information</h5>
        </div>

        <div class="card-body p-4">

            <form method="POST"
                  action="{{ route($updateRoute, $item) }}">

                @csrf
                @method('PUT')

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
                               value="{{ old('item_code', $item->item_code) }}"
                               maxlength="50"
                               required>

                        @error('item_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
                               value="{{ old('name', $item->name) }}"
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
                                    {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Unit --}}
                    @php
                        $standardUnits = ['KG', 'L', 'Packs', 'Bags'];

                        $currentUnitIsStandard = in_array($item->unit, $standardUnits, true);

                        $selectedUnit = old(
                            'unit',
                            $currentUnitIsStandard ? $item->unit : 'Other'
                        );

                        $customUnitValue = old(
                            'unit_custom',
                            $currentUnitIsStandard ? '' : $item->unit
                        );
                    @endphp

                    <div class="col-md-6">
                        <label for="unit" class="form-label fw-semibold">
                            Unit of Measurement <span class="text-danger">*</span>
                        </label>

                        <select
                            name="unit"
                            id="unit"
                            class="form-select @error('unit') is-invalid @enderror"
                            required
                        >
                            <option value="">Select Unit</option>
                            <option value="KG" {{ $selectedUnit === 'KG' ? 'selected' : '' }}>KG</option>
                            <option value="L" {{ $selectedUnit === 'L' ? 'selected' : '' }}>L</option>
                            <option value="Packs" {{ $selectedUnit === 'Packs' ? 'selected' : '' }}>Packs</option>
                            <option value="Bags" {{ $selectedUnit === 'Bags' ? 'selected' : '' }}>Bags</option>
                            <option value="Other" {{ $selectedUnit === 'Other' ? 'selected' : '' }}>Other (Enter new unit)</option>
                        </select>

                        @error('unit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <input
                            type="text"
                            name="unit_custom"
                            id="unit_custom"
                            class="form-control mt-2 @error('unit_custom') is-invalid @enderror"
                            value="{{ $customUnitValue }}"
                            placeholder="Enter new unit (e.g. Sacks)"
                            maxlength="30"
                            style="{{ $selectedUnit === 'Other' ? '' : 'display: none;' }}"
                        >

                        @error('unit_custom')
                            <div class="text-danger small mt-1">{{ $message }}</div>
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
                               value="{{ old('reorder_level', $item->reorder_level) }}"
                               min="0"
                               step="0.01"
                               required>

                        @error('reorder_level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Current Stock --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Current Stock
                        </label>

                        <input type="text"
                               class="form-control"
                               value="{{ number_format((float) $item->current_stock, 2) }} {{ $item->unit }}"
                               disabled>

                        <small class="text-muted">
                            Current stock is read-only and must be updated through stock transactions.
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
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $item->description) }}</textarea>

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
                        <i class="bi bi-save"></i> Update Item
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
