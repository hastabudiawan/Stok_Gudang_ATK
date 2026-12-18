<?php

namespace App\Http\Controllers;

use App\Services\RecapService;
use Illuminate\Http\Request;

class RecapController extends Controller
{
    public function index(Request $request, RecapService $recap)
    {
        $month = $request->validate(['bulan' => ['nullable', 'date_format:Y-m']])['bulan'] ?? now()->format('Y-m');

        return view('recap.index', ['month' => $month, 'rows' => $recap->forMonth($month)]);
    }
}