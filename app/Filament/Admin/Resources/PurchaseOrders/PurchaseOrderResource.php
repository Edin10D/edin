<?php

namespace App\Filament\Admin\Resources\PurchaseOrders;

use App\Filament\Admin\Resources\PurchaseOrders\Pages\ListPurchaseOrders;
use App\Filament\Admin\Resources\PurchaseOrders\Pages\ViewPurchaseOrder;
use App\Models\PurchaseOrder;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PurchaseOrderResource extends Resource
{
    protected static ?string $model = PurchaseOrder::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingCart;
    public static function getNavigationGroup(): ?string { return 'Achats & Ventes'; }
    public static function getNavigationSort(): int { return 10; }
    protected static ?string $recordTitleAttribute = null;

    public static function getNavigationLabel(): string
    {
        return "Commandes";
    }

    public static function getModelLabel(): string
    {
        return "Commande";
    }

    public static function getPluralModelLabel(): string
    {
        return "Commandes";
    }

    public static function canCreate(?\Filament\Panel $panel = null): bool { return false; }
    public static function canEdit(\Illuminate\Database\Eloquent\Model $record, ?\Filament\Panel $panel = null): bool { return false; }
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record, ?\Filament\Panel $panel = null): bool { return false; }
    public static function canDeleteAny(?\Filament\Panel $panel = null): bool { return false; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('franchise_id')
                ->label('Franchise')
                ->relationship('franchise', 'nom')
                ->searchable()
                ->preload()
                ->required(),

            DatePicker::make('ordered_at')
                ->label('Date')
                ->native(false),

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
                ->itemLabel(fn (array $state) => ($state['source'] ?? '—') . ' • ' . (isset($state['amount']) ? number_format((float) $state['amount'], 2, ',', ' ') . ' €' : '0,00 €'))
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('franchise.nom')
                    ->label('Franchise')
                    ->searchable()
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

                TextColumn::make('ordered_at')
                    ->label('Date')
                    ->date()
                    ->sortable(),

                TextColumn::make('total')
                    ->label('Total (€)')
                    ->getStateUsing(function ($record) {
                        $lines = $record->lines ?? [];
                        $sum = 0;
                        foreach ($lines as $line) {
                            $sum += (float) ($line['amount'] ?? 0);
                        }
                        return number_format($sum, 2, ',', ' ');
                    }),

                TextColumn::make('compliance')
                    ->label("Origine des approvisionnements")
                    ->getStateUsing(function ($record) {
                        $lines = $record->lines ?? [];
                        $sum = 0;
                        $internal = 0;

                        foreach ($lines as $line) {
                            $amount = (float) ($line['amount'] ?? 0);
                            $sum += $amount;
                            if (($line['source'] ?? '') === 'internal') {
                                $internal += $amount;
                            }
                        }

                        if ($sum === 0) {
                            return '—';
                        }

                        $pct = round(($internal / $sum) * 100, 2);

                        return match (true) {
                            $pct === 100.00 => "Driv'n Cook",
                            $pct === 0.00 => "Fournisseur externe",
                            default => "Mixte ({$pct} % Driv'n Cook)",
                        };
                    })
                    ->badge()
                    ->color(function ($record) {
                        $lines = $record->lines ?? [];
                        $sum = 0;
                        $internal = 0;

                        foreach ($lines as $line) {
                            $amount = (float) ($line['amount'] ?? 0);
                            $sum += $amount;
                            if (($line['source'] ?? '') === 'internal') {
                                $internal += $amount;
                            }
                        }

                        if ($sum === 0) {
                            return 'gray';
                        }

                        $ratio = $internal / $sum;

                        return match (true) {
                            $ratio >= 0.8 => 'success',
                            $ratio > 0 && $ratio < 0.8 => 'warning',
                            default => 'danger',
                        };
                    }),

                TextColumn::make('created_at')
                    ->since()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordUrl(fn ($record) => static::getUrl('view', ['record' => $record]))
            ->toolbarActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPurchaseOrders::route('/'),
            'view' => ViewPurchaseOrder::route('/{record}'),
        ];
    }
}
