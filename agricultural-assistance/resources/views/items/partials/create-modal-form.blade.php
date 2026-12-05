<div class="modal fade" id="createItemModal" tabindex="-1" aria-labelledby="createItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="createItemModalLabel">
                    Add Inventory Item
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route($storeRoute) }}">
    @csrf

    <input type="hidden" name="_modal" value="create-item">

    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">

        <h6 class="fw-bold mb-3">Inventory Item Information</h6>

        <div class="row g-3">

            {{-- Item Code --}}
            <div class="col-md-6">
                <label for="create_item_code" class="form-label fw-semibold">
                    Item Code <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="item_code"
                       id="create_item_code"
                       class="form-control @if(old('_modal') === 'create-item' && $errors->has('item_code')) is-invalid @endif"
                       value="{{ old('_modal') === 'create-item' ? old('item_code') : '' }}"
                       placeholder="e.g. SEED-001"
                       maxlength="50"
                       required>

                @if(old('_modal') === 'create-item')
                    @error('item_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif

                <small class="text-muted">
                    Enter a unique identification code for this item.
                </small>
            </div>

            {{-- Item Name --}}
            <div class="col-md-6">
                <label for="create_item_name" class="form-label fw-semibold">
                    Item Name <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="name"
                       id="create_item_name"
                       class="form-control @if(old('_modal') === 'create-item' && $errors->has('name')) is-invalid @endif"
                       value="{{ old('_modal') === 'create-item' ? old('name') : '' }}"
                       placeholder="Enter item name"
                       maxlength="150"
                       required>

                @if(old('_modal') === 'create-item')
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- Category --}}
            <div class="col-md-6">
                <label for="create_item_category_id" class="form-label fw-semibold">
                    Category <span class="text-danger">*</span>
                </label>

                <select name="category_id"
                        id="create_item_category_id"
                        class="form-select @if(old('_modal') === 'create-item' && $errors->has('category_id')) is-invalid @endif"
                        required>

                    <option value="">Select Category</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('_modal') === 'create-item' && old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>

                @if(old('_modal') === 'create-item')
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- Unit --}}
            <div class="col-md-6">
                <label for="create_item_unit" class="form-label fw-semibold">
                    Unit of Measurement <span class="text-danger">*</span>
                </label>

                <select
                    name="unit"
                    id="create_item_unit"
                    class="form-select @if(old('_modal') === 'create-item' && $errors->has('unit')) is-invalid @endif"
                    required
                >
                    <option value="">Select Unit</option>
                    <option value="KG" {{ old('_modal') === 'create-item' && old('unit') === 'KG' ? 'selected' : '' }}>KG</option>
                    <option value="L" {{ old('_modal') === 'create-item' && old('unit') === 'L' ? 'selected' : '' }}>L</option>
                    <option value="Packs" {{ old('_modal') === 'create-item' && old('unit') === 'Packs' ? 'selected' : '' }}>Packs</option>
                    <option value="Bags" {{ old('_modal') === 'create-item' && old('unit') === 'Bags' ? 'selected' : '' }}>Bags</option>
                    <option value="Other" {{ old('_modal') === 'create-item' && old('unit') === 'Other' ? 'selected' : '' }}>Other (Enter new unit)</option>
                </select>

                @if(old('_modal') === 'create-item')
                    @error('unit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif

                <input
                    type="text"
                    name="unit_custom"
                    id="create_item_unit_custom"
                    class="form-control mt-2 @if(old('_modal') === 'create-item' && $errors->has('unit_custom')) is-invalid @endif"
                    value="{{ old('_modal') === 'create-item' ? old('unit_custom') : '' }}"
                    placeholder="Enter new unit (e.g. Sacks)"
                    maxlength="30"
                    style="{{ old('_modal') === 'create-item' && old('unit') === 'Other' ? '' : 'display: none;' }}"
                >

                @if(old('_modal') === 'create-item')
                    @error('unit_custom')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- Reorder Level --}}
            <div class="col-md-6">
                <label for="create_item_reorder_level" class="form-label fw-semibold">
                    Reorder Level <span class="text-danger">*</span>
                </label>

                <input type="number"
                       name="reorder_level"
                       id="create_item_reorder_level"
                       class="form-control @if(old('_modal') === 'create-item' && $errors->has('reorder_level')) is-invalid @endif"
                       value="{{ old('_modal') === 'create-item' ? old('reorder_level', 0) : 0 }}"
                       min="0"
                       step="0.01"
                       required>

                @if(old('_modal') === 'create-item')
                    @error('reorder_level')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif

                <small class="text-muted">
                    Minimum stock level used to identify items that need replenishment.
                </small>
            </div>

            {{-- Initial Stock --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">Initial Stock</label>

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
                <label for="create_item_description" class="form-label fw-semibold">
                    Description
                </label>

                <textarea name="description"
                          id="create_item_description"
                          rows="4"
                          class="form-control @if(old('_modal') === 'create-item' && $errors->has('description')) is-invalid @endif"
                          placeholder="Enter additional information about this item">{{ old('_modal') === 'create-item' ? old('description') : '' }}</textarea>

                @if(old('_modal') === 'create-item')
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

        </div>
    </div>

    {{-- Modal Footer --}}
    <div class="modal-footer">
        <button type="button"
                class="btn btn-outline-secondary"
                data-bs-dismiss="modal">
            Cancel
        </button>

        <button type="submit" class="btn btn-success">
            <i class="bi bi-save"></i> Save Item
        </button>
    </div>
            </form>

        </div>
    </div>
</div>
<script>
    (function () {
        const unitSelect = document.getElementById('create_item_unit');
        const customUnitInput = document.getElementById('create_item_unit_custom');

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
    })();
</script>