@extends('layouts.app')

@section('title', __('messages.home'))

@section('content')
<div class="row align-items-center py-5">
    <div class="col-lg-8 mx-auto text-center">

        <h1 class="display-5 fw-bold mb-3">
            {{ __('messages.home_title') }}
        </h1>

        <h2 class="h4 text-success mb-4">
            {{ __('messages.home_subtitle') }}
        </h2>

        <p class="lead text-muted mb-4">
            {{ __('messages.home_description') }}
        </p>

        <div class="d-flex justify-content-center gap-3 flex-wrap">

            @guest
                <a href="{{ route('login') }}" class="btn btn-success btn-lg">
                    {{ __('messages.login') }}
                </a>

                <a href="{{ route('register') }}" class="btn btn-outline-success btn-lg">
                    {{ __('messages.farmer_registration') }}
                </a>
            @else
                <a href="{{ route('dashboard') }}" class="btn btn-success btn-lg">
                    {{ __('messages.go_dashboard') }}
                </a>
            @endguest

        </div>

    </div>
</div>
@endsection
