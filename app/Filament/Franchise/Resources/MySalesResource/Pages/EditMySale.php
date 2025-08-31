<?php

namespace App\Filament\Franchise\Resources\MySalesResource\Pages;

use App\Filament\Franchise\Resources\MySalesResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Http\Response;

class EditMySale extends EditRecord
{
    protected static string $resource = MySalesResource::class;

    protected function getHeaderActions(): array
    {
        return [];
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
