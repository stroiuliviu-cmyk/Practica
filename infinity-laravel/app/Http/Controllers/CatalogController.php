<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Produs;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $slugCat = $request->input('categorie');
        $categorieActiva = $slugCat ? Categorie::where('slug', $slugCat)->first() : null;

        $q = Produs::activ()->with('categorie');

        if ($categorieActiva) {
            $q->where('categorie_id', $categorieActiva->id);
        }
        if ($search = trim($request->input('q', ''))) {
            $q->where(function ($w) use ($search) {
                $w->where('nume', 'LIKE', "%{$search}%")
                  ->orWhere('descriere', 'LIKE', "%{$search}%")
                  ->orWhere('cod', 'LIKE', "%{$search}%")
                  ->orWhere('producator', 'LIKE', "%{$search}%");
            });
        }
        if ($v = $request->input('pret_min'))   $q->where('pret', '>=', (float) $v);
        if ($v = $request->input('pret_max'))   $q->where('pret', '<=', (float) $v);
        if ($v = $request->input('material'))   $q->where('material', $v);
        if ($v = $request->input('producator')) $q->where('producator', $v);

        $sort = $request->input('sort', 'nou');
        match ($sort) {
            'pret_asc'  => $q->orderBy('pret', 'asc'),
            'pret_desc' => $q->orderBy('pret', 'desc'),
            'nume'      => $q->orderBy('nume', 'asc'),
            default     => $q->orderBy('created_at', 'desc'),
        };

        $produse = $q->paginate(12)->withQueryString();

        $materiale = Produs::activ()
            ->whereNotNull('material')->where('material', '!=', '')
            ->distinct()->orderBy('material')->pluck('material');

        $producatori = Produs::activ()
            ->whereNotNull('producator')->where('producator', '!=', '')
            ->distinct()->orderBy('producator')->pluck('producator');

        $categoriiLista = Categorie::whereNull('parinte_id')->orderBy('nume')->get();

        return view('pages.catalog', compact(
            'produse', 'categorieActiva', 'sort',
            'materiale', 'producatori', 'categoriiLista'
        ));
    }

    public function produs(string $slug)
    {
        $produs = Produs::activ()
            ->with(['categorie', 'imagini'])
            ->where('slug', $slug)
            ->firstOrFail();

        $similare = Produs::activ()
            ->where('categorie_id', $produs->categorie_id)
            ->where('id', '!=', $produs->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('pages.produs', compact('produs', 'similare'));
    }
}
