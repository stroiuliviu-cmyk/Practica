<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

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

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'prenume' => ['required', 'string', 'max:80'],
            'nume'    => ['required', 'string', 'max:80'],
            'email'   => ['required', 'email', 'max:120', 'unique:utilizatori,email,' . $user->id],
            'telefon' => ['nullable', 'string', 'max:30'],
        ]);
        $user->update($data);
        return back()->with('success', 'Datele personale au fost actualizate.');
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'confirmed', Password::defaults()],
        ]);

        if (!Hash::check($data['current_password'], $user->parola_hash)) {
            return back()->withErrors(['current_password' => 'Parola curentă este incorectă.']);
        }

        $user->parola_hash = Hash::make($data['password']);
        $user->save();

        return back()->with('success', 'Parola a fost schimbată cu succes.');
    }
}
