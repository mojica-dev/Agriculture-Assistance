@extends('layouts.app')

@section('title', __('messages.farmer_registration'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">

        <div class="card">
            <div class="card-body p-4 p-md-5">

                <h2 class="text-center mb-2">
                    {{ __('messages.farmer_registration') }}
                </h2>

                <p class="text-center text-muted mb-4">
                    {{ __('messages.registration_description') }}
                </p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Identity verification must be completed first. --}}
                @include('auth.partials.identity-verification')

                <hr class="my-4">

                {{-- Registration fields remain hidden until verification succeeds. --}}
                <form
                    id="registration-form"
                    method="POST"
                    action="{{ route('register.submit') }}"
                    class="{{ $errors->any() ? '' : 'd-none' }}"
                >
                    @csrf

                    <input
                        type="hidden"
                        name="registration_token"
                        id="registration_token"
                        value="{{ old('registration_token') }}"
                    >
                    <div class="alert alert-info mb-4" id="ocr-review-panel">
                        <h5 class="mb-2">{{ __('identity-verification.review_ocr_title') }}</h5>

                        <p class="small mb-3">
                            {{ __('identity-verification.review_ocr_description') }}
                        </p>

                        <dl class="row mb-0">
                            <dt class="col-sm-4">{{ __('identity-verification.full_name') }}</dt>
                            <dd class="col-sm-8" id="ocr-review-name">{{ __('identity-verification.not_available') }}</dd>

                            <dt class="col-sm-4">{{ __('identity-verification.date_of_birth') }}</dt>
                            <dd class="col-sm-8" id="ocr-review-birth-date">{{ __('identity-verification.not_available') }}</dd>

                            <dt class="col-sm-4">{{ __('identity-verification.address') }}</dt>
                            <dd class="col-sm-8" id="ocr-review-address">{{ __('identity-verification.not_available') }}</dd>

                            <dt class="col-sm-4">{{ __('identity-verification.id_number') }}</dt>
                            <dd class="col-sm-8" id="ocr-review-id-number">{{ __('identity-verification.not_available') }}</dd>

                            <dt class="col-sm-4">{{ __('identity-verification.expiration_date') }}</dt>
                            <dd class="col-sm-8" id="ocr-review-expiration">{{ __('identity-verification.not_available') }}</dd>
                        </dl>

                        <div class="mt-3">
                            <label for="id_number" class="form-label">
                                {{ __('identity-verification.confirm_id_number') }}
                            </label>
                            <input
                                type="text"
                                name="id_number"
                                id="id_number"
                                class="form-control @error('id_number') is-invalid @enderror"
                                value="{{ old('id_number') }}"
                                maxlength="100"
                                autocomplete="off"
                                required
                            >
                            <small class="form-text text-muted">
                                {{ __('identity-verification.correct_ocr_id_number') }}
                            </small>
                            @error('id_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="confirm-ocr-information"
                            name="confirm_ocr_information"
                            value="1"
                            required
                        >
                        <label class="form-check-label" for="confirm-ocr-information">
                            I have reviewed the information extracted from my ID, corrected any
                            mistakes in my registration details, and confirmed that the ID number
                            above matches my government-issued ID.
                        </label>
                    </div>

                    <h4 class="mb-3">Step 4: Complete Your Registration</h4>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label">
                                {{ __('messages.first_name') }}
                            </label>
                            <input
                                type="text"
                                name="first_name"
                                id="first_name"
                                class="form-control"
                                value="{{ old('first_name') }}"
                                maxlength="100"
                                required
                            >
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="middle_name" class="form-label">
                                {{ __('messages.middle_name_optional') }}
                            </label>
                            <input
                                type="text"
                                name="middle_name"
                                id="middle_name"
                                class="form-control"
                                value="{{ old('middle_name') }}"
                                maxlength="100"
                            >
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="last_name" class="form-label">
                            {{ __('messages.last_name') }}
                        </label>
                        <input
                            type="text"
                            name="last_name"
                            id="last_name"
                            class="form-control"
                            value="{{ old('last_name') }}"
                            maxlength="100"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            {{ __('messages.email_address') }}
                        </label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">
                            {{ __('messages.contact_number') }}
                        </label>
                        <input
                            type="text"
                            name="phone"
                            id="phone"
                            class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone') }}"
                            maxlength="11"
                            inputmode="numeric"
                            pattern="09[0-9]{9}"
                            placeholder="e.g. 09171234567"
                        >

                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="barangay" class="form-label">
                            {{ __('messages.barangay') }} ({{ __('messages.optional') }})
                        </label>
                        <input
                            type="text"
                            name="barangay"
                            id="barangay"
                            class="form-control"
                            value="{{ old('barangay') }}"
                            maxlength="255"
                        >
                    </div>
                     <div class="mb-3">
                        <label for="birth_date" class="form-label">
                            {{ __('messages.birth_date') }}
                        </label>
                        <input
                            type="text"
                            name="birth_date"
                            id="birth_date"
                            class="form-control"
                            value="{{ old('birth_date') }}"
                            placeholder="YYYY-MM-DD"
                        >
                    </div>

                    <div class="mb-3">
                        <label for="sex" class="form-label">
                            {{ __('messages.sex_optional') }}
                        </label>
                        <select
                            name="sex"
                            id="sex"
                            class="form-select @error('sex') is-invalid @enderror"
                        >
                            <option value="">{{ __('messages.select_sex') }}</option>
                            <option value="Male" {{ old('sex') === 'Male' ? 'selected' : '' }}>
                                {{ __('messages.male') }}
                            </option>
                            <option value="Female" {{ old('sex') === 'Female' ? 'selected' : '' }}>
                                {{ __('messages.female') }}
                            </option>
                        </select>

                        @error('sex')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="mb-3">
                        <label for="address" class="form-label">
                            {{ __('messages.residential_address') }}
                        </label>
                        <textarea
                            name="address"
                            id="address"
                            class="form-control"
                            rows="2"
                            maxlength="255"
                        >{{ old('address') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="rsbsa_number" class="form-label">
                            {{ __('messages.rsbsa_number') }}
                        </label>
                        <input
                            type="text"
                            name="rsbsa_number"
                            id="rsbsa_number"
                            class="form-control"
                            value="{{ old('rsbsa_number') }}"
                            maxlength="50"
                        >
                        <small class="text-muted">
                            {{ __('messages.rsbsa_number_hint') }}
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            {{ __('messages.password') }}
                        </label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            minlength="8"
                            required
                        >
                        <small class="text-muted">
                            {{ __('messages.password_hint') }}
                        </small>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">
                            {{ __('messages.confirm_password') }}
                        </label>
                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="form-control"
                            minlength="8"
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        class="btn btn-success btn-lg w-100"
                    >
                        {{ __('messages.create_farmer_account') }}
                    </button>
                </form>

                <p class="text-center mt-4 mb-0">
                    {{ __('messages.already_have_account') }}
                    <a href="{{ route('login') }}">
                        {{ __('messages.login_here') }}
                    </a>
                </p>

            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
    @vite('resources/js/app.js')
@endpush
