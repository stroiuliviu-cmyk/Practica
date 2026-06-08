<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comanda extends Model
{
    protected $table = 'comenzi';
    public $timestamps = false;

    protected $fillable = [
        'utilizator_id', 'total', 'status',
        'nume_livrare', 'telefon', 'email', 'adresa', 'oras', 'observatii',
    ];

    protected $casts = [
        'total'      => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function utilizator(): BelongsTo
    {
        return $this->belongsTo(Utilizator::class, 'utilizator_id');
    }

    public function produse(): HasMany
    {
        return $this->hasMany(ComandaProdus::class, 'comanda_id');
    }
}
