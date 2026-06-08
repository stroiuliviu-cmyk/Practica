@extends('layouts.app', ['titlu' => 'Înregistrare'])

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="form-card">
            <h2 class="section-title text-center" style="font-size:1.75rem;">Crează cont</h2>
            <div class="section-divider"></div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Prenume *</label>
                        <input type="text" name="prenume" class="form-control @error('prenume') is-invalid @enderror" value="{{ old('prenume') }}" required autofocus>
                        @error('prenume')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nume *</label>
                        <input type="text" name="nume" class="form-control @error('nume') is-invalid @enderror" value="{{ old('nume') }}" required>
                        @error('nume')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                    @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Telefon</label>
                    <input type="tel" name="telefon" class="form-control @error('telefon') is-invalid @enderror" value="{{ old('telefon') }}" placeholder="+373...">
                    @error('telefon')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Parolă *</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirmă parola *</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-warning btn-lg w-100">Crează cont</button>

                <hr class="my-4">
                <p class="text-center small text-muted-soft mb-0">
                    Ai deja cont? <a href="{{ route('login') }}" class="text-accent fw-semibold">Autentifică-te</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection
