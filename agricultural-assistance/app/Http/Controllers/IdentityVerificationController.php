<?php

namespace App\Http\Controllers;

use App\Models\IdentityVerification;
use App\Services\FaceRecognitionService;
use App\Services\IdPortraitService;
use App\Services\IdentityVerificationAttemptService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class IdentityVerificationController extends Controller
{
    public function start(Request $request): JsonResponse
    {
        $attemptService = app(IdentityVerificationAttemptService::class);

        $attemptStatus = $attemptService->checkLockout($request);

        if ($attemptStatus['locked']) {
            return response()->json([
                'message' => __('identity-verification.attempts_locked_start'),
                'status' => 'locked',
                'locked' => true,
                'failed_attempts' => $attemptStatus['failed_attempts'],
                'remaining_attempts' => 0,
                'remaining_seconds' => $attemptStatus['remaining_seconds'],
            ], 429);
        }

        $validated = $request->validate([
            'id_type' => [
                'required',
                'in:national_id,drivers_license,passport,umid',
            ],
            'id_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        $image = $request->file('id_image');
        $verificationCode = (string) Str::uuid();

        $request->session()->put(
            'identity_verification_code',
            $verificationCode
        );

        $path = $image->store(
            'identity-verifications/' . $verificationCode,
            'local'
        );

        if (!$path) {
            $request->session()->forget('identity_verification_code');

            return response()->json([
                'message' => __('identity-verification.store_id_failed'),
                'status' => 'failed',
            ], 500);
        }

        try {
            $verification = IdentityVerification::create([
                'verification_code' => $verificationCode,
                'id_type' => $validated['id_type'],
                'id_image_path' => $path,
                'id_image_sha256' => hash_file(
                    'sha256',
                    $image->getRealPath()
                ),
                'ocr_status' => 'pending',
                'id_completeness_status' => 'pending',
                'face_match_status' => 'pending',
                'status' => 'pending',
                'expires_at' => now()->addMinutes(30),
            ]);
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);
            $request->session()->forget('identity_verification_code');

            throw $exception;
        }

        try {
            $ocrResult = app(FaceRecognitionService::class)
                ->scanId($image, $validated['id_type']);

            $ocrReadable = (bool) ($ocrResult['readable'] ?? false);
            $ocrComplete = ! empty($ocrResult['fields_complete']);
            $ocrPassed = $ocrReadable && $ocrComplete;

            $verification->update([
                'ocr_status' => $ocrReadable ? 'completed' : 'failed',
                'extracted_text' => $ocrResult['extracted_text'] ?? '',
                'extracted_full_name' => $ocrResult['extracted_fields']['full_name'] ?? null,
                'extracted_birth_date' => $ocrResult['extracted_fields']['birth_date'] ?? null,
                'extracted_address' => $ocrResult['extracted_fields']['address'] ?? null,
                'extracted_id_number' => $ocrResult['extracted_fields']['id_number'] ?? null,
                'extracted_expiration_date' => $ocrResult['extracted_fields']['expiration_date'] ?? null,
                'ocr_word_count' => $ocrResult['word_count'] ?? 0,
                'ocr_readability_score' => $ocrResult['readability_score'] ?? 0,
                'id_readability_score' => $ocrResult['readability_score'] ?? 0,
                'id_completeness_status' => $ocrComplete
                    ? 'needs_review'
                    : 'incomplete',
                'status' => $ocrPassed ? 'pending' : 'failed',
                'failure_reason' => $ocrPassed
                    ? null
                    : 'The submitted ID failed the initial readability or completeness checks.',
            ]);

            if (!$ocrPassed) {
                $attemptStatus = $attemptService->recordFailure($request);

                Storage::disk('local')->delete($path);

                $verification->update([
                    'id_image_path' => null,
                ]);

                $request->session()->forget('identity_verification_code');

                return response()->json([
                    'message' => $attemptStatus['locked']
                        ? __('identity-verification.attempts_locked')
                        : __('identity-verification.initial_id_check_failed'),
                    'status' => 'failed',
                    'locked' => $attemptStatus['locked'],
                    'failed_attempts' => $attemptStatus['failed_attempts'],
                    'remaining_attempts' => max(
                        0,
                        IdentityVerificationAttemptService::MAX_ATTEMPTS
                            - $attemptStatus['failed_attempts']
                    ),
                    'remaining_seconds' => $attemptStatus['remaining_seconds'],
                ], $attemptStatus['locked'] ? 429 : 422);
            }

        } catch (RuntimeException $exception) {
            Storage::disk('local')->delete($path);

            $verification->update([
                'ocr_status' => 'failed',
                'status' => 'failed',
                'id_image_path' => null,
                'failure_reason' => 'ID text extraction service is unavailable.',
            ]);

            $request->session()->forget('identity_verification_code');

            return response()->json([
                'message' => __('identity-verification.id_processing_failed'),
                'status' => 'failed',
            ], 503);
        }

        return response()->json([
            'message' => __('identity-verification.id_received'),
            'verification_code' => $verification->verification_code,
            'status' => $verification->status,
            'ocr_status' => $verification->ocr_status,
            'id_completeness_status' => $verification->id_completeness_status,
            'face_match_status' => $verification->face_match_status,
        ], 201);
    }

    public function compareFace(
        Request $request,
        string $verificationCode,
        IdPortraitService $portraitService
    ): JsonResponse {
        $attemptService = app(IdentityVerificationAttemptService::class);

        $attemptStatus = $attemptService->checkLockout($request);

        if ($attemptStatus['locked']) {
            return response()->json([
                'message' => __('identity-verification.attempts_locked_compare'),
                'status' => 'locked',
                'locked' => true,
                'failed_attempts' => $attemptStatus['failed_attempts'],
                'remaining_attempts' => 0,
                'remaining_seconds' => $attemptStatus['remaining_seconds'],
            ], 429);
        }

        $validated = $request->validate([
            'face_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
            ],
            'crop_x' => ['required', 'numeric', 'between:0,1'],
            'crop_y' => ['required', 'numeric', 'between:0,1'],
            'crop_width' => ['required', 'numeric', 'gt:0', 'lte:1'],
            'crop_height' => ['required', 'numeric', 'gt:0', 'lte:1'],
        ]);

        $verification = IdentityVerification::where(
            'verification_code',
            $verificationCode
        )->first();

        if (!$verification) {
            return response()->json([
                'message' => __('identity-verification.record_not_found'),
            ], 404);
        }

        if (
            ! hash_equals(
                (string) $request->session()->get(
                    'identity_verification_code',
                    ''
                ),
                $verificationCode
            )
        ) {
            return response()->json([
                'message' => __('identity-verification.wrong_session'),
            ], 403);
        }

        if (
            !$verification->expires_at ||
            $verification->expires_at->isPast()
        ) {
            if ($verification->id_image_path) {
                Storage::disk('local')->delete(
                    $verification->id_image_path
                );

                $verification->update([
                    'id_image_path' => null,
                ]);
            }

            $request->session()->forget('identity_verification_code');

            return response()->json([
                'message' => __('identity-verification.session_expired'),
            ], 410);
        }

        if (
            $verification->ocr_status !== 'completed' ||
            $verification->id_completeness_status !== 'needs_review'
        ) {
            return response()->json([
                'message' => __('identity-verification.initial_ocr_required'),
            ], 422);
        }

        if (
            !$verification->id_image_path ||
            ! Storage::disk('local')->exists($verification->id_image_path)
        ) {
            return response()->json([
                'message' => __('identity-verification.stored_id_unavailable'),
            ], 422);
        }

        $idImagePath = Storage::disk('local')->path(
            $verification->id_image_path
        );

        $portrait = null;

        try {
            $portrait = $portraitService->crop(
                $idImagePath,
                (float) $validated['crop_x'],
                (float) $validated['crop_y'],
                (float) $validated['crop_width'],
                (float) $validated['crop_height']
            );

            $result = app(FaceRecognitionService::class)->compareFaces(
                $portrait,
                $validated['face_image']
            );

            $matched = (bool) (
                $result['similarity_threshold_passed'] ?? false
            );

            $verification->update([
                'face_match_status' => $matched
                    ? 'matched'
                    : 'not_matched',
                'face_match_score' => $result['similarity'] ?? null,
                'face_match_threshold' => $result['threshold'] ?? null,
                'status' => 'pending',
                'failure_reason' => $matched
                    ? null
                    : 'Preliminary face comparison did not meet the configured threshold.',
            ]);

            if (!$matched) {
                $attemptStatus = $attemptService->recordFailure($request);

                if ($attemptStatus['locked']) {
                    if ($verification->id_image_path) {
                        Storage::disk('local')->delete(
                            $verification->id_image_path
                        );

                        $verification->update([
                            'id_image_path' => null,
                        ]);
                    }

                    $request->session()->forget('identity_verification_code');
                }

                return response()->json([
                    'message' => $attemptStatus['locked']
                        ? __('identity-verification.attempts_locked')
                        : __('identity-verification.comparison_threshold_failed'),
                    'face_match_status' => 'not_matched',
                    'status' => 'failed',
                    'locked' => $attemptStatus['locked'],
                    'failed_attempts' => $attemptStatus['failed_attempts'],
                    'remaining_attempts' => max(
                        0,
                        IdentityVerificationAttemptService::MAX_ATTEMPTS
                            - $attemptStatus['failed_attempts']
                    ),
                    'remaining_seconds' => $attemptStatus['remaining_seconds'],
                    'liveness_status' => 'not_assessed',
                    'liveness_assessed' => false,
                    'identity_verified' => false,
                ], $attemptStatus['locked'] ? 429 : 422);
            }

            $registrationToken = Str::random(64);

            $verification->update([
                'status' => 'verified',
                'verified_at' => now(),
                'registration_token_hash' => hash(
                    'sha256',
                    $registrationToken
                ),
                'failure_reason' => null,
            ]);

            if ($verification->id_image_path) {
                Storage::disk('local')->delete(
                    $verification->id_image_path
                );

                $verification->update([
                    'id_image_path' => null,
                ]);
            }

            $request->session()->forget('identity_verification_code');

            return response()->json([
                'message' => __('identity-verification.verification_success'),
                'face_match_status' => $verification->face_match_status,
                'status' => 'verified',
                'manual_review_required' => false,
                'liveness_status' => 'not_assessed',
                'liveness_assessed' => false,
                'identity_verified' => false,
                'automated_checks_passed' => true,
                'registration_token' => $registrationToken,
                'extracted_information' => [
                    'full_name' => $verification->extracted_full_name,
                    'birth_date' => $verification->extracted_birth_date,
                    'address' => $verification->extracted_address,
                    'id_number' => $verification->extracted_id_number,
                    'expiration_date' => $verification->extracted_expiration_date,
                ],
            ]);

        } catch (RuntimeException $exception) {
            $serviceException = $exception->getPrevious();

            if (
                $serviceException instanceof RequestException &&
                $serviceException->response->status() === 400
            ) {
                $detail = $serviceException->response->json('detail');

                return response()->json([
                    'message' => is_string($detail)
                        ? $this->translateFaceServiceDetail($detail)
                        : __('identity-verification.face_validation_failed'),
                ], 422);
            }

            report($exception);

            return response()->json([
                'message' => __('identity-verification.face_service_unavailable'),
            ], 503);

        } finally {
            if ($portrait && is_file($portrait->getRealPath())) {
                @unlink($portrait->getRealPath());
            }
        }
    }

    private function translateFaceServiceDetail(string $detail): string
    {
        $prefix = null;

        foreach ([
            'ID portrait: ' => __('identity-verification.id_portrait_prefix'),
            'Final selfie: ' => __('identity-verification.final_selfie_prefix'),
        ] as $englishPrefix => $localizedPrefix) {
            if (str_starts_with($detail, $englishPrefix)) {
                $prefix = $localizedPrefix;
                $detail = substr($detail, strlen($englishPrefix));
                break;
            }
        }

        if (preg_match(
            '/^The image resolution is too small\. Minimum dimensions are (\d+) x (\d+) pixels\.$/',
            $detail,
            $matches
        )) {
            $detail = __('identity-verification.image_resolution_small', [
                'width' => $matches[1],
                'height' => $matches[2],
            ]);
        } else {
            $serviceDetails = __('identity-verification.service_details');
            $detail = $serviceDetails[$detail] ?? $detail;
        }

        return $prefix
            ? __('identity-verification.face_service_detail', [
                'prefix' => $prefix,
                'detail' => $detail,
            ])
            : $detail;
    }
}
