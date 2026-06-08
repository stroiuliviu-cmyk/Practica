<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $comenzi = $user->comenzi()
            ->with('produse')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.cont', compact('user', 'comenzi'));
    }
}
