<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    protected $fillable = [
        'franchise_id',
        'sold_at',
        'status',
        'lines',
    ];

    protected $casts = [
        'sold_at' => 'date',
        'lines' => 'array',
    ];

    public function franchise(): BelongsTo
    {
        return $this->belongsTo(Franchise::class);
    }

    public function getTotalAttribute(): float
    {
        return collect($this->lines ?? [])->sum(fn ($l) => (float)($l['amount'] ?? 0));
    }
}
