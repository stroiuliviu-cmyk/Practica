<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\MesajContactResource\Pages;
use App\Models\MesajContact;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class MesajContactResource extends Resource
{
    protected static ?string $model = MesajContact::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $slug = 'mesaje';
    protected static ?string $modelLabel = 'mesaj';
    protected static ?string $pluralModelLabel = 'mesaje';
    protected static ?string $navigationLabel = 'Mesaje contact';
    protected static ?string $navigationGroup = 'Vânzări';
    protected static ?int $navigationSort = 4;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('citit', 0)->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(2)->schema([
                Forms\Components\TextInput::make('nume')->required()->maxLength(120),
                Forms\Components\TextInput::make('email')->email()->required()->maxLength(120),
            ]),
            Forms\Components\TextInput::make('telefon')->tel()->maxLength(30),
            Forms\Components\Textarea::make('mesaj')->required()->rows(6)->columnSpanFull(),
            Forms\Components\Toggle::make('citit')->onColor('success')->default(false),
            Forms\Components\Placeholder::make('created_at')
                ->label('Primit la')
                ->content(fn ($record) => $record?->created_at?->format('d.m.Y H:i') ?? '—'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\IconColumn::make('citit')
                    ->label('')
                    ->boolean()
                    ->trueIcon('heroicon-s-envelope-open')
                    ->falseIcon('heroicon-s-envelope')
                    ->trueColor('gray')
                    ->falseColor('warning')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('nume')
                    ->searchable()
                    ->weight(fn ($record) => $record->citit ? 'normal' : 'bold'),
                Tables\Columns\TextColumn::make('email')->searchable()->copyable(),
                Tables\Columns\TextColumn::make('telefon')->placeholder('—'),
                Tables\Columns\TextColumn::make('mesaj')
                    ->limit(60)
                    ->wrap()
                    ->tooltip(fn ($record) => $record->mesaj),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Primit')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                TernaryFilter::make('citit')
                    ->placeholder('Toate')
                    ->trueLabel('Citite')
                    ->falseLabel('Necitite'),
            ])
            ->actions([
                Tables\Actions\Action::make('marcheaza_citit')
                    ->label('')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn ($record) => !$record->citit)
                    ->action(fn ($record) => $record->update(['citit' => true])),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('marcheaza_citit')
                        ->label('Marchează ca citit')
                        ->icon('heroicon-o-check')
                        ->action(fn ($records) => $records->each->update(['citit' => true])),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListMesajContacts::route('/'),
            'create' => Pages\CreateMesajContact::route('/create'),
            'edit'   => Pages\EditMesajContact::route('/{record}/edit'),
        ];
    }
}
