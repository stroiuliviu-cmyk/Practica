@extends('layouts.app', ['titlu' => 'Contul meu'])

@section('content')
<h1 class="mb-4">Bună, <span class="brand-accent">{{ $user->prenume }}</span>!</h1>

<div class="row g-4">
    <div class="col-md-4">
        <div class="form-card">
            <h5 class="mb-3" style="font-family:'Playfair Display',serif;">Date personale</h5>
            <p class="mb-1"><strong>Nume:</strong> {{ $user->nume }} {{ $user->prenume }}</p>
            <p class="mb-1"><strong>Email:</strong> {{ $user->email }}</p>
            <p class="mb-1"><strong>Telefon:</strong> {{ $user->telefon ?? '—' }}</p>
            <p class="mb-3"><strong>Rol:</strong>
                @if($user->isAdmin())
                    <span class="badge bg-warning text-dark">Administrator</span>
                @else
                    <span class="badge bg-secondary">Client</span>
                @endif
            </p>

            <hr>
            @if ($user->isAdmin())
                <a href="/admin" class="btn btn-warning w-100 mb-2">
                    <i class="bi bi-speedometer2 me-1"></i> Panou admin
                </a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-dark w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Ieșire din cont
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="form-card">
            <h5 class="mb-3" style="font-family:'Playfair Display',serif;">Istoric comenzi</h5>

            @if ($comenzi->isEmpty())
                <div class="text-center py-4 text-muted-soft">
                    <i class="bi bi-bag display-4"></i>
                    <p class="mt-3 mb-2">Nu ai plasat încă nicio comandă.</p>
                    <a href="{{ route('catalog') }}" class="btn btn-warning">Vezi catalogul</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nr.</th>
                                <th>Data</th>
                                <th>Produse</th>
                                <th class="text-end">Total</th>
                                <th>Status</th>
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
                                    <td class="text-end fw-bold">{{ number_format($c->total, 2, '.', ' ') }} MDL</td>
                                    <td>
                                        @php $st = match($c->status) {
                                            'noua' => ['Nouă', 'bg-info'],
                                            'confirmata' => ['Confirmată', 'bg-primary'],
                                            'livrata' => ['Livrată', 'bg-success'],
                                            'anulata' => ['Anulată', 'bg-danger'],
                                            default => [$c->status, 'bg-secondary']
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
</div>
@endsection
