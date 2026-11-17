<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockLog;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $query = Transaction::with('user');

        if (!empty($validated['start_date'])) {
            $query->whereDate('created_at', '>=', $validated['start_date']);
        }

        if (!empty($validated['end_date'])) {
            $query->whereDate('created_at', '<=', $validated['end_date']);
        }

        $transactions = $query->latest()->paginate(15)->withQueryString();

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
            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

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
                ]);

                $line['product']->decrement('stock', $line['qty']);

                StockLog::create([
                    'product_id' => $line['product']->id,
                    'user_id' => $userId,
                    'type' => 'out',
                    'qty' => $line['qty'],
                    'notes' => "Penjualan transaksi #{$transaction->id}",
                ]);
            }

            return $transaction;
        });

        return redirect()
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
}
