@extends('layouts.app')

@section('title', 'Record Stock Transaction')

@section('content')
@php
    $role = auth()->user()->role;

    $indexRoute = match ($role) {
        'administrator' => 'admin.stock-transactions.index',
        'chief' => 'chief.stock-transactions.index',
        default => 'staff.stock-transactions.index',
    };

    $storeRoute = match ($role) {
        'administrator' => 'admin.stock-transactions.store',
        'chief' => 'chief.stock-transactions.store',
        default => 'staff.stock-transactions.store',
    };
@endphp

<div class="container py-4">

    <div class="mb-4">
        <h2>Record Stock Transaction</h2>
        <p class="text-muted mb-0">
            Record incoming stock, outgoing stock, or inventory adjustments.
        </p>
        <small class="text-muted">Fields marked with * are required.</small>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST" action="{{ route($storeRoute) }}">

                @csrf

                <div class="mb-3">
                    <label for="item_id" class="form-label">
                        Inventory Item <span class="text-danger">*</span>
                    </label>

                    <select name="item_id" id="item_id"
                        class="form-select @error('item_id') is-invalid @enderror"
                        required>

                        <option value="">Select an item</option>

                        @foreach ($items as $item)
                            <option value="{{ $item->id }}"
                                {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->item_code }} - {{ $item->name }}
                                (Available: {{ number_format((float) $item->current_stock, 2) }} {{ $item->unit }})
                            </option>
                        @endforeach

                    </select>

                    @error('item_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="transaction_type" class="form-label">
                        Transaction Type <span class="text-danger">*</span>
                    </label>

                    <select name="transaction_type" id="transaction_type"
                        class="form-select @error('transaction_type') is-invalid @enderror"
                        required>

                        <option value="">Select transaction type</option>
                        <option value="stock_in" {{ old('transaction_type') === 'stock_in' ? 'selected' : '' }}>
                            Stock In
                        </option>
                        <option value="stock_out" {{ old('transaction_type') === 'stock_out' ? 'selected' : '' }}>
                            Stock Out
                        </option>
                        <option value="adjustment" {{ old('transaction_type') === 'adjustment' ? 'selected' : '' }}>
                            Stock Adjustment
                        </option>

                    </select>

                    @error('transaction_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="quantity" class="form-label">
                        <span id="quantity_label_text">Quantity</span>
                        <span class="text-danger">*</span>
                    </label>

                    <input type="number" name="quantity" id="quantity"
                        class="form-control @error('quantity') is-invalid @enderror"
                        value="{{ old('quantity') }}"
                        min="0.01" step="0.01" required>

                    <small class="text-muted" id="quantity_help">
                        Enter the quantity involved in the transaction.
                    </small>

                    @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="source" class="form-label">
                        Source / Purpose (Optional)
                    </label>

                    <input type="text" name="source" id="source"
                        class="form-control @error('source') is-invalid @enderror"
                        value="{{ old('source') }}"
                        maxlength="150"
                        placeholder="e.g. Supplier delivery or actual release">

                    @error('source')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="reference_number" class="form-label">
                        Reference Number (Optional)
                    </label>

                    <input type="text" name="reference_number" id="reference_number"
                        class="form-control @error('reference_number') is-invalid @enderror"
                        value="{{ old('reference_number') }}"
                        maxlength="100"
                        placeholder="Enter reference number (optional)">

                    @error('reference_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="remarks" class="form-label">
                        Remarks (Optional)
                    </label>

                    <textarea name="remarks" id="remarks" rows="3"
                        class="form-control @error('remarks') is-invalid @enderror"
                        placeholder="Additional notes (optional)">{{ old('remarks') }}</textarea>

                    @error('remarks')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route($indexRoute) }}"
                        class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-success">
                        Save Transaction
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const transactionType = document.getElementById('transaction_type');
        const quantityLabel = document.getElementById('quantity_label_text');
        const quantityHelp = document.getElementById('quantity_help');

        function updateQuantityLabel() {
            if (transactionType.value === 'adjustment') {
                quantityLabel.textContent = 'New Physical Stock Count';
                quantityHelp.textContent =
                    'Enter the actual quantity counted during the physical inventory check.';
            } else if (transactionType.value === 'stock_in') {
                quantityLabel.textContent = 'Quantity to Add';
                quantityHelp.textContent =
                    'Enter the quantity being added to the inventory.';
            } else if (transactionType.value === 'stock_out') {
                quantityLabel.textContent = 'Quantity to Deduct';
                quantityHelp.textContent =
                    'Enter the quantity being removed from the inventory.';
            } else {
                quantityLabel.textContent = 'Quantity';
                quantityHelp.textContent =
                    'Select a transaction type and enter the appropriate quantity.';
            }
        }

        transactionType.addEventListener('change', updateQuantityLabel);
        updateQuantityLabel();
    });
</script>
@endsection
