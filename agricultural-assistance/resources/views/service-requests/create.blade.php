@extends('layouts.app')

@section('title', 'Submit Agricultural Service Request')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Submit Agricultural Service Request</h2>
            <p class="text-muted mb-0">
                Provide the required information for your agricultural service request.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if (auth()->user()->role === 'farmer')
                <a href="{{ route('farmer.dashboard') }}" class="btn back-to-dashboard">
                    <i class="bi bi-arrow-left me-1"></i>
                    {{ __('messages.back_to_dashboard') }}
                </a>
            @endif

            <a href="{{ match (auth()->user()->role) {
                'farmer' => route('farmer.service-requests.index'),
                'staff' => route('staff.service-requests.index'),
                'chief' => route('chief.service-requests.index'),
                default => route('admin.service-requests.index'),
            } }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Back to Service Requests
            </a>
        </div>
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

    <form method="POST"
          action="{{ match (auth()->user()->role) {
              'farmer' => route('farmer.service-requests.store'),
              'staff' => route('staff.service-requests.store'),
              'chief' => route('chief.service-requests.store'),
              default => route('admin.service-requests.store'),
          } }}">
        @csrf

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Service Request Information</h5>
            </div>

            <div class="card-body">

                {{-- Farmer / Beneficiary Selection --}}
                @if (auth()->user()->role !== 'farmer')
                    <div class="mb-3">
                        <label for="farmer_id" class="form-label fw-semibold">
                            Farmer / Beneficiary
                            <span class="text-danger">*</span>
                        </label>

                        <select name="farmer_id"
                                id="farmer_id"
                                class="form-select @error('farmer_id') is-invalid @enderror"
                                required>
                            <option value="">Select Farmer / Beneficiary</option>

                            @foreach ($farmers as $farmer)
                                <option value="{{ $farmer->id }}"
                                    {{ old('farmer_id') == $farmer->id ? 'selected' : '' }}>
                                    {{ $farmer->full_name }} — {{ $farmer->farmer_code }}
                                </option>
                            @endforeach
                        </select>

                        @error('farmer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                {{-- Agricultural Service --}}
                <div class="mb-3">
                    <label for="agricultural_service_id" class="form-label fw-semibold">
                        Agricultural Service
                        <span class="text-danger">*</span>
                    </label>

                    <select name="agricultural_service_id"
                            id="agricultural_service_id"
                            class="form-select @error('agricultural_service_id') is-invalid @enderror"
                            required>
                        <option value="">Select Agricultural Service</option>

                        @foreach ($services as $service)
                            <option value="{{ $service->id }}"
                                    data-service-name="{{ $service->name }}"
                                {{ old('agricultural_service_id') == $service->id ? 'selected' : '' }}>
                                {{ $service->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('agricultural_service_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Machinery Type --}}
                <div class="mb-0" id="machinery-type-container" style="display: none;">
                    <label for="machinery_type" class="form-label fw-semibold">
                        {{ __('messages.machinery_type') }}
                        <span class="text-danger">*</span>
                    </label>

                    <select name="machinery_type"
                            id="machinery_type"
                            class="form-select @error('machinery_type') is-invalid @enderror">
                        <option value="">{{ __('messages.select_machinery_type') }}</option>

                        <option value="four_wheel_tractor"
                            {{ old('machinery_type') === 'four_wheel_tractor' ? 'selected' : '' }}>
                            {{ __('messages.four_wheel_tractor') }}
                        </option>

                        <option value="hand_tractor"
                            {{ old('machinery_type') === 'hand_tractor' ? 'selected' : '' }}>
                            {{ __('messages.hand_tractor') }}
                        </option>

                        <option value="auger"
                            {{ old('machinery_type') === 'auger' ? 'selected' : '' }}>
                            {{ __('messages.auger') }}
                        </option>
                    </select>

                    @error('machinery_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Form Actions --}}
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ url()->previous() }}" class="btn btn-light border">
                {{ __('messages.cancel') }}
            </a>

            <button type="submit" class="btn btn-success">
                <i class="bi bi-send me-1"></i>
                {{ __('messages.submit_service_request') }}
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const serviceSelect = document.getElementById('agricultural_service_id');
    const machineryContainer = document.getElementById('machinery-type-container');
    const machinerySelect = document.getElementById('machinery_type');

    function updateMachineryField() {
        const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
        const serviceName = selectedOption?.dataset.serviceName || '';

        const isMachineryAssistance =
            serviceName.trim().toLowerCase() === 'machinery assistance';

        machineryContainer.style.display = isMachineryAssistance ? 'block' : 'none';
        machinerySelect.required = isMachineryAssistance;
        machinerySelect.disabled = !isMachineryAssistance;

        if (!isMachineryAssistance) {
            machinerySelect.value = '';
        }
    }

    serviceSelect.addEventListener('change', updateMachineryField);

    updateMachineryField();
});
</script>
@endpush
@endsection
