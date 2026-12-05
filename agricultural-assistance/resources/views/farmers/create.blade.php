@extends('layouts.app')

@section('title', 'Register Walk-in Beneficiary')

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

        $storeRoute = match ($role) {
            'administrator' => 'admin.farmers.store',
            'chief' => 'chief.farmers.store',
            default => 'staff.farmers.store',
        };
    @endphp

    <div class="mb-4">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route($dashboardRoute) }}" class="btn back-to-dashboard">
                <i class="bi bi-arrow-left me-1"></i>Dashboard
            </a>

            <a href="{{ route($indexRoute) }}" class="btn btn-outline-success btn-sm">
                Farmer Management
            </a>
        </div>

        <h2 class="fw-bold mb-1">Register Walk-in Beneficiary</h2>
        <p class="text-muted mb-0">
            Record a beneficiary who receives agricultural assistance without creating a system account.
        </p>
    </div>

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

    <form method="POST" action="{{ route($storeRoute) }}">

        @csrf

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
                            class="form-control @error('first_name') is-invalid @enderror"
                            value="{{ old('first_name') }}" maxlength="100" required>
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="middle_name" class="form-label fw-semibold">
                            Middle Name
                        </label>
                        <input type="text" name="middle_name" id="middle_name"
                            class="form-control" value="{{ old('middle_name') }}" maxlength="100">
                    </div>

                    <div class="col-md-4">
                        <label for="last_name" class="form-label fw-semibold">
                            Last Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="last_name" id="last_name"
                            class="form-control @error('last_name') is-invalid @enderror"
                            value="{{ old('last_name') }}" maxlength="100" required>
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="suffix" class="form-label fw-semibold">Suffix</label>
                        <select name="suffix" id="suffix" class="form-select">
                            <option value="">None</option>
                            @foreach(['Jr.', 'Sr.', 'II', 'III', 'IV'] as $suffix)
                                <option value="{{ $suffix }}" @selected(old('suffix') === $suffix)>
                                    {{ $suffix }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="sex" class="form-label fw-semibold">Sex</label>
                        <select name="sex" id="sex" class="form-select">
                            <option value="">Select Sex</option>
                            <option value="Male" @selected(old('sex') === 'Male')>Male</option>
                            <option value="Female" @selected(old('sex') === 'Female')>Female</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="birth_date" class="form-label fw-semibold">Birth Date</label>
                        <input type="date" name="birth_date" id="birth_date"
                            class="form-control" value="{{ old('birth_date') }}"
                            max="{{ date('Y-m-d') }}">
                    </div>

                    <div class="col-md-6">
                        <label for="contact_number" class="form-label fw-semibold">
                            Contact Number
                        </label>
                        <input type="text" name="contact_number" id="contact_number"
                            class="form-control @error('contact_number') is-invalid @enderror"
                            value="{{ old('contact_number') }}"
                            maxlength="11" inputmode="numeric" pattern="09[0-9]{9}"
                            placeholder="e.g. 09171234567">

                        @error('contact_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" id="email"
                            class="form-control" value="{{ old('email') }}" maxlength="255">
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
                        <label for="barangay" class="form-label fw-semibold">Barangay</label>
                        <input type="text" name="barangay" id="barangay"
                            class="form-control" value="{{ old('barangay') }}"
                            maxlength="100">
                    </div>

                    <div class="col-md-6">
                        <label for="address" class="form-label fw-semibold">
                            Complete Address
                        </label>
                        <input type="text" name="address" id="address"
                            class="form-control" value="{{ old('address') }}"
                            maxlength="255" placeholder="Street, sitio, or purok">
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
                            class="form-control" value="{{ old('farm_location') }}"
                            maxlength="255">
                    </div>

                    <div class="col-md-3">
                        <label for="farm_area" class="form-label fw-semibold">
                            Farm Area
                        </label>
                        <input type="number" name="farm_area" id="farm_area"
                            class="form-control" value="{{ old('farm_area') }}"
                            min="0" max="99999999.99" step="0.01">
                    </div>

                    <div class="col-md-3">
                        <label for="farm_area_unit" class="form-label fw-semibold">
                            Area Unit
                        </label>
                        <select name="farm_area_unit" id="farm_area_unit" class="form-select">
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
                        <label for="farm_type" class="form-label fw-semibold">
                            Farm Type
                        </label>
                        <input type="text" name="farm_type" id="farm_type"
                            class="form-control" value="{{ old('farm_type') }}"
                            maxlength="100" placeholder="e.g. Rice, Vegetable, Fruit">
                    </div>

                </div>
            </div>
        </div>

        {{-- Registration Information --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Registration Information</h6>

                <div class="mb-3">
                    <label for="rsbsa_number" class="form-label fw-semibold">
                        RSBSA Number
                    </label>

                    <input type="text"
                        name="rsbsa_number"
                        id="rsbsa_number"
                        class="form-control @error('rsbsa_number') is-invalid @enderror"
                        value="{{ old('rsbsa_number') }}"
                        maxlength="50"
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
        </div>

        {{-- Form Actions --}}
        <div class="d-flex flex-wrap justify-content-end gap-2 mb-4">
            <a href="{{ route($indexRoute) }}"
                class="btn btn-outline-secondary px-4">
                Cancel
            </a>

            <button type="submit" class="btn btn-success px-4">
                Register Beneficiary
            </button>
        </div>

    </form>
</div>
@endsection
