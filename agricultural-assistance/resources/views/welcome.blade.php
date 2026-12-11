@extends('layouts.app')

@section('title', __('messages.home'))

@push('styles')
<style>
    .home-hero {
        position: relative;
        display: flex;
        align-items: center;
        min-height: clamp(480px, 68vh, 680px);
        overflow: hidden;
        isolation: isolate;
        border-radius: 12px;
        background-image: url("{{ asset('images/greenhouse-nursery.png') }}");
        background-position: center center;
        background-repeat: no-repeat;
        background-size: cover;
    }

    .home-hero::before {
        position: absolute;
        z-index: 0;
        content: "";
        inset: 0;
        background: linear-gradient(
            90deg,
            rgba(14, 39, 23, 0.76) 0%,
            rgba(14, 39, 23, 0.62) 55%,
            rgba(14, 39, 23, 0.42) 100%
        );
    }

    .home-hero-content {
        position: relative;
        z-index: 1;
        width: min(100%, 820px);
        margin: 0 auto;
        padding: 64px 32px;
        text-align: center;
    }

    .home-hero h1 {
        color: #ffffff;
        font-size: clamp(2rem, 4vw, 3.25rem);
        line-height: 1.15;
        text-wrap: balance;
    }

    .home-hero h2 {
        color: #e5f0e7;
        line-height: 1.4;
        text-wrap: balance;
    }

    .home-hero-description {
        max-width: 720px;
        margin-right: auto;
        margin-left: auto;
        color: rgba(255, 255, 255, 0.94);
        line-height: 1.7;
    }

    .home-hero .btn-success {
        border-color: #245c36;
        background-color: #245c36;
    }

    .home-hero .btn-success:hover,
    .home-hero .btn-success:focus-visible {
        border-color: #1b482a;
        background-color: #1b482a;
    }

    .home-hero .btn-outline-success {
        border-color: #ffffff;
        color: #ffffff;
    }

    .home-hero .btn-outline-success:hover,
    .home-hero .btn-outline-success:focus-visible {
        border-color: #ffffff;
        background-color: #ffffff;
        color: #245c36;
    }

    @media (max-width: 991.98px) {
        .home-hero {
            min-height: 560px;
            background-position: 48% center;
        }

        .home-hero::before {
            background: rgba(14, 39, 23, 0.66);
        }
    }

    @media (max-width: 575.98px) {
        .home-hero {
            min-height: 590px;
            background-position: 47% center;
            border-radius: 10px;
        }

        .home-hero-content {
            padding: 48px 20px;
        }

        .home-hero h1 {
            font-size: clamp(1.9rem, 8vw, 2.45rem);
        }

        .home-hero h2 {
            font-size: 1.2rem;
        }

        .home-hero-description {
            font-size: 1rem;
        }

        .home-hero-actions {
            flex-direction: column;
            align-items: stretch;
            gap: 12px !important;
        }

        .home-hero-actions .btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<section class="home-hero">
    <div class="home-hero-content">

        <h1 class="fw-bold mb-3">
            {{ __('messages.home_title') }}
        </h1>

        <h2 class="h4 mb-4">
            {{ __('messages.home_subtitle') }}
        </h2>

        <p class="lead home-hero-description mb-4">
            {{ __('messages.home_description') }}
        </p>

        <div class="home-hero-actions d-flex justify-content-center gap-3 flex-wrap">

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
</section>
@endsection
