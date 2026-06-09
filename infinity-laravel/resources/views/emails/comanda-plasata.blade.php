<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Confirmare comandă #{{ $comanda->id }}</title>
    <style>
        body{margin:0;font-family:Arial,Helvetica,sans-serif;background:#F6F0E4;color:#181410;line-height:1.55}
        .wrap{max-width:600px;margin:0 auto;background:#FCF8F0}
        .head{background:#181410;color:#fff;padding:28px 32px;text-align:center}
        .head h1{margin:0;font-family:Georgia,serif;font-size:26px;color:#DEBB60}
        .head p{margin:6px 0 0;color:rgba(246,240,228,.7);font-size:13px;letter-spacing:.1em;text-transform:uppercase}
        .body{padding:32px}
        .greet{font-size:18px;margin:0 0 16px}
        .info-card{background:#fff;border:1px solid #D8CFBE;border-radius:6px;padding:18px;margin:18px 0}
        .info-card h3{margin:0 0 12px;font-size:14px;text-transform:uppercase;letter-spacing:.18em;color:#7C5A16}
        table{width:100%;border-collapse:collapse;margin-top:12px}
        table th{text-align:left;font-size:12px;text-transform:uppercase;letter-spacing:.1em;color:#726657;padding:8px 0;border-bottom:1px solid #E8E0D0}
        table td{padding:10px 0;border-bottom:1px solid #E8E0D0;font-size:14px;vertical-align:top}
        .total{font-size:22px;font-weight:600;color:#181410;text-align:right;margin-top:16px}
        .total .lbl{font-size:13px;font-weight:400;color:#726657;text-transform:uppercase;letter-spacing:.1em;margin-right:8px}
        .foot{background:#181410;color:rgba(246,240,228,.6);padding:24px 32px;text-align:center;font-size:12px}
        .foot a{color:#DEBB60;text-decoration:none}
    </style>
</head>
<body>
    <div class="wrap">
        <div class="head">
            <h1>Comandă confirmată</h1>
            <p>#{{ $comanda->id }} · {{ $comanda->created_at?->format('d.m.Y H:i') }}</p>
        </div>
        <div class="body">
            <p class="greet">Bună, <strong>{{ $comanda->nume_livrare }}</strong>,</p>
            <p>Mulțumim pentru comandă! Am primit-o cu succes și un consultant te va contacta în scurt timp la <strong>{{ $comanda->telefon }}</strong> pentru confirmarea detaliilor de livrare.</p>

            <div class="info-card">
                <h3>Produse comandate</h3>
                <table>
                    <thead>
                        <tr><th>Produs</th><th style="text-align:center;width:60px">Cant.</th><th style="text-align:right;width:120px">Subtotal</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($comanda->produse as $cp)
                            <tr>
                                <td>{{ $cp->nume_produs }}<br><small style="color:#726657">{{ number_format($cp->pret_unitar, 0, '.', ' ') }} MDL / buc.</small></td>
                                <td style="text-align:center">{{ $cp->cantitate }}</td>
                                <td style="text-align:right;font-weight:600">{{ number_format($cp->cantitate * $cp->pret_unitar, 0, '.', ' ') }} MDL</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="total">
                    <span class="lbl">Total comandă</span>{{ number_format($comanda->total, 0, '.', ' ') }} MDL
                </div>
                <p style="font-size:13px;color:#726657;margin:14px 0 0">Plata se face <strong>contra ramburs</strong> la livrare.</p>
            </div>

            <div class="info-card">
                <h3>Detalii livrare</h3>
                <p style="margin:0">
                    {{ $comanda->nume_livrare }}<br>
                    {{ $comanda->adresa }}, {{ $comanda->oras }}<br>
                    {{ $comanda->telefon }} · {{ $comanda->email }}
                </p>
                @if($comanda->observatii)
                    <p style="margin:12px 0 0;padding-top:12px;border-top:1px solid #E8E0D0;font-size:13px;color:#726657"><em>Observații:</em> {{ $comanda->observatii }}</p>
                @endif
            </div>

            <p style="font-size:13px;color:#726657">Dacă ai întrebări, sună-ne la <strong>{{ config('site.phone') }}</strong> sau răspunde la acest email.</p>
        </div>
        <div class="foot">
            <strong style="color:#DEBB60">INFINITY DOORS</strong> · {{ config('site.address') }}<br>
            <a href="tel:{{ config('site.phone') }}">{{ config('site.phone') }}</a> · <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>
        </div>
    </div>
</body>
</html>
