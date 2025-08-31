<?php

namespace App\Filament\Franchise\Resources\MySalesResource\Pages;

use App\Filament\Franchise\Resources\MySalesResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMySale extends CreateRecord
{
    protected static string $resource = MySalesResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['franchise_id'] = optional(auth()->user())->franchise_id;
        return $data;
    }
}
