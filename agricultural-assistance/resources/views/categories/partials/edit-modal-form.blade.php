@php
    $modalKey = 'edit-category-' . $category->id;
    $isThisModal = old('_modal') === $modalKey;
@endphp

<div class="modal fade"
     id="editCategoryModal{{ $category->id }}"
     tabindex="-1"
     aria-labelledby="editCategoryModalLabel{{ $category->id }}"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold"
                    id="editCategoryModalLabel{{ $category->id }}">
                    <i class="bi bi-pencil-square me-2"></i>Edit Item Category
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <form method="POST"
                  action="{{ route($updateRoute, $category) }}">

                @csrf
                @method('PUT')

                <input type="hidden"
                       name="_modal"
                       value="{{ $modalKey }}">

                <div class="modal-body">

                    {{-- Read-only Category Information --}}
                    <h6 class="fw-bold mb-3">Category Information</h6>

                    <div class="row g-3 mb-4">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category ID</label>

                            <input type="text"
                                   class="form-control bg-light"
                                   value="{{ $category->id }}"
                                   readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Assigned Items</label>

                            <input type="text"
                                   class="form-control bg-light"
                                   value="{{ $category->items()->count() }}"
                                   readonly>
                        </div>

                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">Category Details</h6>

                    <div class="row g-3">

                        {{-- Category Name --}}
                        <div class="col-12">
                            <label for="edit_category_name_{{ $category->id }}"
                                   class="form-label fw-semibold">
                                Category Name <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   id="edit_category_name_{{ $category->id }}"
                                   class="form-control @if($isThisModal && $errors->has('name')) is-invalid @endif"
                                   value="{{ $isThisModal ? old('name', $category->name) : $category->name }}"
                                   maxlength="100"
                                   required>

                            @if($isThisModal)
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif

                            <small class="text-muted">
                                Category names must be unique and cannot exceed 100 characters.
                            </small>
                        </div>

                        {{-- Description --}}
                        <div class="col-12">
                            <label for="edit_category_description_{{ $category->id }}"
                                   class="form-label fw-semibold">
                                Description
                            </label>

                            <textarea name="description"
                                      id="edit_category_description_{{ $category->id }}"
                                      rows="4"
                                      class="form-control @if($isThisModal && $errors->has('description')) is-invalid @endif">{{ $isThisModal ? old('description', $category->description) : $category->description }}</textarea>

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
                        <i class="bi bi-save"></i> Save Changes
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>