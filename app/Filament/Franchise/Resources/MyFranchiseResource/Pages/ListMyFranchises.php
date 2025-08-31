<?php

namespace App\Filament\Franchise\Resources\MyFranchiseResource\Pages;

use App\Filament\Franchise\Resources\MyFranchiseResource;
use Filament\Resources\Pages\ListRecords;

class ListMyFranchises extends ListRecords
{
    protected static string $resource = MyFranchiseResource::class;

    public function mount(): void
    {
        $id = optional(auth()->user())->franchise_id;

        // Si pas de franchise liée, ne pas casser la nav : reste sur l’index vide.
        if (!$id) {
            return;
        }

        $this->redirect(static::getResource()::getUrl('edit', parameters: ['record' => $id]));
    }
}
