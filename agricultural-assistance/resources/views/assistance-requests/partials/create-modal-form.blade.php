<div class="modal fade"
     id="createAssistanceRequestModal"
     tabindex="-1"
     aria-labelledby="createAssistanceRequestModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">

            {{-- Modal Header --}}
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold"
                        id="createAssistanceRequestModalLabel">
                        {{ __('messages.request_form_title') }}
                    </h5>

                    <small class="text-muted">
                        {{ __('messages.request_form_description') }}
                    </small>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>
            </div>

            <form method="POST"
                class="d-flex flex-column flex-grow-1"
                style="min-height: 0; overflow: hidden;"
                action="{{ match ($role) {
                    'staff' => route('staff.assistance-requests.store'),
                    'chief' => route('chief.assistance-requests.store'),
                    default => route('admin.assistance-requests.store'),
                } }}">

                @csrf

                <input type="hidden"
                       name="_modal"
                       value="create-assistance-request">

                <div class="modal-body"
                     style="min-height: 0; overflow-y: auto;">

                    {{-- Validation Errors --}}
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

                            {{-- Farmer Selection --}}
                            <div class="mb-3">
                                <label for="create_farmer_id"
                                       class="form-label fw-semibold">

                                    {{ __('messages.farmer_beneficiary') }}
                                    <span class="text-danger">*</span>

                                </label>

                                <select name="farmer_id"
                                        id="create_farmer_id"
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
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Program Selection --}}
                            <div class="mb-3">

                                <label for="create_program_id"
                                       class="form-label fw-semibold">

                                    {{ __('messages.agricultural_assistance_program') }}

                                </label>

                                <select name="program_id"
                                        id="create_program_id"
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
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- Purpose --}}
                            <div class="mb-0">

                                <label for="create_purpose"
                                       class="form-label fw-semibold">

                                    {{ __('messages.purpose_description') }}

                                </label>

                                <textarea name="purpose"
                                          id="create_purpose"
                                          rows="4"
                                          class="form-control @error('purpose') is-invalid @enderror"
                                          placeholder="{{ __('messages.purpose_placeholder') }}">{{ old('purpose') }}</textarea>

                                @error('purpose')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>
                    </div>
                    {{-- Requested Agricultural Items --}}
                    <div class="card border-0 shadow-sm mb-4">

                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-1">
                                {{ __('messages.requested_agricultural_items') }}
                            </h6>

                            <small class="text-muted">
                                {{ __('messages.select_at_least_one_item') }}
                            </small>
                        </div>

                        <div class="card-body">

                            <div id="create-request-items-container">

                                @php
                                    $oldItems = old('items', [
                                        [
                                            'item_id' => '',
                                            'quantity_requested' => '',
                                            'remarks' => '',
                                        ]
                                    ]);
                                @endphp

                                @foreach ($oldItems as $index => $oldItem)

                                    <div class="request-item border rounded p-3 mb-3">

                                        <div class="d-flex justify-content-between align-items-center mb-3">

                                            <h6 class="fw-semibold mb-0">
                                                {{ __('messages.item') }}
                                                <span class="item-number">
                                                    {{ $index + 1 }}
                                                </span>
                                            </h6>

                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger remove-item"
                                                    {{ count($oldItems) === 1 ? 'disabled' : '' }}>

                                                {{ __('messages.remove') }}

                                            </button>

                                        </div>

                                        <div class="row g-3">

                                            {{-- Agricultural Item --}}
                                            <div class="col-md-5">

                                                <label class="form-label fw-semibold">
                                                    {{ __('messages.agricultural_item') }}
                                                    <span class="text-danger">*</span>
                                                </label>

                                                <select name="items[{{ $index }}][item_id]"
                                                        class="form-select item-select"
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

                                            {{-- Requested Quantity --}}
                                            <div class="col-md-3">

                                                <label class="form-label fw-semibold">
                                                    {{ __('messages.requested_quantity') }}
                                                    <span class="text-danger">*</span>
                                                    <span class="text-success item-unit-label"></span>
                                                </label>

                                                <input type="number"
                                                       name="items[{{ $index }}][quantity_requested]"
                                                       class="form-control item-quantity"
                                                       min="0.01"
                                                       max="9999999999.99"
                                                       step="0.01"
                                                       value="{{ $oldItem['quantity_requested'] ?? '' }}"
                                                       required>

                                            </div>

                                            {{-- Remarks --}}
                                            <div class="col-md-4">

                                                <label class="form-label fw-semibold">
                                                    {{ __('messages.remarks') }}
                                                </label>

                                                <input type="text"
                                                       name="items[{{ $index }}][remarks]"
                                                       class="form-control item-remarks"
                                                       maxlength="255"
                                                       value="{{ $oldItem['remarks'] ?? '' }}"
                                                       placeholder="{{ __('messages.optional_remarks') }}">

                                            </div>

                                        </div>
                                    </div>

                                @endforeach

                            </div>

                            <button type="button"
                                    id="create-add-item"
                                    class="btn btn-outline-success">

                                <i class="bi bi-plus-circle me-1"></i>
                                {{ __('messages.add_another_item') }}

                            </button>

                        </div>
                    </div>
                    {{-- Item Selection Template --}}
                    <template id="create-request-item-template">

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

                </div>

                {{-- Modal Footer --}}
                <div class="modal-footer flex-shrink-0">

                    <button type="button"
                            class="btn btn-light border"
                            data-bs-dismiss="modal">

                        {{ __('messages.cancel') }}

                    </button>

                    <button type="submit"
                            class="btn btn-success">

                        <i class="bi bi-send me-1"></i>
                        {{ __('messages.submit_request') }}

                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

@push('scripts')
<script>

document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('createAssistanceRequestModal');

    if (!modal) {
        return;
    }

    const container = modal.querySelector('#create-request-items-container');
    const addButton = modal.querySelector('#create-add-item');
    const template = modal.querySelector('#create-request-item-template');

    if (!container || !addButton || !template) {
        return;
    }

    function updateUnitLabel(row) {
        const select = row.querySelector('.item-select');
        const unitLabel = row.querySelector('.item-unit-label');

        if (!select || !unitLabel) {
            return;
        }

        const selectedOption = select.options[select.selectedIndex];
        const unit = selectedOption
            ? selectedOption.dataset.unit || ''
            : '';

        unitLabel.textContent = unit ? `(${unit})` : '';
    }

    function updateItemNames() {
        const rows = container.querySelectorAll('.request-item');
        const selectedValues = Array.from(rows)
            .map((row) => row.querySelector('.item-select')?.value)
            .filter(Boolean);

        rows.forEach((row, index) => {

            row.querySelector('.item-number').textContent = index + 1;

            row.querySelector('.item-select').name =
                `items[${index}][item_id]`;

            row.querySelector('.item-quantity').name =
                `items[${index}][quantity_requested]`;

            row.querySelector('.item-remarks').name =
                `items[${index}][remarks]`;

            row.querySelector('.remove-item').disabled =
                rows.length === 1;

            const select = row.querySelector('.item-select');

            select.querySelectorAll('option').forEach((option) => {
                if (!option.value) {
                    return;
                }

                option.disabled =
                    selectedValues.includes(option.value) &&
                    option.value !== select.value;
            });

            updateUnitLabel(row);
        });
    }

    container.addEventListener('change', function (event) {
        if (event.target.matches('.item-select')) {
            updateUnitLabel(event.target.closest('.request-item'));
            updateItemNames();
        }
    });

    addButton.addEventListener('click', function () {

        const newItem = template.content.cloneNode(true);

        container.appendChild(newItem);

        updateItemNames();

    });

    container.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-item');

        if (!removeButton) {
            return;
        }

        const rows = container.querySelectorAll('.request-item');

        if (rows.length > 1) {

            removeButton.closest('.request-item').remove();

            updateItemNames();

        }

    });

    updateItemNames();

});

</script>
@endpush