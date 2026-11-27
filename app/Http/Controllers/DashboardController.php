<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;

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
     * Show the application dashboard scoped by user role.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = auth()->user();
        $isAdmin = $user->role === 'admin';

        $criticalStock = Product::with('category')
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->get();

        if ($isAdmin) {
            $totalProducts = Product::count();
            $totalCategories = Category::count();
            $todayTransactions = Transaction::whereDate('created_at', today())->count();
            $todayRevenue = Transaction::whereDate('created_at', today())->sum('total');
            $latestTransactions = Transaction::with('user')->latest()->take(5)->get();

            return view('dashboard.index', compact(
                'isAdmin',
                'totalProducts',
                'totalCategories',
                'todayTransactions',
                'todayRevenue',
                'criticalStock',
                'latestTransactions'
            ));
        }

        $myTodayTransactions = Transaction::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->count();
        $myTodayRevenue = Transaction::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->sum('total');
        $availableProductsCount = Product::where('stock', '>', 0)->count();
        $latestTransactions = Transaction::with('user')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'isAdmin',
            'myTodayTransactions',
            'myTodayRevenue',
            'availableProductsCount',
            'criticalStock',
            'latestTransactions'
        ));
    }
}
