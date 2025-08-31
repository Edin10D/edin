<?php

namespace App\Filament\Franchise\Resources;

use App\Filament\Franchise\Resources\MyCamionsResource\Pages;
use App\Models\Camion;
use BackedEnum;
use Filament\Panel;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MyCamionsResource extends Resource
{
    protected static ?string $model = Camion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTruck;

    public static function getNavigationLabel(?Panel $panel = null): string { return 'Mes camions'; }
    public static function getSlug(?Panel $panel = null): string { return 'mes-camions'; }
    public static function shouldRegisterNavigation(?Panel $panel = null): bool { return auth()->check(); }
    public static function getNavigationSort(): int { return 20; }

    public static function getEloquentQuery(): Builder
    {
        $franchiseId = optional(auth()->user())->franchise_id;
        return static::getModel()::query()->where('franchise_id', $franchiseId);
    }

    public static function canView(Model $record, ?Panel $panel = null): bool
    {
        $user = auth()->user();
        return $user && (int)$record->franchise_id === (int)$user->franchise_id;
    }

    public static function canEdit(Model $record, ?Panel $panel = null): bool
    {
        $user = auth()->user();
        return $user && (int)$record->franchise_id === (int)$user->franchise_id;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            // Lecture seule: immatriculation, franchise, marque, modèle
            TextInput::make('immatriculation')
                ->label('Immatriculation')
                ->disabled()
                ->dehydrated(false),

            TextInput::make('marque')
                ->label('Marque')
                ->disabled()
                ->dehydrated(false),

            TextInput::make('modele')
                ->label('Modèle')
                ->disabled()
                ->dehydrated(false),

            // Éditables
            TextInput::make('kilometrage')
                ->label('Kilométrage')
                ->numeric()
                ->minValue(0)
                ->required(),

            Select::make('etat')
                ->label('État')
                ->options([
                    'en_service' => 'En service',
                    'en_panne' => 'En panne',
                    'en_maintenance' => 'En maintenance',
                ])
                ->required(),

            DatePicker::make('date_derniere_revision')
                ->label('Dernière révision')
                ->native(false),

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
                        ->required(),
                    DatePicker::make('date')
                        ->label('Date')
                        ->required(),
                ])
                ->collapsible()
                ->addActionLabel('Ajouter un emplacement')
                ->itemLabel(fn (array $state) => ($state['type'] ?? '—').' • '.($state['description'] ?? ''))
                ->columnSpanFull(),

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
                        ->required(),
                    TextInput::make('cout')
                        ->label('Coût (€)')
                        ->numeric()
                        ->rule('decimal:0,2')
                        ->default(0),
                    DatePicker::make('date')
                        ->label('Date')
                        ->required(),
                ])
                ->collapsible()
                ->addActionLabel('Ajouter un entretien')
                ->itemLabel(fn (array $state) => ($state['type'] ?? '—').' • '.($state['description'] ?? ''))
                ->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('immatriculation')
                    ->label('Immatriculation')
                    ->formatStateUsing(fn ($state, $record) => trim($state.' • '.trim(($record->marque ?? '').' '.($record->modele ?? ''))))
                    ->searchable()
                    ->sortable(),

                BadgeColumn::make('etat')
                    ->label('État')
                    ->getStateUsing(fn ($record) => match ($record->etat) {
                        'en_service' => 'En service',
                        'en_panne' => 'En panne',
                        'en_maintenance' => 'En maintenance',
                        default => 'Inconnu',
                    })
                    ->colors([
                        'success' => fn ($state) => $state === 'En service',
                        'danger'  => fn ($state) => $state === 'En panne',
                        'warning' => fn ($state) => $state === 'En maintenance',
                        'gray'    => fn ($state) => $state === 'Inconnu',
                    ])
                    ->sortable(),

                TextColumn::make('kilometrage')->label('KM')->numeric()->sortable(),

                TextColumn::make('date_derniere_revision')
                    ->label('Dernier entretien')
                    ->getStateUsing(function ($record) {
                        $dates = collect($record->entretiens ?? [])->pluck('date')->filter()->sort();
                        if ($dates->isNotEmpty()) return $dates->last();
                        return $record->date_derniere_revision ?: null;
                    })
                    ->date()
                    ->sortable(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMyCamions::route('/'),
            'edit'  => Pages\EditMyCamion::route('/{record}/edit'),
        ];
    }
}
