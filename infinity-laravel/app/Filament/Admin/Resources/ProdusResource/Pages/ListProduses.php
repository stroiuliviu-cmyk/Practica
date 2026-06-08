<?php

namespace App\Filament\Admin\Resources\ProdusResource\Pages;

use App\Filament\Admin\Resources\ProdusResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProduses extends ListRecords
{
    protected static string $resource = ProdusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
