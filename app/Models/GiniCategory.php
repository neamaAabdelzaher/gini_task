<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiniCategory extends Model
{
    protected $fillable = [
        'gini_category_id',
        'name',
        'parent_id',
    ];


   public function children()
    {
        return $this->hasMany(GiniCategory::class, 'parent_id');
    }

}
