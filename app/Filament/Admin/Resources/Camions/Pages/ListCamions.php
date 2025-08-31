<?php

namespace App\Filament\Admin\Resources\Camions\Pages;

use App\Filament\Admin\Resources\Camions\CamionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCamions extends ListRecords
{
    protected static string $resource = CamionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
