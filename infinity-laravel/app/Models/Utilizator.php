<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\Passwords\CanResetPassword as CanResetPasswordTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class Utilizator extends Model implements AuthenticatableContract, CanResetPassword, FilamentUser, HasName
{
    use Authenticatable, CanResetPasswordTrait, Notifiable;

    /** Filament: doar admin-ii pot accesa /admin */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->rol === 'admin';
    }

    /** Filament: numele afișat în topbar admin */
    public function getFilamentName(): string
    {
        return trim("{$this->prenume} {$this->nume}");
    }

    protected $table = 'utilizatori';
    public $timestamps = false;

    protected $fillable = [
        'nume', 'prenume', 'email', 'parola_hash', 'telefon', 'rol', 'remember_token',
    ];

    protected $hidden = ['parola_hash', 'remember_token'];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    /** Laravel Auth folosește getAuthPassword() — îl mapăm la parola_hash */
    public function getAuthPassword()
    {
        return $this->parola_hash;
    }

    /** Permite să scriem $user->password = '...' și se va hash-ui automat în parola_hash */
    public function setPasswordAttribute(string $value): void
    {
        $this->attributes['parola_hash'] = Hash::make($value);
    }

    /** Numele afișat (pentru notificări etc.) */
    public function getNameAttribute(): string
    {
        return trim("{$this->prenume} {$this->nume}");
    }

    public function comenzi(): HasMany
    {
        return $this->hasMany(Comanda::class, 'utilizator_id');
    }

    public function isAdmin(): bool
    {
        return $this->rol === 'admin';
    }
}
