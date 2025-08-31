<?php

namespace App\Filament\Admin\Resources\Sales\Pages;

use App\Filament\Admin\Resources\Sales\SalesResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;

class ListSales extends ListRecords
{
    protected static string $resource = SalesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export_pdf')
                ->label('Exporter PDF')
                ->modalHeading('Exporter les ventes (PDF)')
                ->form([
                    DatePicker::make('from')->label('Du')->native(false)->default(now()->startOfMonth()),
                    DatePicker::make('to')->label('Au')->native(false)->default(now()->endOfMonth()),
                    Select::make('franchise_id')
                        ->label('Franchise (optionnel)')
                        ->relationship('franchise', 'nom')
                        ->searchable()
                        ->preload()
                        ->native(false),
                ])
                ->action(function (array $data) {
                    $q = array_filter([
                        'from' => optional($data['from'] ?? null)?->format('Y-m-d'),
                        'to'   => optional($data['to'] ?? null)?->format('Y-m-d'),
                        'franchise_id' => $data['franchise_id'] ?? null,
                    ]);
                    return redirect()->to(route('reports.sales.admin', $q));
                }),
        ];
    }
}
