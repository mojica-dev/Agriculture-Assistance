
@extends('layouts.app')

@section('content')
<div class="mb-4">
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('admin.dashboard') }}"
           class="btn back-to-dashboard">
            <i class="bi bi-arrow-left me-1"></i>Dashboard
        </a>

        <a href="{{ route('admin.users.index') }}"
           class="btn btn-outline-success btn-sm">
            User Management
        </a>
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

    {{-- Create User Form --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4 p-lg-5">

            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <h5 class="fw-bold mb-3">Personal Information</h5>
                <p class="text-muted small mb-4">Enter the user's basic contact details.</p>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            placeholder="Enter full name"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="example@email.com"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">Phone Number</label>
                        <input
                            type="text"
                            name="phone"
                            id="phone"
                            class="form-control"
                            value="{{ old('phone') }}"
                            placeholder="Enter contact number"
                            maxlength="30"
                        >
                    </div>

                </div>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Account Details</h5>
                <p class="text-muted small mb-4">Assign the appropriate role and account status.</p>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label for="role" class="form-label fw-semibold">User Role <span class="text-danger">*</span></label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="">Select a role</option>
                            <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Office Staff</option>
                            <option value="chief" {{ old('role') === 'chief' ? 'selected' : '' }}>Chief / Office Head</option>
                            <option value="administrator" {{ old('role') === 'administrator' ? 'selected' : '' }}>Administrator</option>
                        </select>
                        <div class="form-text">Farmer accounts are registered through Farmer Management.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label fw-semibold">Account Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="At least 8 characters"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="form-control"
                            placeholder="Re-enter password"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                </div>

                <div class="alert alert-light border small">
                    <strong>Security reminder:</strong> Passwords are automatically hashed before being stored in the database.
                </div>

                {{-- Form Buttons --}}
                <div class="d-flex flex-wrap gap-2 justify-content-end mt-4">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary px-4">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-success px-4">
                        Create User Account
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
