@extends('layouts.app', ['titlu' => 'Confirmă parola'])

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="form-card">
            <h2 class="section-title text-center" style="font-size:1.75rem;">Confirmare parolă</h2>
            <div class="section-divider"></div>
            <p class="text-muted-soft small">Aceasta este o zonă securizată. Te rog confirmă parola.</p>

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Parolă</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autofocus>
                    @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-warning btn-lg w-100">Confirmă</button>
            </form>
        </div>
    </div>
</div>
@endsection
