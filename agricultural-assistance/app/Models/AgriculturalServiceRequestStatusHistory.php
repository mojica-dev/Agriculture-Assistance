<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgriculturalServiceRequestStatusHistory extends Model
{
    protected $fillable = [
        'agricultural_service_request_id',
        'previous_status',
        'new_status',
        'changed_by',
        'remarks',
    ];

    public function agriculturalServiceRequest(): BelongsTo
    {
        return $this->belongsTo(AgriculturalServiceRequest::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}