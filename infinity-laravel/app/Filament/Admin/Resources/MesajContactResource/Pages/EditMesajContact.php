<?php

namespace App\Filament\Admin\Resources\MesajContactResource\Pages;

use App\Filament\Admin\Resources\MesajContactResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMesajContact extends EditRecord
{
    protected static string $resource = MesajContactResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
