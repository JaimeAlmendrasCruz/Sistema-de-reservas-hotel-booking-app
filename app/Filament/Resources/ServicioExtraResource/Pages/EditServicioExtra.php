<?php

namespace App\Filament\Resources\ServicioExtraResource\Pages;

use App\Filament\Resources\ServicioExtraResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditServicioExtra extends EditRecord
{
    protected static string $resource = ServicioExtraResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
