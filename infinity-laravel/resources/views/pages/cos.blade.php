@extends('layouts.app', ['titlu' => 'Coș de cumpărături'])

@section('content')
<h1 class="mb-4"><i class="bi bi-bag"></i> Coșul tău</h1>

@if ($produse->isEmpty())
    <div class="alert alert-info">
        Coșul este gol. <a href="{{ route('catalog') }}" class="alert-link">Vezi catalogul</a> pentru a adăuga produse.
    </div>
@else
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th colspan="2">Produs</th>
                    <th width="120">Preț</th>
                    <th width="160">Cantitate</th>
                    <th width="140" class="text-end">Subtotal</th>
                    <th width="60"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produse as $p)
                    <tr>
                        <td width="100">
                            <img src="{{ $p->imagineUrl() }}" class="cart-img" alt="{{ $p->nume }}">
                        </td>
                        <td>
                            <a href="{{ route('produs', ['slug' => $p->slug]) }}" class="text-decoration-none text-dark fw-semibold">{{ $p->nume }}</a>
                        </td>
                        <td>{{ $p->pretFormatat() }}</td>
                        <td>
                            <form method="post" action="{{ route('cart.update') }}" class="d-flex gap-1">
                                @csrf
                                <input type="hidden" name="produs_id" value="{{ $p->id }}">
                                <input type="number" name="cantitate" min="0" max="{{ max(1, $p->stoc) }}" value="{{ $p->cantitate }}" class="form-control form-control-sm cart-qty-input" style="width:70px;">
                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="Actualizează"><i class="bi bi-arrow-clockwise"></i></button>
                            </form>
                        </td>
                        <td class="text-end fw-bold">{{ number_format($p->subtotal, 2, '.', ' ') }} MDL</td>
                        <td>
                            <form method="post" action="{{ route('cart.remove') }}">
                                @csrf
                                <input type="hidden" name="produs_id" value="{{ $p->id }}">
                                <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Eliminați acest produs din coș?"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-light">
                    <td colspan="4" class="text-end fw-bold">Total:</td>
                    <td class="text-end fw-bold fs-5 text-accent">{{ number_format($total, 2, '.', ' ') }} MDL</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="d-flex justify-content-between flex-wrap gap-2">
        <div>
            <a href="{{ route('catalog') }}" class="btn btn-outline-dark"><i class="bi bi-arrow-left"></i> Continuă cumpărăturile</a>
            <form method="post" action="{{ route('cart.clear') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-secondary" data-confirm="Sigur goliți coșul?"><i class="bi bi-trash"></i> Golește coșul</button>
            </form>
        </div>
        <a href="{{ route('checkout.show') }}" class="btn btn-warning btn-lg">
            Finalizează comanda <i class="bi bi-arrow-right"></i>
        </a>
    </div>
@endif
@endsection
