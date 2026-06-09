@extends('layouts.app', ['titlu' => $produs->nume])

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Acasă</a></li>
        <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Catalog</a></li>
        @if ($produs->categorie)
            <li class="breadcrumb-item"><a href="{{ route('catalog', ['categorie' => $produs->categorie->slug]) }}">{{ $produs->categorie->nume }}</a></li>
        @endif
        <li class="breadcrumb-item active">{{ $produs->nume }}</li>
    </ol>
</nav>

<div class="row product-detail g-5 mb-5">
    <div class="col-md-6 product-gallery">
        <div class="main-img-wrap mb-3">
            <img src="{{ $produs->imagineUrl() }}" alt="{{ $produs->nume }}" class="main-img" id="mainImg">
        </div>
        @if ($produs->imagini->count())
            <div class="row g-2">
                @foreach ($produs->imagini as $img)
                    <div class="col-3">
                        <img src="{{ asset('assets/img/produse/'.$img->url) }}" class="img-thumbnail" style="cursor:pointer; aspect-ratio:1; object-fit:cover; width:100%;" onclick="document.getElementById('mainImg').src=this.src">
                    </div>
                @endforeach
            </div>
        @endif
    </div>
    <div class="col-md-6">
        <span class="product-cat-badge">{{ $produs->categorie?->nume }}</span>
        <h1>{{ $produs->nume }}</h1>
        @if ($produs->cod)
            <p class="text-muted-soft small mb-2">Cod produs: <code>{{ $produs->cod }}</code></p>
        @endif
        <div class="price-big">{{ $produs->pretFormatat() }}</div>

        @if ($produs->inStoc())
            <span class="stock-status"><i class="bi bi-check-circle-fill"></i> În stoc · {{ $produs->stoc }} buc. disponibile</span>
        @elseif ($produs->cod === null)
            <span class="stock-status" style="background:#fff8e1;color:#8d6e00;"><i class="bi bi-info-circle-fill"></i> Disponibilă la cerere · contactează-ne pentru preț și termen</span>
        @else
            <span class="stock-status out"><i class="bi bi-x-circle-fill"></i> Stoc epuizat</span>
        @endif

        <p class="mt-4 text-muted-soft">{!! nl2br(e($produs->descriere)) !!}</p>

        <div class="specs-table">
            <table class="table mb-0">
                <tbody>
                    @if ($produs->material)<tr><th>Material</th><td>{{ $produs->material }}</td></tr>@endif
                    @if ($produs->culoare)<tr><th>Culoare</th><td>{{ $produs->culoare }}</td></tr>@endif
                    @if ($produs->dimensiuni)<tr><th>Dimensiuni disponibile</th><td>{{ $produs->dimensiuni }}</td></tr>@endif
                    @if ($produs->producator)<tr><th>Producător</th><td>{{ $produs->producator }}</td></tr>@endif
                </tbody>
            </table>
        </div>

        <form method="post" action="{{ route('cart.add') }}" class="mt-4">
            @csrf
            <input type="hidden" name="produs_id" value="{{ $produs->id }}">
            <div class="row g-2 align-items-end">
                <div class="col-4 col-md-3">
                    <label class="form-label">Cantitate</label>
                    <input type="number" name="cantitate" class="form-control" min="1" max="{{ max(1, $produs->stoc) }}" value="1" @disabled(!$produs->inStoc())>
                </div>
                <div class="col-8 col-md-9">
                    <button type="submit" class="btn btn-warning btn-lg w-100" @disabled(!$produs->inStoc())>
                        <i class="bi bi-bag-plus me-2"></i> Adaugă în coș
                    </button>
                </div>
            </div>
        </form>

        <div class="d-flex flex-wrap gap-3 mt-4 pt-3" style="border-top:1px solid var(--infinity-border);">
            <span class="d-inline-flex align-items-center gap-2 small text-muted-soft"><i class="bi bi-truck text-accent"></i> Livrare 24-72h</span>
            <span class="d-inline-flex align-items-center gap-2 small text-muted-soft"><i class="bi bi-shield-check text-accent"></i> Garanție 5 ani</span>
            <span class="d-inline-flex align-items-center gap-2 small text-muted-soft"><i class="bi bi-arrow-counterclockwise text-accent"></i> Retur 14 zile</span>
        </div>
    </div>
</div>

@if ($similare->count())
    <hr class="my-5" style="opacity:.08;">
    <h2 class="section-title">Produse similare</h2>
    <div class="section-divider"></div>
    <div class="row g-3 mt-2">
        @foreach ($similare as $s)
            <div class="col-6 col-md-3">
                <div class="product-card">
                    <a href="{{ route('produs', ['slug' => $s->slug]) }}" class="product-img-wrap">
                        <img src="{{ $s->imagineUrl() }}" alt="{{ $s->nume }}" class="product-img">
                    </a>
                    <div class="card-body">
                        <a href="{{ route('produs', ['slug' => $s->slug]) }}" class="product-title">{{ $s->nume }}</a>
                        <div class="product-price">{{ $s->pretFormatat() }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
