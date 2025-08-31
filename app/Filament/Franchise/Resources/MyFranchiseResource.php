<?php

namespace App\Filament\Franchise\Resources;

use App\Filament\Franchise\Resources\MyFranchiseResource\Pages;
use App\Models\Franchise;
use BackedEnum;
use Filament\Panel;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;

class MyFranchiseResource extends Resource
{
    protected static ?string $model = Franchise::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    public static function getNavigationLabel(?Panel $panel = null): string
    {
        return 'Ma franchise';
    }

    public static function getSlug(?Panel $panel = null): string
    {
        return 'ma-franchise';
    }

    public static function shouldRegisterNavigation(?Panel $panel = null): bool
    {
        return auth()->check();
    }

    public static function canViewAny(?Panel $panel = null): bool
    {
        return auth()->check();
    }

    public static function canView(Model $record, ?Panel $panel = null): bool
    {
        $user = auth()->user();
        if (!$user) return false;
        return (int) $user->franchise_id === (int) $record->getKey();
    }

    public static function canEdit(Model $record, ?Panel $panel = null): bool
    {
        $user = auth()->user();
        if (!$user) return false;
        return (int) $user->franchise_id === (int) $record->getKey();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Éditables
                \Filament\Forms\Components\TextInput::make('nom')
                    ->label('Nom')
                    ->required()
                    ->maxLength(100),

                \Filament\Forms\Components\TextInput::make('telephone')
                    ->label('Téléphone')
                    ->tel()
                    ->maxLength(20),

                \Filament\Forms\Components\Textarea::make('adresse')
                    ->label('Adresse')
                    ->rows(3),

                // Lecture seule
                \Filament\Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->disabled()              // UI readonly
                    ->dehydrated(false),       // non envoyé au save

                \Filament\Forms\Components\DatePicker::make('date_signature')
                    ->label('Date de signature')
                    ->native(false)
                    ->disabled()
                    ->dehydrated(false),

                \Filament\Forms\Components\TextInput::make('droit_entree')
                    ->label('Droit d’entrée (€)')
                    ->numeric()
                    ->rule('decimal:0,2')
                    ->disabled()
                    ->dehydrated(false),
            ])
            ->columns(2);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMyFranchises::route('/'),
            'edit'  => Pages\EditMyFranchise::route('/{record}/edit'),
        ];
    }
}
