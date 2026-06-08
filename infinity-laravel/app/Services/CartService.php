<?php

namespace App\Services;

use App\Models\Produs;
use Illuminate\Support\Facades\Session;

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
        $items = $this->items();
        $items[$produsId] = ($items[$produsId] ?? 0) + $cantitate;
        Session::put(self::KEY, $items);
    }

    public function set(int $produsId, int $cantitate): void
    {
        $items = $this->items();
        if ($cantitate <= 0) {
            unset($items[$produsId]);
        } else {
            $items[$produsId] = $cantitate;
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
