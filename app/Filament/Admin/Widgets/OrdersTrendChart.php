<?php

namespace App\Filament\Admin\Widgets;

use App\Models\PurchaseOrder;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class OrdersTrendChart extends ChartWidget
{
    protected ?string $heading = 'Évolution des commandes';

    protected function getData(): array
    {
        $labels = [];
        $data = [];

        for ($i = 11; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i)->startOfMonth();
            $labels[] = $m->isoFormat('MMM Y');
            $data[] = PurchaseOrder::where('status', 'validated')
                ->whereBetween('ordered_at', [$m, $m->copy()->endOfMonth()])
                ->count();
        }

        return [
            'labels' => $labels,
            'datasets' => [[
                'label' => 'Commandes validées',
                'data' => $data,
                'borderWidth' => 3,
                'pointRadius' => 3,
                'tension' => 0.35,
                'fill' => true,
            ]],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['display' => true],
                'tooltip' => ['mode' => 'index', 'intersect' => false],
            ],
            'interaction' => ['mode' => 'nearest', 'axis' => 'x', 'intersect' => false],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => ['precision' => 0],
                    'grid' => ['display' => true],
                ],
                'x' => [
                    'grid' => ['display' => false],
                ],
            ],
        ];
    }
}
