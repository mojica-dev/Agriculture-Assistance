<form method="POST" action="{{ route($storeRoute) }}">
    @csrf

    <input type="hidden" name="_modal" value="create-farmer">

    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">

        {{-- Personal Information --}}
        <h6 class="fw-bold mb-3">Personal Information</h6>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label for="create_first_name" class="form-label fw-semibold">
                    First Name <span class="text-danger">*</span>
                </label>
                <input type="text" name="first_name" id="create_first_name"
                    class="form-control @error('first_name') is-invalid @enderror"
                    value="{{ old('first_name') }}" maxlength="100" required>
                @error('first_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="create_middle_name" class="form-label fw-semibold">Middle Name</label>
                <input type="text" name="middle_name" id="create_middle_name"
                    class="form-control" value="{{ old('middle_name') }}" maxlength="100">
            </div>

            <div class="col-md-4">
                <label for="create_last_name" class="form-label fw-semibold">
                    Last Name <span class="text-danger">*</span>
                </label>
                <input type="text" name="last_name" id="create_last_name"
                    class="form-control @error('last_name') is-invalid @enderror"
                    value="{{ old('last_name') }}" maxlength="100" required>
                @error('last_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="create_suffix" class="form-label fw-semibold">Suffix</label>
                <select name="suffix" id="create_suffix" class="form-select">
                    <option value="">None</option>
                    @foreach(['Jr.', 'Sr.', 'II', 'III', 'IV'] as $suffix)
                        <option value="{{ $suffix }}" @selected(old('suffix') === $suffix)>
                            {{ $suffix }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label for="create_sex" class="form-label fw-semibold">Sex</label>
                <select name="sex" id="create_sex" class="form-select">
                    <option value="">Select Sex</option>
                    <option value="Male" @selected(old('sex') === 'Male')>Male</option>
                    <option value="Female" @selected(old('sex') === 'Female')>Female</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="create_birth_date" class="form-label fw-semibold">Birth Date</label>
                <input type="date" name="birth_date" id="create_birth_date"
                    class="form-control" value="{{ old('birth_date') }}"
                    max="{{ date('Y-m-d') }}">
            </div>

            <div class="col-md-6">
                <label for="create_contact_number" class="form-label fw-semibold">
                    Contact Number
                </label>
                <input type="text" name="contact_number" id="create_contact_number"
                    class="form-control @error('contact_number') is-invalid @enderror"
                    value="{{ old('contact_number') }}" maxlength="11"
                    inputmode="numeric" pattern="09[0-9]{9}"
                    placeholder="e.g. 09171234567">
                @error('contact_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="create_email" class="form-label fw-semibold">Email Address</label>
                <input type="email" name="email" id="create_email"
                    class="form-control" value="{{ old('email') }}" maxlength="255">
            </div>
        </div>

        <hr>

        {{-- Address Information --}}
        <h6 class="fw-bold mb-3">Address Information</h6>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="create_barangay" class="form-label fw-semibold">Barangay</label>
                <input type="text" name="barangay" id="create_barangay"
                    class="form-control" value="{{ old('barangay') }}" maxlength="100">
            </div>

            <div class="col-md-6">
                <label for="create_address" class="form-label fw-semibold">Complete Address</label>
                <input type="text" name="address" id="create_address"
                    class="form-control" value="{{ old('address') }}"
                    maxlength="255" placeholder="Street, sitio, or purok">
            </div>
        </div>

        <hr>

        {{-- Farm Information --}}
        <h6 class="fw-bold mb-3">Farm Information</h6>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="create_farm_location" class="form-label fw-semibold">
                    Farm Location
                </label>
                <input type="text" name="farm_location" id="create_farm_location"
                    class="form-control" value="{{ old('farm_location') }}" maxlength="255">
            </div>

            <div class="col-md-3">
                <label for="create_farm_area" class="form-label fw-semibold">Farm Area</label>
                <input type="number" name="farm_area" id="create_farm_area"
                    class="form-control" value="{{ old('farm_area') }}"
                    min="0" max="99999999.99" step="0.01">
            </div>

            <div class="col-md-3">
                <label for="create_farm_area_unit" class="form-label fw-semibold">Area Unit</label>
                <select name="farm_area_unit" id="create_farm_area_unit" class="form-select">
                    <option value="">Select Unit</option>
                    <option value="hectares" @selected(old('farm_area_unit') === 'hectares')>
                        Hectares
                    </option>
                    <option value="square meters" @selected(old('farm_area_unit') === 'square meters')>
                        Square meters
                    </option>
                    <option value="acres" @selected(old('farm_area_unit') === 'acres')>
                        Acres
                    </option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="create_farm_type" class="form-label fw-semibold">Farm Type</label>
                <input type="text" name="farm_type" id="create_farm_type"
                    class="form-control" value="{{ old('farm_type') }}"
                    maxlength="100" placeholder="e.g. Rice, Vegetable, Fruit">
            </div>
        </div>

        <hr>

        {{-- Registration Information --}}
        <h6 class="fw-bold mb-3">Registration Information</h6>

        <div class="mb-3">
            <label for="create_rsbsa_number" class="form-label fw-semibold">
                RSBSA Number
            </label>
            <input type="text" name="rsbsa_number" id="create_rsbsa_number"
                class="form-control @error('rsbsa_number') is-invalid @enderror"
                value="{{ old('rsbsa_number') }}" maxlength="50"
                placeholder="Enter RSBSA number (if available)">
            @error('rsbsa_number')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted">
                Optional. Leave blank if the beneficiary does not have an RSBSA number.
            </small>
        </div>

        <div class="alert alert-info mb-0">
            <strong>Walk-in Beneficiary</strong>
            <p class="mb-0 mt-1">
                The system will automatically generate a unique farmer code.
                This registration will not create a login account.
            </p>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
            Cancel
        </button>

        <button type="submit" class="btn btn-success">
            Register Beneficiary
        </button>
    </div>
</form>
