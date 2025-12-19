<?php

namespace App\Services;

use App\Models\AccountModel;

class AccountService
{
    protected $model;

    public function __construct()
    {
        $this->model = new AccountModel();
    }

    public function getAll()
    {
        return $this->model->findAll();
    }
    
    public function getById($id)
    {
        return $this->model->find($id);
    }

    public function getAllDeleted()
    {
        return $this->model->onlyDeleted()->findAll();
    }

    public function getDeletedById($id)
    {
        return $this->model->onlyDeleted()->find($id);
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

    public function restore($id)
    {
        return $this->model->withDeleted()->update($id, ['deleted_at' => null]);
    }

}