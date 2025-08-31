<?php

namespace App\Filament\Franchise\Resources\MyPurchaseOrderResource\Pages;

use App\Filament\Franchise\Resources\MyPurchaseOrderResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMyPurchaseOrder extends CreateRecord
{
    protected static string $resource = MyPurchaseOrderResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['franchise_id'] = optional(auth()->user())->franchise_id;
        return $data;
    }
}
