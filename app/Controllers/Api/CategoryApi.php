<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Services\CategoryService;

class CategoryApi extends ResourceController
{
    protected $categoryService;

    public function __construct()
    {
        $this->categoryService = new CategoryService();
    }

    private function getRequestData()
    {
        return $this->request->getPost();
    }

    // GET: /api/category
    public function index()
    {
        $categories = $this->categoryService->getAll();
        return $this->respond($categories);
    }

    // GET: /api/category/{id}
    public function show($id = null)
    {
        $category = $this->categoryService->getById($id);
        if (!$category) {
            return $this->failNotFound("Kategori tidak ditemukan.");
        }

        return $this->respond($category);
    }

    // POST: /api/category
    public function create()
    {
        $data = $this->getRequestData();

        $rules = [
            'nama_kategori' => 'required|min_length[3]'
        ];

        if (!$this->validate($rules)) {
            // Untuk penggunaan Web (bukan API murni)
            return redirect()->back()->with('alertType', 'danger')
                                     ->with('alertTitle', 'PERINGATAN')
                                     ->with('alertMessage', implode(', ', $this->validator->getErrors()));
        }

        $this->categoryService->create($data);

        return redirect()->back()->with('alertType', 'success')
                                 ->with('alertTitle', 'SELAMAT!')
                                 ->with('alertMessage', 'Kategori berhasil ditambahkan.');
    }

    // PUT or POST: /api/category/{id}
    public function update($id = null)
    {
        if (!$this->categoryService->getById($id)) {
            return $this->failNotFound('Kategori tidak ditemukan.');
        }

        $data = $this->getRequestData();

        $rules = [
            'nama_kategori' => 'required|min_length[3]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('alertType', 'danger')
                                     ->with('alertTitle', 'PERINGATAN')
                                     ->with('alertMessage', implode(', ', $this->validator->getErrors()));
        }

        $this->categoryService->update($id, $data);

        return redirect()->back()->with('alertType', 'success')
                                 ->with('alertTitle', 'BERHASIL!')
                                 ->with('alertMessage', 'Kategori berhasil diperbarui.');
    }

    // DELETE: /api/category/{id}
    public function delete($id = null)
    {
        if (!$this->categoryService->getById($id)) {
            return $this->failNotFound('Kategori tidak ditemukan.');
        }

        $this->categoryService->delete($id);

        return redirect()->back()->with('alertType', 'success')
                                 ->with('alertTitle', 'BERHASIL!')
                                 ->with('alertMessage', 'Kategori berhasil dihapus.');
    }
}
