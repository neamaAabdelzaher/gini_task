<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class PdoductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name'=>'Tshirts',
            'price'=>100,
            'category_id'=>19,
            'sub_category_id'=>20,
            'gini_product_id'=>1
        ]);
    }
}
