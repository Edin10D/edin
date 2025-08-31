<?php

namespace App\Filament\Franchise\Resources\MyFranchiseResource\Pages;

use App\Filament\Franchise\Resources\MyFranchiseResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Http\Response;

class EditMyFranchise extends EditRecord
{
    protected static string $resource = MyFranchiseResource::class;

    protected static ?string $title = 'Ma franchise';

    protected function getHeaderActions(): array
    {
        return []; // pas d’actions destructives
    }

    protected function authorizeAccess(): void
    {
        $user = auth()->user();
        if (!$user) {
            abort(Response::HTTP_UNAUTHORIZED);
        }

        // Sécurise l’accès à sa propre franchise uniquement
        if ((int) $this->record->getKey() !== (int) $user->franchise_id) {
            abort(Response::HTTP_FORBIDDEN);
        }
    }
}
