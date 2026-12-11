<div
    id="identity-verification"
    class="mb-4"
    data-upload-url="{{ route('identity-verifications.start') }}"
    data-comparison-url-template="{{ route('identity-verifications.face-match', ['verificationCode' => '__CODE__']) }}"
    data-csrf-token="{{ csrf_token() }}"
    data-locale="{{ app()->getLocale() }}"
    data-messages='@json(__('identity-verification.client'))'
>
    <h4 class="mb-3">{{ __('identity-verification.step_1') }}</h4>

    <p class="text-muted">
        {{ __('identity-verification.upload_supported_ids') }}
    </p>

    <form id="id-upload-form" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="id_type" class="form-label">{{ __('identity-verification.government_id') }}</label>
            <select name="id_type" id="id_type" class="form-select" required>
                <option value="">{{ __('identity-verification.select_id_type') }}</option>
                <option value="national_id">{{ __('identity-verification.philippine_national_id') }}</option>
                <option value="drivers_license">{{ __('identity-verification.drivers_license') }}</option>
                <option value="passport">{{ __('identity-verification.passport') }}</option>
                <option value="umid">{{ __('identity-verification.umid') }}</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="id_image" class="form-label">{{ __('identity-verification.upload_id_image') }}</label>
            <input
                type="file"
                name="id_image"
                id="id_image"
                class="form-control"
                accept="image/jpeg,image/png"
                required
            >
            <small class="text-muted">
                {{ __('identity-verification.image_file_hint') }}
            </small>
        </div>

        <button type="submit" id="scan-id-button" class="btn btn-primary w-100">
            {{ __('identity-verification.scan_id') }}
        </button>
    </form>

    <div id="ocr-result" class="alert mt-3 d-none" role="status"></div>

    <section id="portrait-section" class="mt-4 d-none">
        <style>
            .face-camera-frame {
                position: relative;
                width: min(100%, 480px);
                margin: 0 auto;
                overflow: hidden;
                border-radius: 0.5rem;
                background: #111;
            }

            .face-camera-frame video {
                display: block;
                width: 100%;
                height: auto;
                transform: scaleX(-1);
            }

            .face-camera-frame img {
                display: block;
                width: 100%;
                height: auto;
                object-fit: contain;
                object-position: center;
            }

            .face-guide {
                position: absolute;
                top: 50%;
                left: 50%;
                width: 56%;
                height: 88%;
                z-index: 1;
                border: 4px solid #dc3545;
                border-radius: 50%;
                transform: translate(-50%, -50%);
                pointer-events: none;
                transition: border-color 180ms ease, box-shadow 180ms ease;
            }

            .face-camera-status {
                position: absolute;
                right: 1rem;
                bottom: 1rem;
                left: 1rem;
                z-index: 2;
                padding: 0.5rem 0.75rem;
                border-radius: 0.25rem;
                background: rgba(0, 0, 0, 0.78);
                color: #fff;
                text-align: center;
            }

            .face-guide.is-complete {
                border-color: #198754;
                box-shadow: 0 0 0 999px rgba(25, 135, 84, 0.08);
            }

            #face-capture-steps [data-active="true"] {
                font-weight: 700;
            }

            #face-capture-steps [data-complete="true"] {
                color: #198754;
            }
        </style>

        <hr>

        <h5>
            {{ __('identity-verification.step_2') }}
        </h5>
        <div class="alert alert-info py-2" role="note">
            <strong>{{ __('identity-verification.required') }}:</strong>
            {{ __('identity-verification.portrait_selection_required') }}
        </div>

        <div class="border rounded p-2">
            <canvas
                id="id-preview"
                style="display:block;width:auto;height:auto;max-width:100%;max-height:420px;object-fit:contain;touch-action:none;cursor:crosshair;margin:0 auto;"
            ></canvas>
        </div>

        <p id="crop-status" class="small text-muted mt-2" aria-live="polite">
            {{ __('identity-verification.crop_none') }}
        </p>

        <hr>

        <h5>{{ __('identity-verification.step_3') }}</h5>
        <p class="text-muted">
            {{ __('identity-verification.positioning_description') }}
        </p>
        <div class="face-camera-frame">
            <video id="face-video" autoplay playsinline muted></video>
            <img id="face-image-preview" class="d-none" alt="{{ __('identity-verification.captured_face_alt') }}">
            <div id="face-guide" class="face-guide" aria-hidden="true"></div>
            <div id="camera-status" class="face-camera-status d-none" role="status" aria-live="polite"></div>
        </div>

        <ol id="face-capture-steps" class="mt-3">
            <li data-pose="front">{{ __('identity-verification.client.pose_front') }}</li>
            <li data-pose="left">{{ __('identity-verification.client.pose_left') }}</li>
            <li data-pose="right">{{ __('identity-verification.client.pose_right') }}</li>
            <li data-pose="closer">{{ __('identity-verification.client.pose_closer') }}</li>
            <li data-pose="farther">{{ __('identity-verification.client.pose_farther') }}</li>
        </ol>

        <p id="face-instruction" class="fw-semibold" aria-live="polite">
            {{ __('identity-verification.camera_after_scan') }}
        </p>
        <p id="face-capture-progress" class="small text-muted" aria-live="polite">
            {{ __('identity-verification.camera_waiting') }}
        </p>

        <div class="d-grid gap-2 mt-2">
            <button type="button" id="start-camera" class="btn btn-outline-primary d-none">
                {{ __('identity-verification.start_camera') }}
            </button>
            <button type="button" id="capture-face" class="btn btn-outline-success" disabled>
                {{ __('identity-verification.take_selfie') }}
            </button>
            <button type="button" id="retake-face" class="btn btn-outline-secondary d-none">
                {{ __('identity-verification.retake_photo') }}
            </button>
        </div>

        <button type="button" id="compare-face" class="btn btn-success w-100 mt-3 d-none" disabled>
            {{ __('identity-verification.confirm_photo') }}
        </button>
        <p id="face-confirm-help" class="small text-muted mt-2 d-none">
            {{ __('identity-verification.confirm_help') }}
        </p>

        <canvas id="face-capture" class="d-none"></canvas>
        <canvas id="face-analysis" class="d-none" width="48" height="36"></canvas>
        <div id="face-result" class="alert mt-3 d-none" role="status"></div>
    </section>
</div>
