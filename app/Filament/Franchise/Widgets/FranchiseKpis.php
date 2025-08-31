<?php

namespace App\Filament\Franchise\Widgets;

use App\Models\Sale;
use App\Models\PurchaseOrder;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FranchiseKpis extends BaseWidget
{
    protected function getStats(): array
    {
        $franchiseId = auth()->user()->franchise_id;

        // CA mensuel pour la franchise connectée
        $ventesMtd = Sale::where('franchise_id', $franchiseId)
            ->whereBetween('sold_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->where('status', 'validated')
            ->get()
            ->sum(fn (Sale $s) => $s->total);

        // Achats mensuels pour la franchise connectée
        $achatsMtd = PurchaseOrder::where('franchise_id', $franchiseId)
            ->whereBetween('ordered_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->where('status', 'validated')
            ->get()
            ->sum(fn (PurchaseOrder $po) => collect($po->lines ?? [])->sum(fn ($l) => (float) ($l['amount'] ?? 0)));

        // Redevance = 4% du CA
        $redevance = $ventesMtd * 0.04;

        // Nombre de commandes validées
        $cmdsValidees = PurchaseOrder::where('franchise_id', $franchiseId)
            ->where('status', 'validated')
            ->whereBetween('ordered_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->count();

        return [
            Stat::make('CA MTD', number_format($ventesMtd, 2, ',', ' ') . ' €')
                ->description('Total ventes validées ce mois')
                ->descriptionIcon('heroicon-o-currency-euro')
                ->color('success'),

            Stat::make('Achats MTD', number_format($achatsMtd, 2, ',', ' ') . ' €')
                ->description('Achats validés ce mois')
                ->descriptionIcon('heroicon-o-shopping-cart')
                ->color('warning'),

            Stat::make('Redevance 4%', number_format($redevance, 2, ',', ' ') . ' €')
                ->description('À reverser à Driv\'n Cook')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('info'),

            Stat::make('Commandes validées', (string) $cmdsValidees)
                ->description('Commandes validées ce mois')
                ->descriptionIcon('heroicon-o-document-text')
                ->color('primary'),
        ];
    }
}
