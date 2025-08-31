<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Rapport des ventes</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { font-size: 12px; color:#111; }
        h1 { margin:0 0 8px 0; font-size:20px; }
        h2 { margin:16px 0 8px; font-size:14px; }
        .meta { margin-bottom:12px; }
        .grid { width:100%; border-collapse:collapse; }
        .grid th,.grid td { border:1px solid #ddd; padding:6px 8px; }
        .grid th { background:#f6f6f6; text-align:left; }
        .right { text-align:right; }
        .muted { color:#666; }
        .tot { font-weight:bold; background:#fafafa; }
    </style>
</head>
<body>
    <h1>Rapport des ventes — {{ $scope === 'admin' ? 'Admin' : 'Franchise' }}</h1>
    <div class="meta">
        Période : <strong>{{ $from->translatedFormat('d M Y') }}</strong> au
        <strong>{{ $to->translatedFormat('d M Y') }}</strong><br>
        @if(!empty($franchise))
            Franchise : <strong>{{ $franchise }}</strong><br>
        @endif
        Généré le : {{ $generatedAt->translatedFormat('d/m/Y H:i') }}
    </div>

    <h2>Résumé</h2>
    <table class="grid" style="margin-bottom:12px">
        <tr>
            <td>Total ventes validées</td>
            <td class="right"><strong>{{ number_format($total, 2, ',', ' ') }} €</strong></td>
        </tr>
    </table>

    <h2>Ventes par jour</h2>
    <table class="grid" style="margin-bottom:12px">
        <thead><tr><th>Jour</th><th class="right">Montant</th></tr></thead>
        <tbody>
        @forelse($byDay as $day => $amount)
            <tr>
                <td>{{ \Illuminate\Support\Carbon::parse($day)->translatedFormat('d M Y') }}</td>
                <td class="right">{{ number_format($amount, 2, ',', ' ') }} €</td>
            </tr>
        @empty
            <tr><td colspan="2" class="muted">Aucune vente validée sur la période.</td></tr>
        @endforelse
        <tr class="tot"><td>Total</td><td class="right">{{ number_format($total, 2, ',', ' ') }} €</td></tr>
        </tbody>
    </table>

    <h2>Détail des ventes</h2>
    <table class="grid">
        <thead>
            <tr>
                <th>Date</th>
                @if($scope === 'admin') <th>Franchise</th> @endif
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
        @forelse($sales as $sale)
            <tr>
                <td>{{ \Illuminate\Support\Carbon::parse($sale->sold_at)->translatedFormat('d/m/Y') }}</td>
                @if($scope === 'admin') <td>{{ $sale->franchise?->nom ?? '—' }}</td> @endif
                <td class="right">{{ number_format($sale->total, 2, ',', ' ') }} €</td>
            </tr>
        @empty
            <tr><td colspan="{{ $scope === 'admin' ? 3 : 2 }}" class="muted">Aucune vente.</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
