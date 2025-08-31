<?php

namespace App\Filament\Franchise\Resources\MySalesResource\Pages;

use App\Filament\Franchise\Resources\MySalesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;

class ListMySales extends ListRecords
{
    protected static string $resource = MySalesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export_pdf')
                ->label('Exporter PDF')
                ->modalHeading('Exporter mes ventes (PDF)')
                ->form([
                    DatePicker::make('from')->label('Du')->native(false)->default(now()->startOfMonth()),
                    DatePicker::make('to')->label('Au')->native(false)->default(now()->endOfMonth()),
                ])
                ->action(function (array $data) {
                    $q = array_filter([
                        'from' => optional($data['from'] ?? null)?->format('Y-m-d'),
                        'to'   => optional($data['to'] ?? null)?->format('Y-m-d'),
                    ]);
                return redirect()->to(route('reports.sales.franchise', $q));
            }),
        ];
    }
}
