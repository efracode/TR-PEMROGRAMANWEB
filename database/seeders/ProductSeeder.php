<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['category' => 'Makanan', 'name' => 'Roti Tawar', 'sku' => 'MKN-001', 'price' => 15000, 'stock' => 20, 'min_stock' => 5],
            ['category' => 'Minuman', 'name' => 'Air Mineral 600ml', 'sku' => 'MNM-001', 'price' => 4000, 'stock' => 50, 'min_stock' => 10],
            ['category' => 'Sembako', 'name' => 'Beras 5kg', 'sku' => 'SMB-001', 'price' => 75000, 'stock' => 10, 'min_stock' => 3],
        ];

        foreach ($products as $data) {
            $category = Category::where('name', $data['category'])->firstOrFail();
            Product::updateOrCreate(
                ['sku' => $data['sku']],
                [
                    'category_id' => $category->id,
                    'name' => $data['name'],
                    'price' => $data['price'],
                    'stock' => $data['stock'],
                    'min_stock' => $data['min_stock'],
                ],
            );
        }
    }
}
