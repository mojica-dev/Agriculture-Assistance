import { FaceLandmarker, FilesetResolver } from '@mediapipe/tasks-vision';

import {
    DISTANCE_VALIDATION,
    matchesPositionStep,
    measureFace,
    smoothFaceWidth
} from './face-positioning.js';

const root = document.getElementById('identity-verification');

if (root) {
    const POSITIONING_STEPS = [
        { pose: 'front', instruction: 'Look straight at the camera.' },
        { pose: 'left', instruction: 'Look to your left.' },
        { pose: 'right', instruction: 'Look to your right.' },
        { pose: 'closer', instruction: 'Move slightly closer to the camera.' },
        { pose: 'farther', instruction: 'Move slightly farther away.' }
    ];
    const STEP_HOLD_MS = 900;
    const FRAME_INTERVAL_MS = 100;
    const MIN_ID_PORTRAIT_PIXELS = 80;
    const MAX_TRACKING_ERRORS = 3;
    const CAMERA_STATES = Object.freeze({
        CAMERA_INITIALIZING: 'CAMERA_INITIALIZING',
        LIVE_CAMERA_PREVIEW: 'LIVE_CAMERA_PREVIEW',
        FACE_VALIDATION_IN_PROGRESS: 'FACE_VALIDATION_IN_PROGRESS',
        READY_TO_CAPTURE: 'READY_TO_CAPTURE',
        IMAGE_CAPTURED: 'IMAGE_CAPTURED',
        IMAGE_PREVIEW: 'IMAGE_PREVIEW',
        IMAGE_CONFIRMED: 'IMAGE_CONFIRMED'
    });
    const WASM_URL =
        'https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@1.2.3/wasm';
    const MODEL_URL =
        'https://storage.googleapis.com/mediapipe-models/face_landmarker/face_landmarker/float16/1/face_landmarker.task';

    const csrf = root.dataset.csrfToken;
    const uploadUrl = root.dataset.uploadUrl;
    const comparisonUrlTemplate = root.dataset.comparisonUrlTemplate;
    const uploadForm = document.getElementById('id-upload-form');
    const idInput = document.getElementById('id_image');
    const scanButton = document.getElementById('scan-id-button');
    const ocrResult = document.getElementById('ocr-result');
    const portraitSection = document.getElementById('portrait-section');
    const preview = document.getElementById('id-preview');
    const previewContext = preview.getContext('2d');
    const cropStatus = document.getElementById('crop-status');
    const video = document.getElementById('face-video');
    const selfiePreview = document.getElementById('face-image-preview');
    const faceGuide = document.getElementById('face-guide');
    const cameraStatus = document.getElementById('camera-status');
    const faceInstruction = document.getElementById('face-instruction');
    const captureProgress = document.getElementById('face-capture-progress');
    const captureStepsList = document.getElementById('face-capture-steps');
    const startCameraButton = document.getElementById('start-camera');
    const captureButton = document.getElementById('capture-face');
    const retakeButton = document.getElementById('retake-face');
    const captureCanvas = document.getElementById('face-capture');
    const analysisCanvas = document.getElementById('face-analysis');
    const analysisContext = analysisCanvas.getContext('2d', {
        willReadFrequently: true
    });
    const compareButton = document.getElementById('compare-face');
    const confirmHelp = document.getElementById('face-confirm-help');
    const faceResult = document.getElementById('face-result');
    const registrationForm = document.getElementById('registration-form');
    const registrationTokenInput = document.getElementById('registration_token');

    let verificationCode = null;
    let selectedImage = null;
    let selection = null;
    let dragging = false;
    let startPoint = null;
    let cameraStream = null;
    let faceLandmarker = null;
    let landmarkerPromise = null;
    let animationFrame = null;
    let lastFrameAt = 0;
    let consecutiveTrackingErrors = 0;
    let stepIndex = 0;
    let stepStartedAt = null;
    let frontWidth = null;
    let closeWidth = null;
    let closestWidthDuringClose = null;
    let filteredFaceWidth = null;
    let lastValidFaceAt = null;
    let validationComplete = false;
    let selfieBlob = null;
    let selfiePreviewUrl = null;
    let cameraState = null;
    let audioContext = null;

    function showMessage(element, message, success) {
        element.textContent = message;
        element.classList.remove('d-none', 'alert-success', 'alert-danger');
        element.classList.add(success ? 'alert-success' : 'alert-danger');
    }

    function showCameraStatus(message) {
        cameraStatus.textContent = message;
        cameraStatus.classList.remove('d-none');
    }

    function formatVerificationResponse(data, fallback) {
        let message = data?.message || fallback;

        if (data?.locked) {
            const seconds = Number(data.remaining_seconds || 0);
            const minutes = Math.ceil(seconds / 60);
            message += ` Verification is temporarily locked. Please try again in approximately ${minutes} minute(s).`;
            message += ' If you need assistance, contact the Lipa City Agriculture Office.';
        } else if (data?.failed_attempts !== undefined) {
            message += ` Failed attempts: ${data.failed_attempts}/5.`;

            if (data?.remaining_attempts !== undefined) {
                message += ` Remaining attempts: ${data.remaining_attempts}.`;
            }
        }

        return message;
    }

    async function readJson(response, fallback) {
        try {
            return await response.json();
        } catch {
            throw new Error(fallback);
        }
    }

    function prepareAudio() {
        const AudioContextConstructor =
            window.AudioContext || window.webkitAudioContext;

        if (!AudioContextConstructor) return;

        if (!audioContext) {
            audioContext = new AudioContextConstructor();
        }

        if (audioContext.state === 'suspended') {
            audioContext.resume().catch(() => {
                audioContext = null;
            });
        }
    }

    function playConfirmationBeep() {
        if (!audioContext || audioContext.state !== 'running') return;

        const oscillator = audioContext.createOscillator();
        const gain = audioContext.createGain();
        const now = audioContext.currentTime;

        oscillator.frequency.value = 880;
        gain.gain.setValueAtTime(0.08, now);
        gain.gain.exponentialRampToValueAtTime(0.001, now + 0.14);
        oscillator.connect(gain);
        gain.connect(audioContext.destination);
        oscillator.start(now);
        oscillator.stop(now + 0.14);
    }

    function drawPreview() {
        if (!selectedImage) return;

        previewContext.clearRect(0, 0, preview.width, preview.height);
        previewContext.drawImage(
            selectedImage,
            0,
            0,
            preview.width,
            preview.height
        );

        if (selection) {
            previewContext.fillStyle = 'rgba(0, 123, 255, 0.18)';
            previewContext.fillRect(
                selection.x,
                selection.y,
                selection.width,
                selection.height
            );
            previewContext.strokeStyle = '#007bff';
            previewContext.lineWidth = Math.max(3, preview.width / 300);
            previewContext.strokeRect(
                selection.x,
                selection.y,
                selection.width,
                selection.height
            );
        }
    }

    function pointerPosition(event) {
        const rect = preview.getBoundingClientRect();

        return {
            x: Math.max(0, Math.min(
                preview.width,
                (event.clientX - rect.left) * preview.width / rect.width
            )),
            y: Math.max(0, Math.min(
                preview.height,
                (event.clientY - rect.top) * preview.height / rect.height
            ))
        };
    }

    function updateCompareButton() {
        const isPreview = cameraState === CAMERA_STATES.IMAGE_PREVIEW;

        compareButton.classList.toggle('d-none', !isPreview);
        confirmHelp.classList.toggle('d-none', !isPreview);
        confirmHelp.textContent = selection
            ? 'Confirming submits this photo to compare with the selected ID portrait.'
            : 'Select an ID portrait area at least 80 x 80 pixels above to enable Confirm Photo.';
        compareButton.disabled = !(
            verificationCode &&
            selection &&
            validationComplete &&
            selfieBlob &&
            cameraState === CAMERA_STATES.IMAGE_PREVIEW
        );
    }

    function updateCaptureButton() {
        const hasCapturedImage = cameraState === CAMERA_STATES.IMAGE_CAPTURED ||
            cameraState === CAMERA_STATES.IMAGE_PREVIEW ||
            cameraState === CAMERA_STATES.IMAGE_CONFIRMED;

        captureButton.classList.toggle('d-none', hasCapturedImage);
        captureButton.disabled = !(
            cameraStream &&
            validationComplete &&
            !selfieBlob &&
            cameraState === CAMERA_STATES.READY_TO_CAPTURE
        );
        retakeButton.classList.toggle('d-none', !hasCapturedImage);
    }

    function updateStepList() {
        captureStepsList.querySelectorAll('[data-pose]').forEach((item, index) => {
            item.dataset.complete = String(index < stepIndex || validationComplete);
            item.dataset.active = String(
                !validationComplete && index === stepIndex
            );
        });
    }

    function renderPositioningStatus(message) {
        const step = POSITIONING_STEPS[stepIndex];

        if (validationComplete) {
            cameraState = CAMERA_STATES.READY_TO_CAPTURE;
        }

        updateStepList();
        faceGuide.classList.toggle('is-complete', validationComplete);
        updateCaptureButton();
        updateCompareButton();

        if (validationComplete) {
            faceInstruction.textContent =
                'All five positioning checks passed. You may take your final selfie.';
            captureProgress.textContent =
                'Positioning complete. The oval is green; capture is now enabled.';
            return;
        }

        faceInstruction.textContent =
            `Step ${stepIndex + 1} of ${POSITIONING_STEPS.length}: ${step.instruction}`;
        captureProgress.textContent = message;
    }

    function completePositioningStep(metrics, timestamp) {
        const step = POSITIONING_STEPS[stepIndex];

        if (step.pose === 'front') {
            frontWidth = metrics.width;
            closestWidthDuringClose = frontWidth;
        } else if (step.pose === 'closer') {
            closeWidth = closestWidthDuringClose;
        }

        if (step.pose === 'left' || step.pose === 'right') {
            playConfirmationBeep();
        }

        stepIndex += 1;
        stepStartedAt = null;

        if (stepIndex === POSITIONING_STEPS.length) {
            validationComplete = true;
            renderPositioningStatus('');
            return;
        }

        lastFrameAt = timestamp - FRAME_INTERVAL_MS;
        renderPositioningStatus(
            `Step ${stepIndex} of ${POSITIONING_STEPS.length} is next. Hold each position steady.`
        );
    }

    function checkFaceFraming(face) {
        if (!face.fitsOval) {
            return 'Fit your entire face inside the oval.';
        }

        if (
            face.minX < 0.035 ||
            face.maxX > 0.965 ||
            face.minY < 0.025 ||
            face.maxY > 0.975
        ) {
            return 'Ensure your entire face is visible inside the oval.';
        }

        if (
            face.width < 0.18 ||
            face.width > 0.62 ||
            Math.abs(face.centerX - 0.5) > 0.16 ||
            face.centerY < 0.30 ||
            face.centerY > 0.72
        ) {
            return 'Center your entire face inside the oval.';
        }

        return null;
    }

    function checkLighting(face) {
        analysisContext.drawImage(
            video,
            0,
            0,
            analysisCanvas.width,
            analysisCanvas.height
        );

        const x1 = Math.max(0, Math.floor(face.minX * analysisCanvas.width));
        const y1 = Math.max(0, Math.floor(face.minY * analysisCanvas.height));
        const x2 = Math.min(analysisCanvas.width, Math.ceil(face.maxX * analysisCanvas.width));
        const y2 = Math.min(analysisCanvas.height, Math.ceil(face.maxY * analysisCanvas.height));

        if (x2 <= x1 || y2 <= y1) {
            return 'Keep your entire face visible inside the oval.';
        }

        const pixels = analysisContext.getImageData(
            x1,
            y1,
            x2 - x1,
            y2 - y1
        ).data;
        let luminance = 0;
        const pixelCount = pixels.length / 4;

        for (let index = 0; index < pixels.length; index += 4) {
            luminance +=
                0.299 * pixels[index] +
                0.587 * pixels[index + 1] +
                0.114 * pixels[index + 2];
        }

        const average = luminance / pixelCount;

        if (average < 48) {
            return 'Move to a brighter area so your face is evenly lit.';
        }

        if (average > 238) {
            return 'Reduce strong light or glare on your face.';
        }

        return null;
    }

    function resetFaceSizeFilter() {
        filteredFaceWidth = null;
        lastValidFaceAt = null;
    }

    function filterFaceSize(width, timestamp) {
        if (
            filteredFaceWidth === null ||
            lastValidFaceAt === null ||
            timestamp - lastValidFaceAt > FRAME_INTERVAL_MS * 3
        ) {
            filteredFaceWidth = smoothFaceWidth(width, null);
        } else {
            filteredFaceWidth = smoothFaceWidth(width, filteredFaceWidth);
        }

        lastValidFaceAt = timestamp;

        return filteredFaceWidth;
    }

    function onTrackedFace(face, timestamp) {
        if (validationComplete) return;

        const framingIssue = checkFaceFraming(face);

        if (framingIssue) {
            stepStartedAt = null;
            resetFaceSizeFilter();
            renderPositioningStatus(framingIssue);
            return;
        }

        const lightingIssue = checkLighting(face);

        if (lightingIssue) {
            stepStartedAt = null;
            resetFaceSizeFilter();
            renderPositioningStatus(lightingIssue);
            return;
        }

        const filteredWidth = filterFaceSize(face.width, timestamp);
        const filteredFace = { ...face, width: filteredWidth };
        const step = POSITIONING_STEPS[stepIndex];
        if (step.pose === 'closer') {
            closestWidthDuringClose = Math.max(
                closestWidthDuringClose || frontWidth,
                filteredWidth
            );
        }

        const matched = matchesPositionStep(step.pose, filteredFace, {
            frontWidth,
            closeWidth: closestWidthDuringClose
        });

        if (!matched) {
            stepStartedAt = null;
            renderPositioningStatus(
                `Your face is visible and well lit. ${step.instruction}`
            );
            return;
        }

        if (stepStartedAt === null) {
            stepStartedAt = timestamp;
        }

        const elapsed = timestamp - stepStartedAt;
        const isDistanceStep =
            step.pose === 'closer' || step.pose === 'farther';
        const holdDuration = isDistanceStep
            ? DISTANCE_VALIDATION.confirmationMs
            : STEP_HOLD_MS;
        const remaining = Math.max(0, holdDuration - elapsed);

        if (remaining === 0) {
            completePositioningStep(filteredFace, timestamp);
            return;
        }

        renderPositioningStatus(isDistanceStep
            ? 'Movement detected. Confirming briefly...'
            : `Hold steady for ${(remaining / 1000).toFixed(1)} more seconds.`
        );
    }

    function beginFaceTracking() {
        if (!cameraStream || !faceLandmarker || validationComplete) return;

        consecutiveTrackingErrors = 0;
        cameraState = CAMERA_STATES.FACE_VALIDATION_IN_PROGRESS;
        lastFrameAt = 0;
        cameraStatus.classList.add('d-none');
        startCameraButton.classList.add('d-none');
        animationFrame = requestAnimationFrame(analyzeFrame);
        renderPositioningStatus('Keep your entire face visible and evenly lit.');
    }

    function analyzeFrame(timestamp) {
        animationFrame = null;

        if (
            !cameraStream ||
            !faceLandmarker ||
            video.readyState < HTMLMediaElement.HAVE_CURRENT_DATA
        ) {
            if (!validationComplete) {
                animationFrame = requestAnimationFrame(analyzeFrame);
            }
            return;
        }

        if (timestamp - lastFrameAt < FRAME_INTERVAL_MS) {
            animationFrame = requestAnimationFrame(analyzeFrame);
            return;
        }

        lastFrameAt = timestamp;

        try {
            const result = faceLandmarker.detectForVideo(video, timestamp);
            consecutiveTrackingErrors = 0;

            if (result.faceLandmarks.length !== 1) {
                stepStartedAt = null;
                resetFaceSizeFilter();
                renderPositioningStatus(
                    result.faceLandmarks.length === 0
                        ? 'No face detected. Look at the camera and move into the oval.'
                        : 'More than one face detected. Make sure only you are visible.'
                );
            } else {
                const face = measureFace(result.faceLandmarks[0]);

                if (!face) {
                    stepStartedAt = null;
                    resetFaceSizeFilter();
                    renderPositioningStatus(
                        'Unable to track your face. Look at the camera and try again.'
                    );
                } else {
                    onTrackedFace(face, timestamp);
                }
            }
        } catch (error) {
            stepStartedAt = null;
            resetFaceSizeFilter();

            if (consecutiveTrackingErrors < MAX_TRACKING_ERRORS - 1) {
                consecutiveTrackingErrors += 1;
                captureProgress.textContent =
                    'Face tracking had a temporary issue. Retrying automatically; keep your face in view.';
                animationFrame = requestAnimationFrame(analyzeFrame);
                return;
            }

            consecutiveTrackingErrors += 1;
            cameraState = CAMERA_STATES.LIVE_CAMERA_PREVIEW;
            faceInstruction.textContent =
                'Face tracking paused, but the live camera preview is still active.';
            captureProgress.textContent =
                'Select Retry Face Tracking to continue from this step.';
            startCameraButton.textContent = 'Retry Face Tracking';
            startCameraButton.classList.remove('d-none');
            showCameraStatus(
                'Face tracking paused. The camera is still on; select Retry Face Tracking.'
            );
            updateCaptureButton();
            return;
        }

        if (!validationComplete) {
            animationFrame = requestAnimationFrame(analyzeFrame);
        }
    }

    async function loadFaceLandmarker() {
        if (faceLandmarker) return faceLandmarker;
        if (landmarkerPromise) return landmarkerPromise;

        landmarkerPromise = (async () => {
            const fileset = await FilesetResolver.forVisionTasks(WASM_URL);
            const options = {
                baseOptions: {
                    modelAssetPath: MODEL_URL,
                    delegate: 'GPU'
                },
                runningMode: 'VIDEO',
                numFaces: 2,
                minFaceDetectionConfidence: 0.6,
                minFacePresenceConfidence: 0.6,
                minTrackingConfidence: 0.6
            };

            try {
                faceLandmarker = await FaceLandmarker.createFromOptions(
                    fileset,
                    options
                );
            } catch (gpuError) {
                options.baseOptions.delegate = 'CPU';

                try {
                    faceLandmarker = await FaceLandmarker.createFromOptions(
                        fileset,
                        options
                    );
                } catch (cpuError) {
                    throw new Error(
                        `Could not load local face tracking. ${cpuError.message || gpuError.message}`
                    );
                }
            }

            return faceLandmarker;
        })();

        try {
            return await landmarkerPromise;
        } catch (error) {
            landmarkerPromise = null;
            throw error;
        }
    }

    async function startCameraStream() {
        prepareAudio();

        if (cameraStream) {
            if (faceLandmarker && animationFrame === null) {
                beginFaceTracking();
            }

            return;
        }

        cameraState = CAMERA_STATES.CAMERA_INITIALIZING;
        startCameraButton.disabled = true;
        startCameraButton.textContent = 'Starting camera...';
        faceInstruction.textContent = 'Starting the camera and loading local face tracking...';

        try {
            if (!navigator.mediaDevices?.getUserMedia) {
                throw new Error('Camera access requires HTTPS or localhost.');
            }

            cameraStream = await navigator.mediaDevices.getUserMedia({
                audio: false,
                video: {
                    facingMode: 'user',
                    width: { ideal: 640 },
                    height: { ideal: 480 }
                }
            });

            cameraState = CAMERA_STATES.LIVE_CAMERA_PREVIEW;
            video.srcObject = cameraStream;
            video.classList.remove('d-none');
            selfiePreview.classList.add('d-none');
            showCameraStatus('Starting camera and face tracking...');

            const activeStream = cameraStream;
            activeStream.getVideoTracks().forEach(track => {
                track.addEventListener('ended', () => {
                    if (cameraStream !== activeStream) return;

                    stopCameraStream();
                    resetPositioning();
                    startCameraButton.textContent = 'Restart Camera';
                    startCameraButton.classList.remove('d-none');
                    showCameraStatus(
                        'The camera feed ended. Restart the camera to continue.'
                    );
                }, { once: true });
            });

            await video.play();

            await loadFaceLandmarker();

            startCameraButton.classList.add('d-none');
            startCameraButton.disabled = false;
            startCameraButton.textContent = 'Start Camera';
            faceResult.classList.add('d-none');
            beginFaceTracking();
        } catch (error) {
            cameraState = null;
            stopCameraStream();
            startCameraButton.classList.remove('d-none');
            startCameraButton.disabled = false;
            startCameraButton.textContent = 'Retry Camera';
            showCameraStatus(
                error.message || 'Unable to start the camera. Select Retry Camera.'
            );
            faceInstruction.textContent =
                'Allow camera access and a network connection for the face-positioning model, then retry.';
            showMessage(
                faceResult,
                error.message || 'Unable to start face positioning.',
                false
            );
        }
    }

    function stopCameraStream(clearVideo = true) {
        if (animationFrame !== null) {
            cancelAnimationFrame(animationFrame);
            animationFrame = null;
        }

        if (cameraStream) {
            cameraStream.getTracks().forEach(track => track.stop());
            cameraStream = null;
        }

        if (clearVideo) {
            video.srcObject = null;
        }
    }

    function resetPositioning() {
        stepIndex = 0;
        stepStartedAt = null;
        frontWidth = null;
        closeWidth = null;
        closestWidthDuringClose = null;
        resetFaceSizeFilter();
        validationComplete = false;
        cameraState = null;
        faceGuide.classList.remove('is-complete');
        captureButton.textContent = 'Take Final Selfie';
        compareButton.textContent = 'Confirm Photo';
        renderPositioningStatus('Waiting for the camera.');
    }

    function clearCapturedImage() {
        selfieBlob = null;

        if (selfiePreviewUrl) {
            URL.revokeObjectURL(selfiePreviewUrl);
            selfiePreviewUrl = null;
        }

        selfiePreview.removeAttribute('src');
        selfiePreview.classList.add('d-none');
        video.classList.remove('d-none');
        faceGuide.classList.remove('d-none');
    }

    function finishSelection() {
        if (!dragging) return;

        dragging = false;

        if (
            !selection ||
            selection.width < MIN_ID_PORTRAIT_PIXELS ||
            selection.height < MIN_ID_PORTRAIT_PIXELS
        ) {
            selection = null;
            cropStatus.textContent =
                `Select an ID portrait area at least ${MIN_ID_PORTRAIT_PIXELS} x ${MIN_ID_PORTRAIT_PIXELS} pixels. If needed, upload a closer, higher-resolution ID image.`;
        } else {
            cropStatus.textContent = 'Portrait area selected.';
        }

        drawPreview();
        updateCompareButton();
        updateCaptureButton();
    }

    preview.addEventListener('pointerdown', event => {
        if (!selectedImage) return;

        event.preventDefault();
        preview.setPointerCapture(event.pointerId);
        startPoint = pointerPosition(event);
        selection = {
            x: startPoint.x,
            y: startPoint.y,
            width: 0,
            height: 0
        };
        dragging = true;
        drawPreview();
    });

    preview.addEventListener('pointermove', event => {
        if (!dragging || !startPoint) return;

        const point = pointerPosition(event);
        selection = {
            x: Math.min(startPoint.x, point.x),
            y: Math.min(startPoint.y, point.y),
            width: Math.abs(point.x - startPoint.x),
            height: Math.abs(point.y - startPoint.y)
        };
        drawPreview();
    });

    preview.addEventListener('pointerup', finishSelection);
    preview.addEventListener('pointercancel', finishSelection);

    idInput.addEventListener('change', () => {
        const file = idInput.files[0];

        if (!file) return;

        if (!['image/jpeg', 'image/png'].includes(file.type)) {
            idInput.value = '';
            showMessage(ocrResult, 'Choose a JPEG or PNG image.', false);
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            idInput.value = '';
            showMessage(ocrResult, 'The image must not exceed 5 MB.', false);
        }
    });

    uploadForm.addEventListener('submit', async event => {
        event.preventDefault();

        if (!uploadForm.reportValidity()) return;

        prepareAudio();
        stopCameraStream();
        clearCapturedImage();
        portraitSection.classList.add('d-none');
        registrationForm.classList.add('d-none');
        registrationTokenInput.value = '';
        scanButton.disabled = true;
        scanButton.textContent = 'Scanning ID...';
        ocrResult.classList.add('d-none');
        faceResult.classList.add('d-none');
        verificationCode = null;
        selectedImage = null;
        selection = null;
        resetPositioning();

        try {
            const response = await fetch(uploadUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: new FormData(uploadForm)
            });
            const data = await readJson(response, 'ID scanning returned an invalid response.');

            if (!response.ok) {
                throw new Error(
                    formatVerificationResponse(data, 'ID scanning failed.')
                );
            }

            if (
                data.ocr_status !== 'completed' ||
                data.id_completeness_status !== 'needs_review'
            ) {
                throw new Error(
                    'The ID could not pass the initial OCR checks. Please submit a clearer image.'
                );
            }

            verificationCode = data.verification_code;
            const imageUrl = URL.createObjectURL(idInput.files[0]);
            selectedImage = new Image();

            selectedImage.onload = async () => {
                preview.width = selectedImage.naturalWidth;
                preview.height = selectedImage.naturalHeight;
                selection = null;
                drawPreview();
                URL.revokeObjectURL(imageUrl);
                portraitSection.classList.remove('d-none');
                updateCompareButton();
                await startCameraStream();
            };

            selectedImage.onerror = () => {
                URL.revokeObjectURL(imageUrl);
                showMessage(ocrResult, 'Unable to display the uploaded ID.', false);
            };
            selectedImage.src = imageUrl;

            showMessage(
                ocrResult,
                'ID scanning completed. Select the portrait, then follow the live positioning instructions. Identity verification is not complete yet.',
                true
            );
        } catch (error) {
            showMessage(ocrResult, error.message, false);
            verificationCode = null;
        } finally {
            scanButton.disabled = false;
            scanButton.textContent = 'Scan Government ID';
        }
    });

    startCameraButton.addEventListener('click', startCameraStream);

    captureButton.addEventListener('click', async () => {
        if (
            !validationComplete ||
            !verificationCode ||
            !cameraStream ||
            cameraState !== CAMERA_STATES.READY_TO_CAPTURE ||
            selfieBlob
        ) {
            return;
        }

        if (!video.videoWidth || !video.videoHeight) {
            showMessage(faceResult, 'The camera is not ready yet.', false);
            return;
        }

        captureButton.disabled = true;
        captureButton.textContent = 'Capturing final selfie...';
        faceResult.classList.add('d-none');

        try {
            captureCanvas.width = video.videoWidth;
            captureCanvas.height = video.videoHeight;

            const captureContext = captureCanvas.getContext('2d');
            captureContext.drawImage(
                video,
                0,
                0,
                captureCanvas.width,
                captureCanvas.height
            );

            const capturedBlob = await new Promise((resolve, reject) => {
                captureCanvas.toBlob(blob => {
                    if (blob) {
                        resolve(blob);
                    } else {
                        reject(new Error('Unable to capture the final selfie.'));
                    }
                }, 'image/jpeg', 0.92);
            });

            const previewUrl = URL.createObjectURL(capturedBlob);

            try {
                await new Promise((resolve, reject) => {
                    selfiePreview.addEventListener('load', () => {
                        if (selfiePreview.naturalWidth && selfiePreview.naturalHeight) {
                            resolve();
                        } else {
                            reject(new Error('The captured photo could not be displayed.'));
                        }
                    }, { once: true });
                    selfiePreview.addEventListener('error', () => {
                        reject(new Error('The captured photo could not be displayed.'));
                    }, { once: true });
                    selfiePreview.src = previewUrl;
                });
            } catch (error) {
                URL.revokeObjectURL(previewUrl);
                selfiePreview.removeAttribute('src');
                throw error;
            }

            selfieBlob = capturedBlob;
            selfiePreviewUrl = previewUrl;
            cameraState = CAMERA_STATES.IMAGE_CAPTURED;
            selfiePreview.classList.remove('d-none');
            video.classList.add('d-none');
            cameraState = CAMERA_STATES.IMAGE_PREVIEW;
            faceInstruction.textContent = 'Face photo captured successfully!';
            captureProgress.textContent = selection
                ? 'Review your photo, then choose Confirm Photo or Retake Photo.'
                : 'Select the ID portrait above, then confirm this photo to continue.';
            captureButton.textContent = 'Final Selfie Captured';
            faceGuide.classList.add('d-none');
            updateCompareButton();
            updateCaptureButton();
            stopCameraStream();
        } catch (error) {
            captureButton.textContent = 'Take Final Selfie';
            showMessage(faceResult, error.message, false);
            updateCaptureButton();
        }
    });

    retakeButton.addEventListener('click', async () => {
        if (
            cameraState !== CAMERA_STATES.IMAGE_PREVIEW ||
            !selfieBlob ||
            !window.confirm('Retake the photo and repeat all five positioning steps?')
        ) {
            return;
        }

        clearCapturedImage();
        resetPositioning();
        faceResult.classList.add('d-none');
        await startCameraStream();
    });

    compareButton.addEventListener('click', async () => {
        if (
            !verificationCode ||
            !selection ||
            !validationComplete ||
            !selfieBlob ||
            cameraState !== CAMERA_STATES.IMAGE_PREVIEW
        ) {
            return;
        }

        cameraState = CAMERA_STATES.IMAGE_CONFIRMED;
        compareButton.disabled = true;
        compareButton.textContent = 'Confirming photo...';
        captureProgress.textContent =
            'Confirming your photo and comparing it with the ID portrait. Please wait.';
        faceResult.classList.add('d-none');

        const formData = new FormData();
        formData.append('face_image', selfieBlob, 'face-selfie.jpg');
        formData.append('crop_x', selection.x / preview.width);
        formData.append('crop_y', selection.y / preview.height);
        formData.append('crop_width', selection.width / preview.width);
        formData.append('crop_height', selection.height / preview.height);

        const comparisonUrl = comparisonUrlTemplate.replace(
            '__CODE__',
            encodeURIComponent(verificationCode)
        );

        try {
            const response = await fetch(comparisonUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: formData
            });
            const data = await readJson(
                response,
                'Face comparison returned an invalid response.'
            );

            if (!response.ok) {
                throw new Error(
                    formatVerificationResponse(data, 'Face comparison failed.')
                );
            }

            if (
                data.status !== 'verified' ||
                data.face_match_status !== 'matched' ||
                typeof data.registration_token !== 'string' ||
                data.registration_token.length !== 64
            ) {
                throw new Error(
                    'Automated verification did not return a valid registration token. Please try again.'
                );
            }

            registrationTokenInput.value = data.registration_token;
            const extracted = data.extracted_information || {};
            document.getElementById('ocr-review-name').textContent =
                extracted.full_name || 'Not detected';
            document.getElementById('ocr-review-birth-date').textContent =
                extracted.birth_date || 'Not detected';
            document.getElementById('ocr-review-address').textContent =
                extracted.address || 'Not detected';
            document.getElementById('ocr-review-id-number').textContent =
                extracted.id_number || 'Not detected';
            document.getElementById('ocr-review-expiration').textContent =
                extracted.expiration_date || 'Not detected';

            const birthDateInput = document.getElementById('birth_date');
            const addressInput = document.getElementById('address');

            if (
                extracted.birth_date &&
                /^\d{4}-\d{2}-\d{2}$/.test(extracted.birth_date)
            ) {
                const parsedDate = new Date(
                    extracted.birth_date + 'T00:00:00'
                );

                if (
                    !Number.isNaN(parsedDate.getTime()) &&
                    parsedDate.toISOString().slice(0, 10) === extracted.birth_date
                ) {
                    birthDateInput.value = extracted.birth_date;
                }
            }

            if (extracted.address) {
                addressInput.value = extracted.address;
            }

            registrationForm.classList.remove('d-none');
            registrationForm.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
            verificationCode = null;
            retakeButton.classList.add('d-none');
            compareButton.classList.add('d-none');
            confirmHelp.classList.add('d-none');
            showMessage(faceResult, data.message, true);
            stopCameraStream();
            startCameraButton.classList.add('d-none');
        } catch (error) {
            cameraState = CAMERA_STATES.IMAGE_PREVIEW;
            showMessage(faceResult, error.message, false);
            captureProgress.textContent =
                'Verification could not continue. Review the message below, then retry or retake your photo.';
            faceResult.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        } finally {
            compareButton.textContent = 'Confirm Photo';
            updateCompareButton();
        }
    });

    window.addEventListener('beforeunload', () => {
        stopCameraStream();

        if (selfiePreviewUrl) {
            URL.revokeObjectURL(selfiePreviewUrl);
        }

        if (audioContext) {
            audioContext.close();
        }
    });
}
