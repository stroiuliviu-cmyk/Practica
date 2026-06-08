@extends('layouts.app', ['titlu' => 'Autentificare'])

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="form-card">
            <h2 class="section-title text-center" style="font-size:1.75rem;">Autentificare</h2>
            <div class="section-divider"></div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                    @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Parolă</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="remember" id="remember" class="form-check-input">
                    <label for="remember" class="form-check-label small">Ține-mă minte</label>
                </div>

                <button type="submit" class="btn btn-warning btn-lg w-100">Autentificare</button>

                @if (Route::has('password.request'))
                    <div class="text-center mt-3">
                        <a href="{{ route('password.request') }}" class="text-muted-soft small">Ai uitat parola?</a>
                    </div>
                @endif

                <hr class="my-4">
                <p class="text-center small text-muted-soft mb-0">
                    Nu ai cont? <a href="{{ route('register') }}" class="text-accent fw-semibold">Înregistrează-te</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection
