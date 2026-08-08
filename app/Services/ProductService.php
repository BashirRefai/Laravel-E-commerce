<?php

namespace App\Services;

use App\Repositories\ProductRepository;
class ProductService{
    protected ProductRepository $repository;

    public function __construct(ProductRepository $repository)
    {
       $this->repository=$repository;
    }

    public function getAllProducts($perPage=10){
        return $this->repository->getAll($perPage);
    }
    public function getOneProduct(int $id){
        return $this->repository->find($id);
    }

    public function createProduct(array $data){
        return $this->repository->create($data);
    }

    public function updateProduct(int $id,array $data){
        return $this->repository->update($id,$data);
    }
    public function deleteProduct(int $id){
        return $this->repository->delete($id);
    }
}