# Infinity Doors — versiune Laravel

Proiect rescris cu **Laravel 12** pentru stagiul de practică **P.08.O.004 — CEITI**.

> Versiunea PHP procedural pură rămâne în `../infinity/` ca referință. Această versiune Laravel folosește **aceeași bază de date** (`infinity_db`).

## Stack tehnologic

- **PHP 8.2** + **Laravel 12.58**
- **MySQL** (XAMPP) — folosește `infinity_db` deja existentă
- **Eloquent ORM** — modele cu relații (BelongsTo, HasMany)
- **Blade templates** — layout reutilizabil, componente
- **Bootstrap 5.3** + Playfair Display + Inter (CSS premium)
- **Sesiune** pentru coș

## Pornire

```bash
cd infinity-laravel
php artisan serve --port=8000
```

Site disponibil la **http://localhost:8000**

> Asigură-te că **MySQL din XAMPP rulează** și că BD `infinity_db` e populată
> (folosește `../infinity/sql/infinity.sql` dacă nu e).

## Structură

```
infinity-laravel/
├── app/
│   ├── Http/Controllers/
│   │   ├── HomeController.php       # acasă + despre
│   │   ├── CatalogController.php    # listare + detaliu produs
│   │   ├── CartController.php       # coș (add/update/remove/clear)
│   │   ├── CheckoutController.php   # plasare comandă (tranzacție)
│   │   └── ContactController.php    # formular contact
│   ├── Models/                      # 7 modele Eloquent
│   │   ├── Utilizator.php           # → tabela `utilizatori`
│   │   ├── Categorie.php            # → tabela `categorii`
│   │   ├── Produs.php               # → tabela `produse`
│   │   ├── ProdusImagine.php        # → tabela `produse_imagini`
│   │   ├── Comanda.php              # → tabela `comenzi`
│   │   ├── ComandaProdus.php        # → tabela `comanda_produse`
│   │   └── MesajContact.php         # → tabela `mesaje_contact`
│   └── Services/
│       └── CartService.php          # helper coș pe sesiune
├── config/site.php                  # info companie (telefon, email, adresă)
├── public/assets/                   # CSS, JS, imagini, logo (preluat din /infinity)
├── resources/views/
│   ├── layouts/app.blade.php        # layout principal (navbar + footer)
│   └── pages/
│       ├── home.blade.php
│       ├── catalog.blade.php
│       ├── produs.blade.php
│       ├── cos.blade.php
│       ├── checkout.blade.php
│       ├── checkout-success.blade.php
│       ├── contact.blade.php
│       └── despre.blade.php
└── routes/web.php                   # 17 rute (GET + POST)
```

## Mapare BD ↔ Modele

Modelele Eloquent folosesc `protected $table = 'nume_tabel'` pentru a respecta numele tabelelor din schema existentă (în română). Toate au `$timestamps = false` fiindcă tabelele au doar `created_at`, nu și `updated_at`.

| Tabelă             | Model           | Relații                                 |
|--------------------|-----------------|-----------------------------------------|
| `utilizatori`      | `Utilizator`    | `hasMany(Comanda)`                      |
| `categorii`        | `Categorie`     | `hasMany(Produs)`, self-`belongsTo`     |
| `produse`          | `Produs`        | `belongsTo(Categorie)`, `hasMany(ProdusImagine)` |
| `produse_imagini`  | `ProdusImagine` | `belongsTo(Produs)`                     |
| `comenzi`          | `Comanda`       | `belongsTo(Utilizator)`, `hasMany(ComandaProdus)` |
| `comanda_produse`  | `ComandaProdus` | `belongsTo(Comanda)`, `belongsTo(Produs)` |
| `mesaje_contact`   | `MesajContact`  | —                                       |

## Funcționalități verificate

- ✅ Homepage cu hero premium, categorii dinamice, 8 produse populare
- ✅ Catalog cu filtre (categorie, preț, material, producător) + sortare + paginare Bootstrap
- ✅ Pagină produs cu galerie + 4 produse similare
- ✅ Coș sesiune (add / update / remove / clear)
- ✅ Checkout cu validare server (Laravel Validator) + tranzacție SQL
- ✅ Formular contact cu validare
- ✅ CSRF protection (419 când lipsește token)
- ✅ Imagini reale BESTDOORS (25 produse) + placeholder SVG fallback
- ✅ Layout premium (Playfair Display + Inter, animații, brand albastru #008DD2)

## De urmat (în săptămânile 4-6)

- [ ] **AS15** Autentificare clienți — `composer require laravel/breeze` pentru login/register/profile (1 oră de muncă vs 1 zi vanilla)
- [ ] **CS4** Panou administrare — **Filament 3** sau scaffolding cu resource controllers (~3 zile vs 2 săptămâni vanilla)

## Avantaje față de versiunea PHP pură

- **Eloquent**: query-uri citibile (`Produs::activ()->with('categorie')->paginate(12)`) vs SQL manual cu PDO
- **Blade**: componente reutilizabile, escape automat (`{{ $var }}`), directive (`@foreach`, `@if`, `@csrf`, `@disabled`)
- **Validation**: `$request->validate([...])` vs cod manual
- **CSRF + XSS**: protecție automată în toate formularele
- **Routing**: rute named (`route('catalog')`) vs URL-uri hardcoded
- **Dependency injection**: `CartService` injectat în controller
- **Tranzacții**: `DB::transaction(fn() => ...)` sintaxă curată
