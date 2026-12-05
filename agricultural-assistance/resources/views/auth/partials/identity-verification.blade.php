<div
    id="identity-verification"
    class="mb-4"
    data-upload-url="{{ route('identity-verifications.start') }}"
    data-comparison-url-template="{{ route('identity-verifications.face-match', ['verificationCode' => '__CODE__']) }}"
    data-csrf-token="{{ csrf_token() }}"
>
    <h4 class="mb-3">Step 1: Verify Your Identity</h4>

    <p class="text-muted">
        Upload one of the supported government-issued IDs:
        Philippine National ID, Driver's License, Passport, or UMID.
    </p>

    <form id="id-upload-form" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="id_type" class="form-label">Government-issued ID</label>
            <select name="id_type" id="id_type" class="form-select" required>
                <option value="">Select ID type</option>
                <option value="national_id">Philippine National ID</option>
                <option value="drivers_license">Driver's License</option>
                <option value="passport">Passport</option>
                <option value="umid">UMID</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="id_image" class="form-label">Upload ID image</label>
            <input
                type="file"
                name="id_image"
                id="id_image"
                class="form-control"
                accept="image/jpeg,image/png"
                required
            >
            <small class="text-muted">
                JPEG or PNG, maximum 5 MB. Upload a clear image showing the entire ID.
            </small>
        </div>

        <button type="submit" id="scan-id-button" class="btn btn-primary w-100">
            Scan Government ID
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

        <h5>Step 2: Select Your ID Portrait</h5>
        <p class="text-muted">
            Drag over the portrait photograph on your uploaded ID. Select an area at least 80 x 80 pixels that contains only the ID holder's face.
        </p>

        <div class="border rounded p-2">
            <canvas
                id="id-preview"
                style="display:block;width:100%;max-height:420px;object-fit:contain;touch-action:none;"
            ></canvas>
        </div>

        <p id="crop-status" class="small text-muted mt-2" aria-live="polite">
            No portrait area selected.
        </p>

        <hr>

        <h5>Step 3: Position Your Face</h5>
        <p class="text-muted">
            The camera starts after the ID scan succeeds. Keep your entire face inside the oval and maintain even lighting.
            The checks run locally in your browser; no video frames are uploaded during positioning.
            You may select the ID portrait before or after taking the selfie; both are needed to compare.
        </p>

        <div class="face-camera-frame">
            <video id="face-video" autoplay playsinline muted></video>
            <img id="face-image-preview" class="d-none" alt="Captured face photo preview">
            <div id="face-guide" class="face-guide" aria-hidden="true"></div>
            <div id="camera-status" class="face-camera-status d-none" role="status" aria-live="polite"></div>
        </div>

        <ol id="face-capture-steps" class="mt-3">
            <li data-pose="front">Look straight at the camera.</li>
            <li data-pose="left">Look to your left.</li>
            <li data-pose="right">Look to your right.</li>
            <li data-pose="closer">Move slightly closer to the camera.</li>
            <li data-pose="farther">Move slightly farther away.</li>
        </ol>

        <p id="face-instruction" class="fw-semibold" aria-live="polite">
            The camera will start after the ID scan succeeds.
        </p>
        <p id="face-capture-progress" class="small text-muted" aria-live="polite">
            Waiting for the camera.
        </p>

        <div class="d-grid gap-2 mt-2">
            <button type="button" id="start-camera" class="btn btn-outline-primary d-none">
                Start Camera
            </button>
            <button type="button" id="capture-face" class="btn btn-outline-success" disabled>
                Take Final Selfie
            </button>
            <button type="button" id="retake-face" class="btn btn-outline-secondary d-none">
                Retake Photo
            </button>
        </div>

        <button type="button" id="compare-face" class="btn btn-success w-100 mt-3 d-none" disabled>
            Confirm Photo
        </button>
        <p id="face-confirm-help" class="small text-muted mt-2 d-none">
            Confirming submits this photo to compare with the selected ID portrait.
        </p>

        <canvas id="face-capture" class="d-none"></canvas>
        <canvas id="face-analysis" class="d-none" width="48" height="36"></canvas>
        <div id="face-result" class="alert mt-3 d-none" role="status"></div>
    </section>
</div>
