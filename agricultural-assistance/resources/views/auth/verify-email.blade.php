@extends('layouts.app')

@section('title', 'Verify Email Address')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">

        <div class="card">
            <div class="card-body p-4 p-md-5">

                <h2 class="text-center mb-3">
                    Verify Your Email Address
                </h2>

                <p class="text-center text-muted mb-4">
                    Thank you for registering. Before accessing your Farmer account,
                    please verify your email address using the link we sent to your email.
                </p>

                @if (session('status') === 'verification-link-sent')
                    <div class="alert alert-success">
                        A new verification link has been sent to your email address.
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

                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf

                    <button type="submit" class="btn btn-success btn-lg w-100">
                        Resend Verification Email
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf

                    <button
                        type="submit"
                        class="btn btn-outline-secondary w-100"
                        data-confirm="Are you sure you want to log out?"
                        data-confirm-button="Yes, Log Out"
                        data-confirm-class="btn-danger"
                    >
                        Log Out
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
