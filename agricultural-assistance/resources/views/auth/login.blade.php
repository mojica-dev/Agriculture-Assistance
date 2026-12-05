@extends('layouts.app')

@section('title', __('messages.login'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">

        <div class="card shadow-sm">
            <div class="card-body p-4 p-md-5">

                <h2 class="text-center fw-bold mb-2">
                    {{ __('messages.welcome_back') }}
                </h2>

                <p class="text-center text-muted mb-4">
                    {{ __('messages.login_description') }}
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

                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            {{ __('messages.email_address') }}
                        </label>

                        <input type="email"
                               name="email"
                               id="email"
                               class="form-control form-control-lg"
                               value="{{ old('email') }}"
                               required
                               autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            {{ __('messages.password') }}
                        </label>

                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control form-control-lg"
                               required>
                    </div>

                    <div class="text-end mb-3">
                        <a href="{{ route('password.request') }}" class="text-success">
                            {{ __('messages.forgot_password') }}
                        </a>
                    </div>

                    <div class="form-check mb-4">
                        <input type="checkbox"
                               name="remember"
                               id="remember"
                               class="form-check-input"
                               value="1">

                        <label for="remember" class="form-check-label">
                            {{ __('messages.remember_me') }}
                        </label>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100">
                        {{ __('messages.login') }}
                    </button>
                </form>

                <p class="text-center mt-4 mb-0">
                    {{ __('messages.no_account') }}
                    <a href="{{ route('register') }}">
                        {{ __('messages.register_as_farmer') }}
                    </a>
                </p>

            </div>
        </div>

    </div>
</div>
@endsection
