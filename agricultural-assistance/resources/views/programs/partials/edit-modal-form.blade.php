@php
    $modalKey = 'edit-program-' . $program->id;
    $isThisModal = old('_modal') === $modalKey;
@endphp

<form method="POST" action="{{ route($updateRoute, $program) }}">
    @csrf
    @method('PUT')

    <input type="hidden" name="_modal" value="{{ $modalKey }}">

    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">

        {{-- Record Information --}}
        <h6 class="fw-bold mb-3">Record Information</h6>

        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <label class="form-label fw-semibold">Program Code</label>
                <input type="text"
                       class="form-control bg-light"
                       value="{{ $program->program_code }}"
                       readonly>

                <small class="text-muted">
                    Automatically generated and cannot be changed.
                </small>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Created By</label>
                <input type="text"
                       class="form-control bg-light"
                       value="{{ $program->creator?->name ?? 'Unknown' }}"
                       readonly>
            </div>

        </div>

        <hr>

        {{-- Program Details --}}
        <h6 class="fw-bold mb-3">Program Details</h6>

        <div class="row g-3">

            {{-- Program Name --}}
            <div class="col-12">
                <label for="edit_program_name_{{ $program->id }}"
                       class="form-label fw-semibold">
                    Program Name <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="name"
                       id="edit_program_name_{{ $program->id }}"
                       class="form-control @if($isThisModal && $errors->has('name')) is-invalid @endif"
                       value="{{ $isThisModal ? old('name', $program->name) : $program->name }}"
                       maxlength="255"
                       required>

                @if($isThisModal)
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- Description --}}
            <div class="col-12">
                <label for="edit_program_description_{{ $program->id }}"
                       class="form-label fw-semibold">
                    Program Description
                </label>

                <textarea name="description"
                          id="edit_program_description_{{ $program->id }}"
                          rows="4"
                          class="form-control @if($isThisModal && $errors->has('description')) is-invalid @endif">{{ $isThisModal ? old('description', $program->description) : $program->description }}</textarea>

                @if($isThisModal)
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- Eligibility Requirements --}}
            <div class="col-12">
                <label for="edit_program_eligibility_{{ $program->id }}"
                       class="form-label fw-semibold">
                    Eligibility Requirements
                </label>

                <textarea name="eligibility_requirements"
                          id="edit_program_eligibility_{{ $program->id }}"
                          rows="4"
                          class="form-control @if($isThisModal && $errors->has('eligibility_requirements')) is-invalid @endif">{{ $isThisModal ? old('eligibility_requirements', $program->eligibility_requirements) : $program->eligibility_requirements }}</textarea>

                @if($isThisModal)
                    @error('eligibility_requirements')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- Start Date --}}
            <div class="col-md-6">
                <label for="edit_program_start_date_{{ $program->id }}"
                       class="form-label fw-semibold">
                    Start Date
                </label>

                <input type="date"
                       name="start_date"
                       id="edit_program_start_date_{{ $program->id }}"
                       class="form-control @if($isThisModal && $errors->has('start_date')) is-invalid @endif"
                       value="{{ $isThisModal ? old('start_date', $program->start_date?->format('Y-m-d')) : $program->start_date?->format('Y-m-d') }}">

                @if($isThisModal)
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- End Date --}}
            <div class="col-md-6">
                <label for="edit_program_end_date_{{ $program->id }}"
                       class="form-label fw-semibold">
                    End Date
                </label>

                <input type="date"
                       name="end_date"
                       id="edit_program_end_date_{{ $program->id }}"
                       class="form-control @if($isThisModal && $errors->has('end_date')) is-invalid @endif"
                       value="{{ $isThisModal ? old('end_date', $program->end_date?->format('Y-m-d')) : $program->end_date?->format('Y-m-d') }}">

                @if($isThisModal)
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- Program Status --}}
            <div class="col-md-6">
                <label for="edit_program_status_{{ $program->id }}"
                       class="form-label fw-semibold">
                    Program Status <span class="text-danger">*</span>
                </label>

                <select name="status"
                        id="edit_program_status_{{ $program->id }}"
                        class="form-select @if($isThisModal && $errors->has('status')) is-invalid @endif"
                        required>

                    <option value="draft"
                        @selected(($isThisModal ? old('status', $program->status) : $program->status) === 'draft')>
                        Draft
                    </option>

                    <option value="published"
                        @selected(($isThisModal ? old('status', $program->status) : $program->status) === 'published')>
                        Published
                    </option>

                    <option value="closed"
                        @selected(($isThisModal ? old('status', $program->status) : $program->status) === 'closed')>
                        Closed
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
