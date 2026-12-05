@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')
<div class="container-fluid py-3">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Audit Logs</h2>
            <p class="text-muted mb-0">
                Monitor important activities and transactions performed in the system.
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
            <span class="badge bg-success px-3 py-2">
                Administrator Only
            </span>

            <a href="{{ route('admin.dashboard') }}"
            class="btn back-to-dashboard">
                <i class="bi bi-arrow-left me-1"></i>
                Dashboard
            </a>
        </div>
    </div>

    {{-- Search and Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger mb-3">
                    <strong>Please check the following:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="GET" action="{{ route('admin.activity-logs.index') }}">
                <div class="row g-3">

                    <div class="col-md-6 col-lg-4">
                        <label for="search" class="form-label fw-semibold">
                            Search
                        </label>
                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="form-control"
                            value="{{ request('search') }}"
                            placeholder="Description, user, action, or module"
                        >
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <label for="user_id" class="form-label fw-semibold">
                            User
                        </label>
                        <select name="user_id" id="user_id" class="form-select">
                            <option value="">All Users</option>
                            @foreach ($users as $user)
                                <option
                                    value="{{ $user->id }}"
                                    @selected(request('user_id') == $user->id)
                                >
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <label for="module" class="form-label fw-semibold">
                            Module
                        </label>
                        <select name="module" id="module" class="form-select">
                            <option value="">All Modules</option>
                            @foreach ($modules as $module)
                                <option
                                    value="{{ $module }}"
                                    @selected(request('module') == $module)
                                >
                                    {{ $module }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <label for="action" class="form-label fw-semibold">
                            Action
                        </label>
                        <select name="action" id="action" class="form-select">
                            <option value="">All Actions</option>
                            @foreach ($actions as $action)
                                <option
                                    value="{{ $action }}"
                                    @selected(request('action') == $action)
                                >
                                    {{ ucfirst(str_replace('_', ' ', $action)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <label for="date_from" class="form-label fw-semibold">
                            Date From
                        </label>
                        <input
                            type="date"
                            name="date_from"
                            id="date_from"
                            class="form-control"
                            value="{{ old('date_from', request('date_from')) }}"
                        >
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <label for="date_to" class="form-label fw-semibold">
                            Date To
                        </label>
                        <input
                            type="date"
                            name="date_to"
                            id="date_to"
                            class="form-control"
                            value="{{ old('date_to', request('date_to')) }}"
                        >
                    </div>

                    <div class="col-12 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-search me-1"></i>
                            Apply Filters
                        </button>

                        <a href="{{ route('admin.activity-logs.index') }}"
                           class="btn btn-outline-secondary">
                            Clear Filters
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Activity Log Records --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Recorded Activities</h5>
                <span class="text-muted">
                    {{ $activityLogs->total() }} record(s) found
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date and Time</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Module</th>
                            <th>Description</th>
                            <th>Subject</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($activityLogs as $log)
                            <tr>
                                <td class="text-nowrap">
                                    {{ $log->created_at->format('M d, Y') }}
                                    <br>
                                    <small class="text-muted">
                                        {{ $log->created_at->format('h:i:s A') }}
                                    </small>
                                </td>

                                <td>
                                    @if ($log->user)
                                        <span class="fw-semibold">
                                            {{ $log->user->name }}
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            {{ $log->user->email }}
                                        </small>
                                    @else
                                        <span class="text-muted">
                                            Deleted User / System
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge bg-secondary">
                                        {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                    </span>
                                </td>

                                <td>{{ $log->module }}</td>

                                <td style="min-width: 250px;">
                                    {{ $log->description ?? 'No description available.' }}
                                </td>

                                <td>
                                    @if ($log->subject)
                                        <span class="fw-semibold">
                                            {{ class_basename($log->subject_type) }}
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            ID: {{ $log->subject_id }}
                                        </small>
                                    @elseif ($log->subject_type || $log->subject_id)
                                        <span class="text-muted">
                                            Deleted record
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            ID: {{ $log->subject_id }}
                                        </small>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $log->ip_address ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="bi bi-journal-text fs-2 text-muted"></i>
                                    <p class="text-muted mb-0 mt-2">
                                        No activity records found.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $activityLogs->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
