<div class="modal fade"
     id="createServiceRequestModal"
     tabindex="-1"
     aria-labelledby="createServiceRequestModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header bg-success text-white">
                <div>
                    <h5 class="modal-title fw-bold"
                        id="createServiceRequestModalLabel">
                        <i class="bi bi-plus-circle me-2"></i>
                        Submit Agricultural Service Request
                    </h5>
                    <small>Provide the required information for your service request.</small>
                </div>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <form method="POST"
                  action="{{ route('farmer.service-requests.store') }}"
                  id="farmerServiceRequestForm">

                @csrf
                <input type="hidden" name="_modal" value="create-service-request">

                <div class="modal-body"
                     style="max-height: calc(100vh - 180px); overflow-y: auto; overflow-x: hidden;">

                    @if ($errors->any() && old('_modal') === 'create-service-request')
                        <div class="alert alert-danger">
                            <strong>Please correct the following errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-0">Service Request Information</h6>
                        </div>

                        <div class="card-body">

                            {{-- Agricultural Service --}}
                            <div class="mb-3">
                                <label for="farmer_modal_agricultural_service_id"
                                       class="form-label fw-semibold">
                                    Agricultural Service
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="agricultural_service_id"
                                        id="farmer_modal_agricultural_service_id"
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

                                @if ($services->isEmpty())
                                    <small class="text-muted d-block mt-2">
                                        No agricultural services are currently available.
                                    </small>
                                @endif
                            </div>

                            {{-- Machinery Type --}}
                            <div class="mb-0"
                                 id="farmer-machinery-type-container"
                                 style="display: none;">

                                <label for="farmer_modal_machinery_type"
                                       class="form-label fw-semibold">
                                    {{ __('messages.machinery_type') }}
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="machinery_type"
                                        id="farmer_modal_machinery_type"
                                        class="form-select @error('machinery_type') is-invalid @enderror"
                                        disabled>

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

                </div>

                <div class="modal-footer bg-white border-top shadow-sm"
                     style="position: sticky; bottom: 0; z-index: 5; flex-shrink: 0;">

                    <button type="button"
                            class="btn btn-light border"
                            data-bs-dismiss="modal">
                        {{ __('messages.cancel') }}
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-send me-1"></i>
                        {{ __('messages.submit_service_request') }}
                    </button>

                </div>

            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const serviceSelect = document.getElementById(
        'farmer_modal_agricultural_service_id'
    );

    const machineryContainer = document.getElementById(
        'farmer-machinery-type-container'
    );

    const machinerySelect = document.getElementById(
        'farmer_modal_machinery_type'
    );

    if (!serviceSelect || !machineryContainer || !machinerySelect) {
        return;
    }

    function updateMachineryField() {
        const selectedOption = serviceSelect.options[
            serviceSelect.selectedIndex
        ];

        const serviceName = selectedOption?.dataset.serviceName || '';

        const isMachineryAssistance =
            serviceName.trim().toLowerCase() === 'machinery assistance';

        machineryContainer.style.display =
            isMachineryAssistance ? 'block' : 'none';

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
