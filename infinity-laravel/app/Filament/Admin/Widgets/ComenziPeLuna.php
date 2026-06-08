<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Comanda;
use Filament\Widgets\ChartWidget;

class ComenziPeLuna extends ChartWidget
{
    protected static ?string $heading = 'Comenzi pe ultimele 6 luni';
    protected static ?int $sort = 2;
    protected static ?string $maxHeight = '300px';
    protected int|string|array $columnSpan = 'full';

    public ?string $filter = 'count';

    protected function getFilters(): ?array
    {
        return [
            'count' => 'Număr comenzi',
            'sum'   => 'Vânzări (MDL)',
        ];
    }

    protected function getData(): array
    {
        $luni = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i));

        $valori = $luni->map(function ($luna) {
            $q = Comanda::whereMonth('created_at', $luna->month)
                ->whereYear('created_at', $luna->year);
            return $this->filter === 'sum'
                ? (float) $q->whereIn('status', ['confirmata', 'livrata'])->sum('total')
                : (int) $q->count();
        })->all();

        $luniRO = ['ian','feb','mar','apr','mai','iun','iul','aug','sep','oct','nov','dec'];
        $labels = $luni->map(fn ($l) => $luniRO[$l->month - 1] . " '" . $l->format('y'))->all();

        return [
            'datasets' => [
                [
                    'label' => $this->filter === 'sum' ? 'Vânzări (MDL)' : 'Număr comenzi',
                    'data'  => $valori,
                    'borderColor' => '#008DD2',
                    'backgroundColor' => 'rgba(0, 141, 210, 0.15)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
