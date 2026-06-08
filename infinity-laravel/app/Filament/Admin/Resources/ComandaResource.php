<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ComandaResource\Pages;
use App\Models\Comanda;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ComandaResource extends Resource
{
    protected static ?string $model = Comanda::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $slug = 'comenzi';
    protected static ?string $modelLabel = 'comandă';
    protected static ?string $pluralModelLabel = 'comenzi';
    protected static ?string $navigationLabel = 'Comenzi';
    protected static ?string $navigationGroup = 'Vânzări';
    protected static ?int $navigationSort = 3;
    protected static ?string $recordTitleAttribute = 'id';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', 'noua')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(3)->schema([

                Forms\Components\Section::make('Date livrare')
                    ->columnSpan(2)
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('nume_livrare')
                                ->label('Nume client')
                                ->required()->maxLength(120),
                            Forms\Components\TextInput::make('telefon')
                                ->required()->tel()->maxLength(30),
                            Forms\Components\TextInput::make('email')
                                ->required()->email()->maxLength(120),
                            Forms\Components\TextInput::make('oras')
                                ->label('Oraș')->required()->maxLength(80),
                        ]),
                        Forms\Components\TextInput::make('adresa')
                            ->label('Adresă')->required()->maxLength(255),
                        Forms\Components\Textarea::make('observatii')
                            ->label('Observații')->rows(2),
                    ]),

                Forms\Components\Section::make('Status')
                    ->columnSpan(1)
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->required()
                            ->options([
                                'noua'       => 'Nouă',
                                'confirmata' => 'Confirmată',
                                'livrata'    => 'Livrată',
                                'anulata'    => 'Anulată',
                            ])
                            ->default('noua')
                            ->native(false),
                        Forms\Components\TextInput::make('total')
                            ->required()->numeric()->prefix('MDL')
                            ->disabled()
                            ->dehydrated(false)
                            ->helperText('Calculat automat din produse.'),
                        Forms\Components\Select::make('utilizator_id')
                            ->label('Client autentificat')
                            ->relationship('utilizator', 'email')
                            ->placeholder('— Vizitator —')
                            ->searchable(),
                        Forms\Components\Placeholder::make('created_at')
                            ->label('Plasată la')
                            ->content(fn ($record) => $record?->created_at?->format('d.m.Y H:i') ?? '—'),
                    ]),
            ]),

            Forms\Components\Section::make('Produse comandate')
                ->schema([
                    Forms\Components\Repeater::make('produse')
                        ->relationship('produse')
                        ->label('')
                        ->schema([
                            Forms\Components\Select::make('produs_id')
                                ->label('Produs')
                                ->relationship('produs', 'nume')
                                ->required()
                                ->searchable()
                                ->columnSpan(3),
                            Forms\Components\TextInput::make('nume_produs')
                                ->required()->maxLength(180)
                                ->columnSpan(3),
                            Forms\Components\TextInput::make('cantitate')
                                ->required()->numeric()->minValue(1)
                                ->columnSpan(1),
                            Forms\Components\TextInput::make('pret_unitar')
                                ->label('Preț unitar')
                                ->required()->numeric()->prefix('MDL')
                                ->columnSpan(1),
                        ])
                        ->columns(8)
                        ->collapsible()
                        ->itemLabel(fn (array $state): ?string =>
                            ($state['nume_produs'] ?? '?') . ' × ' . ($state['cantitate'] ?? 0)),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->sortable()
                    ->formatStateUsing(fn ($state) => "#$state")
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Data')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('nume_livrare')
                    ->label('Client')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('telefon')->searchable(),
                Tables\Columns\TextColumn::make('oras')->label('Oraș')->searchable(),
                Tables\Columns\TextColumn::make('total')
                    ->money('MDL')
                    ->sortable()
                    ->alignEnd()
                    ->weight('semibold'),
                Tables\Columns\SelectColumn::make('status')
                    ->options([
                        'noua'       => 'Nouă',
                        'confirmata' => 'Confirmată',
                        'livrata'    => 'Livrată',
                        'anulata'    => 'Anulată',
                    ])
                    ->rules(['required']),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'noua'       => 'Nouă',
                        'confirmata' => 'Confirmată',
                        'livrata'    => 'Livrată',
                        'anulata'    => 'Anulată',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListComandas::route('/'),
            'create' => Pages\CreateComanda::route('/create'),
            'edit'   => Pages\EditComanda::route('/{record}/edit'),
        ];
    }
}
