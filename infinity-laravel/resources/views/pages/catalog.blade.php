@extends('layouts.app', ['titlu' => $categorieActiva?->nume ?? 'Catalog produse'])

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Acasă</a></li>
        <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Catalog</a></li>
        @if ($categorieActiva)
            <li class="breadcrumb-item active">{{ $categorieActiva->nume }}</li>
        @endif
    </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h1 class="mb-0">{{ $categorieActiva?->nume ?? 'Catalog produse' }}</h1>
        <small class="text-muted-soft">{{ $produse->total() }} {{ $produse->total() === 1 ? 'produs' : 'produse' }}</small>
    </div>
    <form method="get" class="d-flex gap-2" style="min-width:280px;">
        @foreach (request()->except(['q','page']) as $k => $v)
            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
        @endforeach
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Caută produs sau cod..." class="form-control" style="min-width:220px;">
        <button type="submit" class="btn btn-outline-dark" style="padding:.55rem .85rem;"><i class="bi bi-search"></i></button>
    </form>
</div>

<div class="row">
    <aside class="col-lg-3 mb-4">
        <form method="get">
            <div class="filter-card">
                <h6>Categorii</h6>
                <ul class="list-unstyled small">
                    <li><a href="{{ route('catalog') }}" class="text-decoration-none {{ !$categorieActiva ? 'fw-bold text-accent' : '' }}">Toate</a></li>
                    @foreach ($categoriiLista as $cat)
                        <li><a href="{{ route('catalog', ['categorie' => $cat->slug]) }}" class="text-decoration-none {{ $categorieActiva && $categorieActiva->id == $cat->id ? 'fw-bold text-accent' : '' }}">{{ $cat->nume }}</a></li>
                    @endforeach
                </ul>
            </div>

            @if ($categorieActiva)
                <input type="hidden" name="categorie" value="{{ $categorieActiva->slug }}">
            @endif

            <div class="filter-card">
                <h6>Preț (MDL)</h6>
                <div class="row g-2">
                    <div class="col-6"><input type="number" name="pret_min" class="form-control form-control-sm" placeholder="Min" value="{{ request('pret_min') }}"></div>
                    <div class="col-6"><input type="number" name="pret_max" class="form-control form-control-sm" placeholder="Max" value="{{ request('pret_max') }}"></div>
                </div>
            </div>

            @if ($materiale->count())
            <div class="filter-card">
                <h6>Material</h6>
                <select name="material" class="form-select form-select-sm">
                    <option value="">Toate</option>
                    @foreach ($materiale as $m)
                        <option value="{{ $m }}" @selected(request('material') === $m)>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            @if ($producatori->count())
            <div class="filter-card">
                <h6>Producător</h6>
                <select name="producator" class="form-select form-select-sm">
                    <option value="">Toți</option>
                    @foreach ($producatori as $pr)
                        <option value="{{ $pr }}" @selected(request('producator') === $pr)>{{ $pr }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            <button type="submit" class="btn btn-dark w-100">Aplică filtre</button>
            @if (count(request()->except(['categorie'])) > 0)
                <a href="{{ $categorieActiva ? route('catalog', ['categorie' => $categorieActiva->slug]) : route('catalog') }}" class="btn btn-link w-100 mt-1 small">Resetează filtrele</a>
            @endif
        </form>
    </aside>

    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-muted-soft small">Pagina {{ $produse->currentPage() }} din {{ max(1, $produse->lastPage()) }}</span>
            <form method="get" class="d-flex align-items-center gap-2">
                @foreach (request()->except(['sort','page']) as $k => $v)
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                @endforeach
                <label class="small mb-0">Sortare:</label>
                <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()" style="width:auto;">
                    <option value="nou"       @selected($sort === 'nou')>Cele mai noi</option>
                    <option value="pret_asc"  @selected($sort === 'pret_asc')>Preț crescător</option>
                    <option value="pret_desc" @selected($sort === 'pret_desc')>Preț descrescător</option>
                    <option value="nume"      @selected($sort === 'nume')>Nume A-Z</option>
                </select>
            </form>
        </div>

        @if ($produse->isEmpty())
            <div class="alert alert-info">Nu există produse care să corespundă filtrelor selectate.</div>
        @else
            <div class="row g-3">
                @foreach ($produse as $p)
                    <div class="col-6 col-md-4">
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

            <div class="mt-4 d-flex justify-content-center">
                {{ $produse->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
