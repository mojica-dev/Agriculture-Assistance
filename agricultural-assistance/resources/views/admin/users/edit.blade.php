
@extends('layouts.app')

@section('title', 'Edit User Account')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header and Navigation --}}
    <div class="mb-4">

        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('admin.dashboard') }}"
               class="btn back-to-dashboard">
                <i class="bi bi-arrow-left me-1"></i>Dashboard
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="btn btn-outline-success btn-sm px-3">
                User Management
            </a>
        </div>

        <h2 class="fw-bold mt-3 mb-1">Edit User Account</h2>

        <p class="text-muted mb-0">
            Update the user's account information and access settings.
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

    {{-- Edit User Form --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4 p-lg-5">

            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Personal Information --}}
                <h5 class="fw-bold mb-3">Personal Information</h5>

                <p class="text-muted small mb-4">
                    Update the user's basic contact details.
                </p>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">
                            Full Name <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control"
                            value="{{ old('name', $user->name) }}"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">
                            Email Address <span class="text-danger">*</span>
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            value="{{ old('email', $user->email) }}"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">
                            Phone Number
                        </label>

                        <input
                            type="text"
                            name="phone"
                            id="phone"
                            class="form-control"
                            value="{{ old('phone', $user->phone) }}"
                            maxlength="30"
                        >
                    </div>

                </div>

                <hr class="my-4">

                {{-- Account Settings --}}
                <h5 class="fw-bold mb-3">Account Settings</h5>

                <p class="text-muted small mb-4">
                    Manage the user's role and account status.
                </p>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label for="role" class="form-label fw-semibold">
                            User Role <span class="text-danger">*</span>
                        </label>

                        <select name="role" id="role" class="form-select" required>
                            <option value="farmer" {{ old('role', $user->role) === 'farmer' ? 'selected' : '' }}>
                                Farmer
                            </option>

                            <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>
                                Office Staff
                            </option>

                            <option value="chief" {{ old('role', $user->role) === 'chief' ? 'selected' : '' }}>
                                Chief / Office Head
                            </option>

                            <option value="administrator" {{ old('role', $user->role) === 'administrator' ? 'selected' : '' }}>
                                Administrator
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label fw-semibold">
                            Account Status <span class="text-danger">*</span>
                        </label>

                        <select name="status" id="status" class="form-select" required>
                            <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                </div>

                <hr class="my-4">

                {{-- Change Password --}}
                <h5 class="fw-bold mb-2">Change Password</h5>

                <p class="text-muted small mb-4">
                    Leave both password fields blank if you do not want to change the current password.
                </p>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold">
                            New Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Enter new password"
                            minlength="8"
                            autocomplete="new-password"
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label fw-semibold">
                            Confirm New Password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="form-control"
                            placeholder="Re-enter new password"
                            minlength="8"
                            autocomplete="new-password"
                        >
                    </div>

                </div>

                {{-- Security Reminder --}}
                <div class="alert alert-light border small">
                    <strong>Security reminder:</strong>
                    Any new password will be automatically hashed before being stored.
                </div>

                {{-- Form Buttons --}}
                <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">

                    <a href="{{ route('admin.users.index') }}"
                       class="btn btn-outline-secondary px-4">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-success px-4">
                        Save Changes
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>
@endsection
