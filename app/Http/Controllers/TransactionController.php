<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockLog;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display transaction history with optional date filter and role scoping.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date'   => ['nullable', 'date'],
        ]);

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        $query = Transaction::with(['user', 'items.product']);

        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        if ($startDate) {
            $query->where('created_at', '>=', $startDate . ' 00:00:00');
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate . ' 23:59:59');
        }

        $transactions = $query->latest()->paginate(15)->withQueryString();

        return view('transactions.index', compact('transactions', 'startDate', 'endDate'));
    }

    /**
     * Show the POS workspace for creating a multi-product transaction.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('transactions.create', compact('categories', 'products'));
    }

    /**
     * Store a newly created POS transaction atomically with stock lock checks.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items'              => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.qty'        => ['required', 'integer', 'min:1'],
            'paid'               => ['required', 'numeric', 'min:0'],
            'notes'              => ['nullable', 'string', 'max:255'],
        ]);

        $transaction = DB::transaction(function () use ($validated) {
            $mergedItems = [];
            foreach ($validated['items'] as $item) {
                $productId = (int) $item['product_id'];
                $mergedItems[$productId] = ($mergedItems[$productId] ?? 0) + (int) $item['qty'];
            }

            $productIds = array_keys($mergedItems);
            sort($productIds);

            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0;
            $lineItems = [];

            foreach ($mergedItems as $productId => $qty) {
                $product = $products->get($productId);

                if (!$product || $product->stock < $qty) {
                    $available = $product ? $product->stock : 0;
                    $name = $product ? $product->name : 'Produk';

                    throw ValidationException::withMessages([
                        'items' => "Stok {$name} tidak mencukupi (tersedia: {$available}, diminta: {$qty}).",
                    ]);
                }

                $price = (float) $product->price;
                $subtotal = round($price * $qty, 2);
                $total = round($total + $subtotal, 2);

                $lineItems[] = [
                    'product'  => $product,
                    'qty'      => $qty,
                    'price'    => $price,
                    'subtotal' => $subtotal,
                ];
            }

            $paid = round((float) $validated['paid'], 2);

            if ($paid < $total) {
                throw ValidationException::withMessages([
                    'paid' => 'Nominal dibayar kurang dari total transaksi (Rp ' . number_format($total, 0, ',', '.') . ').',
                ]);
            }

            $change = round($paid - $total, 2);

            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'total'   => $total,
                'paid'    => $paid,
                'change'  => $change,
                'notes'   => $validated['notes'] ?? null,
            ]);

            foreach ($lineItems as $line) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $line['product']->id,
                    'qty'            => $line['qty'],
                    'price'          => $line['price'],
                    'subtotal'       => $line['subtotal'],
                ]);

                $line['product']->decrement('stock', $line['qty']);

                StockLog::create([
                    'product_id' => $line['product']->id,
                    'user_id'    => auth()->id(),
                    'type'       => 'out',
                    'qty'        => $line['qty'],
                    'notes'      => 'Penjualan #TRX-' . $transaction->id,
                ]);
            }

            return $transaction;
        });

        return redirect()
            ->route('transactions.show', $transaction->id)
            ->with('success', "Transaksi #TRX-{$transaction->id} berhasil disimpan.");
    }

    /**
     * Display the transaction receipt and line items.
     */
    public function show(Transaction $transaction)
    {
        if (auth()->user()->role !== 'admin' && (int) $transaction->user_id !== (int) auth()->id()) {
            abort(403, 'Akses ditolak. Anda hanya dapat melihat struk transaksi milik Anda sendiri.');
        }

        $transaction->load(['user', 'items.product.category']);

        return view('transactions.show', compact('transaction'));
    }
}
