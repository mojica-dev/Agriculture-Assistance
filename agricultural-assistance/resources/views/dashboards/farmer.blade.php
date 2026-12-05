@extends('layouts.app')

@section('title', __('messages.farmer_dashboard'))

@push('styles')
    <style>
        .dashboard-heading {
            font-weight: 700;
            color: #243b2b;
        }

        .dashboard-subtitle {
            color: #6c757d;
        }

        .analytics-card {
            border: 0;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            height: 100%;
            min-height: 112px;
        }

        .analytics-card .card-body {
            padding: 1.25rem;
        }

        .metric-label {
            color: #6c757d;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .metric-value {
            color: #243b2b;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0;
        }

        .metric-icon {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 1.35rem;
            background: #eaf5ed;
            color: #198754;
        }

        .analytics-section {
            color: #243b2b;
            font-weight: 700;
        }

        .quick-action {
            text-decoration: none;
            color: inherit;
            display: block;
            height: 100%;
        }

        .quick-action:hover {
            color: inherit;
            transform: translateY(-2px);
        }

        .quick-action .card {
            transition: transform 0.2s ease;
        }
    </style>
@endpush

@section('content')
@php
    $isFilipino = app()->getLocale() === 'fil';
@endphp

<div class="container-fluid py-4">

    {{-- Dashboard Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="dashboard-heading mb-1">
                {{ __('messages.farmer_dashboard') }}
            </h2>

            <p class="dashboard-subtitle mb-0">
                {{ __('messages.welcome_farmer', ['name' => Auth::user()->name]) }}
            </p>
        </div>

        <span class="badge bg-success px-3 py-2 mt-2">
            {{ __('messages.farmer_account') }}
        </span>
    </div>

    {{-- Personal Overview --}}
    <div class="mb-4">
        <h5 class="analytics-section mb-3">
            {{ $isFilipino ? 'Pangkalahatang Kalagayan' : 'Personal Overview' }}
        </h5>

        <div class="row g-3">

            {{-- Assistance Requests --}}
            <div class="col-sm-6 col-xl-4">
                <div class="card analytics-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="metric-label">
                                    {{ __('messages.my_assistance_requests') }}
                                </p>

                                <h3 class="metric-value">
                                    {{ number_format($analytics['assistance_requests']['total']) }}
                                </h3>
                            </div>

                            <div class="metric-icon">
                                <i class="bi bi-clipboard-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Service Requests --}}
            <div class="col-sm-6 col-xl-4">
                <div class="card analytics-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="metric-label">
                                    {{ __('messages.my_service_requests') }}
                                </p>

                                <h3 class="metric-value">
                                    {{ number_format($analytics['service_requests']['total']) }}
                                </h3>
                            </div>

                            <div class="metric-icon">
                                <i class="bi bi-tools"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Released Distributions --}}
            <div class="col-sm-6 col-xl-4">
                <div class="card analytics-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="metric-label">
                                    {{ $isFilipino ? 'Natanggap na Tulong' : 'Released Distributions' }}
                                </p>

                                <h3 class="metric-value">
                                    {{ number_format($analytics['distributions']['total']) }}
                                </h3>
                            </div>

                            <div class="metric-icon">
                                <i class="bi bi-box-seam"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="mb-4">
        <h5 class="analytics-section mb-3">
            {{ $isFilipino ? 'Mga Mabilisang Aksyon' : 'Quick Actions' }}
        </h5>

        <div class="row g-3">

            {{-- Submit Assistance Request --}}
            <div class="col-md-4">
                <a href="{{ route('farmer.assistance-requests.create') }}"
                   class="quick-action">
                    <div class="card analytics-card">
                        <div class="card-body">
                            <div class="metric-icon mb-3">
                                <i class="bi bi-plus-circle"></i>
                            </div>

                            <h6 class="fw-bold">
                                {{ __('messages.submit_assistance_request') }}
                            </h6>

                            <p class="text-muted small mb-0">
                                {{ __('messages.farmer_dashboard_description') }}
                            </p>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Browse Agricultural Services --}}
            <div class="col-md-4">
                <a href="{{ route('services.public') }}"
                   class="quick-action">
                    <div class="card analytics-card">
                        <div class="card-body">
                            <div class="metric-icon mb-3">
                                <i class="bi bi-search"></i>
                            </div>

                            <h6 class="fw-bold">
                                {{ __('messages.available_services') }}
                            </h6>

                            <p class="text-muted small mb-0">
                                {{ __('messages.services_description') }}
                            </p>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Submit Service Request --}}
            <div class="col-md-4">
                <a href="{{ route('farmer.service-requests.create') }}"
                   class="quick-action">
                    <div class="card analytics-card">
                        <div class="card-body">
                            <div class="metric-icon mb-3">
                                <i class="bi bi-tools"></i>
                            </div>

                            <h6 class="fw-bold">
                                {{ __('messages.submit_service_request') }}
                            </h6>

                            <p class="text-muted small mb-0">
                                {{ __('messages.services_description') }}
                            </p>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>

</div>
@endsection