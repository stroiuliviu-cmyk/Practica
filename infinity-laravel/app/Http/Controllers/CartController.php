<?php

namespace App\Http\Controllers;

use App\Models\Produs;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index()
    {
        $produse = $this->cart->detailed();
        $total = $this->cart->total();
        return view('pages.cos', compact('produse', 'total'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'produs_id' => 'required|integer|exists:produse,id',
            'cantitate' => 'nullable|integer|min:1|max:100',
        ]);
        $produs = Produs::activ()->find($data['produs_id']);
        if ($produs && $produs->stoc > 0) {
            $this->cart->add($produs->id, $data['cantitate'] ?? 1);
            return redirect()->route('cart.index')->with('success', "Produsul „{$produs->nume}” a fost adăugat în coș.");
        }
        return redirect()->route('cart.index')->with('warning', 'Produsul nu este disponibil.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'produs_id' => 'required|integer',
            'cantitate' => 'required|integer|min:0|max:100',
        ]);
        $this->cart->set($data['produs_id'], $data['cantitate']);
        return redirect()->route('cart.index');
    }

    public function remove(Request $request)
    {
        $request->validate(['produs_id' => 'required|integer']);
        $this->cart->remove($request->integer('produs_id'));
        return redirect()->route('cart.index')->with('info', 'Produsul a fost eliminat din coș.');
    }

    public function clear()
    {
        $this->cart->clear();
        return redirect()->route('cart.index')->with('info', 'Coșul a fost golit.');
    }
}
