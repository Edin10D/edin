<?php

namespace App\Filament\Franchise\Resources\MyCamionsResource\Pages;

use App\Filament\Franchise\Resources\MyCamionsResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Http\Response;

class EditMyCamion extends EditRecord
{
    protected static string $resource = MyCamionsResource::class;

    protected function getHeaderActions(): array
    {
        return []; // pas de delete/duplicate
    }

    protected function authorizeAccess(): void
    {
        $user = auth()->user();
        if (!$user) abort(Response::HTTP_UNAUTHORIZED);

        if ((int)$this->record->franchise_id !== (int)$user->franchise_id) {
            abort(Response::HTTP_FORBIDDEN);
        }
    }
}
