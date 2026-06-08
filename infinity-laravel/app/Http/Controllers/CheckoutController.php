<?php

namespace App\Http\Controllers;

use App\Models\Comanda;
use App\Models\ComandaProdus;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function show()
    {
        $produse = $this->cart->detailed();
        if ($produse->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('warning', 'Coșul este gol. Adăugați produse înainte de a finaliza comanda.');
        }
        $total = $this->cart->total();
        return view('pages.checkout', compact('produse', 'total'));
    }

    public function place(Request $request)
    {
        $data = $request->validate([
            'nume_livrare' => 'required|string|max:120',
            'telefon'      => ['required', 'string', 'regex:/^[+\d\s\-]{6,}$/'],
            'email'        => 'required|email|max:120',
            'adresa'       => 'required|string|max:255',
            'oras'         => 'required|string|max:80',
            'observatii'   => 'nullable|string|max:1000',
        ], [
            'telefon.regex' => 'Număr de telefon invalid.',
        ]);

        $produseCos = $this->cart->detailed();
        if ($produseCos->isEmpty()) {
            return redirect()->route('cart.index')->with('warning', 'Coșul este gol.');
        }

        $comandaId = DB::transaction(function () use ($data, $produseCos) {
            $comanda = Comanda::create([
                'utilizator_id' => null,
                'total'         => $this->cart->total(),
                'status'        => 'noua',
                ...$data,
            ]);
            foreach ($produseCos as $p) {
                ComandaProdus::create([
                    'comanda_id'  => $comanda->id,
                    'produs_id'   => $p->id,
                    'cantitate'   => $p->cantitate,
                    'pret_unitar' => $p->pret,
                    'nume_produs' => $p->nume,
                ]);
            }
            return $comanda->id;
        });

        $this->cart->clear();

        return redirect()->route('checkout.success')->with('comanda_id', $comandaId);
    }

    public function success(Request $request)
    {
        $comandaId = session('comanda_id');
        if (!$comandaId) return redirect()->route('home');
        return view('pages.checkout-success', compact('comandaId'));
    }
}
