<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GiniApiService;
use App\Models\GiniCategory;

class GiniCategoryController extends Controller
{
   protected $giniApiService;
    public function __construct(GiniApiService $giniApiService)
    {
        $this->giniApiService = $giniApiService;
    }


public function sync(){
    $giniCategories = $this->giniApiService->getGiniCategories();
      if($giniCategories['error']===true){
        return[
         'status' => $giniCategories['status'],
         'message' => "error while syncing categories"
        ];
    }
    else{
         $categories=$giniCategories ['data'];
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

        return ['status'=>$giniCategories['status'],
        "Categories Synced Successfully"];
    }



}
}
