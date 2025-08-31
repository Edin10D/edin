<?php

namespace App\Filament\Admin\Resources\Camions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CamionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('franchise_id')
                ->label('Franchise')
                ->relationship('franchise', 'nom')
                ->searchable()
                ->preload()
                ->required(),

            TextInput::make('immatriculation')
                ->label('Immatriculation')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(20),

            TextInput::make('marque')
                ->label('Marque')
                ->maxLength(50),

            TextInput::make('modele')
                ->label('Modèle')
                ->maxLength(50),

            TextInput::make('kilometrage')
                ->label('Kilométrage')
                ->numeric()
                ->minValue(0)
                ->default(0),

            Select::make('etat')
                ->label('État')
                ->options([
                    'en_service' => 'En service',
                    'en_panne' => 'En panne',
                    'en_maintenance' => 'En maintenance',
                ])
                ->required()
                ->default('en_service'),

            DatePicker::make('date_derniere_revision')
                ->label('Dernière révision')
                ->native(false),
        ])->columns(2);
    }
}
