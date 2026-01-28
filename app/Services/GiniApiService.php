<?php

namespace App\Services;
use Illuminate\Support\Facades\Http;
use config\services;

class GiniApiService

{
    protected  $baseurl;
     public function __construct( )
     {
        $this->baseUrl = config('services.gini.base_url');
     }


     public function getGiniCategories()
     {
        //  dd(config('services.gini.key'));
         $response = Http::withHeaders(['X-APP-KEY' => config('services.gini.key')])->
         get($this->baseUrl . '/categories');
         if (!$response->successful()) {
             return [
                 'error' => true,
                 'body' => $response->body(),
                 'status' => $response->status(),




             ];
         }

         else {
             return [
                 'error' => false,
                 'body' => $response->body(),
                 'status' => $response->status(),
                 'data' => $response->json()['data']
             ];
         }
     }

     public function createProduct(array $data){
         $response = Http::withHeaders(['X-APP-KEY' => config('services.gini.key'),'Accept' => 'application/json'])
         ->post($this->baseUrl . '/products', $data);
        //  if(!$response->successful()){
        //     return [
        //         'error' => true,
        //         'body' => $response->body(),
        //         'status' => $response->status(),
        //         'message' => $response->json()['message']


        //     ];


        //  }


     dd($response->json());
         return ['gini_product_id'=>$response->json()['data']['id']] ;
     }




    }


