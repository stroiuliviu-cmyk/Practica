@extends('layouts.app', ['titlu' => 'Resetare parolă'])

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="form-card">
            <h2 class="section-title text-center" style="font-size:1.75rem;">Ai uitat parola?</h2>
            <div class="section-divider"></div>
            <p class="text-muted-soft small text-center">Introdu adresa de email și îți vom trimite un link pentru resetarea parolei.</p>

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                    @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-warning btn-lg w-100">Trimite link de resetare</button>
                <div class="text-center mt-3">
                    <a href="{{ route('login') }}" class="text-muted-soft small">← Înapoi la autentificare</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
