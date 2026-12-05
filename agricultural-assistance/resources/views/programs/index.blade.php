@extends('layouts.app')

@section('title', 'Agricultural Program Management')

@section('content')

@php
    $role = auth()->user()->role;

    $dashboardRoute = match($role) {
        'administrator' => 'admin.dashboard',
        'chief' => 'chief.dashboard',
        default => 'staff.dashboard',
    };

    $indexRoute = match($role) {
        'administrator' => 'admin.programs.index',
        'chief' => 'chief.programs.index',
        default => 'staff.programs.index',
    };

    $createRoute = match($role) {
        'administrator' => 'admin.programs.create',
        'chief' => 'chief.programs.create',
        default => 'staff.programs.create',
    };
@endphp

<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                Agricultural Program Management
            </h2>
            <p class="text-muted mb-0">
                Manage agricultural assistance programs and their availability.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route($dashboardRoute) }}"
               class="btn back-to-dashboard">
                <i class="bi bi-arrow-left"></i> Dashboard
            </a>

        <button type="button"
                class="btn btn-success"
                data-bs-toggle="modal"
                data-bs-target="#createProgramModal">
            <i class="bi bi-plus-circle"></i> Add Program
        </button>
        </div>
    </div>


    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Program Summary --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Total Programs</p>
                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\AssistanceProgram::count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Published Programs</p>
                    <h3 class="fw-bold text-success mb-0">
                        {{ \App\Models\AssistanceProgram::where('status', 'published')->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Draft Programs</p>
                    <h3 class="fw-bold text-warning mb-0">
                        {{ \App\Models\AssistanceProgram::where('status', 'draft')->count() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Search and Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route($indexRoute) }}">

                <div class="row g-3 align-items-end">

                    <div class="col-md-6">
                        <label for="search" class="form-label fw-semibold">
                            Search Programs
                        </label>
                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control"
                               placeholder="Program name, code, or description..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label for="status" class="form-label fw-semibold">
                            Program Status
                        </label>
                        <select name="status" id="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="draft" @selected(request('status') === 'draft')>
                                Draft
                            </option>
                            <option value="published" @selected(request('status') === 'published')>
                                Published
                            </option>
                            <option value="closed" @selected(request('status') === 'closed')>
                                Closed
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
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

    {{-- Programs Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                Agricultural Assistance Programs
            </h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Program Code</th>
                            <th>Program Name</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($programs as $program)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $program->program_code }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $program->name }}
                                    </div>
                                    <small class="text-muted">
                                        {{ \Illuminate\Support\Str::limit($program->description, 70) }}
                                    </small>
                                </td>

                                <td>
                                    {{ $program->start_date ?? '—' }}
                                </td>

                                <td>
                                    {{ $program->end_date ?? '—' }}
                                </td>

                                <td>
                                    @php
                                        $statusClass = match($program->status) {
                                            'published' => 'success',
                                            'draft' => 'warning',
                                            'closed' => 'secondary',
                                            default => 'light',
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ ucfirst($program->status) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $program->creator?->name ?? '—' }}
                                </td>

                                <td class="text-center">
                                    <button type="button"
                                            class="btn btn-sm standard-edit-button"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editProgramModal{{ $program->id }}">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center py-4 text-muted">
                                    No agricultural programs found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $programs->links() }}
            </div>
        </div>
        {{-- Edit Program Modals --}}
    @php
        $updateRoute = match($role) {
            'administrator' => 'admin.programs.update',
            'chief' => 'chief.programs.update',
            default => 'staff.programs.update',
        };
    @endphp

    @foreach($programs as $program)
        <div class="modal fade"
             id="editProgramModal{{ $program->id }}"
             tabindex="-1"
             aria-labelledby="editProgramModalLabel{{ $program->id }}"
             aria-hidden="true">

            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">

                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title fw-bold"
                            id="editProgramModalLabel{{ $program->id }}">
                            <i class="bi bi-pencil-square me-2"></i>
                            Edit Agricultural Program
                        </h5>

                        <button type="button"
                                class="btn-close btn-close-white"
                                data-bs-dismiss="modal"
                                aria-label="Close"></button>
                    </div>

                    @include('programs.partials.edit-modal-form', [
                        'program' => $program,
                        'updateRoute' => $updateRoute,
                    ])

                </div>
            </div>
        </div>
    @endforeach
    {{-- Create Program Modal --}}
    @php
        $storeRoute = match($role) {
            'administrator' => 'admin.programs.store',
            'chief' => 'chief.programs.store',
            default => 'staff.programs.store',
        };
    @endphp

    <div class="modal fade"
         id="createProgramModal"
         tabindex="-1"
         aria-labelledby="createProgramModalLabel"
         aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold" id="createProgramModalLabel">
                        <i class="bi bi-plus-circle me-2"></i>
                        Add Agricultural Program
                    </h5>

                    <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal"
                            aria-label="Close"></button>
                </div>

                @include('programs.partials.create-modal-form')

            </div>
        </div>
    </div>

</div>

{{-- Reopen Modal After Validation Errors --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalKey = @json(old('_modal'));

        if (!modalKey) {
            return;
        }

        if (modalKey === 'create-program') {
            const createModal = document.getElementById('createProgramModal');

            if (createModal) {
                bootstrap.Modal.getOrCreateInstance(createModal).show();
            }

            return;
        }

        const editMatch = modalKey.match(/^edit-program-(\d+)$/);

        if (editMatch) {
            const editModal = document.getElementById(
                'editProgramModal' + editMatch[1]
            );

            if (editModal) {
                bootstrap.Modal.getOrCreateInstance(editModal).show();
            }
        }
    });
</script>
@endpush

@endsection