<?php

namespace App\Services;

use App\Models\IdentityVerification;
use RuntimeException;

class IdentityNumberService
{
    public function normalize(string $identifier): string
    {
        return preg_replace('/[^A-Z0-9]/', '', strtoupper($identifier)) ?? '';
    }

    public function fingerprint(string $idType, string $identifier): string
    {
        $normalized = $this->normalize($identifier);

        if (strlen($normalized) < 4 || strlen($normalized) > 64) {
            throw new RuntimeException('The ID number is invalid.');
        }

        return $this->fingerprintWithKey(
            $idType,
            $normalized,
            $this->lookupKeys()[0]
        );
    }

    public function isAlreadyRegistered(
        string $idType,
        string $identifier,
        ?int $excludeVerificationId = null
    ): bool {
        $normalized = $this->normalize($identifier);
        $fingerprints = array_map(
            fn (string $key) => $this->fingerprintWithKey(
                $idType,
                $normalized,
                $key
            ),
            $this->lookupKeys()
        );

        $registered = IdentityVerification::query()
            ->whereIn('verified_id_number_hmac', $fingerprints)
            ->when(
                $excludeVerificationId,
                fn ($query) => $query->where('id', '!=', $excludeVerificationId)
            )
            ->exists();

        if ($registered) {
            return true;
        }

        $legacyVerifications = IdentityVerification::query()
            ->where('id_type', $idType)
            ->whereNotNull('farmer_id')
            ->whereNull('verified_id_number_hmac')
            ->select([
                'id',
                'verified_id_number',
                'extracted_id_number',
            ])
            ->when(
                $excludeVerificationId,
                fn ($query) => $query->where('id', '!=', $excludeVerificationId)
            )
            ->cursor();

        foreach ($legacyVerifications as $verification) {
            $storedIdentifier = $verification->verified_id_number
                ?? $verification->extracted_id_number;

            if (
                $storedIdentifier !== null &&
                hash_equals($normalized, $this->normalize($storedIdentifier))
            ) {
                return true;
            }
        }

        return false;
    }

    private function lookupKeys(): array
    {
        $configuredKeys = array_merge(
            [config('app.key')],
            config('app.previous_keys', [])
        );
        $lookupKeys = [];

        foreach ($configuredKeys as $configuredKey) {
            if (!is_string($configuredKey) || $configuredKey === '') {
                continue;
            }

            $key = str_starts_with($configuredKey, 'base64:')
                ? base64_decode(substr($configuredKey, 7), true)
                : $configuredKey;

            if (!is_string($key) || $key === '') {
                throw new RuntimeException(
                    'An application encryption key is invalid.'
                );
            }

            $lookupKeys[] = hash_hmac(
                'sha256',
                'agriculture-assistance:identity-number-lookup:v1',
                $key,
                true
            );
        }

        if ($lookupKeys === []) {
            throw new RuntimeException(
                'The application encryption key is not configured.'
            );
        }

        return array_values(array_unique($lookupKeys));
    }

    private function fingerprintWithKey(
        string $idType,
        string $normalizedIdentifier,
        string $key
    ): string {
        return hash_hmac(
            'sha256',
            $idType . ':' . $normalizedIdentifier,
            $key
        );
    }
}
