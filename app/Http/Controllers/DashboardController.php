<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockTransaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        return view('dashboard', [
            'itemCount' => Item::where('is_active', true)->count(),
            'lowItems' => Item::where('is_active', true)->belowMinimum()->orderBy('current_stock')->get(),
            'latest' => StockTransaction::with(['item', 'user'])->latest('id')->limit(10)->get(),
        ]);
    }
}
