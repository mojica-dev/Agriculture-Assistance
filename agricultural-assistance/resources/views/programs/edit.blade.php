@extends('layouts.app')

@section('title', 'Edit Agricultural Program')

@section('content')

@php
    $role = auth()->user()->role;

    $indexRoute = match ($role) {
        'administrator' => 'admin.programs.index',
        'chief' => 'chief.programs.index',
        default => 'staff.programs.index',
    };

    $updateRoute = match ($role) {
        'administrator' => 'admin.programs.update',
        'chief' => 'chief.programs.update',
        default => 'staff.programs.update',
    };
@endphp

<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Edit Agricultural Program</h2>
            <p class="text-muted mb-0">
                Update the information and availability of this agricultural program.
            </p>
        </div>

        <a href="{{ route($indexRoute) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Programs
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

    {{-- Program Information --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Program Code</label>
                    <input type="text"
                           class="form-control bg-light"
                           value="{{ $program->program_code }}"
                           readonly>
                    <small class="text-muted">
                        The program code is automatically generated and cannot be changed.
                    </small>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Created By</label>
                    <input type="text"
                           class="form-control bg-light"
                           value="{{ $program->creator?->name ?? 'Unknown' }}"
                           readonly>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Form --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Program Details</h5>
        </div>

        <div class="card-body p-4">

            <form method="POST"
                  action="{{ route($updateRoute, $program) }}">

                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- Program Name --}}
                    <div class="col-12">
                        <label for="name" class="form-label fw-semibold">
                            Program Name <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $program->name) }}"
                               maxlength="255"
                               required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">
                            Program Description
                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="4"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $program->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Eligibility Requirements --}}
                    <div class="col-12">
                        <label for="eligibility_requirements" class="form-label fw-semibold">
                            Eligibility Requirements
                        </label>

                        <textarea name="eligibility_requirements"
                                  id="eligibility_requirements"
                                  rows="4"
                                  class="form-control @error('eligibility_requirements') is-invalid @enderror">{{ old('eligibility_requirements', $program->eligibility_requirements) }}</textarea>

                        @error('eligibility_requirements')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Start Date --}}
                    <div class="col-md-6">
                        <label for="start_date" class="form-label fw-semibold">
                            Start Date
                        </label>

                        <input type="date"
                               name="start_date"
                               id="start_date"
                               class="form-control @error('start_date') is-invalid @enderror"
                               value="{{ old('start_date', $program->start_date?->format('Y-m-d')) }}">

                        @error('start_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- End Date --}}
                    <div class="col-md-6">
                        <label for="end_date" class="form-label fw-semibold">
                            End Date
                        </label>

                        <input type="date"
                               name="end_date"
                               id="end_date"
                               class="form-control @error('end_date') is-invalid @enderror"
                               value="{{ old('end_date', $program->end_date?->format('Y-m-d')) }}">

                        @error('end_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Program Status --}}
                    <div class="col-md-6">
                        <label for="status" class="form-label fw-semibold">
                            Program Status <span class="text-danger">*</span>
                        </label>

                        <select name="status"
                                id="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required>

                            <option value="draft"
                                @selected(old('status', $program->status) === 'draft')>
                                Draft
                            </option>

                            <option value="published"
                                @selected(old('status', $program->status) === 'published')>
                                Published
                            </option>

                            <option value="closed"
                                @selected(old('status', $program->status) === 'closed')>
                                Closed
                            </option>
                        </select>

                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
                        <i class="bi bi-save"></i> Save Changes
                    </button>

                </div>

            </form>
        </div>
    </div>

</div>
@endsection
