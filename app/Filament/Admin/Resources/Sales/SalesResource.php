<?php

namespace App\Filament\Admin\Resources\Sales;

use App\Filament\Admin\Resources\Sales\Pages\ListSales;
use App\Filament\Admin\Resources\Sales\Pages\ViewSale;
use App\Models\Sale;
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

class SalesResource extends Resource
{
    protected static ?string $model = Sale::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;
    public static function getNavigationGroup(): ?string { return 'Achats & Ventes'; }
    public static function getNavigationSort(): int { return 10; }
    protected static ?string $recordTitleAttribute = null;

    public static function getNavigationLabel(): string { return 'Ventes'; }
    public static function getModelLabel(): string { return 'Vente'; }
    public static function getPluralModelLabel(): string { return 'Ventes'; }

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

            DatePicker::make('sold_at')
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
                ->itemLabel(fn (array $state) => '• ' . (isset($state['amount']) ? number_format((float) $state['amount'], 2, ',', ' ') . ' €' : '0,00 €'))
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

                TextColumn::make('sold_at')
                    ->label('Date')
                    ->date()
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
            'index' => ListSales::route('/'),
            'view' => ViewSale::route('/{record}'),
        ];
    }
}
