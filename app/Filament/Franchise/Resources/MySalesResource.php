<?php

namespace App\Filament\Franchise\Resources;

use App\Filament\Franchise\Resources\MySalesResource\Pages;
use App\Models\Sale;
use BackedEnum;
use Filament\Panel;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MySalesResource extends Resource
{
    protected static ?string $model = Sale::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;
    public static function getNavigationLabel(?Panel $panel = null): string { return 'Mes ventes'; }
    public static function getSlug(?Panel $panel = null): string { return 'mes-ventes'; }
    public static function getNavigationGroup(): ?string { return 'Achats & Ventes'; }
    public static function getNavigationSort(): int { return 10; }
    public static function shouldRegisterNavigation(?Panel $panel = null): bool { return auth()->check(); }

    public static function getEloquentQuery(): Builder
    {
        $franchiseId = optional(auth()->user())->franchise_id;
        return static::getModel()::query()->where('franchise_id', $franchiseId);
    }

    public static function getModelLabel(): string { return 'Vente'; }
    public static function getPluralModelLabel(): string { return 'Mes ventes'; }

    public static function canView(Model $record, ?Panel $panel = null): bool
    {
        $u = auth()->user();
        return $u && (int)$record->franchise_id === (int)$u->franchise_id;
    }

    public static function canEdit(Model $record, ?Panel $panel = null): bool
    {
        $u = auth()->user();
        return $u && (int)$record->franchise_id === (int)$u->franchise_id;
    }

    public static function canCreate(?Panel $panel = null): bool
    {
        return auth()->check();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Hidden::make('franchise_id')
                ->default(fn () => optional(auth()->user())->franchise_id)
                ->dehydrated(true),

            DatePicker::make('sold_at')
                ->label('Date')
                ->native(false)
                ->required(),

            Select::make('status')
                ->label('Statut')
                ->options([
                    'draft' => 'Brouillon',
                    'validated' => 'Validée',
                    'cancelled' => 'Annulée',
                ])
                ->required()
                ->default('draft'),

            Repeater::make('lines')
                ->label('Lignes')
                ->schema([
                    TextInput::make('amount')
                        ->label('Montant (€)')
                        ->numeric()
                        ->rule('decimal:0,2')
                        ->required(),

                    TextInput::make('note')
                        ->label('Note')
                        ->maxLength(150),
                ])
                ->minItems(1)
                ->collapsible()
                ->addActionLabel('Ajouter une ligne')
                ->itemLabel(fn (array $state) => '• ' . (isset($state['amount']) ? number_format((float)$state['amount'], 2, ',', ' ') . ' €' : '0,00 €'))
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('sold_at')
                ->label('Date')
                ->date()
                ->sortable(),

            TextColumn::make('status')
                ->label('Statut')
                ->getStateUsing(fn ($record) => match ($record->status) {
                    'draft' => 'Brouillon',
                    'validated' => 'Validée',
                    'cancelled' => 'Annulée',
                    default => 'Inconnu',
                })
                ->badge()
                ->color(fn ($record) => match ($record->status) {
                    'validated' => 'success',
                    'draft' => 'warning',
                    'cancelled' => 'danger',
                    default => 'gray',
                })
                ->sortable(),

            TextColumn::make('total')
                ->label('Total (€)')
                ->getStateUsing(function ($record) {
                    $sum = 0;
                    foreach (($record->lines ?? []) as $l) {
                        $sum += (float)($l['amount'] ?? 0);
                    }
                    return number_format($sum, 2, ',', ' ');
                }),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListMySales::route('/'),
            'create' => Pages\CreateMySale::route('/create'),
            'edit'   => Pages\EditMySale::route('/{record}/edit'),
        ];
    }
}
