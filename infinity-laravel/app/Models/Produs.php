<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produs extends Model
{
    protected $table = 'produse';
    public $timestamps = false;

    protected $fillable = [
        'categorie_id', 'nume', 'slug', 'cod', 'descriere', 'pret', 'stoc',
        'material', 'culoare', 'dimensiuni', 'producator',
        'imagine_principala', 'activ',
    ];

    protected $casts = [
        'pret'       => 'decimal:2',
        'stoc'       => 'integer',
        'activ'      => 'boolean',
        'created_at' => 'datetime',
    ];

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function imagini(): HasMany
    {
        return $this->hasMany(ProdusImagine::class, 'produs_id')->orderBy('ordine');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Scope-uri */
    public function scopeActiv($q)
    {
        return $q->where('activ', 1);
    }

    /** Helper-i */
    public function imagineUrl(): string
    {
        if ($this->imagine_principala
            && file_exists(public_path('assets/img/produse/' . $this->imagine_principala))) {
            return asset('assets/img/produse/' . $this->imagine_principala);
        }
        return asset('assets/img/placeholder.svg');
    }

    public function pretFormatat(): string
    {
        if ($this->pret <= 0) {
            return 'Preț la cerere';
        }
        return number_format((float) $this->pret, 0, '.', ' ') . ' MDL';
    }

    public function inStoc(): bool
    {
        return $this->stoc > 0;
    }

    public function laCerere(): bool
    {
        return $this->cod === null || $this->stoc === 0;
    }
}
