@extends('layouts.app', ['titlu' => 'Sesiune expirată'])

@section('content')
<div class="text-center" style="padding:var(--space-8) 0;">
    <i class="bi bi-clock-history" style="font-size:5rem;color:var(--brass-500);"></i>
    <h1 style="font-family:var(--font-display);font-size:var(--text-2xl);margin:1rem 0;">Sesiunea a expirat</h1>
    <p class="text-muted-soft" style="max-width:480px;margin:0 auto 2rem;">Pagina a fost deschisă prea mult timp. Te rugăm să reîmprospătezi pagina și să încerci din nou.</p>
    <a href="{{ url()->previous() }}" class="btn btn-warning btn-lg"><i class="bi bi-arrow-counterclockwise me-1"></i> Înapoi</a>
</div>
@endsection
