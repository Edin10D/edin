<?php

namespace App\Filament\Admin\Resources\Franchises;

use App\Filament\Admin\Resources\Franchises\Pages\CreateFranchise;
use App\Filament\Admin\Resources\Franchises\Pages\EditFranchise;
use App\Filament\Admin\Resources\Franchises\Pages\ListFranchises;
use App\Filament\Admin\Resources\Franchises\Schemas\FranchiseForm;
use App\Filament\Admin\Resources\Franchises\Tables\FranchisesTable;
use App\Models\Franchise;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FranchiseResource extends Resource
{
    protected static ?string $model = Franchise::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    public static function getNavigationGroup(): ?string { return 'Réseau'; }
    public static function getNavigationSort(): int { return 10; }
    
    protected static ?string $recordTitleAttribute = 'nom';

    public static function form(Schema $schema): Schema
    {
        return FranchiseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FranchisesTable::configure($table);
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
            'index' => ListFranchises::route('/'),
            'create' => CreateFranchise::route('/create'),
            'edit' => EditFranchise::route('/{record}/edit'),
        ];
    }
}
