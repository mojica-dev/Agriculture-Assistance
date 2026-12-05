@extends('layouts.app')

@section('title', __('messages.forgot_password'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">

        <div class="card">
            <div class="card-body p-4 p-md-5">

                <h2 class="text-center mb-2">
                    {{ __('messages.forgot_password_title') }}
                </h2>

                <p class="text-center text-muted mb-4">
                    {{ __('messages.forgot_password_description') }}
                </p>

                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="form-label">
                            {{ __('messages.email_address') }}
                        </label>

                        <input type="email" name="email" id="email"
                               class="form-control form-control-lg"
                               value="{{ old('email') }}" required autofocus>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100">
                        {{ __('messages.send_password_reset_link') }}
                    </button>
                </form>

                <p class="text-center mt-4 mb-0">
                    <a href="{{ route('login') }}">
                        {{ __('messages.back_to_login') }}
                    </a>
                </p>

            </div>
        </div>
    </div>
</div>
@endsection
