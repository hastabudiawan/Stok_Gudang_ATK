<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockTransaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $monthStart = now()->startOfMonth();
        $lastStart = $monthStart->copy()->subMonthNoOverflow();
        // Bandingkan dengan periode yang sama di bulan lalu (hari ke-1 sampai hari ini)
        $lastEnd = $lastStart->copy()->addDays(now()->day - 1)->min($monthStart->copy()->subDay());

        $thisCount = StockTransaction::whereBetween('transaction_date', [$monthStart->toDateString(), now()->toDateString()])->count();
        $lastCount = StockTransaction::whereBetween('transaction_date', [$lastStart->toDateString(), $lastEnd->toDateString()])->count();

        $trend = null;
        $trendValue = null;
        if ($lastCount > 0) {
            $pct = (int) round(($thisCount - $lastCount) / $lastCount * 100);
            $trend = $pct >= 0 ? 'up' : 'down';
            $trendValue = abs($pct) . '%';
        }

        return view('dashboard', [
            'itemCount' => Item::where('is_active', true)->count(),
            'lowCount' => Item::where('is_active', true)->where('current_stock', '>', 0)->belowMinimum()->count(),
            'emptyCount' => Item::where('is_active', true)->where('current_stock', '<=', 0)->count(),
            'thisCount' => $thisCount,
            'trend' => $trend,
            'trendValue' => $trendValue,
            'chart' => $this->movementChart($monthStart),
            'lowItems' => Item::where('is_active', true)->belowMinimum()->orderBy('current_stock')->limit(8)->get(),
            'latest' => StockTransaction::with(['item', 'user'])->latest('id')->limit(10)->get(),
        ]);
    }

    /** Total masuk dan keluar per bulan selama 6 bulan terakhir. Hanya SQL standar, jalan di PostgreSQL dan MySQL. */
    private function movementChart(Carbon $monthStart): array
    {
        $from = $monthStart->copy()->subMonthsNoOverflow(5);

        $perDay = StockTransaction::where('transaction_date', '>=', $from->toDateString())
            ->selectRaw("transaction_date,
                SUM(CASE WHEN type = 'in'  THEN quantity ELSE 0 END) AS total_in,
                SUM(CASE WHEN type = 'out' THEN quantity ELSE 0 END) AS total_out")
            ->groupBy('transaction_date')
            ->get();

        $labels = $in = $out = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = $monthStart->copy()->subMonthsNoOverflow($i);
            $rows = $perDay->filter(fn ($r) => Carbon::parse($r->transaction_date)->format('Y-m') === $month->format('Y-m'));

            $labels[] = $month->translatedFormat('M');
            $in[] = (int) $rows->sum('total_in');
            $out[] = (int) $rows->sum('total_out');
        }

        return [
            'labels' => $labels,
            'series' => [
                ['label' => 'Masuk', 'color' => '#4d6bfe', 'data' => $in],
                ['label' => 'Keluar', 'color' => '#fb8a67', 'data' => $out],
            ],
        ];
    }
}
