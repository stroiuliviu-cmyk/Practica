<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\UtilizatorResource\Pages;
use App\Models\Utilizator;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;

class UtilizatorResource extends Resource
{
    protected static ?string $model = Utilizator::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $slug = 'utilizatori';
    protected static ?string $modelLabel = 'utilizator';
    protected static ?string $pluralModelLabel = 'utilizatori';
    protected static ?string $navigationLabel = 'Utilizatori';
    protected static ?string $navigationGroup = 'Sistem';
    protected static ?int $navigationSort = 5;
    protected static ?string $recordTitleAttribute = 'email';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\TextInput::make('prenume')->required()->maxLength(80),
                    Forms\Components\TextInput::make('nume')->required()->maxLength(80),
                ]),
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\TextInput::make('email')
                        ->email()->required()->maxLength(120)
                        ->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('telefon')->tel()->maxLength(30),
                ]),
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\Select::make('rol')
                        ->required()
                        ->options(['client' => 'Client', 'admin' => 'Administrator'])
                        ->native(false)
                        ->default('client'),
                    Forms\Components\TextInput::make('parola_hash')
                        ->label('Parolă (lăsați gol pentru a păstra)')
                        ->password()
                        ->revealable()
                        ->dehydrated(fn ($state) => filled($state))
                        ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                        ->required(fn (string $operation) => $operation === 'create')
                        ->minLength(8),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('prenume')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('nume')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('email')->searchable()->copyable(),
                Tables\Columns\TextColumn::make('telefon'),
                Tables\Columns\TextColumn::make('rol')
                    ->badge()
                    ->color(fn ($state) => $state === 'admin' ? 'warning' : 'gray'),
                Tables\Columns\TextColumn::make('comenzi_count')
                    ->label('Comenzi')
                    ->counts('comenzi')
                    ->badge()
                    ->color('info')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Înregistrat')
                    ->dateTime('d.m.Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                SelectFilter::make('rol')->options(['client' => 'Client', 'admin' => 'Administrator']),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn ($record) => $record->id !== auth()->id()),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListUtilizators::route('/'),
            'create' => Pages\CreateUtilizator::route('/create'),
            'edit'   => Pages\EditUtilizator::route('/{record}/edit'),
        ];
    }
}
