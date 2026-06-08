<?php

namespace App\Filament\Admin\Resources\ComandaResource\Pages;

use App\Filament\Admin\Resources\ComandaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditComanda extends EditRecord
{
    protected static string $resource = ComandaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
