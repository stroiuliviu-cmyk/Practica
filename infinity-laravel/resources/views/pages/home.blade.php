@extends('layouts.app', ['titlu' => 'Acasă'])

@section('content')

<!-- HERO -->
<section class="hero" style="margin-left:-12px;margin-right:-12px;border-radius:0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="hero-eyebrow"><i class="bi bi-stars"></i> Idei la infinit</span>
                <h1>Uși care fac <em>diferența</em> în casa ta</h1>
                <p class="lead">Catalog complet de uși clasice, moderne și premium. Showroom în Cahul, livrare și montaj profesional în sudul Moldovei.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('catalog') }}" class="btn btn-warning btn-lg">
                        Vezi catalogul <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="{{ route('contact.show') }}" class="btn btn-lg" style="background:transparent;color:white;border:1px solid rgba(246,240,228,.14);">
                        <i class="bi bi-headset me-1"></i> Consultanță gratuită
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item"><span class="num">10+</span><span class="label">Ani experiență</span></div>
                    <div class="stat-item"><span class="num">500+</span><span class="label">Modele în catalog</span></div>
                    <div class="stat-item"><span class="num">5 ani</span><span class="label">Garanție</span></div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-doors">
                    @foreach ($heroDoors as $img)
                        <div class="hero-door">
                            <img src="{{ asset('assets/img/produse/' . $img) }}" alt="">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CATEGORII -->
<section class="container">
    <span class="eyebrow" style="display:block;text-align:center;margin-bottom:.85rem;">Colecțiile noastre</span>
    <h2 class="section-title">Găsește stilul <em>potrivit</em></h2>
    <div class="section-divider"></div>
    <p class="section-subtitle">De la modele clasice atemporale la designuri contemporane — explorează gama completă.</p>

    <div class="row g-3">
        @foreach ($categorii as $cat)
            <div class="col-6 col-md-6 col-lg-3">
                <a href="{{ route('catalog', ['categorie' => $cat->slug]) }}" class="cat-card-premium">
                    <img src="{{ $cat->img ? asset('assets/img/produse/'.$cat->img) : asset('assets/img/placeholder.svg') }}" alt="{{ $cat->nume }}">
                    <div class="cat-content">
                        <h5>{{ $cat->nume }}</h5>
                        <span class="cat-arrow">Explorează <i class="bi bi-arrow-right"></i></span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>

<!-- TRUST STRIP -->
<section class="trust-strip">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-md-3 trust-item"><div class="num">500+</div><div class="label">Produse în catalog</div></div>
            <div class="col-6 col-md-3 trust-item"><div class="num">2000+</div><div class="label">Proiecte realizate</div></div>
            <div class="col-6 col-md-3 trust-item"><div class="num">10+</div><div class="label">Ani de experiență</div></div>
            <div class="col-6 col-md-3 trust-item"><div class="num">98%</div><div class="label">Clienți mulțumiți</div></div>
        </div>
    </div>
</section>

<!-- PRODUSE POPULARE -->
<section class="container">
    <span class="eyebrow" style="display:block;text-align:center;margin-bottom:.85rem;">Cele mai dorite</span>
    <h2 class="section-title">Produse <em>populare</em></h2>
    <div class="section-divider"></div>
    <p class="section-subtitle">Cele mai apreciate uși din colecția noastră, alese de clienții noștri.</p>

    <div class="row g-3">
        @foreach ($populare as $p)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card">
                    @if ($p->inStoc())
                        <span class="badge-stock">În stoc</span>
                    @elseif ($p->cod === null)
                        <span class="badge-stock" style="background:rgba(255,193,7,.95);color:#5d4400;">La cerere</span>
                    @else
                        <span class="badge-stock out">Stoc epuizat</span>
                    @endif
                    <a href="{{ route('produs', ['slug' => $p->slug]) }}" class="product-img-wrap">
                        <img src="{{ $p->imagineUrl() }}" alt="{{ $p->nume }}" class="product-img">
                        <div class="product-quick-buy">
                            <button type="button" class="btn"><i class="bi bi-eye"></i> Vezi produs</button>
                        </div>
                    </a>
                    <div class="card-body">
                        <div class="product-cat">{{ $p->categorie?->nume }}</div>
                        <a href="{{ route('produs', ['slug' => $p->slug]) }}" class="product-title">{{ $p->nume }}</a>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="product-price">{{ $p->pretFormatat() }}</div>
                            <form method="post" action="{{ route('cart.add') }}" class="m-0">
                                @csrf
                                <input type="hidden" name="produs_id" value="{{ $p->id }}">
                                <button type="submit" class="btn btn-sm btn-warning" title="Adaugă în coș" @disabled(!$p->inStoc())>
                                    <i class="bi bi-bag-plus"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a href="{{ route('catalog') }}" class="btn btn-outline-dark">
            Vezi toate produsele <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
</section>

<!-- DE CE INFINITY -->
<section class="bg-soft" style="margin-left:-12px;margin-right:-12px;">
    <div class="container">
        <span class="eyebrow" style="display:block;text-align:center;margin-bottom:.85rem;">De ce noi</span>
        <h2 class="section-title">De ce <em>Infinity</em></h2>
        <div class="section-divider"></div>
        <p class="section-subtitle">Nu vindem doar uși — oferim experiențe complete pentru locuința ta.</p>

        <div class="row g-4 mt-4">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-truck"></i></div>
                    <h5>Livrare rapidă</h5><p>În Cahul în 24h, în sudul Moldovei în 48–72h.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                    <h5>Garanție 5 ani</h5><p>Toate produsele cu garanție extinsă și certificate.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-tools"></i></div>
                    <h5>Montaj la cheie</h5><p>Echipă specializată pentru montaj profesional.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-headset"></i></div>
                    <h5>Consultanță expertă</h5><p>Te ajutăm să alegi modelul potrivit spațiului tău.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="container">
    <div class="cta-banner text-center text-md-start">
        <div class="row align-items-center position-relative">
            <div class="col-md-8">
                <h3>Nu te poți decide? Vino în showroom.</h3>
                <p class="mb-md-0 opacity-90">Vezi produsele în mărime naturală, atinge materialele și primește consultanță gratuită de la specialiștii noștri.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route('contact.show') }}" class="btn btn-secondary btn-lg">
                    <i class="bi bi-geo-alt me-1"></i> Vezi adresa
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
