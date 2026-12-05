@php
    $modalKey = 'edit-service-' . $service->id;
    $isThisModal = old('_modal') === $modalKey;
@endphp

<form method="POST" action="{{ route($updateRoute, $service) }}">
    @csrf
    @method('PUT')

    <input type="hidden" name="_modal" value="{{ $modalKey }}">

    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">

        {{-- Record Information --}}
        <h6 class="fw-bold mb-3">Record Information</h6>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Created By</label>

                <input type="text"
                       class="form-control bg-light"
                       value="{{ $service->creator?->name ?? 'Unknown' }}"
                       readonly>
            </div>
        </div>

        <hr>

        {{-- Service Details --}}
        <h6 class="fw-bold mb-3">Service Details</h6>

        <div class="row g-3">

            {{-- Service Name --}}
            <div class="col-12">
                <label for="edit_service_name_{{ $service->id }}"
                       class="form-label fw-semibold">
                    Service Name <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="name"
                       id="edit_service_name_{{ $service->id }}"
                       class="form-control @if($isThisModal && $errors->has('name')) is-invalid @endif"
                       value="{{ $isThisModal ? old('name', $service->name) : $service->name }}"
                       maxlength="150"
                       required>

                @if($isThisModal)
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- Description --}}
            <div class="col-12">
                <label for="edit_service_description_{{ $service->id }}"
                       class="form-label fw-semibold">
                    Service Description
                </label>

                <textarea name="description"
                          id="edit_service_description_{{ $service->id }}"
                          rows="4"
                          class="form-control @if($isThisModal && $errors->has('description')) is-invalid @endif">{{ $isThisModal ? old('description', $service->description) : $service->description }}</textarea>

                @if($isThisModal)
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- Service Status --}}
            <div class="col-md-6">
                <label for="edit_service_status_{{ $service->id }}"
                       class="form-label fw-semibold">
                    Service Status <span class="text-danger">*</span>
                </label>

                <select name="status"
                        id="edit_service_status_{{ $service->id }}"
                        class="form-select @if($isThisModal && $errors->has('status')) is-invalid @endif"
                        required>

                    <option value="draft"
                        @selected(($isThisModal ? old('status', $service->status) : $service->status) === 'draft')>
                        Draft
                    </option>

                    <option value="published"
                        @selected(($isThisModal ? old('status', $service->status) : $service->status) === 'published')>
                        Published
                    </option>

                    <option value="archived"
                        @selected(($isThisModal ? old('status', $service->status) : $service->status) === 'archived')>
                        Archived
                    </option>
                </select>

                @if($isThisModal)
                    @error('status')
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
            <i class="bi bi-save"></i> Save Changes
        </button>
    </div>
</form>
