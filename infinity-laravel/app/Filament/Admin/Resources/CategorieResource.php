<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\CategorieResource\Pages;
use App\Models\Categorie;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CategorieResource extends Resource
{
    protected static ?string $model = Categorie::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $slug = 'categorii';
    protected static ?string $modelLabel = 'categorie';
    protected static ?string $pluralModelLabel = 'categorii';
    protected static ?string $navigationLabel = 'Categorii';
    protected static ?string $navigationGroup = 'Catalog';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'nume';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('nume')
                            ->required()
                            ->maxLength(120)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) =>
                                $set('slug', Str::slug($state))),
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(150),
                    ]),
                    Forms\Components\Select::make('parinte_id')
                        ->label('Categorie părinte (opțional)')
                        ->relationship('parinte', 'nume', fn ($query, $record) =>
                            $record ? $query->where('id', '!=', $record->id) : $query)
                        ->placeholder('— Categorie principală —')
                        ->searchable(),
                    Forms\Components\Textarea::make('descriere')->rows(3)->columnSpanFull(),
                    Forms\Components\FileUpload::make('imagine')
                        ->label('Imagine reprezentativă (opțional)')
                        ->image()
                        ->disk('produse')
                        ->visibility('public')
                        ->imageEditor()
                        ->maxSize(5120),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('imagine')
                    ->label('')
                    ->disk('produse')
                    ->square()
                    ->size(50)
                    ->defaultImageUrl(asset('assets/img/placeholder.svg')),
                Tables\Columns\TextColumn::make('nume')->searchable()->sortable()->weight('semibold'),
                Tables\Columns\TextColumn::make('slug')->searchable()->color('gray'),
                Tables\Columns\TextColumn::make('parinte.nume')->label('Părinte')->placeholder('—')->badge(),
                Tables\Columns\TextColumn::make('produse_count')
                    ->label('Produse')
                    ->counts('produse')
                    ->badge()
                    ->color('info')
                    ->alignCenter(),
            ])
            ->defaultSort('id')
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
            'index'  => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategorie::route('/create'),
            'edit'   => Pages\EditCategorie::route('/{record}/edit'),
        ];
    }
}
