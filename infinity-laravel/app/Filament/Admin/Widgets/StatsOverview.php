<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Comanda;
use App\Models\MesajContact;
use App\Models\Produs;
use App\Models\Utilizator;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    protected ?string $heading = 'Privire de ansamblu';

    protected function getStats(): array
    {
        // Vânzări luna curentă
        $vanzariLunaCurenta = (float) Comanda::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->whereIn('status', ['confirmata', 'livrata'])
            ->sum('total');

        $vanzariLunaTrecuta = (float) Comanda::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->whereIn('status', ['confirmata', 'livrata'])
            ->sum('total');

        $trend = $vanzariLunaTrecuta > 0
            ? round((($vanzariLunaCurenta - $vanzariLunaTrecuta) / $vanzariLunaTrecuta) * 100, 1)
            : null;

        // Comenzi noi (status = 'noua')
        $comenziNoi = Comanda::where('status', 'noua')->count();

        // Mesaje necitite
        $mesajeNecitite = MesajContact::where('citit', 0)->count();

        // Produse active
        $produseActive = Produs::where('activ', 1)->count();
        $produseTotal  = Produs::count();

        // Clienți înregistrați
        $clienti = Utilizator::where('rol', 'client')->count();

        return [
            Stat::make('Vânzări luna curentă', number_format($vanzariLunaCurenta, 2, '.', ' ') . ' MDL')
                ->description($trend !== null
                    ? ($trend >= 0 ? "↑ +{$trend}% față de luna trecută" : "↓ {$trend}% față de luna trecută")
                    : 'Nicio comparație disponibilă')
                ->descriptionIcon($trend !== null && $trend >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($trend === null ? 'gray' : ($trend >= 0 ? 'success' : 'danger'))
                ->chart($this->getMonthlySalesChart()),

            Stat::make('Comenzi noi', $comenziNoi)
                ->description($comenziNoi > 0 ? 'Necesită confirmare' : 'Toate procesate')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color($comenziNoi > 0 ? 'warning' : 'success')
                ->url(route('filament.admin.resources.comenzi.index')),

            Stat::make('Mesaje necitite', $mesajeNecitite)
                ->description($mesajeNecitite > 0 ? 'În așteptare' : 'Toate citite')
                ->descriptionIcon('heroicon-m-envelope')
                ->color($mesajeNecitite > 0 ? 'danger' : 'success')
                ->url(route('filament.admin.resources.mesaje.index')),

            Stat::make('Produse', "{$produseActive} / {$produseTotal}")
                ->description("$clienti clienți înregistrați")
                ->descriptionIcon('heroicon-m-users')
                ->color('info')
                ->url(route('filament.admin.resources.produse.index')),
        ];
    }

    /** Vânzări pe ultimele 7 zile pentru sparkline */
    private function getMonthlySalesChart(): array
    {
        return collect(range(6, 0))
            ->map(fn ($daysAgo) =>
                (float) Comanda::whereDate('created_at', now()->subDays($daysAgo))
                    ->whereIn('status', ['confirmata', 'livrata'])
                    ->sum('total')
            )
            ->all();
    }
}
