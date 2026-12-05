<div class="modal fade"
     id="changePasswordModal"
     tabindex="-1"
     aria-labelledby="changePasswordModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header text-white" style="background-color: #245c36;">
                <h5 class="modal-title" id="changePasswordModalLabel">
                    <i class="bi bi-shield-lock me-2"></i>
                    Change Password
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">

                <p class="text-muted mb-4">
                    Enter your current password and choose a new password
                    to secure your account.
                </p>
                @if ($errors->has('current_password') || $errors->has('password'))
                    <div class="alert alert-danger">
                        <strong>Please correct the following:</strong>

                        <ul class="mb-0 mt-2">
                            @foreach ($errors->get('current_password') as $error)
                                <li>{{ $error }}</li>
                            @endforeach

                            @foreach ($errors->get('password') as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif                


                <form method="POST" action="{{ route('password.change.update') }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_modal" value="change-password">

                    <div class="mb-3">
                        <label for="modal_current_password" class="form-label">
                            Current Password
                        </label>

                        <input
                            type="password"
                            name="current_password"
                            id="modal_current_password"
                            class="form-control"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="modal_new_password" class="form-label">
                            New Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="modal_new_password"
                            class="form-control"
                            autocomplete="new-password"
                            minlength="8"
                            required
                        >

                        <small class="text-muted">
                            Minimum of 8 characters.
                        </small>
                    </div>

                    <div class="mb-4">
                        <label for="modal_password_confirmation" class="form-label">
                            Confirm New Password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            id="modal_password_confirmation"
                            class="form-control"
                            autocomplete="new-password"
                            minlength="8"
                            required
                        >
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button"
                                class="btn btn-outline-secondary"
                                data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i>
                            Update Password
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
