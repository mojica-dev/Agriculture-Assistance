<div class="modal fade" id="createUserModal" tabindex="-1"
     aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <input type="hidden" name="_modal" value="create-user">

                <div class="modal-header bg-success text-white">
                    <div>
                        <h5 class="modal-title fw-bold" id="createUserModalLabel">
                            <i class="bi bi-person-plus me-2"></i>Add New User
                        </h5>
                        <small>Create a new system account.</small>
                    </div>
                    <button type="button" class="btn-close btn-close-white"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">

                    <h6 class="fw-bold mb-1">Personal Information</h6>
                    <p class="text-muted small mb-3">
                        Enter the user's basic contact details.
                    </p>

                    <div class="row g-3 mb-4">

                        <div class="col-md-6">
                            <label for="createUserName" class="form-label fw-semibold">
                                Full Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" id="createUserName"
                                   class="form-control @if(old('_modal') === 'create-user' && $errors->has('name')) is-invalid @endif"
                                   value="{{ old('_modal') === 'create-user' ? old('name') : '' }}"
                                   placeholder="Enter full name" maxlength="255" required>
                            @if(old('_modal') === 'create-user')
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="createUserEmail" class="form-label fw-semibold">
                                Email Address <span class="text-danger">*</span>
                            </label>
                            <input type="email" name="email" id="createUserEmail"
                                   class="form-control @if(old('_modal') === 'create-user' && $errors->has('email')) is-invalid @endif"
                                   value="{{ old('_modal') === 'create-user' ? old('email') : '' }}"
                                   placeholder="example@email.com" maxlength="255" required>
                            @if(old('_modal') === 'create-user')
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="createUserPhone" class="form-label fw-semibold">
                                Phone Number
                            </label>
                            <input type="text" name="phone" id="createUserPhone"
                                   class="form-control @if(old('_modal') === 'create-user' && $errors->has('phone')) is-invalid @endif"
                                   value="{{ old('_modal') === 'create-user' ? old('phone') : '' }}"
                                   placeholder="Enter contact number" maxlength="30">
                            @if(old('_modal') === 'create-user')
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                    </div>

                    <hr class="my-4">

                    <h6 class="fw-bold mb-1">Account Details</h6>
                    <p class="text-muted small mb-3">
                        Assign the appropriate role and account status.
                    </p>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="createUserRole" class="form-label fw-semibold">
                                User Role <span class="text-danger">*</span>
                            </label>
                            <select name="role" id="createUserRole"
                                    class="form-select @if(old('_modal') === 'create-user' && $errors->has('role')) is-invalid @endif"
                                    required>
                                <option value="">Select a role</option>
                                <option value="staff" @selected(old('_modal') === 'create-user' && old('role') === 'staff')>Office Staff</option>
                                <option value="chief" @selected(old('_modal') === 'create-user' && old('role') === 'chief')>Chief / Office Head</option>
                                <option value="administrator" @selected(old('_modal') === 'create-user' && old('role') === 'administrator')>Administrator</option>
                            </select>
                            <div class="form-text">
                                Farmer accounts are registered through Farmer Management.
                            </div>
                            @if(old('_modal') === 'create-user')
                                @error('role')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="createUserStatus" class="form-label fw-semibold">
                                Account Status <span class="text-danger">*</span>
                            </label>
                            <select name="status" id="createUserStatus"
                                    class="form-select @if(old('_modal') === 'create-user' && $errors->has('status')) is-invalid @endif"
                                    required>
                                <option value="active" @selected(old('_modal') !== 'create-user' || old('status', 'active') === 'active')>Active</option>
                                <option value="inactive" @selected(old('_modal') === 'create-user' && old('status') === 'inactive')>Inactive</option>
                            </select>
                            @if(old('_modal') === 'create-user')
                                @error('status')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="createUserPassword" class="form-label fw-semibold">
                                Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" name="password" id="createUserPassword"
                                   class="form-control @if(old('_modal') === 'create-user' && $errors->has('password')) is-invalid @endif"
                                   placeholder="At least 8 characters" minlength="8"
                                   autocomplete="new-password" required>
                            @if(old('_modal') === 'create-user')
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="createUserPasswordConfirmation" class="form-label fw-semibold">
                                Confirm Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" name="password_confirmation"
                                   id="createUserPasswordConfirmation"
                                   class="form-control"
                                   placeholder="Re-enter password" minlength="8"
                                   autocomplete="new-password" required>
                        </div>

                    </div>

                    <div class="alert alert-light border small mt-4 mb-0">
                        <strong>Security reminder:</strong>
                        Passwords are automatically hashed before being stored in the database.
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-person-plus me-1"></i>Create User Account
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
