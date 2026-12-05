<?php

namespace App\Services;

use App\Models\IdentityVerificationAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class IdentityVerificationAttemptService
{
    public const MAX_ATTEMPTS = 5;

    public const LOCKOUT_MINUTES = 5;

    private function sessionHash(Request $request): string
    {
        return hash('sha256', $request->session()->getId());
    }

    public function getAttemptRecord(Request $request): IdentityVerificationAttempt
    {
        return IdentityVerificationAttempt::firstOrCreate(
            ['session_hash' => $this->sessionHash($request)],
            ['failed_attempts' => 0]
        );
    }

    public function checkLockout(Request $request): array
    {
        $attempt = $this->getAttemptRecord($request);

        if ($attempt->locked_until && $attempt->locked_until->isFuture()) {
            return [
                'locked' => true,
                'remaining_seconds' => now()->diffInSeconds($attempt->locked_until),
                'failed_attempts' => $attempt->failed_attempts,
            ];
        }

        if ($attempt->locked_until && $attempt->locked_until->isPast()) {
            $attempt->update([
                'failed_attempts' => 0,
                'locked_until' => null,
            ]);
        }

        return [
            'locked' => false,
            'remaining_seconds' => 0,
            'failed_attempts' => $attempt->fresh()->failed_attempts,
        ];
    }

    public function recordFailure(Request $request): array
    {
        return DB::transaction(function () use ($request) {
            $attempt = IdentityVerificationAttempt::where(
                'session_hash',
                $this->sessionHash($request)
            )->lockForUpdate()->first();

            if (!$attempt) {
                $attempt = IdentityVerificationAttempt::create([
                    'session_hash' => $this->sessionHash($request),
                    'failed_attempts' => 0,
                ]);
            }

            if ($attempt->locked_until && $attempt->locked_until->isFuture()) {
                return [
                    'locked' => true,
                    'failed_attempts' => $attempt->failed_attempts,
                    'remaining_seconds' => now()->diffInSeconds($attempt->locked_until),
                ];
            }

            if ($attempt->locked_until && $attempt->locked_until->isPast()) {
                $attempt->failed_attempts = 0;
                $attempt->locked_until = null;
            }

            $attempt->failed_attempts++;
            $attempt->last_attempt_at = now();

            if ($attempt->failed_attempts >= self::MAX_ATTEMPTS) {
                $attempt->locked_until = now()->addMinutes(self::LOCKOUT_MINUTES);
            }

            $attempt->save();

            return [
                'locked' => (bool) $attempt->locked_until,
                'failed_attempts' => $attempt->failed_attempts,
                'remaining_seconds' => $attempt->locked_until
                    ? now()->diffInSeconds($attempt->locked_until)
                    : 0,
            ];
        });
    }

    public function resetAfterSuccessfulVerification(Request $request): void
    {
        $attempt = $this->getAttemptRecord($request);

        $attempt->update([
            'failed_attempts' => 0,
            'locked_until' => null,
            'last_attempt_at' => null,
        ]);
    }
}
