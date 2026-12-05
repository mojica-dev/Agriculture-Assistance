<form method="POST" action="{{ route($storeRoute) }}">
    @csrf

    <input type="hidden" name="_modal" value="create-category">

    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">

        <h6 class="fw-bold mb-3">Category Information</h6>

        <div class="row g-3">

            {{-- Category Name --}}
            <div class="col-12">
                <label for="create_category_name" class="form-label fw-semibold">
                    Category Name <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="name"
                       id="create_category_name"
                       class="form-control @if(old('_modal') === 'create-category' && $errors->has('name')) is-invalid @endif"
                       value="{{ old('_modal') === 'create-category' ? old('name') : '' }}"
                       placeholder="Example: Seeds, Plants, Fertilizers, Equipment"
                       maxlength="100"
                       required>

                @if(old('_modal') === 'create-category')
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif

                <small class="text-muted">
                    Enter a unique category name. Maximum of 100 characters.
                </small>
            </div>

            {{-- Description --}}
            <div class="col-12">
                <label for="create_category_description" class="form-label fw-semibold">
                    Description
                </label>

                <textarea name="description"
                          id="create_category_description"
                          rows="4"
                          class="form-control @if(old('_modal') === 'create-category' && $errors->has('description')) is-invalid @endif"
                          placeholder="Provide a short description of this category">{{ old('_modal') === 'create-category' ? old('description') : '' }}</textarea>

                @if(old('_modal') === 'create-category')
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif

                <small class="text-muted">
                    Optional. Describe the types of agricultural resources included in this category.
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
            <i class="bi bi-save"></i> Save Category
        </button>
    </div>
</form>