<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Produs;

class HomeController extends Controller
{
    public function index()
    {
        $categorii = Categorie::whereNull('parinte_id')
            ->orderBy('id')
            ->get()
            ->map(function ($cat) {
                $cat->img = Produs::where('categorie_id', $cat->id)
                    ->whereNotNull('imagine_principala')
                    ->orderBy('id')->value('imagine_principala');
                return $cat;
            });

        $heroDoors = Produs::activ()
            ->whereNotNull('imagine_principala')
            ->whereIn('categorie_id', [1, 2, 3])
            ->inRandomOrder()
            ->limit(3)
            ->pluck('imagine_principala');

        $populare = Produs::activ()
            ->with('categorie')
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        return view('pages.home', compact('categorii', 'heroDoors', 'populare'));
    }

    public function despre()
    {
        return view('pages.despre');
    }
}
