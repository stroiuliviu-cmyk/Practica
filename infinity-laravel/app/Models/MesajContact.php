<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MesajContact extends Model
{
    protected $table = 'mesaje_contact';
    public $timestamps = false;

    protected $fillable = ['nume', 'email', 'telefon', 'mesaj', 'citit'];

    protected $casts = [
        'citit'      => 'boolean',
        'created_at' => 'datetime',
    ];
}
