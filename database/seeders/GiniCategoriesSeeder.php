<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\GiniCategory;

class GiniCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'id'=>19,
                'name'=>'Clothing',
                'subcategories'=>[
                    [
                        'id'=>20,
                        'name'=>'Tshirts',
                    ],
                    [
                        'id'=>21,
                        'name'=>'Shirts',
                    ],
                    [
                        'id'=>22,
                        'name'=>'Pants',
                    ],
                ]
            ],
            [
                'id'=>23,
                'name'=>'Shoes',
                'subcategories'=>[
                    [
                        'id'=>24,
                        'name'=>'Sneakers',
                    ],
                    [
                        'id'=>25,
                        'name'=>'Boots',
                    ],
                ]
            ]
        ];


        foreach($categories as $Category){
        $parent = GiniCategory::updateOrCreate([
            'gini_category_id'=>$Category['id'],
            'name'=>$Category['name'],
            'parent_id'=>null
        ]);
        if(isset($Category['subcategories'])){
        foreach($Category['subcategories'] as $subCategory){
            GiniCategory::updateOrCreate([
                'gini_category_id'=>$subCategory['id'],
                'name'=>$subCategory['name'],
                'parent_id'=>$parent->id
            ]);
        }
        }

    }

    }
}
