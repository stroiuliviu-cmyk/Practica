@extends('layouts.app', ['titlu' => 'Finalizare comandă'])

@section('content')
<h1 class="mb-4">Finalizare comandă</h1>

<div class="row">
    <div class="col-md-7">
        <div class="form-card">
            <h5 class="mb-3">Date de livrare</h5>
            <form method="post" action="{{ route('checkout.place') }}" class="needs-validation" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nume și prenume *</label>
                    <input type="text" name="nume_livrare" class="form-control @error('nume_livrare') is-invalid @enderror" value="{{ old('nume_livrare') }}" required>
                    @error('nume_livrare')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Telefon *</label>
                        <input type="tel" name="telefon" class="form-control @error('telefon') is-invalid @enderror" value="{{ old('telefon') }}" placeholder="+373..." required>
                        @error('telefon')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Oraș *</label>
                    <input type="text" name="oras" class="form-control @error('oras') is-invalid @enderror" value="{{ old('oras') }}" required>
                    @error('oras')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Adresă completă *</label>
                    <input type="text" name="adresa" class="form-control @error('adresa') is-invalid @enderror" value="{{ old('adresa') }}" placeholder="Strada, nr., bloc, apartament" required>
                    @error('adresa')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Observații (opțional)</label>
                    <textarea name="observatii" class="form-control" rows="3">{{ old('observatii') }}</textarea>
                </div>
                <p class="small text-muted-soft">Plata se face contra ramburs la livrare.</p>
                <button type="submit" class="btn btn-warning btn-lg w-100">Plasează comanda</button>
            </form>
        </div>
    </div>
    <div class="col-md-5">
        <div class="form-card">
            <h5 class="mb-3">Sumar comandă</h5>
            <table class="table table-sm">
                @foreach ($produse as $p)
                    <tr>
                        <td>{{ $p->nume }} <small class="text-muted-soft">×{{ $p->cantitate }}</small></td>
                        <td class="text-end">{{ number_format($p->subtotal, 2, '.', ' ') }} MDL</td>
                    </tr>
                @endforeach
            </table>
            <hr>
            <div class="d-flex justify-content-between fs-5 fw-bold">
                <span>Total:</span>
                <span class="text-accent">{{ number_format($total, 2, '.', ' ') }} MDL</span>
            </div>
        </div>
    </div>
</div>
@endsection
