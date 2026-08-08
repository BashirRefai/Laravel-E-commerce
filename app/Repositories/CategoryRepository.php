<?php

namespace App\Repositories;

use App\Models\Category;


class CategoryRepository
{

    public function __construct(
        protected Category $model
    ){}



    public function getAll()
    {
        return $this->model->all();
    }



    public function create(array $data)
    {
        return $this->model->create($data);
    }



    public function find(int $id)
    {
        return $this->model->find($id);
    }



    public function update(
        int $id,
        array $data
    )
    {

        $category = $this->find($id);


        if(!$category){
            return null;
        }


        $category->update($data);


        return $category;
    }



    public function delete(int $id): bool
    {

        $category = $this->find($id);


        if(!$category){
            return false;
        }


        return (bool)$category->delete();

    }

}