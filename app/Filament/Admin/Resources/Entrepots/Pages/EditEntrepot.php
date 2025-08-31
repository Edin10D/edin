<?php

namespace App\Filament\Admin\Resources\Entrepots\Pages;

use App\Filament\Admin\Resources\Entrepots\EntrepotResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEntrepot extends EditRecord
{
    protected static string $resource = EntrepotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
