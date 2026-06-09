@extends('layouts.app', ['titlu' => $titlu])

@section('content')
<div class="row">
    <div class="col-lg-9 mx-auto">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Acasă</a></li>
                <li class="breadcrumb-item active">{{ $titlu }}</li>
            </ol>
        </nav>

        <span class="eyebrow" style="display:block;margin-bottom:.5rem;">{{ $eyebrow }}</span>
        <h1 style="font-family:var(--font-display);font-size:var(--text-3xl);font-weight:600;margin:0 0 .6rem;">{{ $titlu }}</h1>
        <p class="text-muted-soft" style="font-size:var(--text-sm);">Ultima actualizare: {{ $updated }}</p>

        <hr class="my-4" style="border-color:var(--border-default);">

        @foreach ($sections as $i => [$title, $body])
            <section class="mb-4">
                <h3 style="font-family:var(--font-display);font-size:var(--text-xl);font-weight:600;margin:1.2rem 0 .6rem;">
                    <span class="text-accent" style="font-family:var(--font-sans);font-size:var(--text-xs);font-weight:600;letter-spacing:.18em;text-transform:uppercase;margin-right:.5rem;">{{ str_pad((string)($i+1), 2, '0', STR_PAD_LEFT) }}</span>
                    {{ $title }}
                </h3>
                <p style="line-height:var(--leading-relaxed);">{{ $body }}</p>
            </section>
        @endforeach

        <div class="form-card mt-5 text-center">
            <p class="m-0">Mai ai întrebări? <a href="{{ route('contact.show') }}" class="text-accent fw-semibold">Scrie-ne</a> sau sună la <a href="tel:{{ config('site.phone') }}" class="text-accent fw-semibold">{{ config('site.phone') }}</a>.</p>
        </div>
    </div>
</div>
@endsection
