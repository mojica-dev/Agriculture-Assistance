@extends('layouts.app')

@section('title', 'Edit Farmer or Beneficiary')

@section('content')
<div class="container-fluid py-4">

    @php
        $role = auth()->user()->role;

        $dashboardRoute = match ($role) {
            'administrator' => 'admin.dashboard',
            'chief' => 'chief.dashboard',
            default => 'staff.dashboard',
        };

        $indexRoute = match ($role) {
            'administrator' => 'admin.farmers.index',
            'chief' => 'chief.farmers.index',
            default => 'staff.farmers.index',
        };

        $updateRoute = match ($role) {
            'administrator' => 'admin.farmers.update',
            'chief' => 'chief.farmers.update',
            default => 'staff.farmers.update',
        };
    @endphp

    {{-- Page Header --}}
    <div class="mb-4">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route($dashboardRoute) }}" class="btn back-to-dashboard">
                <i class="bi bi-arrow-left me-1"></i>Dashboard
            </a>

            <a href="{{ route($indexRoute) }}" class="btn btn-outline-success btn-sm">
                Farmer Management
            </a>
        </div>

        <h2 class="fw-bold mb-1">Edit Farmer or Beneficiary</h2>
        <p class="text-muted mb-0">
            Update the beneficiary's personal, contact, address, and farm information.
        </p>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route($updateRoute, $farmer) }}">

        @csrf
        @method('PUT')

        {{-- Record Information --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Record Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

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
                        <label for="status" class="form-label fw-semibold">
                            Account Status <span class="text-danger">*</span>
                        </label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="active" @selected(old('status', $farmer->status) === 'active')>
                                Active
                            </option>
                            <option value="inactive" @selected(old('status', $farmer->status) === 'inactive')>
                                Inactive
                            </option>
                        </select>
                    </div>

                    @if($farmer->user_id)
                        <div class="col-12">
                            <div class="alert alert-info mb-0">
                                This farmer is linked to a registered system account.
                                Changing the email address will also update the login email
                                and require the farmer to verify the new address.
                                Other changes will update the farmer profile only.
                            </div>
                        </div>
                    @else
                        <div class="col-12">
                            <div class="alert alert-secondary mb-0">
                                This record belongs to a walk-in beneficiary and has no login account.
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- Personal Information --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Personal Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label for="first_name" class="form-label fw-semibold">
                            First Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="first_name" id="first_name"
                            class="form-control" maxlength="100" required
                            value="{{ old('first_name', $farmer->first_name) }}">
                    </div>

                    <div class="col-md-4">
                        <label for="middle_name" class="form-label fw-semibold">
                            Middle Name
                        </label>
                        <input type="text" name="middle_name" id="middle_name"
                            class="form-control" maxlength="100"
                            value="{{ old('middle_name', $farmer->middle_name) }}">
                    </div>

                    <div class="col-md-4">
                        <label for="last_name" class="form-label fw-semibold">
                            Last Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="last_name" id="last_name"
                            class="form-control" maxlength="100" required
                            value="{{ old('last_name', $farmer->last_name) }}">
                    </div>

                    <div class="col-md-4">
                        <label for="suffix" class="form-label fw-semibold">Suffix</label>
                        <select name="suffix" id="suffix" class="form-select">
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
                        <label for="sex" class="form-label fw-semibold">Sex</label>
                        <select name="sex" id="sex" class="form-select">
                            <option value="">Select Sex</option>
                            <option value="Male"
                                @selected(old('sex', $farmer->sex) === 'Male')>Male</option>
                            <option value="Female"
                                @selected(old('sex', $farmer->sex) === 'Female')>Female</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="birth_date" class="form-label fw-semibold">
                            Birth Date
                        </label>
                        <input type="date" name="birth_date" id="birth_date"
                            class="form-control"
                            value="{{ old('birth_date', $farmer->birth_date?->format('Y-m-d')) }}"
                            max="{{ date('Y-m-d') }}">
                    </div>

                    <div class="col-md-6">
                        <label for="contact_number" class="form-label fw-semibold">
                            Contact Number
                        </label>
                        <input type="text" name="contact_number" id="contact_number"
                            class="form-control @error('contact_number') is-invalid @enderror"
                            maxlength="11" inputmode="numeric" pattern="09[0-9]{9}"
                            placeholder="e.g. 09171234567"
                            value="{{ old('contact_number', $farmer->contact_number) }}">

                        @error('contact_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">
                            Email Address
                            @if($farmer->user_id)
                                <span class="text-danger">*</span>
                            @endif
                        </label>

                        <input type="email" name="email" id="email"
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
            </div>
        </div>

        {{-- Address Information --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Address Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="barangay" class="form-label fw-semibold">
                            Barangay
                        </label>
                        <input type="text" name="barangay" id="barangay"
                            class="form-control" maxlength="100"
                            value="{{ old('barangay', $farmer->barangay) }}">
                    </div>

                    <div class="col-md-6">
                        <label for="address" class="form-label fw-semibold">
                            Complete Address
                        </label>
                        <input type="text" name="address" id="address"
                            class="form-control" maxlength="255"
                            value="{{ old('address', $farmer->address) }}">
                    </div>

                </div>
            </div>
        </div>

        {{-- Farm Information --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Farm Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="farm_location" class="form-label fw-semibold">
                            Farm Location
                        </label>
                        <input type="text" name="farm_location" id="farm_location"
                            class="form-control" maxlength="255"
                            value="{{ old('farm_location', $farmer->farm_location) }}">
                    </div>

                    <div class="col-md-3">
                        <label for="farm_area" class="form-label fw-semibold">
                            Farm Area
                        </label>
                        <input type="number" name="farm_area" id="farm_area"
                            class="form-control" min="0" max="99999999.99" step="0.01"
                            value="{{ old('farm_area', $farmer->farm_area) }}">
                    </div>

                    <div class="col-md-3">
                        <label for="farm_area_unit" class="form-label fw-semibold">
                            Area Unit
                        </label>
                        <select name="farm_area_unit" id="farm_area_unit" class="form-select">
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
                        <label for="farm_type" class="form-label fw-semibold">
                            Farm Type
                        </label>
                        <input type="text" name="farm_type" id="farm_type"
                            class="form-control" maxlength="100"
                            value="{{ old('farm_type', $farmer->farm_type) }}"
                            placeholder="e.g. Rice, Vegetable, Fruit">
                    </div>

                    <div class="col-md-6">
                        <label for="rsbsa_number" class="form-label fw-semibold">
                            RSBSA Number
                        </label>
                        <input type="text" name="rsbsa_number" id="rsbsa_number"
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
        </div>

        {{-- Form Actions --}}
        <div class="d-flex flex-wrap justify-content-end gap-2 mb-4">

            <a href="{{ route($indexRoute) }}"
                class="btn btn-outline-secondary px-4">
                Cancel
            </a>

            <button type="submit" class="btn btn-success px-4">
                Save Changes
            </button>

        </div>

    </form>
</div>
@endsection
