
@extends('layouts.app')

@section('title', 'Item Category Management')

@section('content')
@php
    $role = auth()->user()->role;

    $dashboardRoute = match ($role) {
        'administrator' => 'admin.dashboard',
        'chief' => 'chief.dashboard',
        default => 'staff.dashboard',
    };

    $indexRoute = match ($role) {
        'administrator' => 'admin.categories.index',
        'chief' => 'chief.categories.index',
        default => 'staff.categories.index',
    };

    $createRoute = match ($role) {
        'administrator' => 'admin.categories.create',
        'chief' => 'chief.categories.create',
        default => 'staff.categories.create',
    };

    $storeRoute = match ($role) {
        'administrator' => 'admin.categories.store',
        'chief' => 'chief.categories.store',
        default => 'staff.categories.store',
    };

    $editRoute = match ($role) {
        'administrator' => 'admin.categories.edit',
        'chief' => 'chief.categories.edit',
        default => 'staff.categories.edit',
    };

    $updateRoute = match ($role) {
        'administrator' => 'admin.categories.update',
        'chief' => 'chief.categories.update',
        default => 'staff.categories.update',
    };

    $deleteRoute = match ($role) {
        'administrator' => 'admin.categories.destroy',
        'chief' => 'chief.categories.destroy',
        default => 'staff.categories.destroy',
    };

    $toggleStatusRoute = match ($role) {
        'administrator' => 'admin.categories.toggle-status',
        'chief' => 'chief.categories.toggle-status',
        default => 'staff.categories.toggle-status',
    };
@endphp

<div class="container-fluid py-4">

    {{-- Create Category Modal --}}
    <div class="modal fade"
         id="createCategoryModal"
         tabindex="-1"
         aria-labelledby="createCategoryModalLabel"
         aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="createCategoryModalLabel">
                        <i class="bi bi-plus-circle me-2"></i>Add Item Category
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"></button>
                </div>

                @include('categories.partials.create-modal-form', [
                    'storeRoute' => $storeRoute
                ])

            </div>
        </div>
    </div>

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Item Category Management</h2>
            <p class="text-muted mb-0">
                Organize agricultural supplies, plants, seeds, and equipment into categories.
            </p>
        </div>

        <div class="d-flex flex-wrap justify-content-end gap-2">
            <a href="{{ route($dashboardRoute) }}"
               class="btn back-to-dashboard">
                <i class="bi bi-arrow-left"></i> Dashboard
            </a>

            <button type="button"
                    class="btn btn-success"
                    data-bs-toggle="modal"
                    data-bs-target="#createCategoryModal">
                <i class="bi bi-plus-circle"></i> Add Category
            </button>
        </div>
    </div>

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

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


    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        {{-- Total Categories --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Categories</p>
                            <h3 class="fw-bold mb-0">{{ $totalCategories }}</h3>
                        </div>
                        <div class="rounded-circle bg-success bg-opacity-10 p-3">
                            <i class="bi bi-tags text-success fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Assigned Items --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Assigned Items</p>
                            <h3 class="fw-bold mb-0">{{ $totalAssignedItems }}</h3>
                        </div>
                        <div class="rounded-circle bg-info bg-opacity-10 p-3">
                            <i class="bi bi-box-seam text-info fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Empty Categories --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Categories Without Items</p>
                            <h3 class="fw-bold mb-0">{{ $emptyCategories }}</h3>
                        </div>
                        <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                            <i class="bi bi-folder2-open text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


    {{-- Search --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route($indexRoute) }}">
                <div class="row g-2 align-items-end">
                    <div class="col-md-9">
                        <label for="search" class="form-label fw-semibold">
                            Search Categories
                        </label>

                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control"
                               placeholder="Search by category name or description"
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-success flex-grow-1">
                            <i class="bi bi-search"></i> Search
                        </button>

                        <a href="{{ route($indexRoute) }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Category Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Agricultural Item Categories</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Category Name</th>
                            <th>Description</th>
                            <th class="text-center">Assigned Items</th>
                            <th>Date Created</th>
                            <th class="text-center pe-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-semibold">
                                        {{ $category->name }}
                                    </span>
                                </td>

                                <td>
                                    {{ $category->description ?: 'No description provided' }}
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-info text-dark">
                                        {{ $category->items_count }}
                                    </span>
                                </td>

                                <td>
                                    {{ $category->created_at?->format('M d, Y') }}
                                </td>

                                <td class="text-center pe-4" style="min-width: 330px;">
                                    <div class="d-grid gap-2"
                                         style="grid-template-columns: repeat(3, minmax(90px, 1fr));">

                                        {{-- Edit --}}
                                        <button type="button"
                                                class="btn btn-sm standard-edit-button text-nowrap"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editCategoryModal{{ $category->id }}">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>

                                        {{-- Activate / Deactivate --}}
                                        <form method="POST"
                                              action="{{ route($toggleStatusRoute, $category) }}"
                                              class="mb-0"
                                              data-confirm
                                              data-confirm-message="{{ $category->is_active
                                                  ? 'Deactivate this category? It will no longer be available when creating new inventory items.'
                                                  : 'Activate this category? It will become available when creating new inventory items.' }}"
                                              data-confirm-button="{{ $category->is_active ? 'Deactivate Category' : 'Activate Category' }}"
                                              data-confirm-button-class="{{ $category->is_active ? 'btn-danger' : 'btn-success' }}">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm {{ $category->is_active ? 'standard-danger-button' : 'btn-outline-success' }} w-100 text-nowrap">
                                                <i class="bi bi-{{ $category->is_active ? 'slash-circle' : 'check-circle' }} me-1"></i>
                                                {{ $category->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>

                                        {{-- Delete --}}
                                        @if ($category->items_count == 0)
                                            <form method="POST"
                                                  action="{{ route($deleteRoute, $category) }}"
                                                  class="mb-0"
                                                  data-confirm
                                                  data-confirm-message="Are you sure you want to permanently delete this category? This action cannot be undone."
                                                  data-confirm-button="Delete Category"
                                                  data-confirm-button-class="btn-danger">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm standard-danger-button w-100 text-nowrap">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </form>
                                        @else
                                            <span></span>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-tags text-muted fs-1"></i>
                                    <h6 class="fw-bold mt-3">No Categories Found</h6>
                                    <p class="text-muted mb-3">
                                        No item categories have been created yet.
                                    </p>

                                    <button type="button"
                                            class="btn btn-success"
                                            data-bs-toggle="modal"
                                            data-bs-target="#createCategoryModal">
                                        <i class="bi bi-plus-circle"></i> Add First Category
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($categories->hasPages())
            <div class="card-footer bg-white">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

    {{-- Edit Category Modals --}}
    @foreach ($categories as $category)
        @include('categories.partials.edit-modal-form', [
            'category' => $category,
            'updateRoute' => $updateRoute
        ])
    @endforeach

</div>

{{-- Reopen Modal After Validation Errors --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalKey = @json(old('_modal'));

    if (!modalKey) {
        return;
    }

    if (modalKey === 'create-category') {
        const createModal = document.getElementById('createCategoryModal');

        if (createModal) {
            bootstrap.Modal.getOrCreateInstance(createModal).show();
        }

        return;
    }

    const editMatch = modalKey.match(/^edit-category-(\d+)$/);

    if (editMatch) {
        const editModal = document.getElementById('editCategoryModal' + editMatch[1]);

        if (editModal) {
            bootstrap.Modal.getOrCreateInstance(editModal).show();
        }
    }
});
</script>
@endpush

@endsection
