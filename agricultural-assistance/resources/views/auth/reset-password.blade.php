@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">

        <div class="card">
            <div class="card-body p-4 p-md-5">

                <h2 class="text-center mb-2">
                    Reset Your Password
                </h2>

                <p class="text-center text-muted mb-4">
                    Enter your new password below.
                </p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.store') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Email Address
                        </label>

                        <input type="email" name="email" id="email"
                               class="form-control form-control-lg"
                               value="{{ old('email', $email) }}" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            New Password
                        </label>

                        <input type="password" name="password" id="password"
                               class="form-control form-control-lg" required>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">
                            Confirm New Password
                        </label>

                        <input type="password" name="password_confirmation"
                               id="password_confirmation"
                               class="form-control form-control-lg" required>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100">
                        Reset Password
                    </button>
                </form>

                <p class="text-center mt-4 mb-0">
                    <a href="{{ route('login') }}">
                        Back to Login
                    </a>
                </p>

            </div>
        </div>
    </div>
</div>
@endsection
