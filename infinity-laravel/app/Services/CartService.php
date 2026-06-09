<?php

namespace App\Services;

use App\Models\Produs;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class CartService
{
    private const KEY = 'cos';

    /** Returnează [produs_id => cantitate] */
    public function items(): array
    {
        return Session::get(self::KEY, []);
    }

    public function add(int $produsId, int $cantitate = 1): void
    {
        $produs = Produs::activ()->find($produsId);
        if (!$produs || $produs->stoc <= 0) return;

        $items = $this->items();
        $cantitateNoua = ($items[$produsId] ?? 0) + $cantitate;
        // Nu permitem mai mult decât stocul disponibil
        $items[$produsId] = min($cantitateNoua, $produs->stoc);
        Session::put(self::KEY, $items);
    }

    public function set(int $produsId, int $cantitate): void
    {
        $items = $this->items();
        if ($cantitate <= 0) {
            unset($items[$produsId]);
        } else {
            // Limităm la stocul disponibil
            $produs = Produs::activ()->find($produsId);
            $max = $produs ? max(1, $produs->stoc) : $cantitate;
            $items[$produsId] = min($cantitate, $max);
        }
        Session::put(self::KEY, $items);
    }

    public function remove(int $produsId): void
    {
        $items = $this->items();
        unset($items[$produsId]);
        Session::put(self::KEY, $items);
    }

    public function clear(): void
    {
        Session::forget(self::KEY);
    }

    public function count(): int
    {
        return array_sum($this->items());
    }

    /** Returnează colecție cu produsele detaliate + cantitate + subtotal */
    public function detailed()
    {
        $items = $this->items();
        if (empty($items)) {
            return collect();
        }
        return Produs::activ()
            ->whereIn('id', array_keys($items))
            ->get()
            ->map(function (Produs $p) use ($items) {
                $p->cantitate = $items[$p->id];
                $p->subtotal  = $p->pret * $p->cantitate;
                return $p;
            });
    }

    public function total(): float
    {
        return (float) $this->detailed()->sum('subtotal');
    }
}
