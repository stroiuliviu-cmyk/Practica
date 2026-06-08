@extends('layouts.app', ['titlu' => 'Verifică emailul'])

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="form-card text-center">
            <i class="bi bi-envelope-check display-3 text-accent"></i>
            <h2 class="section-title mt-3" style="font-size:1.5rem;">Verifică-ți emailul</h2>
            <p class="text-muted-soft small">Ți-am trimis un link de verificare. Verifică-ți emailul.</p>
            @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success small">Un link nou de verificare a fost trimis.</div>
            @endif
            <form method="POST" action="{{ route('verification.send') }}" class="d-inline">
                @csrf <button type="submit" class="btn btn-warning">Retrimite emailul</button>
            </form>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf <button type="submit" class="btn btn-link text-muted-soft small">Ieșire</button>
            </form>
        </div>
    </div>
</div>
@endsection
