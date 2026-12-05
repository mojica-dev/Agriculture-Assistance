@extends('layouts.app')

@section('title', 'Create Agricultural Service')

@section('content')

@php
    $role = auth()->user()->role;

    $indexRoute = match ($role) {
        'administrator' => 'admin.services.index',
        'chief' => 'chief.services.index',
        default => 'staff.services.index',
    };

    $storeRoute = match ($role) {
        'administrator' => 'admin.services.store',
        'chief' => 'chief.services.store',
        default => 'staff.services.store',
    };
@endphp

<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Create Agricultural Service</h2>
            <p class="text-muted mb-0">
                Add a new agricultural service to the system.
            </p>
        </div>

        <a href="{{ route($indexRoute) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Services
        </a>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Service Form --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Service Information</h5>
        </div>

        <div class="card-body p-4">

            <form method="POST" action="{{ route($storeRoute) }}">

                @csrf

                <div class="row g-3">

                    {{-- Service Name --}}
                    <div class="col-12">
                        <label for="name" class="form-label fw-semibold">
                            Service Name <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="Enter the agricultural service name"
                               maxlength="150"
                               required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">
                            Service Description
                        </label>
                        <textarea name="description"
                                  id="description"
                                  rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Describe the agricultural service...">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Service Status --}}
                    <div class="col-md-6">
                        <label for="status" class="form-label fw-semibold">
                            Service Status <span class="text-danger">*</span>
                        </label>
                        <select name="status"
                                id="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required>
                            <option value="draft" @selected(old('status', 'draft') === 'draft')>
                                Draft
                            </option>
                            <option value="published" @selected(old('status') === 'published')>
                                Published
                            </option>
                            <option value="archived" @selected(old('status') === 'archived')>
                                Archived
                            </option>
                        </select>

                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Only published services are publicly available to farmers and guests.
                        </small>
                    </div>

                </div>

                {{-- Form Actions --}}
                <hr class="my-4">

                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route($indexRoute) }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Save Service
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
