@extends('layouts.app', ['titlu' => 'Comandă plasată'])

@section('content')
<div class="text-center py-5">
    <i class="bi bi-check-circle-fill text-success display-1"></i>
    <h1 class="mt-3">Comanda a fost plasată cu succes!</h1>
    <p class="lead">Numărul comenzii dvs.: <strong>#{{ $comandaId }}</strong></p>
    <p>Vă vom contacta în cel mai scurt timp pentru confirmare.</p>
    <a href="{{ route('home') }}" class="btn btn-warning mt-3">Înapoi la pagina principală</a>
</div>
@endsection
