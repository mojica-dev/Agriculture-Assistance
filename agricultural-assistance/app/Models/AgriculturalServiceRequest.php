<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgriculturalServiceRequest extends Model
{
    protected $fillable = [
        'request_code',
        'farmer_id',
        'agricultural_service_id',
        'machinery_type',
        'request_type',
        'status',
        'created_by',
        'reviewed_by',
        'reviewed_at',
        'review_remarks',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(Farmer::class);
    }

    public function agriculturalService(): BelongsTo
    {
        return $this->belongsTo(AgriculturalService::class, 'agricultural_service_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(AgriculturalServiceRequestStatusHistory::class);
    }
}