<?php

namespace App\Filament\Admin\Resources\Entrepots;

use App\Filament\Admin\Resources\Entrepots\Pages\CreateEntrepot;
use App\Filament\Admin\Resources\Entrepots\Pages\EditEntrepot;
use App\Filament\Admin\Resources\Entrepots\Pages\ListEntrepots;
use App\Filament\Admin\Resources\Entrepots\Schemas\EntrepotForm;
use App\Filament\Admin\Resources\Entrepots\Tables\EntrepotsTable;
use App\Models\Entrepot;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EntrepotResource extends Resource
{
    protected static ?string $model = Entrepot::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice;
    public static function getNavigationGroup(): ?string { return 'Réseau'; }
    public static function getNavigationSort(): int { return 20; }
    
    protected static ?string $recordTitleAttribute = 'nom';

    public static function form(Schema $schema): Schema
    {
        return EntrepotForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EntrepotsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEntrepots::route('/'),
            'create' => CreateEntrepot::route('/create'),
            'edit' => EditEntrepot::route('/{record}/edit'),
        ];
    }
}
