<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Route::get("/products",[ProductController::class,'index']);
// Route::post("/product",[ProductController::class,'store']);
// Route::get("/product/{id}",[ProductController::class,'show']);

// Route::delete("/product/{id}",[ProductController::class,'delete']);

Route::apiResource('products',ProductController::class);
Route::apiResource('categories',CategoryController::class);