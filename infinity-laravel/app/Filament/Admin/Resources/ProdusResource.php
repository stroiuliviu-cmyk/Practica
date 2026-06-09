<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ProdusResource\Pages;
use App\Models\Produs;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProdusResource extends Resource
{
    protected static ?string $model = Produs::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $slug = 'produse';
    protected static ?string $modelLabel = 'produs';
    protected static ?string $pluralModelLabel = 'produse';
    protected static ?string $navigationLabel = 'Produse';
    protected static ?string $navigationGroup = 'Catalog';
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'nume';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(3)->schema([

                    // ===== Coloana stângă: detalii principale =====
                    Forms\Components\Section::make('Detalii produs')
                        ->columnSpan(2)
                        ->schema([
                            Forms\Components\Grid::make(2)->schema([
                                Forms\Components\TextInput::make('nume')
                                    ->required()
                                    ->maxLength(180)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn ($state, callable $set) =>
                                        $set('slug', Str::slug($state))),
                                Forms\Components\TextInput::make('slug')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(200)
                                    ->helperText('Generat automat din nume. Editabil dacă e nevoie.'),
                            ]),
                            Forms\Components\TextInput::make('cod')
                                ->label('Cod produs (furnizor)')
                                ->maxLength(50)
                                ->placeholder('ex. 374086')
                                ->helperText('Lasă gol = produs „la cerere" (fără cod fix la furnizor).'),
                            Forms\Components\Select::make('categorie_id')
                                ->label('Categorie')
                                ->relationship('categorie', 'nume')
                                ->required()
                                ->searchable()
                                ->preload(),
                            Forms\Components\Textarea::make('descriere')
                                ->rows(5)
                                ->columnSpanFull(),
                            Forms\Components\Grid::make(2)->schema([
                                Forms\Components\TextInput::make('pret')
                                    ->label('Preț')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->prefix('MDL')
                                    ->step(0.01),
                                Forms\Components\TextInput::make('stoc')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0),
                            ]),
                        ]),

                    // ===== Coloana dreaptă: status =====
                    Forms\Components\Section::make('Status')
                        ->columnSpan(1)
                        ->schema([
                            Forms\Components\Toggle::make('activ')
                                ->required()
                                ->default(true)
                                ->onColor('success')
                                ->helperText('Doar produsele active apar pe site.'),
                            Forms\Components\Placeholder::make('created_at')
                                ->label('Creat la')
                                ->content(fn ($record) => $record?->created_at?->format('d.m.Y H:i') ?? 'La salvare'),
                        ]),
                ]),

                // ===== Specificații =====
                Forms\Components\Section::make('Specificații')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('material')->maxLength(80),
                            Forms\Components\TextInput::make('culoare')->maxLength(80),
                            Forms\Components\TextInput::make('dimensiuni')
                                ->maxLength(80)
                                ->placeholder('60×200, 70×200, 80×200'),
                            Forms\Components\TextInput::make('producator')->label('Producător')->maxLength(120),
                        ]),
                    ]),

                // ===== Imagine principală =====
                Forms\Components\Section::make('Imagine principală')
                    ->description('Imaginea care apare în catalog și în card-urile de produse.')
                    ->schema([
                        Forms\Components\FileUpload::make('imagine_principala')
                            ->label('')
                            ->image()
                            ->disk('produse')
                            ->directory('')
                            ->visibility('public')
                            ->imageEditor()
                            ->imageCropAspectRatio('3:4')
                            ->imageResizeMode('cover')
                            ->imageResizeTargetWidth('600')
                            ->imageResizeTargetHeight('800')
                            ->maxSize(5120)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->helperText('JPG, PNG sau WebP. Max 5MB. Recomandat raport 3:4 (portret).'),
                    ]),

                // ===== Galerie imagini secundare =====
                Forms\Components\Section::make('Galerie imagini')
                    ->description('Imagini suplimentare ce apar pe pagina produsului (opțional).')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Repeater::make('imagini')
                            ->label('')
                            ->relationship('imagini')
                            ->schema([
                                Forms\Components\FileUpload::make('url')
                                    ->label('Imagine')
                                    ->image()
                                    ->disk('produse')
                                    ->directory('')
                                    ->visibility('public')
                                    ->imageEditor()
                                    ->maxSize(5120)
                                    ->required()
                                    ->columnSpan(3),
                                Forms\Components\TextInput::make('ordine')
                                    ->label('Ordine')
                                    ->numeric()
                                    ->default(0)
                                    ->columnSpan(1),
                            ])
                            ->columns(4)
                            ->orderColumn('ordine')
                            ->reorderableWithButtons()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['url'] ?? null)
                            ->addActionLabel('+ Adaugă imagine'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('imagine_principala')
                    ->label('')
                    ->disk('produse')
                    ->square()
                    ->size(60)
                    ->defaultImageUrl(asset('assets/img/placeholder.svg')),
                Tables\Columns\TextColumn::make('nume')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->weight('semibold')
                    ->description(fn ($record) => $record->cod ? "Cod: {$record->cod}" : 'La cerere'),
                Tables\Columns\TextColumn::make('categorie.nume')
                    ->label('Categorie')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pret')
                    ->label('Preț')
                    ->money('MDL')
                    ->sortable()
                    ->alignEnd(),
                Tables\Columns\TextColumn::make('stoc')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(fn (int $state) => $state > 0 ? 'success' : 'danger')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('producator')
                    ->label('Producător')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('activ')
                    ->boolean()
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creat')
                    ->dateTime('d.m.Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                SelectFilter::make('categorie_id')
                    ->label('Categorie')
                    ->relationship('categorie', 'nume'),
                TernaryFilter::make('activ')
                    ->label('Activ')
                    ->placeholder('Toate')
                    ->trueLabel('Doar active')
                    ->falseLabel('Doar inactive'),
                TernaryFilter::make('stoc')
                    ->label('Stoc')
                    ->placeholder('Toate')
                    ->trueLabel('În stoc')
                    ->falseLabel('Stoc epuizat')
                    ->queries(
                        true:  fn ($q) => $q->where('stoc', '>', 0),
                        false: fn ($q) => $q->where('stoc', '<=', 0),
                        blank: fn ($q) => $q,
                    ),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListProduses::route('/'),
            'create' => Pages\CreateProdus::route('/create'),
            'edit'   => Pages\EditProdus::route('/{record}/edit'),
        ];
    }
}
