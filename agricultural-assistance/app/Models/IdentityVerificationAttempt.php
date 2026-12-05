<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdentityVerificationAttempt extends Model
{
    protected $fillable = [
        'session_hash',
        'failed_attempts',
        'locked_until',
        'last_attempt_at',
    ];

    protected function casts(): array
    {
        return [
            'failed_attempts' => 'integer',
            'locked_until' => 'datetime',
            'last_attempt_at' => 'datetime',
        ];
    }
}
