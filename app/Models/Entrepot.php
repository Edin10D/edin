<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Entrepot extends Model
{
    protected $fillable = [
        'nom', 'adresse', 'ville', 'code_postal', 'telephone',
    ];

    public function franchises(): HasMany
    {
        return $this->hasMany(Franchise::class);
    }
}
