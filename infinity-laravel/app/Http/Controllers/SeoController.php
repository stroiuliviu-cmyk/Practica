<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Produs;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = collect();

        // Pagini statice
        $static = [
            route('home'),
            route('catalog'),
            route('despre'),
            route('contact.show'),
            route('legal.termeni'),
            route('legal.confidentialitate'),
            route('legal.retur'),
            route('legal.livrare'),
            route('legal.faq'),
        ];
        foreach ($static as $u) {
            $urls->push(['loc' => $u, 'priority' => '0.8', 'changefreq' => 'weekly']);
        }

        // Categorii
        foreach (Categorie::whereNull('parinte_id')->get() as $c) {
            $urls->push([
                'loc'        => route('catalog', ['categorie' => $c->slug]),
                'priority'   => '0.7',
                'changefreq' => 'weekly',
            ]);
        }

        // Produse
        foreach (Produs::activ()->get() as $p) {
            $urls->push([
                'loc'        => route('produs', ['slug' => $p->slug]),
                'lastmod'    => $p->created_at?->toAtomString(),
                'priority'   => '0.6',
                'changefreq' => 'monthly',
            ]);
        }

        return response()
            ->view('seo.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    public function robots(): Response
    {
        $body = <<<TXT
User-agent: *
Allow: /
Disallow: /admin
Disallow: /cont
Disallow: /checkout
Disallow: /cos

Sitemap: {$this->absUrl(route('sitemap'))}
TXT;
        return response($body, 200)->header('Content-Type', 'text/plain; charset=utf-8');
    }

    private function absUrl(string $u): string
    {
        return $u;
    }
}
