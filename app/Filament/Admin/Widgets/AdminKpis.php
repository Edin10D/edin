<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Camion;
use App\Models\Franchise;
use App\Models\PurchaseOrder;
use App\Models\Sale;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminKpis extends BaseWidget
{
    protected function getStats(): array
    {
        // Camions
        $camionsTotal        = Camion::count();
        $camionsService      = Camion::where('etat', 'en_service')->count();
        $camionsPanne        = Camion::where('etat', 'en_panne')->count();
        $camionsMaintenance  = Camion::where('etat', 'en_maintenance')->count();

        // Franchises (utilise la colonne 'actif')
        $franchisesTotal     = Franchise::count();
        $franchisesActives   = Franchise::where('actif', true)->count();
        $franchisesInactives = Franchise::where('actif', false)->count();

        // Ventes du mois (status validated) - somme via 'lines' (JSON) et date 'sold_at'
        $ventesMtd = Sale::query()
            ->whereBetween('sold_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->where('status', 'validated')
            ->get()
            ->sum(fn (Sale $s) => $s->total);

        // Redevance 4%
        $redevance = $ventesMtd * 0.04;

        // Achats du mois (status validated) - somme via 'lines' (JSON) et date 'ordered_at'
        $achatsMtd = PurchaseOrder::query()
            ->whereBetween('ordered_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->where('status', 'validated')
            ->get()
            ->sum(function (PurchaseOrder $po) {
                return collect($po->lines ?? [])->sum(fn ($l) => (float) ($l['amount'] ?? 0));
            });

        return [
            Stat::make('Camions', (string) $camionsTotal)
                ->description("En service: {$camionsService} • Panne: {$camionsPanne} • Maintenance: {$camionsMaintenance}")
                ->descriptionIcon('heroicon-o-truck')
                ->color('primary'),

            Stat::make('Franchises', (string) $franchisesTotal)
                ->description("Actives: {$franchisesActives} • Inactives: {$franchisesInactives}")
                ->descriptionIcon('heroicon-o-building-storefront')
                ->color('success'),

            Stat::make('Ventes MTD', number_format($ventesMtd, 2, ',', ' ') . ' €')
                ->description('Total ventes validées ce mois')
                ->descriptionIcon('heroicon-o-currency-euro')
                ->color('success'),

            Stat::make('Achats MTD', number_format($achatsMtd, 2, ',', ' ') . ' €')
                ->description('Total achats validés ce mois')
                ->descriptionIcon('heroicon-o-shopping-cart')
                ->color('warning'),

            Stat::make('Redevance 4%', number_format($redevance, 2, ',', ' ') . ' €')
                ->description('Mois en cours')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('info'),
        ];
    }
}
