<?php

namespace App\Http\Controllers;

use App\Models\MesajContact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show()
    {
        return view('pages.contact');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'nume'    => 'required|string|max:120',
            'email'   => 'required|email|max:120',
            'telefon' => 'nullable|string|max:30',
            'mesaj'   => 'required|string|min:10|max:2000',
        ], [
            'mesaj.min' => 'Mesajul trebuie să aibă cel puțin 10 caractere.',
        ]);

        MesajContact::create($data);

        return back()->with('success', 'Mulțumim! Mesajul a fost trimis cu succes. Te vom contacta în curând.');
    }
}
