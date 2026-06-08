<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProdusImagine extends Model
{
    protected $table = 'produse_imagini';
    public $timestamps = false;

    protected $fillable = ['produs_id', 'url', 'ordine'];

    public function produs(): BelongsTo
    {
        return $this->belongsTo(Produs::class, 'produs_id');
    }
}
