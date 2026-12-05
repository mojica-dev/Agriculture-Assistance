@extends('layouts.app')

@section('title', 'Edit Announcement')

@section('content')

@php
    $role = auth()->user()->role;

    $indexRoute = match ($role) {
        'administrator' => 'admin.announcements.index',
        'chief' => 'chief.announcements.index',
        'staff' => 'staff.announcements.index',
        default => abort(403),
    };

    $updateRoute = match ($role) {
        'administrator' => 'admin.announcements.update',
        'chief' => 'chief.announcements.update',
        'staff' => 'staff.announcements.update',
        default => abort(403),
    };
@endphp

<div class="container py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Edit Announcement</h2>
            <p class="text-muted mb-0">
                Update the announcement information and publication status.
            </p>
        </div>

        <a href="{{ route($indexRoute) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Announcements
        </a>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Announcement Information</h5>
        </div>

        <div class="card-body p-4">

            <form method="POST"
                  action="{{ route($updateRoute, $announcement) }}"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Title --}}
                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">
                        Announcement Title <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="title"
                           id="title"
                           class="form-control @error('title') is-invalid @enderror"
                           maxlength="200"
                           value="{{ old('title', $announcement->title) }}"
                           required>

                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Content --}}
                <div class="mb-3">
                    <label for="content" class="form-label fw-semibold">
                        Announcement Content <span class="text-danger">*</span>
                    </label>

                    <textarea name="content"
                              id="content"
                              rows="7"
                              class="form-control @error('content') is-invalid @enderror"
                              required>{{ old('content', $announcement->content) }}</textarea>

                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Current Image --}}
                @if($announcement->image_path)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Current Announcement Image
                        </label>

                        <div>
                            <img src="{{ asset('storage/' . $announcement->image_path) }}"
                                 alt="Current Announcement Image"
                                 class="img-fluid rounded border"
                                 style="max-height: 250px;">
                        </div>
                    </div>
                @endif

                {{-- Replacement Image --}}
                <div class="mb-3">
                    <label for="image" class="form-label fw-semibold">
                        Replace Announcement Image
                    </label>

                    <input type="file"
                           name="image"
                           id="image"
                           class="form-control @error('image') is-invalid @enderror"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Optional. Leave empty to keep the current image.
                        Accepted formats: JPG, JPEG, PNG, and WEBP.
                        Maximum file size: 2 MB.
                    </small>

                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="mb-4">
                    <label for="status" class="form-label fw-semibold">
                        Announcement Status <span class="text-danger">*</span>
                    </label>

                    <select name="status"
                            id="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required>

                        <option value="draft"
                            @selected(old('status', $announcement->status) === 'draft')>
                            Draft
                        </option>

                        <option value="published"
                            @selected(old('status', $announcement->status) === 'published')>
                            Published
                        </option>

                        <option value="archived"
                            @selected(old('status', $announcement->status) === 'archived')>
                            Archived
                        </option>
                    </select>

                    <small class="text-muted">
                        Only published announcements will appear on the public announcements page.
                    </small>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route($indexRoute) }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Update Announcement
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
