<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdatedCategoryRequest;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(protected CategoryService $service)
    {}

    public function index(){
        return response()->json([
            'data'=>$this->service->getAllCategory(),
        ],200);
    }

    public function store(StoreCategoryRequest $request){

    $category=$this->service->createCategory($request->validated());
        return response()->json([
            'data'=>$category,
        ],201);
    }

    public function update(int $id,UpdatedCategoryRequest $request){
        $category=$this->service->updateCategory($id,$request->validated());
        if(!$category){
            return response()->json([
                'message'=>'not found id',
            ],404);
        }
        return response()->json([
            'data'=>$category,
        ],201);
    }
        public function find(int $id){
            $category=$this->service->getCategory($id);

            if(!$category){
                return response()->json([
                    'message'=>'not found category'
                ],404);
            }

            return response()->json([
                'data'=>$category,
            ],200);
        }

        public function destroy(int $id){
            $category=$this->service->deleteCategory($id);
            if(!$category){
                return response()->json([
                    'message'=>'this category is not deleted'
                ],404);
            }
           return response()->json([
            'message'=>'Deleted okay!',
        ],200);
        }
    }
    
