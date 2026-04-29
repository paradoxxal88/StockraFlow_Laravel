<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cpu = Category::where('name', 'CPUs')->first();
        $gpu = Category::where('name', 'GPUs')->first();
        $ram = Category::where('name', 'RAM')->first();
        $storage = Category::where('name', 'Storage')->first();

        $techcore = Supplier::where('company_name', 'TechCore Distributors')->first();
        $pchub = Supplier::where('company_name', 'PCHub Philippines')->first();

        $products = [
            [
                'sku'         => 'CPU-001',
                'name'        => 'AMD Ryzen 5 7600X',
                'category_id' => $cpu->id,
                'brand'       => 'AMD',
                'model_number'=> '7600X',
                'unit_price'  => 12500.00,
                'stock'       => 20,
                'min_stock'   => 5,
                'status'      => 'active',
            ],
            [
                'sku'         => 'GPU-001',
                'name'        => 'NVIDIA RTX 4060',
                'category_id' => $gpu->id,
                'brand'       => 'NVIDIA',
                'model_number'=> 'RTX4060',
                'unit_price'  => 22000.00,
                'stock'       => 3,
                'min_stock'   => 5,
                'status'      => 'low_stock',
            ],
            [
                'sku'         => 'RAM-001',
                'name'        => 'Corsair Vengeance 16GB DDR5',
                'category_id' => $ram->id,
                'brand'       => 'Corsair',
                'model_number'=> 'CMK16GX5',
                'unit_price'  => 4500.00,
                'stock'       => 0,
                'min_stock'   => 5,
                'status'      => 'out_of_stock',
            ],
            [
                'sku'         => 'STR-001',
                'name'        => 'Samsung 970 EVO 1TB NVMe',
                'category_id' => $storage->id,
                'brand'       => 'Samsung',
                'model_number'=> 'MZ-V7E1T0',
                'unit_price'  => 5800.00,
                'stock'       => 15,
                'min_stock'   => 5,
                'status'      => 'active',
            ],
        ];

        foreach ($products as $data) {
            $product = Product::create($data);
        }

        $products[0]['model'] = Product::where('sku', 'CPU-001')->first();
        $products[0]['model']->suppliers()->attach($techcore->id);

        $products[1]['model'] = Product::where('sku', 'GPU-001')->first();
        $products[1]['model']->suppliers()->attach($pchub->id);
    }
}
