<?php

namespace App\Filament\Franchise\Resources\MyPurchaseOrderResource\Pages;

use App\Filament\Franchise\Resources\MyPurchaseOrderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMyPurchaseOrders extends ListRecords
{
    protected static string $resource = MyPurchaseOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [ CreateAction::make() ];
    }
}
