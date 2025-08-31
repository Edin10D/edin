<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Config;
use Illuminate\Validation\ValidationException;

class PurchaseOrder extends Model
{
    protected $fillable = [
        'franchise_id',
        'ordered_at',
        'status',
        'lines',
    ];

    protected $casts = [
        'ordered_at' => 'date',
        'lines' => 'array',
    ];

    public function franchise(): BelongsTo
    {
        return $this->belongsTo(Franchise::class);
    }

    // total = somme des montants des lignes
    public function getTotalAttribute(): float
    {
        return collect($this->lines ?? [])
            ->sum(fn ($l) => (float) ($l['amount'] ?? 0));
    }

    // montant interne = lignes dont source === 'internal'
    public function getInternalAmountAttribute(): float
    {
        return collect($this->lines ?? [])
            ->where('source', 'internal')
            ->sum(fn ($l) => (float) ($l['amount'] ?? 0));
    }

    public function ensureComplianceOrFail(): void
    {
        // ⛳ Toggle via config: désactive la règle si ENFORCE_8020=false (en .env)
        if (! Config::get('business.enforce_8020', true)) {
            return;
        }

        // on n’impose la règle que si la commande est "validée"
        if ($this->status !== 'validated') {
            return;
        }

        $total = $this->total;
        if ($total <= 0) {
            throw ValidationException::withMessages([
                'lines' => 'La commande doit contenir au moins une ligne avec un montant > 0.',
            ]);
        }

        $internal = $this->internal_amount;
        if (($internal / $total) < 0.8) {
            throw ValidationException::withMessages([
                'lines' => 'Règle 80/20 non respectée : au moins 80% du montant doit provenir des entrepôts.',
            ]);
        }
    }

    protected static function booted(): void
    {
        static::saving(function (PurchaseOrder $order) {
            $order->ensureComplianceOrFail();
        });
    }
}
