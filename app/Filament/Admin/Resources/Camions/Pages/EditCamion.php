<?php

namespace App\Filament\Admin\Resources\Camions\Pages;

use App\Filament\Admin\Resources\Camions\CamionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCamion extends EditRecord
{
    protected static string $resource = CamionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
