<?php

namespace App\Filament\Admin\Resources\Camions;

use App\Filament\Admin\Resources\Camions\Pages\CreateCamion;
use App\Filament\Admin\Resources\Camions\Pages\EditCamion;
use App\Filament\Admin\Resources\Camions\Pages\ListCamions;
use App\Filament\Admin\Resources\Camions\Tables\CamionsTable;
use App\Models\Camion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;

class CamionResource extends Resource
{
    protected static ?string $model = Camion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTruck;
    public static function getNavigationGroup(): ?string { return 'Exploitation'; }
    public static function getNavigationSort(): int { return 10; }

    protected static ?string $recordTitleAttribute = 'immatriculation';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            // Champs principaux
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

            // Historique des emplacements
            Repeater::make('emplacements')
                ->label('Historique des emplacements')
                ->schema([
                    Select::make('type')
                        ->label('Type')
                        ->options([
                            'entrepot' => 'Entrepôt',
                            'zone_vente' => 'Zone de vente',
                            'maintenance' => 'Maintenance',
                            'autre' => 'Autre',
                        ])
                        ->required()
                        ->default('entrepot'),

                    TextInput::make('description')
                        ->label('Détails / Adresse')
                        ->placeholder('Ex: Zone Paris Nord')
                        ->required(),

                    DatePicker::make('date')
                        ->label('Date')
                        ->default(now())
                        ->required(),
                ])
                ->collapsible()
                ->addActionLabel('Ajouter un emplacement')
                ->itemLabel(fn(array $state) => ($state['type'] ?? '—') . ' • ' . ($state['description'] ?? ''))
                ->columnSpanFull(), // ✅ Prend 100% largeur

            // Carnet d’entretien
            Repeater::make('entretiens')
                ->label('Carnet d’entretien')
                ->schema([
                    Select::make('type')
                        ->label('Type')
                        ->options([
                            'revision' => 'Révision complète',
                            'vidange' => 'Vidange',
                            'pneus' => 'Changement de pneus',
                            'freins' => 'Révision freins',
                            'autre' => 'Autre',
                        ])
                        ->required()
                        ->default('revision'),

                    TextInput::make('description')
                        ->label('Détails')
                        ->placeholder('Ex: Vidange complète')
                        ->required(),

                    TextInput::make('cout')
                        ->label('Coût (€)')
                        ->numeric()
                        ->rule('decimal:0,2')
                        ->default(0)
                        ->required(),

                    DatePicker::make('date')
                        ->label('Date')
                        ->default(now())
                        ->required(),
                ])
                ->collapsible()
                ->addActionLabel('Ajouter un entretien')
                ->itemLabel(fn(array $state) => ($state['type'] ?? '—') . ' • ' . ($state['description'] ?? ''))
                ->columnSpanFull(), // ✅ Prend 100% largeur
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return CamionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCamions::route('/'),
            'create' => CreateCamion::route('/create'),
            'edit' => EditCamion::route('/{record}/edit'),
        ];
    }
}
