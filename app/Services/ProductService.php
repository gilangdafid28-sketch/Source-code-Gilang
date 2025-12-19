<?php

namespace App\Services;

use App\Models\ProductModel;

class ProductService
{
    protected $model;

    public function __construct()
    {
        $this->model = new ProductModel();
    }

    public function getAll()
    {
        return $this->model->findAll();
    }
    public function getAllProductWithCategory()
    {
        return $this->model->getProductWithCategory();
    }
    
    public function getById($id)
    {
        return $this->model->find($id);
    }

    public function create(array $data)
    {
        return $this->model->insert($data);
    }

    public function update($id, array $data)
    {
        return $this->model->update($id, $data);
    }

    public function delete($id)
    {
        return $this->model->delete($id);
    }

    public function countAllProducts()
    {
        return $this->model->countAllResults();
    }
}