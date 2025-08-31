<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Franchise extends Model
{
    protected $fillable = [
        'nom','email','telephone','adresse','date_signature',
        'droit_entree','chiffre_affaires','entrepot_id','actif'
    ];

    public function entrepot(): BelongsTo { return $this->belongsTo(Entrepot::class); }
    public function camions(): HasMany { return $this->hasMany(Camion::class); }
    public function users(): HasMany { return $this->hasMany(User::class); }
    public function sales(): HasMany { return $this->hasMany(Sale::class); }
}
