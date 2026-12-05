<div class="modal fade"
     id="editUserModal{{ $user->id }}"
     tabindex="-1"
     aria-labelledby="editUserModalLabel{{ $user->id }}"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <form action="{{ route($updateRoute, $user) }}" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="_modal" value="edit-user-{{ $user->id }}">

                <div class="modal-header bg-warning">
                    <div>
                        <h5 class="modal-title fw-bold"
                            id="editUserModalLabel{{ $user->id }}">
                            <i class="bi bi-pencil-square me-2"></i>Edit User Account
                        </h5>
                        <small>Update account information and access settings.</small>
                    </div>

                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">

                    <h6 class="fw-bold mb-1">Personal Information</h6>
                    <p class="text-muted small mb-3">
                        Update the user's basic contact details.
                    </p>

                    <div class="row g-3 mb-4">

                        <div class="col-md-6">
                            <label for="editUserName{{ $user->id }}"
                                   class="form-label fw-semibold">
                                Full Name <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="name"
                                   id="editUserName{{ $user->id }}"
                                   class="form-control @if(old('_modal') === 'edit-user-'.$user->id && $errors->has('name')) is-invalid @endif"
                                   value="{{ old('_modal') === 'edit-user-'.$user->id ? old('name') : $user->name }}"
                                   maxlength="255" required>

                            @if(old('_modal') === 'edit-user-'.$user->id)
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="editUserEmail{{ $user->id }}"
                                   class="form-label fw-semibold">
                                Email Address <span class="text-danger">*</span>
                            </label>

                            <input type="email" name="email"
                                   id="editUserEmail{{ $user->id }}"
                                   class="form-control @if(old('_modal') === 'edit-user-'.$user->id && $errors->has('email')) is-invalid @endif"
                                   value="{{ old('_modal') === 'edit-user-'.$user->id ? old('email') : $user->email }}"
                                   maxlength="255" required>

                            @if(old('_modal') === 'edit-user-'.$user->id)
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="editUserPhone{{ $user->id }}"
                                   class="form-label fw-semibold">
                                Phone Number
                            </label>

                            <input type="text" name="phone"
                                   id="editUserPhone{{ $user->id }}"
                                   class="form-control @if(old('_modal') === 'edit-user-'.$user->id && $errors->has('phone')) is-invalid @endif"
                                   value="{{ old('_modal') === 'edit-user-'.$user->id ? old('phone') : $user->phone }}"
                                   maxlength="30">

                            @if(old('_modal') === 'edit-user-'.$user->id)
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                    </div>

                    <hr class="my-4">

                    <h6 class="fw-bold mb-1">Account Settings</h6>
                    <p class="text-muted small mb-3">
                        Manage the user's role and account status.
                    </p>

                    <div class="row g-3 mb-4">

                        <div class="col-md-6">
                            <label for="editUserRole{{ $user->id }}"
                                   class="form-label fw-semibold">
                                User Role <span class="text-danger">*</span>
                            </label>

                            <select name="role"
                                    id="editUserRole{{ $user->id }}"
                                    class="form-select @if(old('_modal') === 'edit-user-'.$user->id && $errors->has('role')) is-invalid @endif"
                                    required>

                                @foreach([
                                    'farmer' => 'Farmer',
                                    'staff' => 'Office Staff',
                                    'chief' => 'Chief / Office Head',
                                    'administrator' => 'Administrator'
                                ] as $roleValue => $roleLabel)

                                    <option value="{{ $roleValue }}"
                                        @selected(
                                            old('_modal') === 'edit-user-'.$user->id
                                                ? old('role') === $roleValue
                                                : $user->role === $roleValue
                                        )>
                                        {{ $roleLabel }}
                                    </option>

                                @endforeach
                            </select>

                            @if(old('_modal') === 'edit-user-'.$user->id)
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="editUserStatus{{ $user->id }}"
                                   class="form-label fw-semibold">
                                Account Status <span class="text-danger">*</span>
                            </label>

                            <select name="status"
                                    id="editUserStatus{{ $user->id }}"
                                    class="form-select @if(old('_modal') === 'edit-user-'.$user->id && $errors->has('status')) is-invalid @endif"
                                    required>

                                <option value="active"
                                    @selected(
                                        old('_modal') === 'edit-user-'.$user->id
                                            ? old('status') === 'active'
                                            : $user->status === 'active'
                                    )>
                                    Active
                                </option>

                                <option value="inactive"
                                    @selected(
                                        old('_modal') === 'edit-user-'.$user->id
                                            ? old('status') === 'inactive'
                                            : $user->status === 'inactive'
                                    )>
                                    Inactive
                                </option>
                            </select>

                            @if(old('_modal') === 'edit-user-'.$user->id)
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                    </div>

                    <hr class="my-4">

                    <h6 class="fw-bold mb-1">Change Password</h6>
                    <p class="text-muted small mb-3">
                        Leave both password fields blank if you do not want to change the current password.
                    </p>

                    <div class="row g-3 mb-4">

                        <div class="col-md-6">
                            <label for="editUserPassword{{ $user->id }}"
                                   class="form-label fw-semibold">
                                New Password
                            </label>

                            <input type="password" name="password"
                                   id="editUserPassword{{ $user->id }}"
                                   class="form-control @if(old('_modal') === 'edit-user-'.$user->id && $errors->has('password')) is-invalid @endif"
                                   placeholder="Enter new password"
                                   minlength="8"
                                   autocomplete="new-password">

                            @if(old('_modal') === 'edit-user-'.$user->id)
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="editUserPasswordConfirmation{{ $user->id }}"
                                   class="form-label fw-semibold">
                                Confirm New Password
                            </label>

                            <input type="password" name="password_confirmation"
                                   id="editUserPasswordConfirmation{{ $user->id }}"
                                   class="form-control"
                                   placeholder="Re-enter new password"
                                   minlength="8"
                                   autocomplete="new-password">
                        </div>

                    </div>

                    <div class="alert alert-light border small mb-0">
                        <strong>Security reminder:</strong>
                        Any new password will be automatically hashed before being stored.
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i>Save Changes
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
