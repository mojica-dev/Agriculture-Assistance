<form method="POST" action="{{ route($storeRoute) }}">
    @csrf

    <input type="hidden" name="_modal" value="create-service">

    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">

        <h6 class="fw-bold mb-3">Service Information</h6>

        <div class="row g-3">

            {{-- Service Name --}}
            <div class="col-12">
                <label for="create_service_name" class="form-label fw-semibold">
                    Service Name <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="name"
                       id="create_service_name"
                       class="form-control @if(old('_modal') === 'create-service' && $errors->has('name')) is-invalid @endif"
                       value="{{ old('_modal') === 'create-service' ? old('name') : '' }}"
                       placeholder="Enter the agricultural service name"
                       maxlength="150"
                       required>

                @if(old('_modal') === 'create-service')
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- Description --}}
            <div class="col-12">
                <label for="create_service_description" class="form-label fw-semibold">
                    Service Description
                </label>

                <textarea name="description"
                          id="create_service_description"
                          rows="4"
                          class="form-control @if(old('_modal') === 'create-service' && $errors->has('description')) is-invalid @endif"
                          placeholder="Describe the agricultural service...">{{ old('_modal') === 'create-service' ? old('description') : '' }}</textarea>

                @if(old('_modal') === 'create-service')
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- Service Status --}}
            <div class="col-md-6">
                <label for="create_service_status" class="form-label fw-semibold">
                    Service Status <span class="text-danger">*</span>
                </label>

                <select name="status"
                        id="create_service_status"
                        class="form-select @if(old('_modal') === 'create-service' && $errors->has('status')) is-invalid @endif"
                        required>

                    <option value="draft"
                        @selected(old('_modal') === 'create-service' ? old('status', 'draft') === 'draft' : true)>
                        Draft
                    </option>

                    <option value="published"
                        @selected(old('_modal') === 'create-service' && old('status') === 'published')>
                        Published
                    </option>

                    <option value="archived"
                        @selected(old('_modal') === 'create-service' && old('status') === 'archived')>
                        Archived
                    </option>
                </select>

                @if(old('_modal') === 'create-service')
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif

                <small class="text-muted">
                    Only published services are publicly available to farmers and guests.
                </small>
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
            <i class="bi bi-save"></i> Save Service
        </button>
    </div>
</form>
