<?php

namespace App\Services;

use App\Models\CategoryModel;
use PHPUnit\Framework\Attributes\After;

class CategoryService
{
    protected $model;

    public function __construct()
    {
        $this->model = new CategoryModel();
    }

    public function getAll()
    {
        return $this->model->findAll();
    }

    public function getById($id)
    {
        return $this->model->find($id);
    }

    public function create(array $data)
    {
        $prefix = strtoupper(substr($data['nama_kategori'], 0, 1));

        $existingCount = $this->model
        ->like('id_kategori', $prefix, 'after')
        ->countAllResults();

        $newId = $prefix . ($existingCount + 1);

        $data['id_kategori'] = $newId;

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
}