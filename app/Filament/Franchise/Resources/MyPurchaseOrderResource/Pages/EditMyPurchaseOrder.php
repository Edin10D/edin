<?php

namespace App\Filament\Franchise\Resources\MyPurchaseOrderResource\Pages;

use App\Filament\Franchise\Resources\MyPurchaseOrderResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Http\Response;

class EditMyPurchaseOrder extends EditRecord
{
    protected static string $resource = MyPurchaseOrderResource::class;

    protected function getHeaderActions(): array
    {
        return []; // pas de delete côté franchisé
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
