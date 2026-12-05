@php
    $modalKey = 'edit-item-' . $item->id;
    $isThisModal = old('_modal') === $modalKey;
@endphp

<div class="modal fade"
     id="editItemModal{{ $item->id }}"
     tabindex="-1"
     aria-labelledby="editItemModalLabel{{ $item->id }}"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold"
                    id="editItemModalLabel{{ $item->id }}">
                    <i class="bi bi-pencil-square me-2"></i>Edit Inventory Item
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <form method="POST"
                  action="{{ route($updateRoute, $item) }}">

                @csrf
                @method('PUT')

                <input type="hidden"
                       name="_modal"
                       value="{{ $modalKey }}">

                <div class="modal-body">

                    <h6 class="fw-bold mb-3">Inventory Item Information</h6>

                    <div class="row g-3">

                        {{-- Item Code --}}
                        <div class="col-md-6">
                            <label for="edit_item_code_{{ $item->id }}"
                                   class="form-label fw-semibold">
                                Item Code <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="item_code"
                                   id="edit_item_code_{{ $item->id }}"
                                   class="form-control @if($isThisModal && $errors->has('item_code')) is-invalid @endif"
                                   value="{{ $isThisModal ? old('item_code', $item->item_code) : $item->item_code }}"
                                   maxlength="50"
                                   required>

                            @if($isThisModal)
                                @error('item_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        {{-- Item Name --}}
                        <div class="col-md-6">
                            <label for="edit_item_name_{{ $item->id }}"
                                   class="form-label fw-semibold">
                                Item Name <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   id="edit_item_name_{{ $item->id }}"
                                   class="form-control @if($isThisModal && $errors->has('name')) is-invalid @endif"
                                   value="{{ $isThisModal ? old('name', $item->name) : $item->name }}"
                                   maxlength="150"
                                   required>

                            @if($isThisModal)
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        {{-- Category --}}
                        <div class="col-md-6">
                            <label for="edit_item_category_id_{{ $item->id }}"
                                   class="form-label fw-semibold">
                                Category <span class="text-danger">*</span>
                            </label>

                            <select name="category_id"
                                    id="edit_item_category_id_{{ $item->id }}"
                                    class="form-select @if($isThisModal && $errors->has('category_id')) is-invalid @endif"
                                    required>

                                <option value="">Select Category</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ ($isThisModal ? old('category_id', $item->category_id) : $item->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach

                            </select>

                            @if($isThisModal)
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        {{-- Unit --}}
                        @php
                            $standardUnits = ['KG', 'L', 'Packs', 'Bags'];
                            $currentUnitIsStandard = in_array($item->unit, $standardUnits, true);

                            $selectedUnit = $isThisModal
                                ? old('unit', $currentUnitIsStandard ? $item->unit : 'Other')
                                : ($currentUnitIsStandard ? $item->unit : 'Other');

                            $customUnitValue = $isThisModal
                                ? old('unit_custom', $currentUnitIsStandard ? '' : $item->unit)
                                : ($currentUnitIsStandard ? '' : $item->unit);
                        @endphp

                        <div class="col-md-6">
                            <label for="edit_item_unit_{{ $item->id }}" class="form-label fw-semibold">
                                Unit of Measurement <span class="text-danger">*</span>
                            </label>

                            <select
                                name="unit"
                                id="edit_item_unit_{{ $item->id }}"
                                class="form-select @if($isThisModal && $errors->has('unit')) is-invalid @endif"
                                required
                            >
                                <option value="">Select Unit</option>
                                <option value="KG" {{ $selectedUnit === 'KG' ? 'selected' : '' }}>KG</option>
                                <option value="L" {{ $selectedUnit === 'L' ? 'selected' : '' }}>L</option>
                                <option value="Packs" {{ $selectedUnit === 'Packs' ? 'selected' : '' }}>Packs</option>
                                <option value="Bags" {{ $selectedUnit === 'Bags' ? 'selected' : '' }}>Bags</option>
                                <option value="Other" {{ $selectedUnit === 'Other' ? 'selected' : '' }}>Other (Enter new unit)</option>
                            </select>

                            @if($isThisModal)
                                @error('unit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif

                            <input
                                type="text"
                                name="unit_custom"
                                id="edit_item_unit_custom_{{ $item->id }}"
                                class="form-control mt-2 @if($isThisModal && $errors->has('unit_custom')) is-invalid @endif"
                                value="{{ $customUnitValue }}"
                                placeholder="Enter new unit (e.g. Sacks)"
                                maxlength="30"
                                style="{{ $selectedUnit === 'Other' ? '' : 'display: none;' }}"
                            >

                            @if($isThisModal)
                                @error('unit_custom')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        {{-- Reorder Level --}}
                        <div class="col-md-6">
                            <label for="edit_item_reorder_level_{{ $item->id }}"
                                   class="form-label fw-semibold">
                                Reorder Level <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="reorder_level"
                                   id="edit_item_reorder_level_{{ $item->id }}"
                                   class="form-control @if($isThisModal && $errors->has('reorder_level')) is-invalid @endif"
                                   value="{{ $isThisModal ? old('reorder_level', $item->reorder_level) : $item->reorder_level }}"
                                   min="0"
                                   step="0.01"
                                   required>

                            @if($isThisModal)
                                @error('reorder_level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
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
                            <label for="edit_item_description_{{ $item->id }}"
                                   class="form-label fw-semibold">
                                Description
                            </label>

                            <textarea name="description"
                                      id="edit_item_description_{{ $item->id }}"
                                      rows="4"
                                      class="form-control @if($isThisModal && $errors->has('description')) is-invalid @endif">{{ $isThisModal ? old('description', $item->description) : $item->description }}</textarea>

                            @if($isThisModal)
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
                        <i class="bi bi-save"></i> Update Item
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[id^="edit_item_unit_"]').forEach(function (unitSelect) {
            const itemId = unitSelect.id.replace('edit_item_unit_', '');
            const customUnitInput = document.getElementById(
                'edit_item_unit_custom_' + itemId
            );

            if (!customUnitInput) {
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
    });
</script>