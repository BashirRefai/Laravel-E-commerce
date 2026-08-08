<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\Request;


class ProductController extends Controller
{

     public function __construct(
        protected ProductService $service
    ) {}

    public function index(Request $request){
       return response()->json([
        'data'=>$this->service->getAllProducts(
            $request->per_page ??10 
        ),
       ],200);

   // return  ProductResource::collection($this->service->getAllProducts());
    }


    public function store(StoreProductRequest $request){
       $product= $this->service->createProduct($request->validated());
       return response()->json([
        'data'=>$product,
       ],201);
    }

    public function show(int $id){
       $product=$this->service->getOneProduct($id);
       return response()->json([
        'data'=>$product,
       ],200);
    }

    public function update(int $id, UpdateProductRequest  $request){
        $product=$this->service->updateProduct($id,$request->validated());

        if(!$product){
             return response()->json([
            'message'=>'Product not found'
        ],404);
        }
        return response()->json([
            'data'=>$product
        ],200);
    }

    public function destroy(int $id){
        $product= $this->service->deleteProduct($id);

        if(!$product){
            return response()->json([
                'message'=>'This product is not found',
            ],404);
        }
        return response()->json([
            'message'=>'Deleted okay!',
        ],200);
    }
}
