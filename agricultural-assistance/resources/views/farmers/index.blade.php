@extends('layouts.app')

@section('title', 'Farmer and Beneficiary Management')

@section('content')
<div class="container-fluid py-4">

    @php
        $role = auth()->user()->role;

        $indexRoute = match ($role) {
            'administrator' => 'admin.farmers.index',
            'chief' => 'chief.farmers.index',
            default => 'staff.farmers.index',
        };

        $dashboardRoute = match ($role) {
            'administrator' => 'admin.dashboard',
            'chief' => 'chief.dashboard',
            default => 'staff.dashboard',
        };
    @endphp

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                Farmer and Beneficiary Management
            </h2>
            <p class="text-muted mb-0">
                Manage registered farmers and walk-in beneficiaries.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route($dashboardRoute) }}"
               class="btn back-to-dashboard">
                <i class="bi bi-arrow-left me-1"></i>Dashboard
            </a>

            <button type="button"
                    class="btn btn-success"
                    data-bs-toggle="modal"
                    data-bs-target="#createFarmerModal">
                + Register Beneficiary
            </button>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Beneficiaries</p>
                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\Farmer::count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Registered Farmers</p>
                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\Farmer::where('registration_type', 'registered')->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Walk-in Beneficiaries</p>
                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\Farmer::where('registration_type', 'walk_in')->count() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Search and Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route($indexRoute) }}">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-4 col-md-6">
                        <label for="search" class="form-label fw-semibold">
                            Search Beneficiary
                        </label>
                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="form-control"
                            placeholder="Name, farmer code, contact number..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label for="registration_type" class="form-label fw-semibold">
                            Registration Type
                        </label>
                        <select name="registration_type" id="registration_type" class="form-select">
                            <option value="">All Types</option>
                            <option value="registered" @selected(request('registration_type') === 'registered')>
                                Registered
                            </option>
                            <option value="walk_in" @selected(request('registration_type') === 'walk_in')>
                                Walk-in
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label for="barangay" class="form-label fw-semibold">
                            Barangay
                        </label>
                        <select name="barangay" id="barangay" class="form-select">
                            <option value="">All Barangays</option>
                            @foreach($barangays as $barangay)
                                <option value="{{ $barangay }}" @selected(request('barangay') === $barangay)>
                                    {{ $barangay }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label for="status" class="form-label fw-semibold">
                            Status
                        </label>
                        <select name="status" id="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="active" @selected(request('status') === 'active')>
                                Active
                            </option>
                            <option value="inactive" @selected(request('status') === 'inactive')>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-2 d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-grow-1">
                            Search
                        </button>

                        @if(request()->hasAny(['search', 'registration_type', 'barangay', 'status']))
                            <a href="{{ route($indexRoute) }}"
                               class="btn btn-outline-secondary">
                                Reset
                            </a>
                        @endif
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Beneficiary Records Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Beneficiary Records</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Farmer Code</th>
                            <th>Name</th>
                            <th>RSBSA Number</th>
                            <th>Contact Number</th>
                            <th>Barangay</th>
                            <th>Registration Type</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($farmers as $farmer)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $farmer->farmer_code }}
                                </td>

                                <td>
                                    {{ $farmer->full_name }}

                                    @if($farmer->user_id)
                                        <div class="small text-muted">Has system account</div>
                                    @else
                                        <div class="small text-muted">No system account</div>
                                    @endif
                                </td>

                                <td>{{ $farmer->rsbsa_number ?: '—' }}</td>

                                <td>{{ $farmer->contact_number ?: '—' }}</td>

                                <td>{{ $farmer->barangay ?: '—' }}</td>

                                <td>
                                    @if($farmer->registration_type === 'registered')
                                        <span class="badge bg-primary">Registered</span>
                                    @else
                                        <span class="badge bg-info text-dark">Walk-in</span>
                                    @endif
                                </td>

                                <td>
                                    @if($farmer->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @php
                                        $editRoute = match ($role) {
                                            'administrator' => route('admin.farmers.edit', $farmer),
                                            'chief' => route('chief.farmers.edit', $farmer),
                                            default => route('staff.farmers.edit', $farmer),
                                        };

                                        $statusRoute = match ($role) {
                                            'administrator' => route('admin.farmers.status', $farmer),
                                            'chief' => route('chief.farmers.status', $farmer),
                                            default => route('staff.farmers.status', $farmer),
                                        };
                                    @endphp

                                    <div class="d-flex justify-content-center flex-wrap gap-2">
                                        <button type="button"
                                                class="btn btn-sm standard-edit-button"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editFarmerModal{{ $farmer->id }}">
                                            <i class="bi bi-pencil-square me-1"></i>Edit
                                        </button>

                                        <form action="{{ $statusRoute }}"
                                            method="POST"
                                            data-confirm
                                            data-confirm-message="Are you sure you want to {{ $farmer->status === 'active' ? 'deactivate' : 'activate' }} this farmer record?"
                                            data-confirm-button="{{ $farmer->status === 'active' ? 'Deactivate Farmer' : 'Activate Farmer' }}"
                                            data-confirm-button-class="{{ $farmer->status === 'active' ? 'btn-danger' : 'btn-success' }}">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="btn btn-sm {{ $farmer->status === 'active' ? 'standard-danger-button' : 'btn-outline-success' }}">
                                                <i class="bi bi-{{ $farmer->status === 'active' ? 'person-x' : 'person-check' }} me-1"></i>
                                                {{ $farmer->status === 'active' ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8"
                                    class="text-center text-muted py-4">
                                    No farmer or beneficiary records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $farmers->links() }}
            </div>
        </div>
    </div>

</div>

{{-- Register Beneficiary Modal --}}
<div class="modal fade" id="createFarmerModal" tabindex="-1"
     aria-labelledby="createFarmerModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold" id="createFarmerModalLabel">
                    Register New Beneficiary
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>
            </div>

            @php
                $storeRoute = match ($role) {
                    'administrator' => 'admin.farmers.store',
                    'chief' => 'chief.farmers.store',
                    default => 'staff.farmers.store',
                };
            @endphp

            @include('farmers.partials.create-modal-form')

        </div>
    </div>
</div>

{{-- Edit Beneficiary Modals --}}
@foreach($farmers as $farmer)

    @php
        $updateRoute = match ($role) {
            'administrator' => 'admin.farmers.update',
            'chief' => 'chief.farmers.update',
            default => 'staff.farmers.update',
        };
    @endphp

    <div class="modal fade"
            id="editFarmerModal{{ $farmer->id }}"
            tabindex="-1"
            aria-labelledby="editFarmerModalLabel{{ $farmer->id }}"
            aria-hidden="true">

        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

            <div class="modal-content">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold"
                        id="editFarmerModalLabel{{ $farmer->id }}">
                        Edit Beneficiary — {{ $farmer->full_name }}
                    </h5>

                    <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                    </button>
                </div>

                @include('farmers.partials.edit-modal-form', [
                    'farmer' => $farmer,
                    'updateRoute' => $updateRoute
                ])

            </div>
        </div>
    </div>

@endforeach

{{-- Reopen Farmer Modal After Validation Errors --}}
@php
    $modalToReopen = old('_modal');
@endphp

@if($modalToReopen === 'create-farmer')
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modal = document.getElementById('createFarmerModal');

                if (modal && typeof bootstrap !== 'undefined') {
                    bootstrap.Modal.getOrCreateInstance(modal).show();
                }
            });
        </script>
    @endpush

@elseif(preg_match('/^edit-farmer-\d+$/', (string) $modalToReopen))
    @php
        $farmerId = substr($modalToReopen, strlen('edit-farmer-'));
        $modalId = 'editFarmerModal' . $farmerId;
    @endphp

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modal = document.getElementById(@json($modalId));

                if (modal && typeof bootstrap !== 'undefined') {
                    bootstrap.Modal.getOrCreateInstance(modal).show();
                }
            });
        </script>
    @endpush
@endif

@endsection
