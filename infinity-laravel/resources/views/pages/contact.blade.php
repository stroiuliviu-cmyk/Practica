@extends('layouts.app', ['titlu' => 'Contact'])

@section('content')
<h1 class="mb-4">Contactează-ne</h1>

<div class="row">
    <div class="col-md-7">
        <div class="form-card">
            <form method="post" action="{{ route('contact.send') }}" class="needs-validation" novalidate>
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nume *</label>
                        <input type="text" name="nume" class="form-control @error('nume') is-invalid @enderror" value="{{ old('nume') }}" required>
                        @error('nume')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Telefon</label>
                        <input type="tel" name="telefon" class="form-control" value="{{ old('telefon') }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                    @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Mesaj *</label>
                    <textarea name="mesaj" rows="5" class="form-control @error('mesaj') is-invalid @enderror" required>{{ old('mesaj') }}</textarea>
                    @error('mesaj')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-warning btn-lg">Trimite mesajul</button>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div class="form-card">
            <h5>Date de contact</h5>

            <p class="mb-1"><i class="bi bi-telephone-fill text-accent"></i>
                <a href="tel:{{ config('site.phone') }}" class="text-decoration-none">{{ config('site.phone') }}</a>
            </p>
            <p><i class="bi bi-telephone-fill text-accent"></i>
                <a href="tel:{{ config('site.phone_alt') }}" class="text-decoration-none">{{ config('site.phone_alt') }}</a>
            </p>

            <p><i class="bi bi-envelope-fill text-accent"></i>
                <a href="mailto:{{ config('site.email') }}" class="text-decoration-none">{{ config('site.email') }}</a>
            </p>

            <p><i class="bi bi-facebook text-accent"></i>
                <a href="{{ config('site.facebook') }}" target="_blank" rel="noopener" class="text-decoration-none">facebook.com/groups/infinitycahul</a>
            </p>

            <p><i class="bi bi-clock-fill text-accent"></i> {{ config('site.hours') }}</p>

            <hr>
            <h6 class="mb-3">Showroom-uri în Cahul</h6>

            <div class="mb-3">
                <p class="mb-1"><strong><i class="bi bi-geo-alt-fill text-accent"></i> Sediul 1</strong></p>
                <p class="small text-muted-soft mb-2">{{ config('site.address') }}</p>
                <iframe
                    src="https://maps.google.com/maps?q={{ urlencode('Cahul, str. 31 August 8') }}&t=&z=15&ie=UTF8&iwloc=&output=embed"
                    width="100%" height="200" frameborder="0" style="border:0; border-radius:6px;"
                    loading="lazy"></iframe>
            </div>

            <div>
                <p class="mb-1"><strong><i class="bi bi-geo-alt-fill text-accent"></i> Sediul 2</strong></p>
                <p class="small text-muted-soft mb-2">{{ config('site.address_alt') }}</p>
                <iframe
                    src="https://maps.google.com/maps?q={{ urlencode('Cahul, str. Alexei Mateevici 10A') }}&t=&z=15&ie=UTF8&iwloc=&output=embed"
                    width="100%" height="200" frameborder="0" style="border:0; border-radius:6px;"
                    loading="lazy"></iframe>
            </div>
        </div>
    </div>
</div>
@endsection
