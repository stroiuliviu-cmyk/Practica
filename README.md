# Infinity Doors

Site web pentru compania **Infinity** care vinde uși de interior și uși de intrare (catalog adaptat după [stroylux.md/usi-interior](https://stroylux.md/usi-interior/), populat cu produse reale BESTDOORS).

Proiect realizat în cadrul stagiului **P.08.O.004 — Practica ce anticipează probele de absolvire**, specialitatea *61210 Administrarea aplicațiilor web*, calificarea *Tehnician de site-uri web*, **CEITI**.

## Structură

```
Practica/
├── infinity-laravel/       # Aplicația Laravel 12 (codul activ)
│   └── database/sql/
│       └── infinity.sql    # Schema BD + date seed (pentru re-instalare)
├── raport/                 # Raportul stagiului (Anexa 1) + agenda formării
│   └── anexe/              # Screenshots, scheme, etc.
└── Curicula.pdf            # Curicula oficială P.08.O.004
```

## Tehnologii folosite

- **PHP 8.2** + **Laravel 12.58**
- **MySQL** (XAMPP) — bază de date `infinity_db`
- **Eloquent ORM** + **Blade templates**
- **Bootstrap 5.3** + Playfair Display + Inter (design premium)
- **Laravel Breeze** — autentificare clienți (login/register/forgot password)
- **Filament 3.3** — panou administrare cu CRUD pentru toate entitățile

## Pornire (instalare nouă)

1. **XAMPP** — instalează și pornește **Apache + MySQL** (panoul de control)
2. **Importă BD**:
   ```
   c:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < infinity-laravel\database\sql\infinity.sql
   ```
   (Sau prin phpMyAdmin → Import → selectează `infinity-laravel/database/sql/infinity.sql`)
3. **Pornește serverul Laravel**:
   ```
   cd infinity-laravel
   php artisan serve --port=8000
   ```
4. **Site live**:
   - Public: [http://localhost:8000](http://localhost:8000)
   - Admin: [http://localhost:8000/admin](http://localhost:8000/admin)

## Conturi de testare

| Tip | Email | Parolă |
|-----|-------|--------|
| Administrator | `admin@infinity.md` | `admin123` |
| Client (registrare nouă) | – | – |

> Dacă parola admin a fost schimbată/coruptă: `php artisan tinker --execute="App\Models\Utilizator::where('email','admin@infinity.md')->update(['parola_hash'=>Illuminate\Support\Facades\Hash::make('admin123')]);"`

## Funcționalități implementate

### Site public (storefront)
- Homepage cu hero premium, categorii dinamice, produse populare
- Catalog cu filtre (categorie/preț/material/producător), sortare, paginare
- Pagină produs cu galerie, specificații, produse similare
- Coș cumpărături (sesiune)
- Checkout cu validare server + tranzacție SQL
- Formular contact cu validare
- Pagina despre

### Autentificare clienți
- Înregistrare cu validare (prenume, nume, email unic, telefon, parolă confirmată)
- Login + logout cu CSRF protection
- Resetare parolă uitată
- Cont client cu istoric comenzi

### Panou administrare (Filament)
- CRUD complet: produse, categorii, comenzi, utilizatori, mesaje contact
- Filtrare/sortare/căutare pe orice coloană
- Badge live cu numărul mesajelor necitite
- Dark mode toggle
- Acces protejat — doar utilizatorii cu `rol='admin'` pot accesa

### Securitate
- PDO prepared statements (Eloquent automat)
- XSS protection (Blade `{{ $var }}` escape automat)
- CSRF protection pe toate formularele POST
- Bcrypt hashing pentru parole (rounds 12)
- Validare server-side pe toate input-urile

## Mapare la curicula CEITI

| Activitate | Status |
|-----------|--------|
| **AS1-AS6** Studiu unitate + planificare | ✅ Documentat în raport |
| **AS7** Mediu dezvoltare | ✅ Laravel 12 + XAMPP + Composer |
| **AS8-AS9** Specs tehnice + arhitectură BD | ✅ 7 tabele, FK, indecși |
| **AS10-AS13** Pagini + navigare + grafică + stilizare | ✅ 8 pagini publice premium |
| **AS14** Elemente dinamice | ✅ Coș, formuri, validare |
| **AS15** Autentificare | ✅ Laravel Breeze (login/register/profile) |
| **AS16** Conexiune BD | ✅ Eloquent ORM |
| **AS17** Administrare conținut dinamic | ✅ Filament admin panel |
| **CS1-CS6** Toate competențele specifice | ✅ |
| **AS18-AS23** Testare | ⏳ Săptămâna 7 |
| **AS24-AS26** Publicare | ⏳ Săptămâna 7-8 |
| **AS27-AS28** Raport + susținere | ⏳ Săptămâna 8 |
