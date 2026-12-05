@php
    $modalUser = Auth::user();
    $modalFarmer = $modalUser->role === 'farmer'
        ? $modalUser->farmer
        : null;
@endphp

<div class="modal fade"
     id="myProfileModal"
     tabindex="-1"
     aria-labelledby="myProfileModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">

            <div class="modal-header text-white" style="background-color: #245c36;">
                <h5 class="modal-title" id="myProfileModalLabel">
                    <i class="bi bi-person-circle me-2"></i>
                    {{ __('messages.my_profile') }}
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">

                {{-- Profile Photo --}}
                <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 mb-4">

                    @if ($modalUser->profile_photo_path)
                        <img
                            src="{{ asset('storage/' . $modalUser->profile_photo_path) }}"
                            alt="Profile Photo"
                            class="rounded-circle border"
                            style="width: 100px; height: 100px; object-fit: cover;"
                        >
                    @else
                        <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center"
                             style="width: 100px; height: 100px;">
                            <i class="bi bi-person-fill text-secondary" style="font-size: 3.5rem;"></i>
                        </div>
                    @endif

                    <div class="flex-grow-1">
                        <h6 class="mb-1">{{ __('messages.profile_photo') }}</h6>
                        <p class="text-muted small mb-2">
                            JPG, JPEG, or PNG. Maximum size: 2 MB.
                        </p>

                        <form method="POST"
                              action="{{ route('profile.photo.update') }}"
                              enctype="multipart/form-data"
                              class="d-flex flex-wrap gap-2 align-items-start">
                            @csrf
                            <input type="hidden" name="_modal" value="my-profile">

                            <input
                                type="file"
                                name="profile_photo"
                                class="form-control form-control-sm"
                                accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                required
                                style="max-width: 280px;"
                            >

                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="bi bi-upload me-1"></i> Upload
                            </button>
                        </form>

                        @if ($modalUser->profile_photo_path)
                            <form method="POST"
                                  action="{{ route('profile.photo.delete') }}"
                                  class="mt-2">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn standard-danger-button btn-sm"
                                        data-confirm="Are you sure you want to remove your profile photo?"
                                        data-confirm-button="Yes, Remove Photo"
                                        data-confirm-class="btn-danger">
                                    <i class="bi bi-trash me-1"></i> Remove Photo
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <hr>
                @if ($errors->any() && old('_modal') === 'my-profile')
                    <div class="alert alert-danger">
                        <strong>{{ __('messages.please_correct_errors') }}</strong>

                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Profile Information --}}
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="_modal" value="my-profile">

                    @if ($modalUser->role === 'farmer' && $modalFarmer)

                        <div class="alert alert-info">
                            Your registered name and birth date are protected identity
                            information. Contact the Lipa City Agriculture Office
                            if these details need correction.
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('messages.full_name') }}</label>
                                <input type="text"
                                       class="form-control"
                                       value="{{ $modalFarmer->full_name }}"
                                       readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">{{ __('messages.birth_date') }}</label>
                                <input type="text"
                                       class="form-control"
                                       value="{{ $modalFarmer->birth_date?->format('F d, Y') ?? 'Not provided' }}"
                                       readonly>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="modal_email" class="form-label">{{ __('messages.email_address') }}</label>
                                <input type="email"
                                       name="email"
                                       id="modal_email"
                                       class="form-control"
                                       value="{{ old('email', $modalUser->email) }}"
                                       maxlength="255"
                                       required>
                                <small class="text-muted">{{ __('messages.changing_email_verification') }}</small>
                            </div>

                            <div class="col-md-6">
                                <label for="modal_contact_number" class="form-label">{{ __('messages.contact_number') }}</label>
                                <input type="text"
                                       name="contact_number"
                                       id="modal_contact_number"
                                       class="form-control"
                                       value="{{ old('contact_number', $modalFarmer->contact_number) }}"
                                       placeholder="09XXXXXXXXX"
                                       maxlength="11">
                            </div>

                            <div class="col-md-6">
                                <label for="modal_barangay" class="form-label">Barangay</label>
                                <input type="text"
                                       name="barangay"
                                       id="modal_barangay"
                                       class="form-control"
                                       value="{{ old('barangay', $modalFarmer->barangay) }}"
                                       maxlength="100">
                            </div>

                            <div class="col-md-6">
                                <label for="modal_address" class="form-label">{{ __('messages.complete_address') }}</label>
                                <input type="text"
                                       name="address"
                                       id="modal_address"
                                       class="form-control"
                                       value="{{ old('address', $modalFarmer->address) }}"
                                       maxlength="255">
                            </div>

                            <div class="col-md-6">
                                <label for="modal_farm_location" class="form-label">{{ __('messages.farm_location') }}</label>
                                <input type="text"
                                       name="farm_location"
                                       id="modal_farm_location"
                                       class="form-control"
                                       value="{{ old('farm_location', $modalFarmer->farm_location) }}"
                                       maxlength="255">
                            </div>

                            <div class="col-md-3">
                                <label for="modal_farm_area" class="form-label">{{ __('messages.farm_area') }}</label>
                                <input type="number"
                                       name="farm_area"
                                       id="modal_farm_area"
                                       class="form-control"
                                       value="{{ old('farm_area', $modalFarmer->farm_area) }}"
                                       min="0"
                                       step="0.01">
                            </div>

                            <div class="col-md-3">
                                <label for="modal_farm_area_unit" class="form-label">{{ __('messages.area_unit') }}</label>
                                <input type="text"
                                       name="farm_area_unit"
                                       id="modal_farm_area_unit"
                                       class="form-control"
                                       value="{{ old('farm_area_unit', $modalFarmer->farm_area_unit) }}"
                                       maxlength="30"
                                       placeholder="e.g. hectares">
                            </div>

                            <div class="col-md-6">
                                <label for="modal_farm_type" class="form-label">{{ __('messages.farm_type') }}</label>
                                <input type="text"
                                       name="farm_type"
                                       id="modal_farm_type"
                                       class="form-control"
                                       value="{{ old('farm_type', $modalFarmer->farm_type) }}"
                                       maxlength="100">
                            </div>

                            <div class="col-md-6">
                                <label for="modal_rsbsa_number" class="form-label">RSBSA Number</label>
                                <input type="text"
                                       name="rsbsa_number"
                                       id="modal_rsbsa_number"
                                       class="form-control"
                                       value="{{ old('rsbsa_number', $modalFarmer->rsbsa_number) }}"
                                       maxlength="50">
                                <small class="text-muted">{{ __('messages.optional_unique_rsbsa') }}</small>
                            </div>
                        </div>

                    @else

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="modal_name" class="form-label">Full Name</label>
                                <input type="text"
                                       name="name"
                                       id="modal_name"
                                       class="form-control"
                                       value="{{ old('name', $modalUser->name) }}"
                                       maxlength="255"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label for="modal_staff_email" class="form-label">Email Address</label>
                                <input type="email"
                                       name="email"
                                       id="modal_staff_email"
                                       class="form-control"
                                       value="{{ old('email', $modalUser->email) }}"
                                       maxlength="255"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label for="modal_phone" class="form-label">Contact Number</label>
                                <input type="text"
                                       name="phone"
                                       id="modal_phone"
                                       class="form-control"
                                       value="{{ old('phone', $modalUser->phone) }}"
                                       maxlength="30">
                            </div>
                        </div>

                    @endif

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button"
                                class="btn btn-outline-secondary"
                                data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save me-1"></i> Save Changes
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
