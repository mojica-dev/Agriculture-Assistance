@extends('layouts.app')

@section('content')
@php
    $routePrefix = auth()->user()->role === 'administrator'
        ? 'admin'
        : auth()->user()->role;

    $statusOptions = match ($category) {
        'farmers' => [
            'active' => 'Active',
            'inactive' => 'Inactive',
        ],
        'programs' => [
            'draft' => 'Draft',
            'published' => 'Published',
            'closed' => 'Closed',
        ],
        'assistance_requests' => [
            'pending' => 'Pending',
            'under_review' => 'Under Review',
            'pending_stock' => 'Pending Stock',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'partially_fulfilled' => 'Partially Fulfilled',
            'fulfilled' => 'Fulfilled',
            'cancelled' => 'Cancelled',
        ],
        'service_requests' => [
            'pending' => 'Pending',
            'under_review' => 'Under Review',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'fulfilled' => 'Fulfilled',
            'cancelled' => 'Cancelled',
        ],
        'inventory' => [
            'active' => 'Active',
            'inactive' => 'Inactive',
            'low_stock' => 'Low Stock',
        ],
        'announcements' => [
            'draft' => 'Draft',
            'published' => 'Published',
            'archived' => 'Archived',
        ],
        default => [],
    };
@endphp

<div class="container-fluid py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Reports</h2>
            <p class="text-muted mb-0">
                View, filter, and export agricultural assistance records.
            </p>
        </div>

        <a href="{{ route($routePrefix . '.reports.export', array_merge(request()->except('page'), ['category' => $category])) }}"
           class="btn btn-success">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i>
            Export CSV
        </a>
    </div>

    {{-- Report Filters --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-funnel me-2"></i>
                Report Filters
            </h5>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route($routePrefix . '.reports.index') }}">

                <div class="row g-3">

                    {{-- Report Category --}}
                    <div class="col-md-6 col-lg-4">
                        <label for="category" class="form-label fw-semibold">
                            Report Category
                        </label>

                        <select name="category" id="category" class="form-select">
                            @foreach ($categories as $key => $label)
                                <option value="{{ $key }}"
                                    {{ $category === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Search --}}
                    <div class="col-md-6 col-lg-4">
                        <label for="search" class="form-label fw-semibold">
                            Search
                        </label>

                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control"
                               placeholder="Enter keyword..."
                               value="{{ request('search') }}">
                    </div>

                    {{-- Status --}}
                    @if (count($statusOptions))
                        <div class="col-md-6 col-lg-4">
                            <label for="status" class="form-label fw-semibold">
                                Status
                            </label>

                            <select name="status" id="status" class="form-select">
                                <option value="">All Statuses</option>

                                @foreach ($statusOptions as $value => $label)
                                    <option value="{{ $value }}"
                                        {{ request('status') === $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    {{-- Barangay --}}
                    @if ($category === 'farmers')
                        <div class="col-md-6 col-lg-4">
                            <label for="barangay" class="form-label fw-semibold">
                                Barangay
                            </label>

                            <input type="text"
                                   name="barangay"
                                   id="barangay"
                                   class="form-control"
                                   placeholder="Enter barangay..."
                                   value="{{ request('barangay') }}">
                        </div>
                    @endif

                    {{-- Request Type --}}
                    @if (in_array($category, ['assistance_requests', 'service_requests']))
                        <div class="col-md-6 col-lg-4">
                            <label for="request_type" class="form-label fw-semibold">
                                Request Type
                            </label>

                            <select name="request_type" id="request_type" class="form-select">
                                <option value="">All Request Types</option>
                                <option value="online"
                                    {{ request('request_type') === 'online' ? 'selected' : '' }}>
                                    Online
                                </option>
                                <option value="walk_in"
                                    {{ request('request_type') === 'walk_in' ? 'selected' : '' }}>
                                    Walk-in
                                </option>
                            </select>
                        </div>
                    @endif

                    {{-- Activity Log Module --}}
                    @if ($category === 'activity_logs')
                        <div class="col-md-6 col-lg-4">
                            <label for="module" class="form-label fw-semibold">
                                Module
                            </label>

                            <input type="text"
                                   name="module"
                                   id="module"
                                   class="form-control"
                                   placeholder="Enter module..."
                                   value="{{ request('module') }}">
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <label for="action" class="form-label fw-semibold">
                                Action
                            </label>

                            <input type="text"
                                   name="action"
                                   id="action"
                                   class="form-control"
                                   placeholder="Enter action..."
                                   value="{{ request('action') }}">
                        </div>
                    @endif

                    {{-- Date Range --}}
                    <div class="col-md-6 col-lg-4">
                        <label for="date_from" class="form-label fw-semibold">
                            Date From
                        </label>

                        <input type="date"
                               name="date_from"
                               id="date_from"
                               class="form-control"
                               value="{{ request('date_from') }}">
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <label for="date_to" class="form-label fw-semibold">
                            Date To
                        </label>

                        <input type="date"
                               name="date_to"
                               id="date_to"
                               class="form-control"
                               value="{{ request('date_to') }}">
                    </div>

                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>
                        Apply Filters
                    </button>

                    <a href="{{ route($routePrefix . '.reports.index', ['category' => $category]) }}"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset Filters
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- Report Results --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="fw-semibold mb-1">{{ $categoryTitle }}</h5>
                <small class="text-muted">
                    {{ number_format($records->total()) }} record(s) found
                </small>
            </div>

            <span class="badge bg-primary">
                {{ $records->total() }} Records
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover table-striped align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            @foreach ($columns as $column)
                                <th class="text-nowrap">{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($records as $row)
                            <tr>
                                @foreach ($columns as $index => $column)
                                    <td>
                                        {{ $row[$index] ?? '—' }}
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($columns) }}"
                                    class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    No records found for the selected filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>

        @if ($records->hasPages())
            <div class="card-footer bg-white">
                {{ $records->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
