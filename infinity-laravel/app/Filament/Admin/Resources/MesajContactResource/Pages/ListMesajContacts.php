<?php

namespace App\Filament\Admin\Resources\MesajContactResource\Pages;

use App\Filament\Admin\Resources\MesajContactResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMesajContacts extends ListRecords
{
    protected static string $resource = MesajContactResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
