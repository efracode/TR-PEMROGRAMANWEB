<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Product;

class ReportController extends Controller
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
     * Display sales report with optional date filter.
     */
    public function sales(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = Transaction::with(['user', 'items.product']);

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }

        $transactions = $query->latest()->paginate(15);

        return view('reports.sales', compact('transactions', 'startDate', 'endDate'));
    }

    /**
     * Display current stock report.
     */
    public function stock()
    {
        $products = Product::with('category')->get();

        return view('reports.stock', compact('products'));
    }
}
