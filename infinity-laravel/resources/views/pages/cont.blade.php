@extends('layouts.app', ['titlu' => 'Contul meu'])

@section('content')
<h1 class="mb-4">Bună, <em>{{ $user->prenume }}</em>!</h1>

<ul class="nav nav-pills mb-4" id="cont-tabs" role="tablist" style="gap:.5rem;">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-comenzi" type="button"><i class="bi bi-bag me-1"></i> Comenzile mele</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-profil" type="button"><i class="bi bi-person me-1"></i> Profil</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-parola" type="button"><i class="bi bi-key me-1"></i> Parolă</button></li>
</ul>

<div class="tab-content">
    {{-- ===== COMENZI ===== --}}
    <div class="tab-pane fade show active" id="tab-comenzi">
        <div class="form-card">
            <h5 class="mb-3">Istoric comenzi</h5>
            @if ($comenzi->isEmpty())
                <div class="text-center py-4 text-muted-soft">
                    <i class="bi bi-bag display-4"></i>
                    <p class="mt-3 mb-2">Nu ai plasat încă nicio comandă.</p>
                    <a href="{{ route('catalog') }}" class="btn btn-warning">Vezi catalogul</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Nr.</th><th>Data</th><th>Produse</th>
                                <th class="text-end">Total</th><th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($comenzi as $c)
                                <tr>
                                    <td><strong>#{{ $c->id }}</strong></td>
                                    <td class="small">{{ $c->created_at?->format('d.m.Y H:i') }}</td>
                                    <td class="small">
                                        @foreach ($c->produse as $cp)
                                            {{ $cp->nume_produs }} <span class="text-muted-soft">×{{ $cp->cantitate }}</span><br>
                                        @endforeach
                                    </td>
                                    <td class="text-end fw-bold">{{ number_format($c->total, 0, '.', ' ') }} MDL</td>
                                    <td>
                                        @php $st = match($c->status) {
                                            'noua'       => ['Nouă', 'bg-warning text-dark'],
                                            'confirmata' => ['Confirmată', 'bg-info text-dark'],
                                            'livrata'    => ['Livrată', 'bg-success'],
                                            'anulata'    => ['Anulată', 'bg-danger'],
                                            default      => [$c->status, 'bg-secondary']
                                        }; @endphp
                                        <span class="badge {{ $st[1] }}">{{ $st[0] }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- ===== PROFIL ===== --}}
    <div class="tab-pane fade" id="tab-profil">
        <div class="form-card">
            <h5 class="mb-3">Datele tale personale</h5>
            <form method="POST" action="{{ route('cont.profile') }}">
                @csrf @method('PATCH')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Prenume *</label>
                        <input type="text" name="prenume" class="form-control @error('prenume') is-invalid @enderror" value="{{ old('prenume', $user->prenume) }}" required>
                        @error('prenume')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nume *</label>
                        <input type="text" name="nume" class="form-control @error('nume') is-invalid @enderror" value="{{ old('nume', $user->nume) }}" required>
                        @error('nume')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-7 mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-5 mb-3">
                        <label class="form-label">Telefon</label>
                        <input type="tel" name="telefon" class="form-control" value="{{ old('telefon', $user->telefon) }}" placeholder="+373...">
                    </div>
                </div>
                <button type="submit" class="btn btn-warning">Salvează modificările</button>
            </form>

            <hr class="my-4">

            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong>Rol:</strong>
                    @if($user->isAdmin())
                        <span class="badge bg-warning text-dark ms-2">Administrator</span>
                    @else
                        <span class="badge bg-secondary ms-2">Client</span>
                    @endif
                </div>
                @if ($user->isAdmin())
                    <a href="/admin" class="btn btn-outline-dark btn-sm"><i class="bi bi-speedometer2 me-1"></i> Panou admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-box-arrow-right me-1"></i> Ieșire</button>
                </form>
            </div>
        </div>
    </div>

    {{-- ===== PAROLĂ ===== --}}
    <div class="tab-pane fade" id="tab-parola">
        <div class="form-card" style="max-width:540px;">
            <h5 class="mb-3">Schimbă parola</h5>
            <form method="POST" action="{{ route('cont.password') }}">
                @csrf @method('PATCH')
                <div class="mb-3">
                    <label class="form-label">Parola curentă *</label>
                    <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                    @error('current_password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Parola nouă *</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <small class="text-muted-soft">Min. 8 caractere.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirmă parola nouă *</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-warning">Schimbă parola</button>
            </form>
        </div>
    </div>
</div>

<style>
.nav-pills .nav-link { color: var(--text-muted); background: transparent; border:1px solid var(--border-default); padding: .55rem 1.1rem; font-family: var(--font-sans); font-size: var(--text-sm); border-radius: var(--radius-sm); }
.nav-pills .nav-link.active { background: var(--ink-900); color: var(--white); border-color: var(--ink-900); }
.nav-pills .nav-link:hover:not(.active) { color: var(--accent-deep); border-color: var(--accent); }
</style>
@endsection
