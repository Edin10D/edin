<?php

namespace App\Filament\Admin\Resources\Entrepots\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EntrepotForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nom')
                ->label('Nom')
                ->required()
                ->maxLength(150),

            Textarea::make('adresse')
                ->label('Adresse')
                ->rows(3),

            TextInput::make('ville')
                ->label('Ville')
                ->maxLength(120),

            TextInput::make('code_postal')
                ->label('Code postal')
                ->maxLength(10),

            TextInput::make('telephone')
                ->label('Téléphone')
                ->tel()
                ->maxLength(20),
        ])->columns(2);
    }
}
