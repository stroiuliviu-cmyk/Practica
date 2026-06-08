<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    protected $table = 'categorii';
    public $timestamps = false;

    protected $fillable = ['nume', 'slug', 'parinte_id', 'descriere', 'imagine'];

    public function parinte(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parinte_id');
    }

    public function copii(): HasMany
    {
        return $this->hasMany(self::class, 'parinte_id');
    }

    public function produse(): HasMany
    {
        return $this->hasMany(Produs::class, 'categorie_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
