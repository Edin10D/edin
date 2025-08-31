<?php

namespace App\Filament\Admin\Resources\Franchises\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FranchiseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nom')
                    ->label('Nom')
                    ->required()
                    ->maxLength(100),

                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->maxLength(150),

                TextInput::make('telephone')
                    ->label('Téléphone')
                    ->tel()
                    ->maxLength(20),

                Textarea::make('adresse')
                    ->label('Adresse')
                    ->rows(3),

                DatePicker::make('date_signature')
                    ->label('Date de signature')
                    ->native(false),

                TextInput::make('droit_entree')
                    ->label('Droit d’entrée (€)')
                    ->numeric()
                    ->default(50000)
                    ->rule('decimal:0,2'),

                TextInput::make('chiffre_affaires')
                    ->label('Chiffre d’affaires (HT)')
                    ->numeric()
                    ->default(0)
                    ->rule('decimal:0,2')
                    ->disabledOn('create'),

                Toggle::make('actif')
                    ->label('Actif')
                    ->default(true),

                Select::make('entrepot_id')
                    ->label('Entrepôt rattaché')
                    ->relationship('entrepot', 'nom')
                    ->searchable()
                    ->preload(),
            ])
            ->columns(2);
    }
}
