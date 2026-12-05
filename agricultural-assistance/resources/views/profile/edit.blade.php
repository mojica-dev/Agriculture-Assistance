@extends('layouts.app')

@section('title', __('messages.my_profile'))

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">{{ __('messages.my_profile') }}</h2>
            <p class="text-muted mb-0">Manage your account and profile information.</p>
        </div>
    </div>

    {{-- Profile Photo --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Profile Photo</h5>
        </div>

        <div class="card-body">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-4">

                <div>
                    @if ($user->profile_photo_path)
                        <img
                            src="{{ asset('storage/' . $user->profile_photo_path) }}"
                            alt="Profile Photo"
                            class="rounded-circle border"
                            style="width: 120px; height: 120px; object-fit: cover;"
                        >
                    @else
                        <div
                            class="rounded-circle bg-light border d-flex align-items-center justify-content-center"
                            style="width: 120px; height: 120px;"
                        >
                            <i class="bi bi-person-fill text-secondary" style="font-size: 4rem;"></i>
                        </div>
                    @endif
                </div>

                <div class="flex-grow-1">
                    <p class="text-muted mb-3">
                        Upload a JPG, JPEG, or PNG image. Maximum file size: 2 MB.
                        Your profile photo is separate from your identity verification information.
                    </p>

                    <form
                        method="POST"
                        action="{{ route('profile.photo.update') }}"
                        enctype="multipart/form-data"
                    >
                        @csrf

                        <div class="mb-3">
                            <input
                                type="file"
                                name="profile_photo"
                                class="form-control @error('profile_photo') is-invalid @enderror"
                                accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                required
                            >

                            @error('profile_photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="bi bi-upload me-1"></i> Upload Photo
                        </button>
                    </form>

                    @if ($user->profile_photo_path)
                        <form
                            method="POST"
                            action="{{ route('profile.photo.delete') }}"
                            class="d-inline-block mt-2"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn standard-danger-button btn-sm"
                                data-confirm="Are you sure you want to remove your profile photo?"
                                data-confirm-button="Yes, Remove Photo"
                                data-confirm-class="btn-danger"
                            >
                                <i class="bi bi-trash me-1"></i> Remove Photo
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Account Information --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Account Information</h5>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                @if ($user->role === 'farmer')
                    <div class="alert alert-info">
                        Your registered name and birth date are protected identity
                        information. Contact the Lipa City Agriculture Office if
                        these details need correction.
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input
                                type="text"
                                class="form-control"
                                value="{{ $user->farmer->full_name }}"
                                readonly
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Birth Date</label>
                            <input
                                type="text"
                                class="form-control"
                                value="{{ $user->farmer->birth_date?->format('F d, Y') ?? 'Not provided' }}"
                                readonly
                            >
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address</label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}"
                                maxlength="255"
                                required
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                Changing your email address requires verification.
                            </small>
                        </div>

                        <div class="col-md-6">
                            <label for="contact_number" class="form-label">Contact Number</label>
                            <input
                                type="text"
                                name="contact_number"
                                id="contact_number"
                                class="form-control @error('contact_number') is-invalid @enderror"
                                value="{{ old('contact_number', $user->farmer->contact_number) }}"
                                placeholder="09XXXXXXXXX"
                                maxlength="11"
                            >
                            @error('contact_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="barangay" class="form-label">Barangay</label>
                            <input
                                type="text"
                                name="barangay"
                                id="barangay"
                                class="form-control @error('barangay') is-invalid @enderror"
                                value="{{ old('barangay', $user->farmer->barangay) }}"
                                maxlength="100"
                            >
                            @error('barangay')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="address" class="form-label">Complete Address</label>
                            <input
                                type="text"
                                name="address"
                                id="address"
                                class="form-control @error('address') is-invalid @enderror"
                                value="{{ old('address', $user->farmer->address) }}"
                                maxlength="255"
                            >
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="farm_location" class="form-label">Farm Location</label>
                            <input
                                type="text"
                                name="farm_location"
                                id="farm_location"
                                class="form-control @error('farm_location') is-invalid @enderror"
                                value="{{ old('farm_location', $user->farmer->farm_location) }}"
                                maxlength="255"
                            >
                            @error('farm_location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="farm_area" class="form-label">Farm Area</label>
                            <input
                                type="number"
                                name="farm_area"
                                id="farm_area"
                                step="0.01"
                                min="0"
                                class="form-control @error('farm_area') is-invalid @enderror"
                                value="{{ old('farm_area', $user->farmer->farm_area) }}"
                            >
                            @error('farm_area')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="farm_area_unit" class="form-label">Area Unit</label>
                            <input
                                type="text"
                                name="farm_area_unit"
                                id="farm_area_unit"
                                class="form-control @error('farm_area_unit') is-invalid @enderror"
                                value="{{ old('farm_area_unit', $user->farmer->farm_area_unit) }}"
                                maxlength="30"
                                placeholder="e.g. hectares"
                            >
                            @error('farm_area_unit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="farm_type" class="form-label">Farm Type</label>
                            <input
                                type="text"
                                name="farm_type"
                                id="farm_type"
                                class="form-control @error('farm_type') is-invalid @enderror"
                                value="{{ old('farm_type', $user->farmer->farm_type) }}"
                                maxlength="100"
                            >
                            @error('farm_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="rsbsa_number" class="form-label">RSBSA Number</label>
                            <input
                                type="text"
                                name="rsbsa_number"
                                id="rsbsa_number"
                                class="form-control @error('rsbsa_number') is-invalid @enderror"
                                value="{{ old('rsbsa_number', $user->farmer->rsbsa_number) }}"
                                maxlength="50"
                            >
                            @error('rsbsa_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Optional. Must be unique if provided.</small>
                        </div>
                    </div>

                @else
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name</label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}"
                                maxlength="255"
                                required
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address</label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}"
                                maxlength="255"
                                required
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Contact Number</label>
                            <input
                                type="text"
                                name="phone"
                                id="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone', $user->phone) }}"
                                maxlength="30"
                            >
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                @endif

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
