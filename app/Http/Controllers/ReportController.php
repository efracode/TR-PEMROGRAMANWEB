<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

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
        $this->middleware(function ($request, $next) {
            if (auth()->user()?->role !== 'admin') {
                abort(403, 'Akses ditolak. Halaman ini khusus Admin.');
            }

            return $next($request);
        });
    }

    /**
     * Display sales report with optional date filter.
     */
    public function sales(Request $request)
    {
        [$query, $startDate, $endDate] = $this->filteredSalesQuery($request);

        $transactions = $query->latest()->paginate(15)->withQueryString();

        return view('reports.sales', compact('transactions', 'startDate', 'endDate'));
    }

    /**
     * Export sales report to PDF.
     */
    public function salesPdf(Request $request)
    {
        [$query, $startDate, $endDate] = $this->filteredSalesQuery($request);

        $transactions = $query->latest()->get();

        $pdf = Pdf::loadView('reports.pdf_sales', compact('transactions', 'startDate', 'endDate'));

        return $pdf->download('laporan-penjualan-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Display current stock report.
     */
    public function stock()
    {
        $products = Product::with('category')->orderBy('name')->get();

        return view('reports.stock', compact('products'));
    }

    /**
     * Export stock report to PDF.
     */
    public function stockPdf()
    {
        $products = Product::with('category')->orderBy('name')->get();

        $pdf = Pdf::loadView('reports.pdf_stock', compact('products'));

        return $pdf->download('laporan-stok-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Build a sales query constrained by validated optional date bounds.
     *
     * @return array{0: Builder, 1: string|null, 2: string|null}
     */
    private function filteredSalesQuery(Request $request): array
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date'   => ['nullable', 'date'],
        ]);

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        $query = Transaction::with(['user', 'items.product']);

        if ($startDate) {
            $query->where('created_at', '>=', $startDate . ' 00:00:00');
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate . ' 23:59:59');
        }

        return [$query, $startDate, $endDate];
    }
}
