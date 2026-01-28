<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GiniApiService;
use App\Models\Product;
use App\Models\GiniCategory;
use App\Http\Requests\SroteProductRequest;


class ProductController extends Controller
{

 protected $giniApiService;
    public function __construct(GiniApiService $giniApiService)
    {
        $this->giniApiService = $giniApiService;
    }
     public function create(){
        $categories = GiniCategory::whereNull('parent_id')->
        with('children')->get();
        return view('products.create',compact('categories'));
    }




    public function store(SroteProductRequest $request){
        $productData=$request->validated();
            // dd($productData);
        //store local product
        Product::create([
            'name'=>$productData['name'],
            'price'=>$productData['price'],
            'category_id'=>$productData['category_id'],
            'sub_category_id'=>$productData['sub_category_id'],
            'description'=>"llll",
            'security_stock'=>10,
            'qantity'=>1,
            'is_visible'=>true,
            'images'=>[],

        ]);

         $dataCreated=[
             'name'=>$productData['name'],
            'price'=>$productData['price'],
            'category_id'=>$productData['category_id'],
            'sub_category_id'=>$productData['sub_category_id'],
            'description'=>"llll",
            'security_stock'=>10,
            'qantity'=>20,
            'is_visible'=>true,
            'images'=>[],
         ];
        //store gini product
        $apiResponse=$this->giniApiService->createProduct($dataCreated);
        // update local with gini id
        if($apiResponse['error']===false){
        Product::update([
            'gini_product_id'=>$apiResponse['gini_product_id']
        ]);

        }
        else
            {
             return redirect()->route('products.create')->with('error', $apiResponse['message']);
            }
        return redirect()->route('products.create')->with('success', 'Category Created Successfully!');




    }
}
