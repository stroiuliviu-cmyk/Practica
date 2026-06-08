<?php

namespace App\Filament\Admin\Resources\UtilizatorResource\Pages;

use App\Filament\Admin\Resources\UtilizatorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUtilizator extends EditRecord
{
    protected static string $resource = UtilizatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
