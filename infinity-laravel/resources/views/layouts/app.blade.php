<?php
use App\Models\Categorie;
use App\Services\CartService;
$categoriiMeniu = Categorie::whereNull('parinte_id')->orderBy('nume')->get();
$cartCount = app(CartService::class)->count();
$user = auth()->user();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $titlu ?? config('site.nume') }} | {{ config('site.nume') }} Doors</title>
    <meta name="description" content="{{ $meta_description ?? config('site.tagline') . ' — magazin online de uși de interior și uși de intrare în Cahul, Republica Moldova.' }}">
    <meta name="theme-color" content="#181410">
    <meta name="author" content="Infinity Doors Cahul">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/logo.svg') }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="{{ $og_type ?? 'website' }}">
    <meta property="og:locale" content="ro_RO">
    <meta property="og:site_name" content="Infinity Doors">
    <meta property="og:title" content="{{ ($titlu ?? config('site.nume')) . ' | Infinity Doors' }}">
    <meta property="og:description" content="{{ $meta_description ?? config('site.tagline') . ' — magazin online de uși de interior și uși de intrare în Cahul.' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $og_image ?? asset('assets/img/logo.svg') }}">

    {{-- Twitter card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ ($titlu ?? config('site.nume')) . ' | Infinity Doors' }}">
    <meta name="twitter:description" content="{{ $meta_description ?? config('site.tagline') }}">

    {{-- Schema.org LocalBusiness --}}
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Store',
        'name' => 'Infinity Doors',
        'image' => asset('assets/img/logo.svg'),
        'description' => config('site.tagline'),
        'telephone' => config('site.phone'),
        'email' => config('site.email'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'str. 31 August 8',
            'addressLocality' => 'Cahul',
            'addressCountry' => 'MD',
        ],
        'openingHours' => ['Mo-Fr 09:00-18:00', 'Sa 10:00-16:00'],
        'priceRange' => '1260 - 5000 MDL',
        'sameAs' => [config('site.facebook')],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Jost:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>
<body>

<!-- Topbar -->
<div class="topbar small">
    <div class="container d-flex justify-content-between align-items-center flex-wrap">
        <div class="topbar-info">
            <span class="me-3"><i class="bi bi-telephone-fill"></i> {{ config('site.phone') }}</span>
            <span class="me-3 d-none d-md-inline"><i class="bi bi-envelope-fill"></i> {{ config('site.email') }}</span>
            <span class="d-none d-lg-inline"><i class="bi bi-geo-alt"></i> {{ config('site.oras') }}</span>
        </div>
        <div class="topbar-account">
            @auth
                <a href="{{ route('cont') }}"><i class="bi bi-person-circle"></i> {{ $user->prenume }}</a>
                <span class="divider">|</span>
                <form method="post" action="{{ route('logout') }}" class="d-inline">@csrf
                    <button type="submit" class="btn btn-link p-0 m-0 text-decoration-none" style="color:rgba(255,255,255,.85); font-size:inherit;">Ieșire</button>
                </form>
            @else
                <a href="{{ route('login') }}"><i class="bi bi-person"></i> Autentificare</a>
                <span class="divider">|</span>
                <a href="{{ route('register') }}">Înregistrare</a>
            @endauth
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light navbar-premium">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('assets/img/logo.svg') }}" alt="Infinity Doors" height="48">
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Acasă</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('catalog') || request()->routeIs('produs') ? 'active' : '' }}" href="{{ route('catalog') }}" data-bs-toggle="dropdown">Catalog</a>
                    <ul class="dropdown-menu dropdown-menu-premium">
                        @foreach ($categoriiMeniu as $cat)
                            <li><a class="dropdown-item" href="{{ route('catalog', ['categorie' => $cat->slug]) }}">{{ $cat->nume }}</a></li>
                        @endforeach
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item fw-semibold" href="{{ route('catalog') }}">Toate produsele →</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('despre') ? 'active' : '' }}" href="{{ route('despre') }}">Despre noi</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact.show') ? 'active' : '' }}" href="{{ route('contact.show') }}">Contact</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                @auth
                    @if ($user->rol === 'admin')
                        <a href="/admin" class="btn-call d-none d-lg-inline-flex" style="border-color:var(--infinity-accent);color:var(--infinity-accent);">
                            <i class="bi bi-speedometer2"></i> <span>Admin</span>
                        </a>
                    @endif
                @endauth
                <a href="tel:{{ config('site.phone') }}" class="btn-call d-none d-lg-inline-flex">
                    <i class="bi bi-telephone-fill"></i>
                    <span>{{ config('site.phone') }}</span>
                </a>
                <a href="{{ route('cart.index') }}" class="btn-cart position-relative">
                    <i class="bi bi-bag"></i>
                    <span class="d-none d-md-inline ms-1">Coș</span>
                    @if ($cartCount > 0)
                        <span class="cart-badge">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if (session('warning'))
            <div class="alert alert-warning alert-dismissible fade show">{{ session('warning') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show">{{ session('info') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if (session('status'))
            <div class="alert alert-info alert-dismissible fade show">{{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        @yield('content')
    </div>
</main>

<footer class="footer-premium">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand">
                    <img src="{{ asset('assets/img/logo.svg') }}" alt="Infinity Doors">
                </div>
                <p class="footer-tagline">{{ config('site.tagline') }}. Distribuim uși BESTDOORS și accesorii premium pentru locuințe și spații comerciale din Republica Moldova.</p>
                <div class="social-links">
                    <a href="{{ config('site.facebook') }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="viber://chat?number={{ preg_replace('/\D/','', config('site.phone')) }}" aria-label="Viber"><i class="bi bi-telephone-fill"></i></a>
                    <a href="https://wa.me/{{ preg_replace('/\D/','', config('site.phone')) }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    <a href="mailto:{{ config('site.email') }}" aria-label="Email"><i class="bi bi-envelope-fill"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 col-6">
                <h6>Catalog</h6>
                <ul>
                    @foreach ($categoriiMeniu as $cat)
                        <li><a href="{{ route('catalog', ['categorie' => $cat->slug]) }}">{{ $cat->nume }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-lg-2 col-md-6 col-6">
                <h6>Companie</h6>
                <ul>
                    <li><a href="{{ route('despre') }}">Despre noi</a></li>
                    <li><a href="{{ route('contact.show') }}">Contact</a></li>
                    <li><a href="{{ route('legal.faq') }}">Întrebări frecvente</a></li>
                    <li><a href="{{ route('legal.livrare') }}">Livrare și montaj</a></li>
                    <li><a href="{{ route('legal.retur') }}">Politica de retur</a></li>
                    <li><a href="{{ route('legal.termeni') }}">Termeni și condiții</a></li>
                    <li><a href="{{ route('legal.confidentialitate') }}">Confidențialitate (GDPR)</a></li>
                    @auth
                        <li><a href="{{ route('cont') }}">Contul meu</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Autentificare</a></li>
                    @endauth
                </ul>
            </div>
            <div class="col-lg-4 col-md-6">
                <h6>Contact</h6>
                <ul class="footer-contact">
                    <li><i class="bi bi-geo-alt-fill"></i> {{ config('site.address') }}</li>
                    <li><i class="bi bi-geo-alt-fill"></i> {{ config('site.address_alt') }}</li>
                    <li><i class="bi bi-telephone-fill"></i> <a href="tel:{{ config('site.phone') }}">{{ config('site.phone') }}</a> · <a href="tel:{{ config('site.phone_alt') }}">{{ config('site.phone_alt') }}</a></li>
                    <li><i class="bi bi-envelope-fill"></i> <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a></li>
                    <li><i class="bi bi-clock-fill"></i> {{ config('site.hours') }}</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; {{ date('Y') }} {{ config('site.nume') }} Doors. Toate drepturile rezervate. Realizat cu Laravel {{ app()->version() }} în cadrul stagiului de practică - CEITI.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>
