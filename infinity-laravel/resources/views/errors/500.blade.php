@extends('layouts.app', ['titlu' => 'Eroare server'])

@section('content')
<div class="text-center" style="padding:var(--space-9) 0;">
    <div style="font-family:var(--font-display);font-size:clamp(7rem, 18vw, 14rem);font-weight:600;line-height:1;color:var(--brass-300);margin-bottom:1rem;">
        5<em style="font-style:italic;color:var(--brass-600);">0</em>0
    </div>
    <hr class="section-divider" style="margin:0 auto 1.5rem;">
    <h1 style="font-family:var(--font-display);font-size:var(--text-2xl);margin-bottom:1rem;">Eroare internă de server</h1>
    <p class="text-muted-soft" style="max-width:480px;margin:0 auto 2rem;">Ceva nu a mers cum trebuie. Echipa noastră tehnică a fost notificată. Te rugăm să încerci din nou peste câteva momente.</p>
    <a href="{{ route('home') }}" class="btn btn-warning btn-lg"><i class="bi bi-house-door me-1"></i> Acasă</a>
</div>
@endsection
