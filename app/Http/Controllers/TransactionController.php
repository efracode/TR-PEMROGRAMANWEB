<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Models\Category;
use App\Models\Product;
use App\Models\StockLog;
use App\Models\Transaction;
use App\Models\TransactionItem;
=======
use App\Models\Product;
use App\Models\StockLog;
use App\Models\Transaction;
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
<<<<<<< HEAD
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display transaction history with optional date filter and role scoping.
     */
=======
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
<<<<<<< HEAD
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
=======
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $query = Transaction::with('user');

        if (!empty($validated['start_date'])) {
            $query->whereDate('created_at', '>=', $validated['start_date']);
        }

        if (!empty($validated['end_date'])) {
            $query->whereDate('created_at', '<=', $validated['end_date']);
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
        }

        $transactions = $query->latest()->paginate(15)->withQueryString();

<<<<<<< HEAD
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

=======
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'paid' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $userId = $request->user()->getAuthIdentifier();

        $transaction = DB::transaction(function () use ($validated, $userId) {
            $productIds = array_column($validated['items'], 'product_id');
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

<<<<<<< HEAD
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
=======
            if ($products->count() !== count($productIds)) {
                throw ValidationException::withMessages([
                    'items' => 'Satu atau lebih produk sudah tidak tersedia.',
                ]);
            }

            $maxTotalCents = 999999999999;
            $totalCents = 0;
            $lines = [];

            foreach ($validated['items'] as $item) {
                $product = $products->get($item['product_id']);
                $qty = (int) $item['qty'];

                if ($qty > $product->stock) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak mencukupi. Stok tersedia: {$product->stock}.",
                    ]);
                }

                $priceCents = $this->toCents((string) $product->price);
                if ($priceCents > intdiv($maxTotalCents - $totalCents, $qty)) {
                    throw ValidationException::withMessages([
                        'items' => 'Total transaksi melebihi batas maksimum.',
                    ]);
                }

                $subtotalCents = $priceCents * $qty;
                $totalCents += $subtotalCents;
                $lines[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'price_cents' => $priceCents,
                    'subtotal_cents' => $subtotalCents,
                ];
            }

            $paidCents = $this->toCents((string) $validated['paid']);
            if ($paidCents < $totalCents) {
                throw ValidationException::withMessages([
                    'paid' => 'Jumlah pembayaran kurang dari total transaksi.',
                ]);
            }

            $transaction = Transaction::create([
                'user_id' => $userId,
                'total' => $this->fromCents($totalCents),
                'paid' => $this->fromCents($paidCents),
                'change' => $this->fromCents($paidCents - $totalCents),
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($lines as $line) {
                $transaction->items()->create([
                    'product_id' => $line['product']->id,
                    'qty' => $line['qty'],
                    'price' => $this->fromCents($line['price_cents']),
                    'subtotal' => $this->fromCents($line['subtotal_cents']),
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
                ]);

                $line['product']->decrement('stock', $line['qty']);

                StockLog::create([
                    'product_id' => $line['product']->id,
<<<<<<< HEAD
                    'user_id'    => auth()->id(),
                    'type'       => 'out',
                    'qty'        => $line['qty'],
                    'notes'      => 'Penjualan #TRX-' . $transaction->id,
=======
                    'user_id' => $userId,
                    'type' => 'out',
                    'qty' => $line['qty'],
                    'notes' => "Penjualan transaksi #{$transaction->id}",
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
                ]);
            }

            return $transaction;
        });

        return redirect()
<<<<<<< HEAD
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
=======
            ->route('transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    public function show(string $id)
    {
        $transaction = Transaction::with(['user', 'items.product'])
            ->findOrFail($id);

        return view('transactions.show', compact('transaction'));
    }

    private function toCents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');

        return ((int) $whole * 100) + (int) str_pad($fraction, 2, '0');
    }

    private function fromCents(int $amount): string
    {
        return intdiv($amount, 100) . '.' . str_pad((string) ($amount % 100), 2, '0', STR_PAD_LEFT);
    }
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
}
