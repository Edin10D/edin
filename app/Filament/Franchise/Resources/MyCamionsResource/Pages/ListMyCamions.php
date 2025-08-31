<?php

namespace App\Filament\Franchise\Resources\MyCamionsResource\Pages;

use App\Filament\Franchise\Resources\MyCamionsResource;
use Filament\Resources\Pages\ListRecords;

class ListMyCamions extends ListRecords
{
    protected static string $resource = MyCamionsResource::class;

    protected function getHeaderActions(): array
    {
        return []; // pas de création côté franchisé
    }
}
