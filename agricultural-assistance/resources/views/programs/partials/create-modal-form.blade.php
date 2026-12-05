<form method="POST" action="{{ route($storeRoute) }}">
    @csrf

    <input type="hidden" name="_modal" value="create-program">

    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">

        <h6 class="fw-bold mb-3">Program Information</h6>

        <div class="row g-3">

            {{-- Program Name --}}
            <div class="col-12">
                <label for="create_program_name" class="form-label fw-semibold">
                    Program Name <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="name"
                       id="create_program_name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('_modal') === 'create-program' ? old('name') : '' }}"
                       placeholder="Enter the agricultural program name"
                       maxlength="255"
                       required>

                @if(old('_modal') === 'create-program')
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- Description --}}
            <div class="col-12">
                <label for="create_program_description" class="form-label fw-semibold">
                    Program Description
                </label>

                <textarea name="description"
                          id="create_program_description"
                          rows="4"
                          class="form-control @if(old('_modal') === 'create-program' && $errors->has('description')) is-invalid @endif"
                          placeholder="Describe the agricultural assistance program...">{{ old('_modal') === 'create-program' ? old('description') : '' }}</textarea>

                @if(old('_modal') === 'create-program')
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- Eligibility Requirements --}}
            <div class="col-12">
                <label for="create_program_eligibility" class="form-label fw-semibold">
                    Eligibility Requirements
                </label>

                <textarea name="eligibility_requirements"
                          id="create_program_eligibility"
                          rows="4"
                          class="form-control @if(old('_modal') === 'create-program' && $errors->has('eligibility_requirements')) is-invalid @endif"
                          placeholder="Specify the qualifications and requirements for applicants...">{{ old('_modal') === 'create-program' ? old('eligibility_requirements') : '' }}</textarea>

                @if(old('_modal') === 'create-program')
                    @error('eligibility_requirements')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- Start Date --}}
            <div class="col-md-6">
                <label for="create_program_start_date" class="form-label fw-semibold">
                    Start Date
                </label>

                <input type="date"
                       name="start_date"
                       id="create_program_start_date"
                       class="form-control @if(old('_modal') === 'create-program' && $errors->has('start_date')) is-invalid @endif"
                       value="{{ old('_modal') === 'create-program' ? old('start_date') : '' }}">

                @if(old('_modal') === 'create-program')
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- End Date --}}
            <div class="col-md-6">
                <label for="create_program_end_date" class="form-label fw-semibold">
                    End Date
                </label>

                <input type="date"
                       name="end_date"
                       id="create_program_end_date"
                       class="form-control @if(old('_modal') === 'create-program' && $errors->has('end_date')) is-invalid @endif"
                       value="{{ old('_modal') === 'create-program' ? old('end_date') : '' }}">

                @if(old('_modal') === 'create-program')
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            {{-- Program Status --}}
            <div class="col-md-6">
                <label for="create_program_status" class="form-label fw-semibold">
                    Program Status <span class="text-danger">*</span>
                </label>

                <select name="status"
                        id="create_program_status"
                        class="form-select @if(old('_modal') === 'create-program' && $errors->has('status')) is-invalid @endif"
                        required>

                    <option value="draft"
                        @selected(old('_modal') === 'create-program' ? old('status', 'draft') === 'draft' : true)>
                        Draft
                    </option>

                    <option value="published"
                        @selected(old('_modal') === 'create-program' && old('status') === 'published')>
                        Published
                    </option>

                    <option value="closed"
                        @selected(old('_modal') === 'create-program' && old('status') === 'closed')>
                        Closed
                    </option>
                </select>

                @if(old('_modal') === 'create-program')
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif

                <small class="text-muted">
                    Draft programs are not publicly available.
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
            <i class="bi bi-save"></i> Save Program
        </button>
    </div>
</form>
