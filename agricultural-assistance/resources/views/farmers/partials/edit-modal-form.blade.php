<form method="POST" action="{{ route($updateRoute, $farmer) }}">
    @csrf
    @method('PUT')

    <input type="hidden" name="_modal" value="edit-farmer-{{ $farmer->id }}">

    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">

        {{-- Record Information --}}
        <h6 class="fw-bold mb-3">Record Information</h6>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Farmer Code</label>
                <input type="text" class="form-control"
                    value="{{ $farmer->farmer_code }}" readonly>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Registration Type</label>
                <input type="text" class="form-control"
                    value="{{ $farmer->registration_type === 'registered' ? 'Registered Farmer' : 'Walk-in Beneficiary' }}"
                    readonly>
            </div>

            <div class="col-md-4">
                <label for="edit_status_{{ $farmer->id }}" class="form-label fw-semibold">
                    Account Status <span class="text-danger">*</span>
                </label>
                <select name="status" id="edit_status_{{ $farmer->id }}"
                    class="form-select @error('status') is-invalid @enderror" required>
                    <option value="active"
                        @selected(old('status', $farmer->status) === 'active')>
                        Active
                    </option>
                    <option value="inactive"
                        @selected(old('status', $farmer->status) === 'inactive')>
                        Inactive
                    </option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                @if($farmer->user_id)
                    <div class="alert alert-info mb-0">
                        This farmer is linked to a registered system account.
                        Changing the email address will also update the login email
                        and require the farmer to verify the new address.
                        Other changes will update the farmer profile only.
                    </div>
                @else
                    <div class="alert alert-secondary mb-0">
                        This record belongs to a walk-in beneficiary and has no login account.
                    </div>
                @endif
            </div>
        </div>

        <hr>

        {{-- Personal Information --}}
        <h6 class="fw-bold mb-3">Personal Information</h6>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label for="edit_first_name_{{ $farmer->id }}" class="form-label fw-semibold">
                    First Name <span class="text-danger">*</span>
                </label>
                <input type="text" name="first_name"
                    id="edit_first_name_{{ $farmer->id }}"
                    class="form-control @error('first_name') is-invalid @enderror"
                    maxlength="100" required
                    value="{{ old('first_name', $farmer->first_name) }}">
                @error('first_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="edit_middle_name_{{ $farmer->id }}"
                    class="form-label fw-semibold">Middle Name</label>
                <input type="text" name="middle_name"
                    id="edit_middle_name_{{ $farmer->id }}"
                    class="form-control" maxlength="100"
                    value="{{ old('middle_name', $farmer->middle_name) }}">
            </div>

            <div class="col-md-4">
                <label for="edit_last_name_{{ $farmer->id }}" class="form-label fw-semibold">
                    Last Name <span class="text-danger">*</span>
                </label>
                <input type="text" name="last_name"
                    id="edit_last_name_{{ $farmer->id }}"
                    class="form-control @error('last_name') is-invalid @enderror"
                    maxlength="100" required
                    value="{{ old('last_name', $farmer->last_name) }}">
                @error('last_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="edit_suffix_{{ $farmer->id }}"
                    class="form-label fw-semibold">Suffix</label>
                <select name="suffix" id="edit_suffix_{{ $farmer->id }}" class="form-select">
                    <option value="">None</option>
                    @foreach(['Jr.', 'Sr.', 'II', 'III', 'IV'] as $suffix)
                        <option value="{{ $suffix }}"
                            @selected(old('suffix', $farmer->suffix) === $suffix)>
                            {{ $suffix }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label for="edit_sex_{{ $farmer->id }}" class="form-label fw-semibold">Sex</label>
                <select name="sex" id="edit_sex_{{ $farmer->id }}" class="form-select">
                    <option value="">Select Sex</option>
                    <option value="Male"
                        @selected(old('sex', $farmer->sex) === 'Male')>Male</option>
                    <option value="Female"
                        @selected(old('sex', $farmer->sex) === 'Female')>Female</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="edit_birth_date_{{ $farmer->id }}"
                    class="form-label fw-semibold">Birth Date</label>
                <input type="date" name="birth_date"
                    id="edit_birth_date_{{ $farmer->id }}"
                    class="form-control"
                    value="{{ old('birth_date', $farmer->birth_date?->format('Y-m-d')) }}"
                    max="{{ date('Y-m-d') }}">
            </div>

            <div class="col-md-6">
                <label for="edit_contact_number_{{ $farmer->id }}"
                    class="form-label fw-semibold">Contact Number</label>
                <input type="text" name="contact_number"
                    id="edit_contact_number_{{ $farmer->id }}"
                    class="form-control @error('contact_number') is-invalid @enderror"
                    maxlength="11" inputmode="numeric" pattern="09[0-9]{9}"
                    placeholder="e.g. 09171234567"
                    value="{{ old('contact_number', $farmer->contact_number) }}">
                @error('contact_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="edit_email_{{ $farmer->id }}" class="form-label fw-semibold">
                    Email Address
                    @if($farmer->user_id)
                        <span class="text-danger">*</span>
                    @endif
                </label>
                <input type="email" name="email"
                    id="edit_email_{{ $farmer->id }}"
                    class="form-control @error('email') is-invalid @enderror"
                    maxlength="255"
                    value="{{ old('email', $farmer->email) }}"
                    @if($farmer->user_id) required @endif>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @if(!$farmer->user_id)
                    <small class="text-muted">
                        Optional for walk-in beneficiaries.
                    </small>
                @endif
            </div>
        </div>

        <hr>

        {{-- Address Information --}}
        <h6 class="fw-bold mb-3">Address Information</h6>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="edit_barangay_{{ $farmer->id }}"
                    class="form-label fw-semibold">Barangay</label>
                <input type="text" name="barangay"
                    id="edit_barangay_{{ $farmer->id }}"
                    class="form-control" maxlength="100"
                    value="{{ old('barangay', $farmer->barangay) }}">
            </div>

            <div class="col-md-6">
                <label for="edit_address_{{ $farmer->id }}"
                    class="form-label fw-semibold">Complete Address</label>
                <input type="text" name="address"
                    id="edit_address_{{ $farmer->id }}"
                    class="form-control" maxlength="255"
                    value="{{ old('address', $farmer->address) }}">
            </div>
        </div>

        <hr>

        {{-- Farm Information --}}
        <h6 class="fw-bold mb-3">Farm Information</h6>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="edit_farm_location_{{ $farmer->id }}"
                    class="form-label fw-semibold">Farm Location</label>
                <input type="text" name="farm_location"
                    id="edit_farm_location_{{ $farmer->id }}"
                    class="form-control" maxlength="255"
                    value="{{ old('farm_location', $farmer->farm_location) }}">
            </div>

            <div class="col-md-3">
                <label for="edit_farm_area_{{ $farmer->id }}"
                    class="form-label fw-semibold">Farm Area</label>
                <input type="number" name="farm_area"
                    id="edit_farm_area_{{ $farmer->id }}"
                    class="form-control" min="0" max="99999999.99" step="0.01"
                    value="{{ old('farm_area', $farmer->farm_area) }}">
            </div>

            <div class="col-md-3">
                <label for="edit_farm_area_unit_{{ $farmer->id }}"
                    class="form-label fw-semibold">Area Unit</label>
                <select name="farm_area_unit"
                    id="edit_farm_area_unit_{{ $farmer->id }}" class="form-select">
                    <option value="">Select Unit</option>
                    <option value="hectares"
                        @selected(old('farm_area_unit', $farmer->farm_area_unit) === 'hectares')>
                        Hectares
                    </option>
                    <option value="square meters"
                        @selected(old('farm_area_unit', $farmer->farm_area_unit) === 'square meters')>
                        Square meters
                    </option>
                    <option value="acres"
                        @selected(old('farm_area_unit', $farmer->farm_area_unit) === 'acres')>
                        Acres
                    </option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="edit_farm_type_{{ $farmer->id }}"
                    class="form-label fw-semibold">Farm Type</label>
                <input type="text" name="farm_type"
                    id="edit_farm_type_{{ $farmer->id }}"
                    class="form-control" maxlength="100"
                    value="{{ old('farm_type', $farmer->farm_type) }}"
                    placeholder="e.g. Rice, Vegetable, Fruit">
            </div>

            <div class="col-md-6">
                <label for="edit_rsbsa_number_{{ $farmer->id }}"
                    class="form-label fw-semibold">RSBSA Number</label>
                <input type="text" name="rsbsa_number"
                    id="edit_rsbsa_number_{{ $farmer->id }}"
                    class="form-control @error('rsbsa_number') is-invalid @enderror"
                    maxlength="50"
                    value="{{ old('rsbsa_number', $farmer->rsbsa_number) }}"
                    placeholder="Enter RSBSA number (if available)">
                @error('rsbsa_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">
                    Optional. Leave blank if the farmer or beneficiary does not have an RSBSA number.
                </small>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
            Cancel
        </button>

        <button type="submit" class="btn btn-success">
            Save Changes
        </button>
    </div>
</form>
