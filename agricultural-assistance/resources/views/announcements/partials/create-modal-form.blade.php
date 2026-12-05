<div class="modal fade"
     id="createAnnouncementModal"
     tabindex="-1"
     aria-labelledby="createAnnouncementModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="createAnnouncementModalLabel">
                    <i class="bi bi-megaphone me-2"></i>Add Announcement
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <form method="POST"
                  action="{{ route($storeRoute) }}"
                  enctype="multipart/form-data">

                @csrf

                <input type="hidden" name="_modal" value="create-announcement">

                <div class="modal-body">

                    <h6 class="fw-bold mb-3">Announcement Information</h6>

                    {{-- Title --}}
                    <div class="mb-3">
                        <label for="create_announcement_title" class="form-label fw-semibold">
                            Announcement Title <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               id="create_announcement_title"
                               class="form-control @if(old('_modal') === 'create-announcement' && $errors->has('title')) is-invalid @endif"
                               maxlength="200"
                               value="{{ old('_modal') === 'create-announcement' ? old('title') : '' }}"
                               placeholder="Enter announcement title"
                               required>

                        @if(old('_modal') === 'create-announcement')
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>

                    {{-- Content --}}
                    <div class="mb-3">
                        <label for="create_announcement_content" class="form-label fw-semibold">
                            Announcement Content <span class="text-danger">*</span>
                        </label>

                        <textarea name="content"
                                  id="create_announcement_content"
                                  rows="7"
                                  class="form-control @if(old('_modal') === 'create-announcement' && $errors->has('content')) is-invalid @endif"
                                  placeholder="Write the announcement details here..."
                                  required>{{ old('_modal') === 'create-announcement' ? old('content') : '' }}</textarea>

                        @if(old('_modal') === 'create-announcement')
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>

                    {{-- Image --}}
                    <div class="mb-3">
                        <label for="create_announcement_image" class="form-label fw-semibold">
                            Announcement Image
                        </label>

                        <input type="file"
                               name="image"
                               id="create_announcement_image"
                               class="form-control @if(old('_modal') === 'create-announcement' && $errors->has('image')) is-invalid @endif"
                               accept=".jpg,.jpeg,.png,.webp">

                        <small class="text-muted">
                            Optional. Accepted formats: JPG, JPEG, PNG, and WEBP.
                            Maximum file size: 2 MB.
                        </small>

                        @if(old('_modal') === 'create-announcement')
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label for="create_announcement_status" class="form-label fw-semibold">
                            Announcement Status <span class="text-danger">*</span>
                        </label>

                        <select name="status"
                                id="create_announcement_status"
                                class="form-select @if(old('_modal') === 'create-announcement' && $errors->has('status')) is-invalid @endif"
                                required>

                            <option value="draft"
                                {{ (old('_modal') === 'create-announcement' ? old('status', 'draft') : 'draft') === 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                            <option value="published"
                                {{ old('_modal') === 'create-announcement' && old('status') === 'published' ? 'selected' : '' }}>
                                Published
                            </option>

                            <option value="archived"
                                {{ old('_modal') === 'create-announcement' && old('status') === 'archived' ? 'selected' : '' }}>
                                Archived
                            </option>
                        </select>

                        <small class="text-muted">
                            Only published announcements will appear on the public announcements page.
                        </small>

                        @if(old('_modal') === 'create-announcement')
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Save Announcement
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>