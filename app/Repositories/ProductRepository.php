<?php

namespace App\Repositories;
use App\Models\Product;

class ProductRepository{
    public function getAll(int $perPage=10){
        return Product::with('category')->paginate($perPage);
    }

    public function create(array $data){
        return Product::create($data);
    }
    public function find(int $id){
        return Product::with('category')->find($id);
    }

    public function update(int $id,array $data){
        $product = Product::find($id);
        if(!$product){
        return null;
    }

    $product->update($data);

    return $product;
    }
    public function delete(int $id)
    {
        $product = Product::find($id);

    if(!$product){
        return false;
    }

    return $product->delete();
}

}