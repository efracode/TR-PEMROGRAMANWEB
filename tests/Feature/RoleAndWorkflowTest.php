<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockLog;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAndWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_on_protected_routes(): void
    {
        $protectedRoutes = [
            '/dashboard',
            '/categories',
            '/products',
            '/transactions',
            '/reports/sales',
        ];

        foreach ($protectedRoutes as $uri) {
            $this->get($uri)->assertRedirect('/login');
        }
    }

    public function test_kasir_gets_403_on_admin_only_routes(): void
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $category = Category::create(['name' => 'Minuman']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Air Mineral',
            'sku' => 'MNM-001',
            'price' => 4000,
            'stock' => 20,
            'min_stock' => 5,
        ]);

        $this->actingAs($kasir);

        $this->get('/categories')->assertStatus(403);
        $this->get('/categories/create')->assertStatus(403);
        $this->post('/categories', ['name' => 'Baru'])->assertStatus(403);
        $this->get('/products')->assertStatus(403);
        $this->get('/products/create')->assertStatus(403);
        $this->post('/products', [
            'category_id' => $category->id,
            'name' => 'Produk Tes',
            'sku' => 'TST-001',
            'price' => 10000,
            'stock' => 5,
            'min_stock' => 2,
        ])->assertStatus(403);
        $this->get("/products/{$product->id}/stock")->assertStatus(403);
        $this->post("/products/{$product->id}/stock", ['qty' => 5])->assertStatus(403);
        $this->get("/products/{$product->id}/stock-history")->assertStatus(403);
        $this->get('/reports/sales')->assertStatus(403);
        $this->get('/reports/sales/pdf')->assertStatus(403);
        $this->get('/reports/stock')->assertStatus(403);
        $this->get('/reports/stock/pdf')->assertStatus(403);
    }

    public function test_admin_can_crud_category_and_cannot_delete_category_with_existing_products(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->get('/categories')->assertStatus(200);
        $this->get('/categories/create')->assertStatus(200);

        $createResponse = $this->post('/categories', ['name' => 'Makanan Ringan']);
        $createResponse->assertRedirect(route('categories.index'));
        $createResponse->assertSessionHas('success');

        $category = Category::where('name', 'Makanan Ringan')->firstOrFail();

        $this->get("/categories/{$category->id}/edit")->assertStatus(200);

        $updateResponse = $this->put("/categories/{$category->id}", ['name' => 'Snack & Camilan']);
        $updateResponse->assertRedirect(route('categories.index'));
        $updateResponse->assertSessionHas('success');
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Snack & Camilan']);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Keripik Singkong',
            'sku' => 'SNK-001',
            'price' => 12000,
            'stock' => 15,
            'min_stock' => 5,
        ]);

        // Deleting a category that still has products must fail gracefully without deleting
        $blockedDelete = $this->delete("/categories/{$category->id}");
        $blockedDelete->assertRedirect(route('categories.index'));
        $blockedDelete->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        // Once products are removed, category can be deleted cleanly
        $product->delete();

        $deleteResponse = $this->delete("/categories/{$category->id}");
        $deleteResponse->assertRedirect(route('categories.index'));
        $deleteResponse->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_crud_product_and_restock_creates_stock_log_in(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Sembako']);

        $this->actingAs($admin);

        $this->get('/products')->assertStatus(200);
        $this->get('/products/create')->assertStatus(200);

        $createResponse = $this->post('/products', [
            'category_id' => $category->id,
            'name' => 'Beras Premium 5kg',
            'sku' => 'SMB-101',
            'price' => 75000,
            'stock' => 10,
            'min_stock' => 3,
        ]);
        $createResponse->assertRedirect(route('products.index'));
        $createResponse->assertSessionHas('success');

        $product = Product::where('sku', 'SMB-101')->firstOrFail();
        $this->get("/products/{$product->id}")->assertStatus(200);
        $this->get("/products/{$product->id}/edit")->assertStatus(200);

        $updateResponse = $this->put("/products/{$product->id}", [
            'category_id' => $category->id,
            'name' => 'Beras Pandan Wangi 5kg',
            'sku' => 'SMB-101',
            'price' => 78000,
            'stock' => 12,
            'min_stock' => 4,
        ]);
        $updateResponse->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Beras Pandan Wangi 5kg',
            'stock' => 12,
            'min_stock' => 4,
        ]);

        // Restock workflow
        $this->get("/products/{$product->id}/stock")->assertStatus(200);
        $restockResponse = $this->post("/products/{$product->id}/stock", [
            'qty' => 8,
            'notes' => 'Restok gudang pagi',
        ]);
        $restockResponse->assertRedirect(route('products.index'));
        $restockResponse->assertSessionHas('success');

        $product->refresh();
        $this->assertSame(20, $product->stock);

        $this->assertDatabaseHas('stock_logs', [
            'product_id' => $product->id,
            'user_id' => $admin->id,
            'type' => 'in',
            'qty' => 8,
            'notes' => 'Restok gudang pagi',
        ]);

        $this->get("/products/{$product->id}/stock-history")
            ->assertStatus(200)
            ->assertSee('Restok gudang pagi');

        // Delete a fresh product without stock log / transaction history
        $deletable = Product::create([
            'category_id' => $category->id,
            'name' => 'Gula Pasir 1kg',
            'sku' => 'SMB-999',
            'price' => 16000,
            'stock' => 5,
            'min_stock' => 2,
        ]);

        $deleteResponse = $this->delete("/products/{$deletable->id}");
        $deleteResponse->assertRedirect(route('products.index'));
        $deleteResponse->assertSessionHas('success');
        $this->assertDatabaseMissing('products', ['id' => $deletable->id]);
    }

    public function test_kasir_can_access_dashboard_and_create_multi_item_pos_transaction(): void
    {
        $kasir = User::factory()->create(['name' => 'Kasir Shift Pagi', 'role' => 'kasir']);
        $category = Category::create(['name' => 'Minuman']);

        $coffee = Product::create([
            'category_id' => $category->id,
            'name' => 'Kopi Susu Botol',
            'sku' => 'MNM-010',
            'price' => 15000,
            'stock' => 10,
            'min_stock' => 3,
        ]);

        $tea = Product::create([
            'category_id' => $category->id,
            'name' => 'Teh Melati Dingin',
            'sku' => 'MNM-011',
            'price' => 6000,
            'stock' => 20,
            'min_stock' => 5,
        ]);

        $this->actingAs($kasir);

        $this->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Kasir Shift Hari Ini')
            ->assertSee('Catat Transaksi Baru')
            ->assertDontSee('Manajemen Toko');

        $this->get('/transactions/create')
            ->assertStatus(200)
            ->assertSee('Kopi Susu Botol')
            ->assertSee('Teh Melati Dingin');

        // 2 x 15000 + 3 x 6000 = 48000, paid 50000 -> change 2000
        $response = $this->post('/transactions', [
            'items' => [
                ['product_id' => $coffee->id, 'qty' => 2],
                ['product_id' => $tea->id, 'qty' => 3],
            ],
            'paid' => 50000,
            'notes' => 'Pesanan meja 1',
        ]);

        $transaction = Transaction::latest('id')->firstOrFail();
        $response->assertRedirect(route('transactions.show', $transaction->id));
        $response->assertSessionHas('success');

        $this->assertSame($kasir->id, (int) $transaction->user_id);
        $this->assertEquals(48000.00, (float) $transaction->total);
        $this->assertEquals(50000.00, (float) $transaction->paid);
        $this->assertEquals(2000.00, (float) $transaction->change);
        $this->assertSame('Pesanan meja 1', $transaction->notes);

        $this->assertDatabaseHas('transaction_items', [
            'transaction_id' => $transaction->id,
            'product_id' => $coffee->id,
            'qty' => 2,
        ]);
        $this->assertDatabaseHas('transaction_items', [
            'transaction_id' => $transaction->id,
            'product_id' => $tea->id,
            'qty' => 3,
        ]);

        $coffee->refresh();
        $tea->refresh();
        $this->assertSame(8, $coffee->stock);
        $this->assertSame(17, $tea->stock);

        $this->assertDatabaseHas('stock_logs', [
            'product_id' => $coffee->id,
            'user_id' => $kasir->id,
            'type' => 'out',
            'qty' => 2,
            'notes' => 'Penjualan #TRX-' . $transaction->id,
        ]);
        $this->assertDatabaseHas('stock_logs', [
            'product_id' => $tea->id,
            'user_id' => $kasir->id,
            'type' => 'out',
            'qty' => 3,
            'notes' => 'Penjualan #TRX-' . $transaction->id,
        ]);

        $this->get(route('transactions.show', $transaction->id))
            ->assertStatus(200)
            ->assertSee('#TRX-' . $transaction->id)
            ->assertSee('Kopi Susu Botol')
            ->assertSee('Teh Melati Dingin')
            ->assertSee('Pesanan meja 1');
    }

    public function test_pos_rejects_insufficient_stock_and_insufficient_payment(): void
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $category = Category::create(['name' => 'Makanan']);
        $bread = Product::create([
            'category_id' => $category->id,
            'name' => 'Roti Cokelat',
            'sku' => 'MKN-020',
            'price' => 10000,
            'stock' => 3,
            'min_stock' => 1,
        ]);

        $this->actingAs($kasir);

        // Insufficient stock (requested 5, available 3)
        $stockFail = $this->from('/transactions/create')->post('/transactions', [
            'items' => [
                ['product_id' => $bread->id, 'qty' => 5],
            ],
            'paid' => 50000,
        ]);
        $stockFail->assertRedirect('/transactions/create');
        $stockFail->assertSessionHasErrors('items');

        // Insufficient payment (2 x 10000 = 20000, paid 15000)
        $paymentFail = $this->from('/transactions/create')->post('/transactions', [
            'items' => [
                ['product_id' => $bread->id, 'qty' => 2],
            ],
            'paid' => 15000,
        ]);
        $paymentFail->assertRedirect('/transactions/create');
        $paymentFail->assertSessionHasErrors('paid');

        $bread->refresh();
        $this->assertSame(3, $bread->stock);
        $this->assertSame(0, Transaction::count());
        $this->assertSame(0, StockLog::count());
    }

    public function test_kasir_is_scoped_to_own_transactions_while_admin_can_view_all(): void
    {
        $admin = User::factory()->create(['name' => 'Admin Utama', 'role' => 'admin']);
        $kasirA = User::factory()->create(['name' => 'Kasir Satu', 'role' => 'kasir']);
        $kasirB = User::factory()->create(['name' => 'Kasir Dua', 'role' => 'kasir']);

        $category = Category::create(['name' => 'Umum']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Buku Tulis',
            'sku' => 'UMM-001',
            'price' => 5000,
            'stock' => 30,
            'min_stock' => 5,
        ]);

        $this->actingAs($kasirA)->post('/transactions', [
            'items' => [['product_id' => $product->id, 'qty' => 1]],
            'paid' => 5000,
        ]);
        $trxA = Transaction::where('user_id', $kasirA->id)->firstOrFail();

        $this->actingAs($kasirB)->post('/transactions', [
            'items' => [['product_id' => $product->id, 'qty' => 2]],
            'paid' => 10000,
        ]);
        $trxB = Transaction::where('user_id', $kasirB->id)->firstOrFail();

        // Kasir A sees own receipt & history, blocked from Kasir B's receipt
        $this->actingAs($kasirA);
        $this->get(route('transactions.show', $trxA->id))->assertStatus(200);
        $this->get(route('transactions.show', $trxB->id))->assertStatus(403);
        $this->get(route('transactions.index'))
            ->assertStatus(200)
            ->assertSee('#TRX-' . $trxA->id)
            ->assertDontSee('#TRX-' . $trxB->id);

        // Admin sees Admin dashboard, all transactions in history, and all receipts
        $this->actingAs($admin);
        $this->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Ringkasan Operasional Toko');
        $this->get(route('transactions.index'))
            ->assertStatus(200)
            ->assertSee('#TRX-' . $trxA->id)
            ->assertSee('#TRX-' . $trxB->id);
        $this->get(route('transactions.index', [
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->format('Y-m-d'),
        ]))
            ->assertStatus(200)
            ->assertSee('#TRX-' . $trxA->id);
        $this->get(route('transactions.index', [
            'start_date' => '2000-01-01',
            'end_date' => '2000-01-02',
        ]))
            ->assertStatus(200)
            ->assertSee('Tidak ada transaksi pada periode ini');
        $this->get(route('transactions.show', $trxA->id))->assertStatus(200);
        $this->get(route('transactions.show', $trxB->id))->assertStatus(200);
    }
}
