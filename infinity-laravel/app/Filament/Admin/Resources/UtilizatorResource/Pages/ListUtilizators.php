<?php

namespace App\Filament\Admin\Resources\UtilizatorResource\Pages;

use App\Filament\Admin\Resources\UtilizatorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUtilizators extends ListRecords
{
    protected static string $resource = UtilizatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
