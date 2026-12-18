<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RecapService
{
    /**
     * @param string $month format "Y-m", contoh "2026-11"
     * @return Collection<int, object{id:int, code:string, name:string, unit:string, opening:int, total_in:int, total_out:int, closing:int}>
     */
    public function forMonth(string $month): Collection
    {
        $start = Carbon::createFromFormat('Y-m-d', $month . '-01')->startOfMonth();
        $from = $start->toDateString();
        $to = $start->copy()->endOfMonth()->toDateString();

        $signed = "CASE WHEN st.type = 'in' THEN st.quantity ELSE -st.quantity END";

        return DB::table('items')
            ->leftJoin('stock_transactions as st', 'st.item_id', '=', 'items.id')
            ->selectRaw("
                items.id, items.code, items.name, items.unit,
                COALESCE(SUM(CASE WHEN st.transaction_date < ? THEN {$signed} ELSE 0 END), 0) AS opening,
                COALESCE(SUM(CASE WHEN st.transaction_date BETWEEN ? AND ? AND st.type = 'in'  THEN st.quantity ELSE 0 END), 0) AS total_in,
                COALESCE(SUM(CASE WHEN st.transaction_date BETWEEN ? AND ? AND st.type = 'out' THEN st.quantity ELSE 0 END), 0) AS total_out
            ", [$from, $from, $to, $from, $to])
            ->groupBy('items.id', 'items.code', 'items.name', 'items.unit')
            ->orderBy('items.code')
            ->get()
            ->map(function ($row) {
                $row->opening = (int) $row->opening;
                $row->total_in = (int) $row->total_in;
                $row->total_out = (int) $row->total_out;
                $row->closing = $row->opening + $row->total_in - $row->total_out;

                return $row;
            });
    }
}