<?php

namespace App\Filament\Admin\Resources\Camions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;

class CamionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('immatriculation')
                    ->label('Immatriculation')
                    ->formatStateUsing(function ($state, $record) {
                        $mm = trim(trim($record->marque ?? '') . ' ' . trim($record->modele ?? ''));
                        return $mm !== '' ? ($state . ' • ' . $mm) : $state;
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('franchise.nom')
                    ->label('Franchise')
                    ->sortable()
                    ->toggleable(),

                // État avec labels propres
                BadgeColumn::make('etat')
                    ->label('État')
                    ->getStateUsing(function ($record) {
                        return match ($record->etat) {
                            'en_service' => 'En service',
                            'en_panne' => 'En panne',
                            'en_maintenance' => 'En maintenance',
                            default => 'Inconnu',
                        };
                    })
                    ->colors([
                        'success' => fn ($state) => $state === 'En service',
                        'danger' => fn ($state) => $state === 'En panne',
                        'warning' => fn ($state) => $state === 'En maintenance',
                        'gray' => fn ($state) => $state === 'Inconnu',
                    ])
                    ->sortable(),

                TextColumn::make('kilometrage')
                    ->label('KM')
                    ->numeric()
                    ->sortable(),

                // Dernier emplacement : afficher seulement le type, détail en tooltip
                TextColumn::make('last_location')
                    ->label('Dernier emplacement')
                    ->getStateUsing(function ($record) {
                        $items = collect($record->emplacements ?? []);
                        if ($items->isEmpty()) return '—';
                        $last = $items->sortBy('date')->last();
                        return match ($last['type'] ?? null) {
                            'entrepot' => 'Entrepôt',
                            'zone_vente' => 'Zone de vente',
                            'maintenance' => 'Maintenance',
                            'autre' => 'Autre',
                            default => '—',
                        };
                    })
                    ->tooltip(function ($record) {
                        $items = collect($record->emplacements ?? []);
                        if ($items->isEmpty()) return null;
                        $last = $items->sortBy('date')->last();
                        $type = match ($last['type'] ?? null) {
                            'entrepot' => 'Entrepôt',
                            'zone_vente' => 'Zone de vente',
                            'maintenance' => 'Maintenance',
                            'autre' => 'Autre',
                            default => '—',
                        };
                        $desc = $last['description'] ?? '';
                        return trim($type . ($desc ? ' • ' . $desc : ''));
                    })
                    ->toggleable(),

                // Dernier entretien
                TextColumn::make('date_derniere_revision')
                    ->label('Dernier entretien')
                    ->getStateUsing(function ($record) {
                        $dates = collect($record->entretiens ?? [])
                            ->pluck('date')
                            ->filter()
                            ->map(fn ($d) => Carbon::parse($d));
                        if ($dates->isEmpty()) {
                            return $record->date_derniere_revision
                                ? Carbon::parse($record->date_derniere_revision)->toDateString()
                                : null;
                        }
                        return optional($dates->sort()->last())->toDateString();
                    })
                    ->date()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->since()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
