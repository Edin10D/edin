<?php

namespace App\Http\Controllers;

use App\Models\Franchise;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SalesReportController extends Controller
{
    public function admin(Request $request)
    {
        $from = $request->input('from', Carbon::now()->startOfMonth()->toDateString());
        $to   = $request->input('to', Carbon::now()->endOfMonth()->toDateString());
        $franchiseId = $request->integer('franchise_id');

        $query = Sale::query()
            ->where('status', 'validated')
            ->whereBetween('sold_at', [$from, $to])
            ->with('franchise')
            ->orderBy('sold_at');

        if ($franchiseId) {
            $query->where('franchise_id', $franchiseId);
        }

        $sales = $query->get();
        $total = $sales->sum(fn ($s) => $s->total);

        $byDay = $sales->groupBy(fn ($s) => Carbon::parse($s->sold_at)->toDateString())
            ->map(fn ($g) => $g->sum(fn ($s) => $s->total))
            ->sortKeys();

        $pdf = Pdf::loadView('pdf.sales_report', [
            'scope'       => 'admin',
            'from'        => Carbon::parse($from),
            'to'          => Carbon::parse($to),
            'franchise'   => $franchiseId ? Franchise::find($franchiseId)?->nom : null,
            'sales'       => $sales,
            'total'       => $total,
            'byDay'       => $byDay,
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('rapport-ventes.pdf');
    }

    public function franchise(Request $request)
    {
        $franchiseId = optional(auth()->user())->franchise_id;
        $from = $request->input('from', Carbon::now()->startOfMonth()->toDateString());
        $to   = $request->input('to', Carbon::now()->endOfMonth()->toDateString());

        $sales = Sale::query()
            ->where('franchise_id', $franchiseId)
            ->where('status', 'validated')
            ->whereBetween('sold_at', [$from, $to])
            ->with('franchise')
            ->orderBy('sold_at')
            ->get();

        $total = $sales->sum(fn ($s) => $s->total);

        $byDay = $sales->groupBy(fn ($s) => Carbon::parse($s->sold_at)->toDateString())
            ->map(fn ($g) => $g->sum(fn ($s) => $s->total))
            ->sortKeys();

        $pdf = Pdf::loadView('pdf.sales_report', [
            'scope'       => 'franchise',
            'from'        => Carbon::parse($from),
            'to'          => Carbon::parse($to),
            'franchise'   => $sales->first()?->franchise?->nom,
            'sales'       => $sales,
            'total'       => $total,
            'byDay'       => $byDay,
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('mes-ventes.pdf');
    }
}
