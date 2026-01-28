<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use GiniCategory;

class Product extends Model
{
     protected $fillable = [
        'name',
        'price',
        'category_id',
        'sub_category_id',
        'gini_product_id',
    ];


    public function category(){
        return $this->belongsTo(GiniCategory::class,'category_id');
    }

    public function subCategory(){
        return $this->belongsTo(GiniCategory::class,'sub_category_id');
    }
}
