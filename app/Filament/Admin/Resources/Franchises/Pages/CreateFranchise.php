<?php

namespace App\Filament\Admin\Resources\Franchises\Pages;

use App\Filament\Admin\Resources\Franchises\FranchiseResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;

class CreateFranchise extends CreateRecord
{
    protected static string $resource = FranchiseResource::class;

    protected function afterCreate(): void
    {
        $franchise = $this->record;

        $user = User::create([
            'name' => $franchise->nom,
            'email' => $franchise->email,
            'password' => Hash::make($franchise->email),
            'franchise_id' => $franchise->id,
        ]);

        $user->assignRole('FRANCHISE');
    }
}
