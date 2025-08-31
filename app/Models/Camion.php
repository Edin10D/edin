<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Camion extends Model
{
    protected $fillable = [
        'franchise_id',
        'immatriculation',
        'marque',
        'modele',
        'kilometrage',
        'etat',
        'date_derniere_revision',
        'emplacements',
        'entretiens',
    ];

    protected $casts = [
        'date_derniere_revision' => 'date',
        'emplacements' => 'array',
        'entretiens' => 'array',
    ];

    public function franchise(): BelongsTo
    {
        return $this->belongsTo(Franchise::class);
    }
}
