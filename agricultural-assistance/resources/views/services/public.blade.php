@extends('layouts.app')

@section('title', __('messages.available_services'))

@section('content')
<div class="container py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">{{ __('messages.available_services') }}</h2>
            <p class="text-muted mb-0">
                {{ __('messages.services_description') }}
            </p>
        </div>

        <a href="{{ auth()->check()
            ? match (auth()->user()->role) {
                'administrator' => route('admin.dashboard'),
                'chief' => route('chief.dashboard'),
                'staff' => route('staff.dashboard'),
                'farmer' => route('farmer.dashboard'),
                default => route('home'),
            }
            : route('home') }}"
           class="btn back-to-dashboard">
            <i class="bi bi-arrow-left me-1"></i>Dashboard
        </a>
    </div>

    @forelse ($services as $service)
        <div class="card shadow-sm mb-3">
            <div class="card-body p-4">

                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <h4 class="fw-bold mb-1">{{ $service->name }}</h4>
                    </div>

                    <span class="badge bg-success">
                        {{ __('messages.published') }}
                    </span>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold">{{ __('messages.service_description') }}</h6>

                    <p class="text-muted mb-0">
                        {{ $service->description ?: __('messages.no_description') }}
                    </p>
                </div>

            </div>
        </div>
    @empty
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <h5 class="fw-bold">{{ __('messages.no_services') }}</h5>
                <p class="text-muted mb-0">
                    {{ __('messages.no_services_description') }}
                </p>
            </div>
        </div>
    @endforelse

    <div class="mt-4">
        {{ $services->links() }}
    </div>

</div>
@endsection
