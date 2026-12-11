<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class IdentityVerification extends Model
{
    protected $fillable = [
        'verification_code',
        'registration_token_hash',
        'farmer_id',
        'id_type',
        'id_image_path',
        'id_image_sha256',
        'ocr_status',
        'extracted_text',
        'ocr_word_count',
        'ocr_readability_score',
        'extracted_full_name',
        'extracted_birth_date',
        'extracted_address',
        'extracted_id_number',
        'extracted_expiration_date',
        'verified_id_number',
        'verified_id_number_hmac',
        'id_readability_score',
        'id_completeness_status',
        'face_match_status',
        'face_match_score',
        'face_match_threshold',
        'status',
        'failure_reason',
        'verified_at',
        'expires_at',
    ];

    public function farmer(): BelongsTo
{
    return $this->belongsTo(Farmer::class);
}

    protected function casts(): array
    {
        return [
            'extracted_full_name' => 'encrypted',
            'extracted_birth_date' => 'encrypted',
            'extracted_address' => 'encrypted',
            'extracted_id_number' => 'encrypted',
            'extracted_expiration_date' => 'encrypted',
            'verified_id_number' => 'encrypted',
            'id_readability_score' => 'decimal:3',
            'face_match_score' => 'decimal:6',
            'face_match_threshold' => 'decimal:6',
            'verified_at' => 'datetime',
            'expires_at' => 'datetime',
            'extracted_text' => 'encrypted',
            'ocr_word_count' => 'integer',
            'ocr_readability_score' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (IdentityVerification $verification) {
            if (empty($verification->verification_code)) {
                $verification->verification_code = (string) Str::uuid();
            }
        });
    }
}
