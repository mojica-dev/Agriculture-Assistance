@extends('layouts.app')

@section('title', 'Edit Item Category')

@section('content')

@php
    $role = auth()->user()->role;

    $indexRoute = match ($role) {
        'administrator' => 'admin.categories.index',
        'chief' => 'chief.categories.index',
        default => 'staff.categories.index',
    };

    $updateRoute = match ($role) {
        'administrator' => 'admin.categories.update',
        'chief' => 'chief.categories.update',
        default => 'staff.categories.update',
    };
@endphp

<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Edit Item Category</h2>
            <p class="text-muted mb-0">
                Update the category information.
            </p>
        </div>

        <a href="{{ route($indexRoute) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Categories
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

    {{-- Category Information --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Category ID</label>
                    <input type="text"
                           class="form-control bg-light"
                           value="{{ $category->id }}"
                           readonly>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Assigned Items</label>
                    <input type="text"
                           class="form-control bg-light"
                           value="{{ $category->items()->count() }}"
                           readonly>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Form --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Category Details</h5>
        </div>

        <div class="card-body p-4">

            <form method="POST"
                  action="{{ route($updateRoute, $category) }}">

                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- Category Name --}}
                    <div class="col-12">
                        <label for="name" class="form-label fw-semibold">
                            Category Name <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $category->name) }}"
                               maxlength="100"
                               required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Category names must be unique and cannot exceed 100 characters.
                        </small>
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">
                            Description
                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="4"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>

                        @error('description')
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
