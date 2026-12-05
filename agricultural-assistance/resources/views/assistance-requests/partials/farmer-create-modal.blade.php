<div class="modal fade"
     id="createAssistanceRequestModal"
     tabindex="-1"
     aria-labelledby="createAssistanceRequestModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable modal-fullscreen-lg-down">
        <div class="modal-content">

            <div class="modal-header bg-success text-white">
                <div>
                    <h5 class="modal-title fw-bold"
                        id="createAssistanceRequestModalLabel">
                        <i class="bi bi-plus-circle me-2"></i>
                        {{ __('messages.submit_new_request') }}
                    </h5>
                    <small>Complete the form to submit your agricultural assistance request.</small>
                </div>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <form method="POST"
                  action="{{ route('farmer.assistance-requests.store') }}"
                  id="farmerAssistanceRequestForm">

                @csrf
                <input type="hidden" name="_modal" value="create-assistance-request">

                <div class="modal-body"
                    style="height: calc(100vh - 180px); overflow-y: auto; overflow-x: hidden;">

                    @if ($errors->any() && old('_modal') === 'create-assistance-request')
                        <div class="alert alert-danger">
                            <strong>{{ __('messages.correct_errors') }}</strong>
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
                            <h6 class="fw-bold mb-0">
                                {{ __('messages.request_information') }}
                            </h6>
                        </div>

                        <div class="card-body">

                            <div class="mb-3">
                                <label for="farmer_modal_program_id"
                                       class="form-label fw-semibold">
                                    {{ __('messages.agricultural_assistance_program') }}
                                </label>

                                <select name="program_id"
                                        id="farmer_modal_program_id"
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

                            <div>
                                <label for="farmer_modal_purpose"
                                       class="form-label fw-semibold">
                                    {{ __('messages.purpose_description') }}
                                </label>

                                <textarea name="purpose"
                                          id="farmer_modal_purpose"
                                          rows="3"
                                          class="form-control @error('purpose') is-invalid @enderror"
                                          placeholder="{{ __('messages.purpose_placeholder') }}">{{ old('purpose') }}</textarea>

                                @error('purpose')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- Requested Items --}}
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-1">
                                {{ __('messages.requested_agricultural_items') }}
                            </h6>
                            <small class="text-muted">
                                {{ __('messages.select_at_least_one_item') }}
                            </small>
                        </div>

                        <div class="card-body">

                            <div id="farmer-request-items-container">

                                @php
                                    $oldItems = old('items', [
                                        [
                                            'item_id' => '',
                                            'quantity_requested' => '',
                                            'remarks' => '',
                                        ],
                                    ]);
                                @endphp

                                @foreach ($oldItems as $index => $oldItem)
                                    <div class="farmer-request-item border rounded p-3 mb-3">

                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="fw-semibold mb-0">
                                                {{ __('messages.item') }}
                                                <span class="farmer-item-number">{{ $index + 1 }}</span>
                                            </h6>

                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger farmer-remove-item"
                                                    {{ count($oldItems) === 1 ? 'disabled' : '' }}>
                                                {{ __('messages.remove') }}
                                            </button>
                                        </div>

                                        <div class="row g-3">

                                            <div class="col-md-5">
                                                <label class="form-label fw-semibold">
                                                    {{ __('messages.agricultural_item' ) }}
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
                                                            {{ $item->name }} ({{ $item->item_code }}) - {{ $item->unit }}
                                                        </option>
                                                    @endforeach

                                                </select>
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label fw-semibold">
                                                    {{ __('messages.requested_quantity') }}
                                                    <span class="text-danger">*</span>
                                                    <span class="text-success farmer-item-unit-label"></span>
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

                            <button type="button"
                                    id="farmer-add-item"
                                    class="btn btn-outline-success">
                                <i class="bi bi-plus-circle me-1"></i>
                                {{ __('messages.add_another_item') }}
                            </button>

                        </div>
                    </div>

                </div>

                <div class="modal-footer bg-white border-top shadow-sm position-sticky bottom-0"
                    style="z-index: 5; flex-shrink: 0;">
                    <button type="button"
                            class="btn btn-light border"
                            data-bs-dismiss="modal">
                        {{ __('messages.cancel') }}
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-send me-1"></i>
                        {{ __('messages.submit_request') }}
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

{{-- Repeatable Item Template --}}
<template id="farmer-request-item-template">
    <div class="farmer-request-item border rounded p-3 mb-3">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-semibold mb-0">
                {{ __('messages.item') }}
                <span class="farmer-item-number"></span>
            </h6>

            <button type="button"
                    class="btn btn-sm btn-outline-danger farmer-remove-item">
                {{ __('messages.remove') }}
            </button>
        </div>

        <div class="row g-3">

            <div class="col-md-5">
                <label class="form-label fw-semibold">
                    {{ __('messages.agricultural_item') }}
                    <span class="text-danger">*</span>
                </label>

                <select class="form-select farmer-item-select" required>
                    <option value="">
                        {{ __('messages.select_an_item') }}
                    </option>

                    @foreach ($items as $item)
                        <option value="{{ $item->id }}"
                                data-unit="{{ $item->unit }}">
                            {{ $item->name }} ({{ $item->item_code }}) - {{ $item->unit }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">
                    {{ __('messages.requested_quantity') }}
                    <span class="text-danger">*</span>
                    <span class="text-success farmer-item-unit-label"></span>
                </label>

                <input type="number"
                       class="form-control farmer-item-quantity"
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
                       class="form-control farmer-item-remarks"
                       maxlength="255"
                       placeholder="{{ __('messages.optional_remarks') }}">
            </div>

        </div>
    </div>
</template>

<style>
    @media (min-width: 768px) {
        .farmer-request-item .row > div > label.form-label {
            display: flex !important;
            align-items: flex-start;
            min-height: 48px;
            margin-bottom: 8px;
        }
    }
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('farmer-request-items-container');
    const addButton = document.getElementById('farmer-add-item');
    const template = document.getElementById('farmer-request-item-template');

    if (!container || !addButton || !template) {
        return;
    }

    function updateItemNumbers() {
        const rows = container.querySelectorAll('.farmer-request-item');

        rows.forEach((row, index) => {
            row.querySelector('.farmer-item-number').textContent = index + 1;

            const removeButton = row.querySelector('.farmer-remove-item');
            removeButton.disabled = rows.length === 1;
        });
    }

    function updateItemNames() {
        const rows = container.querySelectorAll('.farmer-request-item');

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
        const unitLabel = row.querySelector('.farmer-item-unit-label');
        const selectedOption = select.options[select.selectedIndex];

        const unit = selectedOption
            ? selectedOption.dataset.unit || ''
            : '';

        unitLabel.textContent = unit ? `(${unit})` : '';
    }

    container.addEventListener('change', function (event) {
        if (event.target.matches('select')) {
            updateUnitLabel(event.target.closest('.farmer-request-item'));
        }
    });

    addButton.addEventListener('click', function () {
        container.appendChild(template.content.cloneNode(true));

        updateItemNames();

        const rows = container.querySelectorAll('.farmer-request-item');
        updateUnitLabel(rows[rows.length - 1]);
    });

    container.addEventListener('click', function (event) {
        if (event.target.closest('.farmer-remove-item')) {
            const rows = container.querySelectorAll('.farmer-request-item');

            if (rows.length > 1) {
                event.target.closest('.farmer-request-item').remove();
                updateItemNames();
            }
        }
    });

    container.querySelectorAll('.farmer-request-item').forEach(updateUnitLabel);

    updateItemNames();
});
</script>
@endpush
</escape>

**Important:** This is a new Farmer-only partial. It does not replace or modify your existing `create.blade.php`.

After creating and saving the file, run:

```powershell
Test-Path resources\views\assistance-requests\partials\farmer-create-modal.blade.php
```

It should return `True`. Send me that result before we update the Farmer listing and connect the modal.