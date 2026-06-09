<?php

namespace App\Http\Controllers;

use App\Mail\ComandaPlasata;
use App\Models\Comanda;
use App\Models\ComandaProdus;
use App\Models\Produs;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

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

        $comanda = DB::transaction(function () use ($data, $produseCos) {
            // Lock pesimist pe produsele cumpărate ca să nu vină altcineva între timp
            $produseIds = $produseCos->pluck('id')->all();
            $stocCurent = Produs::whereIn('id', $produseIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Verific stocul în interiorul tranzacției — dacă cineva a cumpărat între timp, anulăm
            foreach ($produseCos as $p) {
                $stoc = $stocCurent[$p->id]->stoc ?? 0;
                if ($stoc < $p->cantitate) {
                    throw new \RuntimeException("Stoc insuficient pentru „{$p->nume}”. Disponibile: $stoc, cerute: {$p->cantitate}.");
                }
            }

            $comanda = Comanda::create([
                'utilizator_id' => auth()->id(),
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
                // Decrement atomic stocul
                Produs::where('id', $p->id)->decrement('stoc', $p->cantitate);
            }
            return $comanda;
        });

        $this->cart->clear();

        // Email confirmare (rulează silențios prin try/catch ca să nu blocheze redirect)
        try {
            Mail::to($comanda->email)->send(new ComandaPlasata($comanda));
        } catch (\Throwable $e) {
            \Log::warning('Email confirmare comandă eșuat: ' . $e->getMessage());
        }

        return redirect()->route('checkout.success')->with('comanda_id', $comanda->id);
    }

    public function success(Request $request)
    {
        $comandaId = session('comanda_id');
        if (!$comandaId) return redirect()->route('home');
        return view('pages.checkout-success', compact('comandaId'));
    }
}
