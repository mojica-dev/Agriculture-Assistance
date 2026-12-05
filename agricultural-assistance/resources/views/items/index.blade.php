@extends('layouts.app')

@section('title', 'Inventory Item Management')

@section('content')
@php
    $role = auth()->user()->role;

    $dashboardRoute = match ($role) {
        'administrator' => 'admin.dashboard',
        'chief' => 'chief.dashboard',
        default => 'staff.dashboard',
    };

    $indexRoute = match ($role) {
        'administrator' => 'admin.items.index',
        'chief' => 'chief.items.index',
        default => 'staff.items.index',
    };

    $storeRoute = match ($role) {
        'administrator' => 'admin.items.store',
        'chief' => 'chief.items.store',
        default => 'staff.items.store',
    };

    $updateRoute = match ($role) {
        'administrator' => 'admin.items.update',
        'chief' => 'chief.items.update',
        default => 'staff.items.update',
    };

    $toggleStatusRoute = match ($role) {
        'administrator' => 'admin.items.toggle-status',
        'chief' => 'chief.items.toggle-status',
        default => 'staff.items.toggle-status',
    };
@endphp

<div class="container-fluid py-4">
    {{-- Create Item Modal --}}
    @include('items.partials.create-modal-form', [
        'storeRoute' => $storeRoute
    ])

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Inventory Item Management</h2>
            <p class="text-muted mb-0">
                Manage agricultural plants, seeds, supplies, and equipment.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route($dashboardRoute) }}"
               class="btn back-to-dashboard">
                <i class="bi bi-arrow-left"></i> Dashboard
            </a>

        <button type="button"
                class="btn btn-success"
                data-bs-toggle="modal"
                data-bs-target="#createItemModal">
            <i class="bi bi-plus-circle"></i> Add Item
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

        {{-- Total Items --}}
        <div class="col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Total Items</p>
                    <h3 class="fw-bold mb-0">{{ $items->total() }}</h3>
                    <i class="bi bi-box-seam text-success fs-4"></i>
                </div>
            </div>
        </div>

        {{-- Active Items --}}
        <div class="col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Active Items</p>
                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\Item::where('is_active', true)->count() }}
                    </h3>
                    <i class="bi bi-check-circle text-primary fs-4"></i>
                </div>
            </div>
        </div>

        {{-- Inactive Items --}}
        <div class="col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Inactive Items</p>
                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\Item::where('is_active', false)->count() }}
                    </h3>
                    <i class="bi bi-pause-circle text-secondary fs-4"></i>
                </div>
            </div>
        </div>

        {{-- Normal Stock --}}
        <div class="col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Normal Stock</p>
                    <h3 class="fw-bold mb-0">{{ $normalStockCount }}</h3>
                    <i class="bi bi-check-circle-fill text-success fs-4"></i>
                </div>
            </div>
        </div>

        {{-- Low Stock --}}
        <div class="col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Low Stock</p>
                    <h3 class="fw-bold mb-0">{{ $lowStockCount }}</h3>
                    <i class="bi bi-exclamation-triangle-fill text-warning fs-4"></i>
                </div>
            </div>
        </div>

        {{-- Out of Stock --}}
        <div class="col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Out of Stock</p>
                    <h3 class="fw-bold mb-0">{{ $outOfStockCount }}</h3>
                    <i class="bi bi-x-circle-fill text-danger fs-4"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Search and Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">

            <form method="GET" action="{{ route($indexRoute) }}">

                <div class="row g-2 align-items-end">

                    <div class="col-md-5">
                        <label for="search" class="form-label fw-semibold">
                            Search Items
                        </label>

                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control"
                               placeholder="Search item code, name, or description"
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="category_id" class="form-label fw-semibold">
                            Category
                        </label>

                        <select name="category_id" id="category_id" class="form-select">
                            <option value="">All Categories</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="status" class="form-label fw-semibold">
                            Status
                        </label>

                        <select name="status" id="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="stock_level" class="form-label fw-semibold">
                            Stock Level
                        </label>

                        <select name="stock_level" id="stock_level" class="form-select">
                            <option value="">All Stock Levels</option>
                            <option value="normal" {{ request('stock_level') === 'normal' ? 'selected' : '' }}>
                                Normal Stock
                            </option>
                            <option value="low" {{ request('stock_level') === 'low' ? 'selected' : '' }}>
                                Low Stock
                            </option>
                            <option value="out" {{ request('stock_level') === 'out' ? 'selected' : '' }}>
                                Out of Stock
                            </option>
                        </select>
                    </div>

                    <div class="col-12 d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-search"></i> Apply Filters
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

    {{-- Inventory Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Agricultural Inventory Items</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Item Code</th>
                            <th>Item Name</th>
                            <th>Category</th>
                            <th class="text-center">Current Stock</th>
                            <th class="text-center">Reorder Level</th>
                            <th class="text-center">Stock Level</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($items as $item)
                            <tr>

                                <td class="ps-4">
                                    <span class="fw-semibold">
                                        {{ $item->item_code }}
                                    </span>
                                </td>

                                <td>
                                    <div class="fw-semibold">{{ $item->name }}</div>
                                    <small class="text-muted">
                                        {{ $item->unit }}
                                    </small>
                                </td>

                                <td>
                                    {{ $item->category?->name ?? 'Uncategorized' }}
                                </td>

                                <td class="text-center">
                                    {{ number_format((float) $item->current_stock, 2) }}
                                    {{ $item->unit }}
                                </td>

                                <td class="text-center">
                                    {{ number_format((float) $item->reorder_level, 2) }}
                                    {{ $item->unit }}
                                </td>

                                <td class="text-center">
                                    @if ((float) $item->current_stock <= 0)
                                        <span class="badge bg-danger">Out of Stock</span>
                                    @elseif ((float) $item->current_stock <= (float) $item->reorder_level)
                                        <span class="badge bg-warning text-dark">Low Stock</span>
                                    @else
                                        <span class="badge bg-success">Normal Stock</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if ($item->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <button type="button"
                                                class="btn btn-sm standard-edit-button"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editItemModal{{ $item->id }}">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>

                                        <form method="POST"
                                            action="{{ route($toggleStatusRoute, $item) }}"
                                            data-confirm
                                            data-confirm-message="{{ $item->is_active
                                                ? 'Are you sure you want to deactivate this item?'
                                                : 'Are you sure you want to activate this item?' }}"
                                            data-confirm-button="{{ $item->is_active ? 'Deactivate' : 'Activate' }}"
                                            data-confirm-button-class="{{ $item->is_active ? 'btn-danger' : 'btn-success' }}">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm {{ $item->is_active ? 'standard-danger-button' : 'btn-outline-success' }}">
                                                <i class="bi bi-{{ $item->is_active ? 'slash-circle' : 'check-circle' }} me-1"></i>
                                                {{ $item->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">

                                    <i class="bi bi-box-seam text-muted fs-1"></i>

                                    <h6 class="fw-bold mt-3">No Inventory Items Found</h6>

                                    <p class="text-muted mb-3">
                                        No inventory items match your search or filters.
                                    </p>

                                    <button type="button"
                                            class="btn btn-success"
                                            data-bs-toggle="modal"
                                            data-bs-target="#createItemModal">
                                        <i class="bi bi-plus-circle"></i> Add First Item
                                    </button>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>
        </div>

        @if ($items->hasPages())
            <div class="card-footer bg-white">
                {{ $items->links() }}
            </div>
        @endif

    </div>

</div>
    {{-- Edit Item Modals --}}
    @foreach ($items as $item)
        @include('items.partials.edit-modal-form', [
            'item' => $item,
            'updateRoute' => $updateRoute
        ])
    @endforeach
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalKey = @json(old('_modal'));

        if (!modalKey) {
            return;
        }

        let modalElement = null;

        if (modalKey === 'create-item') {
            modalElement = document.getElementById('createItemModal');
        } else if (modalKey.startsWith('edit-item-')) {
            const itemId = modalKey.replace('edit-item-', '');
            modalElement = document.getElementById('editItemModal' + itemId);
        }

        if (modalElement) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
    });
</script>
@endpush

@endsection
