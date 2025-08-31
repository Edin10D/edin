<?php

namespace App\Filament\Franchise\Resources;

use App\Filament\Franchise\Resources\MyPurchaseOrderResource\Pages;
use App\Models\PurchaseOrder;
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

class MyPurchaseOrderResource extends Resource
{
    protected static ?string $model = PurchaseOrder::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingCart;
    public static function getNavigationLabel(?Panel $panel = null): string { return 'Mes commandes'; }
    public static function getSlug(?Panel $panel = null): string { return 'mes-commandes'; }
    public static function getNavigationGroup(): ?string { return 'Achats & Ventes'; }
    public static function getNavigationSort(): int { return 10; }
    public static function shouldRegisterNavigation(?Panel $panel = null): bool { return auth()->check(); }

    public static function getEloquentQuery(): Builder
    {
        $franchiseId = optional(auth()->user())->franchise_id;
        return static::getModel()::query()->where('franchise_id', $franchiseId);
    }

    public static function getModelLabel(): string
{
    return 'Commande';
}

public static function getPluralModelLabel(): string
{
    return 'Mes commandes';
}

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

            DatePicker::make('ordered_at')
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
                    Select::make('source')
                        ->label('Source')
                        ->options([
                            'internal' => 'Interne (Entrepôt)',
                            'external' => 'Externe (Fournisseur)',
                        ])
                        ->required()
                        ->default('internal')
                        ->live(),

                    TextInput::make('amount')
                        ->label('Montant (€)')
                        ->numeric()
                        ->rule('decimal:0,2')
                        ->required(),

                    Select::make('entrepot_id')
                        ->label('Entrepôt (si interne)')
                        ->options(fn () => \App\Models\Entrepot::query()->orderBy('nom')->pluck('nom', 'id')->all())
                        ->searchable()
                        ->preload()
                        ->visible(fn ($get) => $get('source') === 'internal'),

                    TextInput::make('note')
                        ->label('Note')
                        ->maxLength(150),
                ])
                ->minItems(1)
                ->collapsible()
                ->addActionLabel('Ajouter une ligne')
                ->itemLabel(fn (array $state) => ($state['source'] ?? '—') . ' • ' . (isset($state['amount']) ? number_format((float)$state['amount'], 2, ',', ' ') . ' €' : '0,00 €'))
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('ordered_at')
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

            TextColumn::make('compliance')
                ->label('Origine des approvisionnements') // 🔹 Nouveau label
                ->getStateUsing(function ($record) {
                    $lines = $record->lines ?? [];
                    $sum = 0;
                    $internal = 0;

                    foreach ($lines as $l) {
                        $amount = (float)($l['amount'] ?? 0);
                        $sum += $amount;
                        if (($l['source'] ?? '') === 'internal') {
                            $internal += $amount;
                        }
                    }

                    if ($sum === 0) return '—';

                    $pct = round(($internal / $sum) * 100, 2);

                    return match (true) {
                        $pct === 100 => "Driv'n Cook",
                        $pct === 0 => "Fournisseur externe",
                        default => "Mixte ({$pct} % Driv'n Cook)",
                    };
                })
                ->badge()
                ->color(function ($record) {
                    $lines = $record->lines ?? [];
                    $sum = 0;
                    $internal = 0;

                    foreach ($lines as $l) {
                        $amount = (float)($l['amount'] ?? 0);
                        $sum += $amount;
                        if (($l['source'] ?? '') === 'internal') {
                            $internal += $amount;
                        }
                    }

                    if ($sum === 0) return 'gray';

                    $pct = $internal / $sum;

                    return match (true) {
                        $pct >= 0.8 => 'success', // Majoritairement Driv'n Cook
                        $pct > 0 && $pct < 0.8 => 'warning', // Mixte
                        default => 'danger', // Tout externe
                    };
                }),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListMyPurchaseOrders::route('/'),
            'create' => Pages\CreateMyPurchaseOrder::route('/create'),
            'edit'   => Pages\EditMyPurchaseOrder::route('/{record}/edit'),
        ];
    }
}
