<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\StockLog;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $totalProducts = Product::count();
        $todayTransactions = Transaction::whereDate('created_at', today())->count();
        $todayRevenue = Transaction::whereDate('created_at', today())->sum('total');
        $criticalStock = Product::whereColumn('stock', '<=', 'min_stock')->get();
        $latestTransactions = Transaction::with('user')->latest()->take(5)->get();

<<<<<<< HEAD
        return view('dashboard.index', compact(
=======
        return view('index', compact(
>>>>>>> 2abb0af (override ntn)
            'totalProducts',
            'todayTransactions',
            'todayRevenue',
            'criticalStock',
            'latestTransactions'
        ));
    }
}
