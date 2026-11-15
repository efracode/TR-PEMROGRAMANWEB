<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Product;
<<<<<<< HEAD
=======
use Barryvdh\DomPDF\Facade\Pdf;
>>>>>>> 2abb0af (override ntn)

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

<<<<<<< HEAD
        return view('reports.sales', compact('transactions', 'startDate', 'endDate'));
=======
        return view('sales', compact('transactions', 'startDate', 'endDate'));
    }

    /**
     * Export sales report to PDF.
     */
    public function salesPdf(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = Transaction::with(['user', 'items.product']);

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }

        $transactions = $query->latest()->get();

        $pdf = Pdf::loadView('pdf_sales', compact('transactions', 'startDate', 'endDate'));
        
        return $pdf->download('laporan-penjualan-' . date('Y-m-d') . '.pdf');
>>>>>>> 2abb0af (override ntn)
    }

    /**
     * Display current stock report.
     */
    public function stock()
    {
        $products = Product::with('category')->get();

<<<<<<< HEAD
        return view('reports.stock', compact('products'));
=======
        return view('stock_report', compact('products'));
    }

    /**
     * Export stock report to PDF.
     */
    public function stockPdf()
    {
        $products = Product::with('category')->get();

        $pdf = Pdf::loadView('pdf_stock', compact('products'));

        return $pdf->download('laporan-stok-' . date('Y-m-d') . '.pdf');
>>>>>>> 2abb0af (override ntn)
    }
}
