<?php

namespace App\Filament\Admin\Resources\ComandaResource\Pages;

use App\Filament\Admin\Resources\ComandaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListComandas extends ListRecords
{
    protected static string $resource = ComandaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
