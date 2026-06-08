<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Utilizator;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nume'     => ['required', 'string', 'max:80'],
            'prenume'  => ['required', 'string', 'max:80'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:120', 'unique:utilizatori,email'],
            'telefon'  => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = Utilizator::create([
            'nume'        => $data['nume'],
            'prenume'     => $data['prenume'],
            'email'       => $data['email'],
            'telefon'     => $data['telefon'] ?? null,
            'parola_hash' => Hash::make($data['password']),
            'rol'         => 'client',
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', 'Cont creat cu succes! Bine ai venit, ' . $user->prenume . '.');
    }
}
