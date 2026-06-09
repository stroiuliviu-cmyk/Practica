@extends('layouts.app', ['titlu' => 'Pagină negăsită'])

@section('content')
<div class="text-center" style="padding:var(--space-9) 0;">
    <div style="font-family:var(--font-display);font-size:clamp(7rem, 18vw, 14rem);font-weight:600;line-height:1;color:var(--brass-300);margin-bottom:1rem;">
        4<em style="font-style:italic;color:var(--brass-600);">0</em>4
    </div>
    <hr class="section-divider" style="margin:0 auto 1.5rem;">
    <h1 style="font-family:var(--font-display);font-size:var(--text-2xl);margin-bottom:1rem;">Pagina nu a fost găsită</h1>
    <p class="text-muted-soft" style="max-width:480px;margin:0 auto 2rem;">Ne pare rău, dar pagina pe care o cauți nu există sau a fost mutată. Te invităm înapoi la catalogul nostru.</p>
    <div class="d-flex flex-wrap gap-3 justify-content-center">
        <a href="{{ route('home') }}" class="btn btn-warning btn-lg"><i class="bi bi-house-door me-1"></i> Acasă</a>
        <a href="{{ route('catalog') }}" class="btn btn-outline-dark btn-lg">Vezi catalogul <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
</div>
@endsection
