<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'status',
    'phone',
    'profile_photo_path',
    'last_login_at',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmailContract
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, MustVerifyEmailTrait;

    public const ROLE_FARMER = 'farmer';
    public const ROLE_STAFF = 'staff';
    public const ROLE_CHIEF = 'chief';
    public const ROLE_ADMINISTRATOR = 'administrator';

    public function farmer(): HasOne
    {
        return $this->hasOne(Farmer::class);
    }

    public function createdPrograms(): HasMany
    {
        return $this->hasMany(AssistanceProgram::class, 'created_by');
    }

    public function createdRequests(): HasMany
    {
        return $this->hasMany(AssistanceRequest::class, 'created_by');
    }

    public function reviewedRequests(): HasMany
    {
        return $this->hasMany(AssistanceRequest::class, 'reviewed_by');
    }

    public function releasedDistributions(): HasMany
    {
        return $this->hasMany(Distribution::class, 'released_by');
    }

    public function stockTransactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class, 'recorded_by');
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'created_by');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function hasVerifiedEmail(): bool
    {
        return $this->role !== self::ROLE_FARMER
            || ! is_null($this->email_verified_at);
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
        ];
    }
}
