<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockLog;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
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
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $products = Product::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($request->category_id, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $categories = Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name'        => ['required', 'string', 'max:255'],
            'sku'         => ['required', 'string', 'max:255', 'unique:products,sku'],
            'price'       => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'stock'       => ['required', 'integer', 'min:0'],
            'min_stock'   => ['required', 'integer', 'min:0'],
        ]);

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $product = Product::with('category')->findOrFail($id);

        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
<<<<<<< HEAD
        $product = Product::findOrFail($id);
=======
        abort_unless(auth()->user()->role === 'admin', 403);

        $product    = Product::findOrFail($id);
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name'        => ['required', 'string', 'max:255'],
            'sku'         => ['required', 'string', 'max:255', Rule::unique('products', 'sku')->ignore($product->id)],
            'price'       => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'stock'       => ['required', 'integer', 'min:0'],
            'min_stock'   => ['required', 'integer', 'min:0'],
        ]);

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $product = Product::findOrFail($id);

        try {
            $product->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('products.index')
                ->with('error', 'Produk tidak dapat dihapus karena masih digunakan di data lain.');
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Form restok produk (stok masuk).
     */
    public function stockForm(string $id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $product = Product::with('category')->findOrFail($id);

        return view('products.stock', compact('product'));
    }

    /**
     * Simpan penambahan stok produk.
     */
    public function stockStore(Request $request, string $id)
    {
<<<<<<< HEAD
=======
        abort_unless(auth()->user()->role === 'admin', 403);

        $product = Product::findOrFail($id);

>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
        $validated = $request->validate([
            'qty'   => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $product = DB::transaction(function () use ($id, $validated) {
            $lockedProduct = Product::lockForUpdate()->findOrFail($id);
            $lockedProduct->increment('stock', $validated['qty']);

            StockLog::create([
                'product_id' => $lockedProduct->id,
                'user_id'    => auth()->id(),
                'type'       => 'in',
                'qty'        => $validated['qty'],
                'notes'      => $validated['notes'] ?: 'Restok manual',
            ]);

            return $lockedProduct;
        });

        return redirect()
            ->route('products.index')
            ->with('success', "Stok produk {$product->name} berhasil ditambahkan sebanyak {$validated['qty']}.");
    }

    /**
     * Riwayat log stok untuk produk tertentu.
     */
    public function stockHistory(string $id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $product = Product::with('category')->findOrFail($id);
        $logs = StockLog::where('product_id', $product->id)
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('products.stock_history', compact('product', 'logs'));
    }
}
