@extends('layouts.app', ['titlu' => 'Despre noi'])

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <h1 class="text-center mb-2">Despre <span class="brand-accent">Infinity</span></h1>
        <p class="text-center text-accent fw-semibold mb-4" style="letter-spacing:.05em;">{{ config('site.tagline') }}</p>

        <p class="lead text-center text-muted-soft mb-5">
            Magazin de uși de interior din <strong>Cahul</strong>, cu două showroom-uri și catalog complet — de la modele clasice vopsite la uși premium CPL și uși de intrare metalice.
        </p>

        <h3 class="mt-4">Misiunea noastră</h3>
        <p>
            Infinity oferă clienților din sudul Moldovei soluții complete pentru amenajarea interioară:
            uși de calitate, livrare rapidă, montaj profesional și consultanță de specialitate.
            Fiecare proiect este pentru noi o oportunitate de a aduce mai mult stil și funcționalitate
            în locuința ta.
        </p>

        <h3 class="mt-4">De ce să alegi Infinity?</h3>
        <ul>
            <li><strong>Catalog variat</strong> — uși clasice, moderne, premium și uși de intrare metalice.</li>
            <li><strong>Calitate verificată</strong> — distribuim produse BESTDOORS și accesorii KEDR / Morelli, cu garanție extinsă.</li>
            <li><strong>Prețuri corecte</strong> — lucrăm direct cu producătorii pentru a oferi cele mai bune prețuri.</li>
            <li><strong>Servicii complete</strong> — consultanță, livrare, montaj, post-vânzare.</li>
            <li><strong>Echipă specializată</strong> — consultanți cu experiență, gata să te ajute să alegi.</li>
        </ul>

        <h3 class="mt-4">Showroom-uri</h3>
        <p>Vizitează unul dintre cele două showroom-uri ale noastre din Cahul, unde poți vedea modelele direct:</p>
        <div class="row g-3 mt-2">
            <div class="col-md-6">
                <div class="form-card h-100">
                    <h6 class="mb-2"><i class="bi bi-geo-alt-fill text-accent"></i> Sediul 1</h6>
                    <p class="mb-0">{{ config('site.address') }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-card h-100">
                    <h6 class="mb-2"><i class="bi bi-geo-alt-fill text-accent"></i> Sediul 2</h6>
                    <p class="mb-0">{{ config('site.address_alt') }}</p>
                </div>
            </div>
        </div>
        <p class="mt-3"><strong>Program:</strong> <em>{{ config('site.hours') }}</em></p>
        <p>
            <strong>Telefon:</strong>
            <a href="tel:{{ config('site.phone') }}">{{ config('site.phone') }}</a> ·
            <a href="tel:{{ config('site.phone_alt') }}">{{ config('site.phone_alt') }}</a><br>
            <strong>Email:</strong> <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a><br>
            <strong>Facebook:</strong> <a href="{{ config('site.facebook') }}" target="_blank" rel="noopener">facebook.com/groups/infinitycahul</a>
        </p>

        <div class="text-center mt-5">
            <a href="{{ route('catalog') }}" class="btn btn-warning btn-lg">Vezi catalogul nostru</a>
        </div>
    </div>
</div>
@endsection
