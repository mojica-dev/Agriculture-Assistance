@php
    $role = auth()->user()->role;

    $storeRoute = match ($role) {
        'administrator' => 'admin.stock-transactions.store',
        'chief' => 'chief.stock-transactions.store',
        default => 'staff.stock-transactions.store',
    };
@endphp

<div class="modal fade"
     id="createStockTransactionModal"
     tabindex="-1"
     aria-labelledby="createStockTransactionModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <form action="{{ route($storeRoute) }}" method="POST">
                @csrf

                <input type="hidden"
                       name="_modal"
                       value="create-stock-transaction">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="createStockTransactionModalLabel">
                            Record Stock Transaction
                        </h5>
                        <p class="small mb-0 fw-semibold text-white opacity-75">
                            Record an inventory stock movement.
                        </p>
                    </div>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"></button>
                </div>

                <div class="modal-body">

                    {{-- Inventory Item --}}
                    <div class="mb-3">
                        <label for="stockTransactionItemId" class="form-label">
                            Inventory Item <span class="text-danger">*</span>
                        </label>

                        <select name="item_id"
                                id="stockTransactionItemId"
                                class="form-select @error('item_id') is-invalid @enderror"
                                required>

                            <option value="">Select Inventory Item</option>

                            @foreach ($items as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->item_code }} -
                                    {{ $item->name }}
                                    (Current Stock:
                                    {{ number_format((float) $item->current_stock, 2) }}
                                    {{ $item->unit }})
                                </option>
                            @endforeach
                        </select>

                        @error('item_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Transaction Type --}}
                    <div class="mb-3">
                        <label for="stockTransactionType" class="form-label">
                            Transaction Type <span class="text-danger">*</span>
                        </label>

                        <select name="transaction_type"
                                id="stockTransactionType"
                                class="form-select @error('transaction_type') is-invalid @enderror"
                                required>

                            <option value="">Select Transaction Type</option>

                            <option value="stock_in"
                                {{ old('transaction_type') === 'stock_in' ? 'selected' : '' }}>
                                Stock In
                            </option>

                            <option value="stock_out"
                                {{ old('transaction_type') === 'stock_out' ? 'selected' : '' }}>
                                Stock Out
                            </option>

                            <option value="adjustment"
                                {{ old('transaction_type') === 'adjustment' ? 'selected' : '' }}>
                                Adjustment
                            </option>
                        </select>

                        @error('transaction_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Quantity --}}
                    <div class="mb-3">
                        <label for="stockTransactionQuantity"
                               class="form-label"
                               id="stockTransactionQuantityLabel">
                            Quantity <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="quantity"
                               id="stockTransactionQuantity"
                               class="form-control @error('quantity') is-invalid @enderror"
                               value="{{ old('quantity') }}"
                               min="0.01"
                               step="0.01"
                               required>

                        <small class="form-text text-muted"
                               id="stockTransactionQuantityHelp">
                            Enter the transaction quantity.
                        </small>

                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Source --}}
                    <div class="mb-3">
                        <label for="stockTransactionSource" class="form-label">
                            Source
                        </label>

                        <input type="text"
                               name="source"
                               id="stockTransactionSource"
                               class="form-control @error('source') is-invalid @enderror"
                               value="{{ old('source') }}"
                               maxlength="150"
                               placeholder="Enter source or destination">

                        @error('source')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Reference Number --}}
                    <div class="mb-3">
                        <label for="stockTransactionReference" class="form-label">
                            Reference Number
                        </label>

                        <input type="text"
                               name="reference_number"
                               id="stockTransactionReference"
                               class="form-control @error('reference_number') is-invalid @enderror"
                               value="{{ old('reference_number') }}"
                               maxlength="100"
                               placeholder="Enter reference number">

                        @error('reference_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Remarks --}}
                    <div class="mb-3">
                        <label for="stockTransactionRemarks" class="form-label">
                            Remarks
                        </label>

                        <textarea name="remarks"
                                  id="stockTransactionRemarks"
                                  rows="3"
                                  class="form-control @error('remarks') is-invalid @enderror"
                                  placeholder="Enter additional remarks">{{ old('remarks') }}</textarea>

                        @error('remarks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-1"></i>
                        Save Transaction
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const transactionType = document.getElementById('stockTransactionType');
    const quantityLabel = document.getElementById('stockTransactionQuantityLabel');
    const quantityHelp = document.getElementById('stockTransactionQuantityHelp');

    if (!transactionType || !quantityLabel || !quantityHelp) {
        return;
    }

    function updateQuantityDescription() {
        const type = transactionType.value;

        if (type === 'adjustment') {
            quantityLabel.innerHTML =
                'New Physical Stock Count <span class="text-danger">*</span>';

            quantityHelp.textContent =
                'Enter the actual quantity counted during the physical inventory check.';
        } else if (type === 'stock_in') {
            quantityLabel.innerHTML =
                'Quantity to Add <span class="text-danger">*</span>';

            quantityHelp.textContent =
                'Enter the quantity being added to the inventory.';
        } else if (type === 'stock_out') {
            quantityLabel.innerHTML =
                'Quantity to Deduct <span class="text-danger">*</span>';

            quantityHelp.textContent =
                'Enter the quantity being deducted from the inventory.';
        } else {
            quantityLabel.innerHTML =
                'Quantity <span class="text-danger">*</span>';

            quantityHelp.textContent =
                'Enter the transaction quantity.';
        }
    }

    transactionType.addEventListener('change', updateQuantityDescription);

    updateQuantityDescription();
});
</script>
@endpush