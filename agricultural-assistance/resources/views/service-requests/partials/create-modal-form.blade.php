{{-- Create Walk-In Service Request Modal --}}

@php
    $storeRoute = match (auth()->user()->role) {
        'staff' => route('staff.service-requests.store'),
        'chief' => route('chief.service-requests.store'),
        default => route('admin.service-requests.store'),
    };
@endphp

<div class="modal fade" id="createServiceRequestModal" tabindex="-1"
     aria-labelledby="createServiceRequestModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <form action="{{ $storeRoute }}" method="POST">
                @csrf

                <input type="hidden" name="_modal" value="create-service-request">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="createServiceRequestModalLabel">
                            Record Walk-In Service Request
                        </h5>
                        <p class="text-muted small mb-0">
                            Register an agricultural service request on behalf of a farmer.
                        </p>
                    </div>

                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @if ($errors->any() && old('_modal') === 'create-service-request')
                        <div class="alert alert-danger">
                            <strong>Please correct the following:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="alert alert-info small">
                        This form records a walk-in request. The system automatically
                        identifies its request type.
                    </div>
                    {{-- Farmer --}}
                    <div class="mb-3">
                        <label for="walkInFarmerId" class="form-label">
                            Farmer <span class="text-danger">*</span>
                        </label>

                        <select name="farmer_id" id="walkInFarmerId"
                                class="form-select @error('farmer_id') is-invalid @enderror"
                                required>
                            <option value="">Select Farmer</option>

                            @foreach ($farmers as $farmer)
                                <option value="{{ $farmer->id }}"
                                    {{ old('farmer_id') == $farmer->id ? 'selected' : '' }}>
                                    {{ $farmer->farmer_code }} -
                                    {{ $farmer->first_name }} {{ $farmer->last_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('farmer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Agricultural Service --}}
                    <div class="mb-3">
                        <label for="walkInServiceId" class="form-label">
                            Agricultural Service <span class="text-danger">*</span>
                        </label>

                        <select name="agricultural_service_id" id="walkInServiceId"
                                class="form-select @error('agricultural_service_id') is-invalid @enderror"
                                required>
                            <option value="">Select Agricultural Service</option>

                            @foreach ($services as $service)
                                <option value="{{ $service->id }}"
                                    data-service-name="{{ strtolower($service->name) }}"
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
                    <div class="mb-3" id="walkInMachineryContainer" style="display: none;">
                        <label for="walkInMachineryType" class="form-label">
                            Machinery Type <span class="text-danger">*</span>
                        </label>

                        <select name="machinery_type" id="walkInMachineryType"
                                class="form-select @error('machinery_type') is-invalid @enderror"
                                disabled>
                            <option value="">Select Machinery Type</option>

                            <option value="four_wheel_tractor"
                                {{ old('machinery_type') === 'four_wheel_tractor' ? 'selected' : '' }}>
                                Four-Wheel Tractor
                            </option>

                            <option value="hand_tractor"
                                {{ old('machinery_type') === 'hand_tractor' ? 'selected' : '' }}>
                                Hand Tractor
                            </option>

                            <option value="auger"
                                {{ old('machinery_type') === 'auger' ? 'selected' : '' }}>
                                Auger
                            </option>
                        </select>

                        @error('machinery_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="form-text">
                            Select the machinery requested by the farmer.
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-clipboard-check me-1"></i>
                        Record Request
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const serviceSelect = document.getElementById('walkInServiceId');
    const machineryContainer = document.getElementById('walkInMachineryContainer');
    const machinerySelect = document.getElementById('walkInMachineryType');

    if (!serviceSelect || !machineryContainer || !machinerySelect) {
        return;
    }

    function updateMachineryField() {
        const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
        const serviceName = selectedOption
            ? (selectedOption.dataset.serviceName || '')
            : '';

        const requiresMachinery = serviceName === 'machinery assistance';

        machineryContainer.style.display = requiresMachinery ? 'block' : 'none';
        machinerySelect.disabled = !requiresMachinery;
        machinerySelect.required = requiresMachinery;

        if (!requiresMachinery) {
            machinerySelect.value = '';
        }
    }

    serviceSelect.addEventListener('change', updateMachineryField);

    updateMachineryField();
});
</script>
@endpush