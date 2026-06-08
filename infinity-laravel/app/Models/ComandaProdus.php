<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComandaProdus extends Model
{
    protected $table = 'comanda_produse';
    public $timestamps = false;

    protected $fillable = [
        'comanda_id', 'produs_id', 'cantitate', 'pret_unitar', 'nume_produs',
    ];

    protected $casts = [
        'pret_unitar' => 'decimal:2',
        'cantitate'   => 'integer',
    ];

    public function comanda(): BelongsTo
    {
        return $this->belongsTo(Comanda::class, 'comanda_id');
    }

    public function produs(): BelongsTo
    {
        return $this->belongsTo(Produs::class, 'produs_id');
    }
}
