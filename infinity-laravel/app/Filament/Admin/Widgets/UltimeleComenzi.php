<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Comanda;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class UltimeleComenzi extends BaseWidget
{
    protected static ?string $heading = 'Ultimele 5 comenzi';
    protected static ?int $sort = 3;
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Comanda::query()->latest('id')->limit(5)
            )
            ->paginated(false)
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->formatStateUsing(fn ($state) => "#$state")
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Data')
                    ->dateTime('d.m.Y H:i')
                    ->since(),
                Tables\Columns\TextColumn::make('nume_livrare')
                    ->label('Client')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('telefon')->placeholder('—'),
                Tables\Columns\TextColumn::make('produse_count')
                    ->counts('produse')
                    ->label('Produse')
                    ->badge()
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('total')
                    ->money('MDL')
                    ->alignEnd()
                    ->weight('semibold'),
                Tables\Columns\SelectColumn::make('status')
                    ->options([
                        'noua'       => 'Nouă',
                        'confirmata' => 'Confirmată',
                        'livrata'    => 'Livrată',
                        'anulata'    => 'Anulată',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->icon('heroicon-o-eye')
                    ->label('')
                    ->url(fn ($record) => route('filament.admin.resources.comenzi.edit', $record)),
            ]);
    }
}
