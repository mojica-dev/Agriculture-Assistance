@extends('layouts.app')

@section('title', __('messages.change_password'))

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="mb-1">{{ __('messages.change_password') }}</h2>
        <p class="text-muted mb-0">
            Update your account password to help keep your account secure.
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Password Information</h5>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-lg-7">

                    <form method="POST" action="{{ route('password.change.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">
                                Current Password
                            </label>

                            <input
                                type="password"
                                name="current_password"
                                id="current_password"
                                class="form-control @error('current_password') is-invalid @enderror"
                                autocomplete="current-password"
                                required
                            >

                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                New Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >

                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="text-muted">
                                Your new password must contain at least 8 characters.
                            </small>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">
                                Confirm New Password
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('profile.edit') }}"
                               class="btn btn-outline-secondary">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-shield-lock me-1"></i>
                                Update Password
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

</div>
@endsection
