@extends('layouts.app')

@section('title', __('messages.available_programs'))

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">{{ __('messages.available_programs') }}</h2>
        <p class="text-muted mb-0">
            {{ __('messages.programs_description') }}
        </p>
    </div>

    @forelse ($programs as $program)
        <div class="card shadow-sm mb-3">
            <div class="card-body p-4">

                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <h4 class="fw-bold mb-1">{{ $program->name }}</h4>
                        <small class="text-muted">
                            {{ __('messages.program_code') }}: {{ $program->program_code }}
                        </small>
                    </div>

                    <span class="badge bg-success">
                        {{ __('messages.published') }}
                    </span>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold">{{ __('messages.program_description') }}</h6>

                    <p class="text-muted mb-0">
                        {{ $program->description ?: __('messages.no_description') }}
                    </p>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold">{{ __('messages.eligibility_requirements') }}</h6>

                    <p class="text-muted mb-0">
                        {{ $program->eligibility_requirements ?: __('messages.no_eligibility') }}
                    </p>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-2">
                        <small class="text-muted">{{ __('messages.start_date') }}</small>
                        <div class="fw-semibold">
                            {{ $program->start_date?->format('F d, Y') ?? __('messages.not_specified') }}
                        </div>
                    </div>

                    <div class="col-md-6 mb-2">
                        <small class="text-muted">{{ __('messages.end_date') }}</small>
                        <div class="fw-semibold">
                            {{ $program->end_date?->format('F d, Y') ?? __('messages.not_specified') }}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    @empty
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <h5 class="fw-bold">{{ __('messages.no_programs') }}</h5>
                <p class="text-muted mb-0">
                    {{ __('messages.no_programs_description') }}
                </p>
            </div>
        </div>
    @endforelse

    <div class="mt-4">
        {{ $programs->links() }}
    </div>

</div>
@endsection
