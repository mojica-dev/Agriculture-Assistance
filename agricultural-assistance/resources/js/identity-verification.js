import { FaceLandmarker, FilesetResolver } from '@mediapipe/tasks-vision';

import {
    DISTANCE_VALIDATION,
    matchesPositionStep,
    measureFace,
    smoothFaceWidth
} from './face-positioning.js';

const root = document.getElementById('identity-verification');

if (root) {
    const messages = JSON.parse(root.dataset.messages);
    const text = (key, replacements = {}) =>
        Object.entries(replacements).reduce(
            (message, [name, value]) =>
                message.replaceAll(`:${name}`, String(value)),
            messages[key]
        );
    const POSITIONING_STEPS = [
        { pose: 'front', instruction: text('pose_front') },
        { pose: 'left', instruction: text('pose_left') },
        { pose: 'right', instruction: text('pose_right') },
        { pose: 'closer', instruction: text('pose_closer') },
        { pose: 'farther', instruction: text('pose_farther') }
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

        if (
            root.dataset.locale === 'fil' &&
            message === 'The given data was invalid.'
        ) {
            message = text('validation_failed');
        }

        if (data?.locked) {
            const seconds = Number(data.remaining_seconds || 0);
            const minutes = Math.ceil(seconds / 60);
            message += text('locked_suffix', { minutes });
            message += text('contact_support_suffix');
        } else if (data?.failed_attempts !== undefined) {
            message += text('failed_attempts', {
                failed: data.failed_attempts
            });

            if (data?.remaining_attempts !== undefined) {
                message += text('remaining_attempts', {
                    remaining: data.remaining_attempts
                });
            }
        }

        return message;
    }

    function runtimeErrorMessage(error, fallbackKey) {
        if (root.dataset.locale === 'fil') {
            const translatedErrors = {
                NotAllowedError: text('camera_permission_denied'),
                PermissionDeniedError: text('camera_permission_denied'),
                NotFoundError: text('camera_not_found'),
                NotReadableError: text('camera_in_use')
            };
            const translatedError = translatedErrors[error?.name];

            if (translatedError) return translatedError;
        }

        return error?.message || text(fallbackKey);
    }

    function userFacingErrorMessage(error, fallbackKey) {
        if (
            root.dataset.locale === 'fil' &&
            error?.name === 'TypeError'
        ) {
            return text('network_error');
        }

        return error?.message || text(fallbackKey);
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
        const scale = Math.min(
            rect.width / preview.width,
            rect.height / preview.height
        );
        const renderedWidth = preview.width * scale;
        const renderedHeight = preview.height * scale;
        const offsetX = (rect.width - renderedWidth) / 2;
        const offsetY = (rect.height - renderedHeight) / 2;

        return {
            x: Math.max(0, Math.min(
                preview.width,
                (event.clientX - rect.left - offsetX) / scale
            )),
            y: Math.max(0, Math.min(
                preview.height,
                (event.clientY - rect.top - offsetY) / scale
            ))
        };
    }

    function updateCompareButton() {
        const isPreview = cameraState === CAMERA_STATES.IMAGE_PREVIEW;

        compareButton.classList.toggle('d-none', !isPreview);
        confirmHelp.classList.toggle('d-none', !isPreview);
        confirmHelp.textContent = selection
            ? text('confirm_help')
            : text('select_portrait_to_enable');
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
            faceInstruction.textContent = text('all_positioning_passed');
            captureProgress.textContent = text('positioning_complete');
            return;
        }

        faceInstruction.textContent = text('positioning_step', {
            current: stepIndex + 1,
            total: POSITIONING_STEPS.length,
            instruction: step.instruction
        });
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
            text('positioning_next', {
                current: stepIndex + 1,
                total: POSITIONING_STEPS.length
            })
        );
    }

    function checkFaceFraming(face) {
        if (!face.fitsOval) {
            return text('face_inside_oval');
        }

        if (
            face.minX < 0.035 ||
            face.maxX > 0.965 ||
            face.minY < 0.025 ||
            face.maxY > 0.975
        ) {
            return text('face_visible_inside_oval');
        }

        if (
            face.width < 0.18 ||
            face.width > 0.62 ||
            Math.abs(face.centerX - 0.5) > 0.16 ||
            face.centerY < 0.30 ||
            face.centerY > 0.72
        ) {
            return text('center_face');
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
            return text('lighting_face_visible');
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
            return text('lighting_too_dark');
        }

        if (average > 238) {
            return text('lighting_too_bright');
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
                text('face_visible_well_lit', {
                    instruction: step.instruction
                })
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
            ? text('movement_detected')
            : text('hold_steady', {
                seconds: (remaining / 1000).toFixed(1)
            })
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
        renderPositioningStatus(text('keep_face_visible_lit'));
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
                        ? text('no_face_detected')
                        : text('multiple_faces_detected')
                );
            } else {
                const face = measureFace(result.faceLandmarks[0]);

                if (!face) {
                    stepStartedAt = null;
                    resetFaceSizeFilter();
                    renderPositioningStatus(
                        text('unable_track_face')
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
                captureProgress.textContent = text('tracking_temporary_issue');
                animationFrame = requestAnimationFrame(analyzeFrame);
                return;
            }

            consecutiveTrackingErrors += 1;
            cameraState = CAMERA_STATES.LIVE_CAMERA_PREVIEW;
            faceInstruction.textContent = text('tracking_paused');
            captureProgress.textContent = text('tracking_retry_instruction');
            startCameraButton.textContent = text('retry_face_tracking');
            startCameraButton.classList.remove('d-none');
            showCameraStatus(
                text('tracking_paused_status')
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
                        text('tracking_load_failed', {
                            detail: cpuError.message || gpuError.message
                        })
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
        startCameraButton.textContent = text('starting_camera');
        faceInstruction.textContent = text('loading_camera_model');

        try {
            if (!navigator.mediaDevices?.getUserMedia) {
                throw new Error(text('camera_requires_secure_context'));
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
            showCameraStatus(text('starting_camera_tracking'));

            const activeStream = cameraStream;
            activeStream.getVideoTracks().forEach(track => {
                track.addEventListener('ended', () => {
                    if (cameraStream !== activeStream) return;

                    stopCameraStream();
                    resetPositioning();
                    startCameraButton.textContent = text('restart_camera');
                    startCameraButton.classList.remove('d-none');
                    showCameraStatus(
                        text('camera_feed_ended')
                    );
                }, { once: true });
            });

            await video.play();

            await loadFaceLandmarker();

            startCameraButton.classList.add('d-none');
            startCameraButton.disabled = false;
            startCameraButton.textContent = text('start_camera');
            faceResult.classList.add('d-none');
            beginFaceTracking();
        } catch (error) {
            cameraState = null;
            stopCameraStream();
            startCameraButton.classList.remove('d-none');
            startCameraButton.disabled = false;
            startCameraButton.textContent = text('retry_camera');
            const message = runtimeErrorMessage(error, 'camera_start_failed');
            showCameraStatus(message);
            faceInstruction.textContent = text('camera_permission_guidance');
            showMessage(
                faceResult,
                message || text('face_positioning_failed'),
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
        captureButton.textContent = text('take_selfie');
        compareButton.textContent = text('confirm_button');
        renderPositioningStatus(text('camera_waiting'));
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
            cropStatus.textContent = text('crop_too_small', {
                width: MIN_ID_PORTRAIT_PIXELS,
                height: MIN_ID_PORTRAIT_PIXELS
            });
        } else {
            cropStatus.textContent = text('crop_selected');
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
            showMessage(ocrResult, text('jpeg_png_required'), false);
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            idInput.value = '';
            showMessage(ocrResult, text('image_over_5mb'), false);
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
        scanButton.textContent = text('scanning_id');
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
            const data = await readJson(
                response,
                text('invalid_id_scan_response')
            );

            if (!response.ok) {
                throw new Error(
                    formatVerificationResponse(data, text('id_scan_failed'))
                );
            }

            if (
                data.ocr_status !== 'completed' ||
                data.id_completeness_status !== 'needs_review'
            ) {
                throw new Error(
                    text('id_ocr_initial_check_failed')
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
                showMessage(
                    ocrResult,
                    text('uploaded_id_display_failed'),
                    false
                );
            };
            selectedImage.src = imageUrl;

            showMessage(
                ocrResult,
                text('id_scan_complete'),
                true
            );
        } catch (error) {
            showMessage(
                ocrResult,
                userFacingErrorMessage(error, 'id_scan_failed'),
                false
            );
            verificationCode = null;
        } finally {
            scanButton.disabled = false;
            scanButton.textContent = text('id_scan_button');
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
            showMessage(faceResult, text('camera_not_ready'), false);
            return;
        }

        captureButton.disabled = true;
        captureButton.textContent = text('capturing_selfie');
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
                        reject(new Error(text('selfie_capture_failed')));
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
                            reject(new Error(text('photo_display_failed')));
                        }
                    }, { once: true });
                    selfiePreview.addEventListener('error', () => {
                        reject(new Error(text('photo_display_failed')));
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
            faceInstruction.textContent = text('face_captured');
            captureProgress.textContent = selection
                ? text('review_or_retake')
                : text('select_portrait_to_continue');
            captureButton.textContent = text('selfie_captured');
            faceGuide.classList.add('d-none');
            updateCompareButton();
            updateCaptureButton();
            stopCameraStream();
        } catch (error) {
            captureButton.textContent = text('take_selfie');
            showMessage(faceResult, error.message, false);
            updateCaptureButton();
        }
    });

    retakeButton.addEventListener('click', async () => {
        if (
            cameraState !== CAMERA_STATES.IMAGE_PREVIEW ||
            !selfieBlob ||
            !window.confirm(text('retake_confirmation'))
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
        compareButton.textContent = text('confirming_photo');
        captureProgress.textContent = text('comparing_photo');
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
                text('invalid_comparison_response')
            );

            if (!response.ok) {
                throw new Error(
                    formatVerificationResponse(data, text('comparison_failed'))
                );
            }

            if (
                data.status !== 'verified' ||
                data.face_match_status !== 'matched' ||
                typeof data.registration_token !== 'string' ||
                data.registration_token.length !== 64
            ) {
                throw new Error(
                    text('invalid_registration_token')
                );
            }

            registrationTokenInput.value = data.registration_token;
            const extracted = data.extracted_information || {};
            document.getElementById('ocr-review-name').textContent =
                extracted.full_name || text('not_detected');
            document.getElementById('ocr-review-birth-date').textContent =
                extracted.birth_date || text('not_detected');
            document.getElementById('ocr-review-address').textContent =
                extracted.address || text('not_detected');
            document.getElementById('ocr-review-id-number').textContent =
                extracted.id_number || text('not_detected');
            document.getElementById('ocr-review-expiration').textContent =
                extracted.expiration_date || text('not_detected');
            document.getElementById('id_number').value =
                extracted.id_number || '';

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
            showMessage(
                faceResult,
                userFacingErrorMessage(error, 'comparison_failed'),
                false
            );
            captureProgress.textContent =
                text('verification_continue_failed');
            faceResult.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        } finally {
            compareButton.textContent = text('confirm_button');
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
