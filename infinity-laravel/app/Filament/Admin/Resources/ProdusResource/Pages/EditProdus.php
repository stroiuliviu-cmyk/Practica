<?php

namespace App\Filament\Admin\Resources\ProdusResource\Pages;

use App\Filament\Admin\Resources\ProdusResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProdus extends EditRecord
{
    protected static string $resource = ProdusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
