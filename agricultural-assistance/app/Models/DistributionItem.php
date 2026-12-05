<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DistributionItem extends Model
{
    protected $fillable = [
        'distribution_id',
        'item_id',
        'quantity_released',
    ];

    protected function casts(): array
    {
        return [
            'quantity_released' => 'decimal:2',
        ];
    }

    public function distribution(): BelongsTo
    {
        return $this->belongsTo(Distribution::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}