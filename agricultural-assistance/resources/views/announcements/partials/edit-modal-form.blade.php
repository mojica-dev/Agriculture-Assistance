@php
    $modalKey = 'edit-announcement-' . $announcement->id;
    $isThisModal = old('_modal') === $modalKey;
@endphp

<div class="modal fade"
     id="editAnnouncementModal{{ $announcement->id }}"
     tabindex="-1"
     aria-labelledby="editAnnouncementModalLabel{{ $announcement->id }}"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold"
                    id="editAnnouncementModalLabel{{ $announcement->id }}">
                    <i class="bi bi-pencil-square me-2"></i>Edit Announcement
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <form method="POST"
                  action="{{ route($updateRoute, $announcement) }}"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <input type="hidden"
                       name="_modal"
                       value="{{ $modalKey }}">

                <div class="modal-body">

                    <h6 class="fw-bold mb-3">Announcement Information</h6>

                    {{-- Title --}}
                    <div class="mb-3">
                        <label for="edit_announcement_title_{{ $announcement->id }}"
                               class="form-label fw-semibold">
                            Announcement Title <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               id="edit_announcement_title_{{ $announcement->id }}"
                               class="form-control @if($isThisModal && $errors->has('title')) is-invalid @endif"
                               maxlength="200"
                               value="{{ $isThisModal ? old('title', $announcement->title) : $announcement->title }}"
                               required>

                        @if($isThisModal)
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>

                    {{-- Content --}}
                    <div class="mb-3">
                        <label for="edit_announcement_content_{{ $announcement->id }}"
                               class="form-label fw-semibold">
                            Announcement Content <span class="text-danger">*</span>
                        </label>

                        <textarea name="content"
                                  id="edit_announcement_content_{{ $announcement->id }}"
                                  rows="7"
                                  class="form-control @if($isThisModal && $errors->has('content')) is-invalid @endif"
                                  required>{{ $isThisModal ? old('content', $announcement->content) : $announcement->content }}</textarea>

                        @if($isThisModal)
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>

                    {{-- Current Image --}}
                    @if($announcement->image_path)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Current Announcement Image
                            </label>

                            <div>
                                <img src="{{ asset('storage/' . $announcement->image_path) }}"
                                     alt="Current Announcement Image"
                                     class="img-fluid rounded border"
                                     style="max-height: 250px;">
                            </div>
                        </div>
                    @endif

                    {{-- Replacement Image --}}
                    <div class="mb-3">
                        <label for="edit_announcement_image_{{ $announcement->id }}"
                               class="form-label fw-semibold">
                            Replace Announcement Image
                        </label>

                        <input type="file"
                               name="image"
                               id="edit_announcement_image_{{ $announcement->id }}"
                               class="form-control @if($isThisModal && $errors->has('image')) is-invalid @endif"
                               accept=".jpg,.jpeg,.png,.webp">

                        <small class="text-muted">
                            Optional. Leave empty to keep the current image.
                            Accepted formats: JPG, JPEG, PNG, and WEBP.
                            Maximum file size: 2 MB.
                        </small>

                        @if($isThisModal)
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label for="edit_announcement_status_{{ $announcement->id }}"
                               class="form-label fw-semibold">
                            Announcement Status <span class="text-danger">*</span>
                        </label>

                        <select name="status"
                                id="edit_announcement_status_{{ $announcement->id }}"
                                class="form-select @if($isThisModal && $errors->has('status')) is-invalid @endif"
                                required>

                            <option value="draft"
                                {{ ($isThisModal ? old('status', $announcement->status) : $announcement->status) === 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                            <option value="published"
                                {{ ($isThisModal ? old('status', $announcement->status) : $announcement->status) === 'published' ? 'selected' : '' }}>
                                Published
                            </option>

                            <option value="archived"
                                {{ ($isThisModal ? old('status', $announcement->status) : $announcement->status) === 'archived' ? 'selected' : '' }}>
                                Archived
                            </option>
                        </select>

                        <small class="text-muted">
                            Only published announcements will appear on the public announcements page.
                        </small>

                        @if($isThisModal)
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
                        <i class="bi bi-save"></i> Update Announcement
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>