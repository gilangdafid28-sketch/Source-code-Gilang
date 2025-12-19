<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Services\ProductService;

class ProductApi extends ResourceController
{
    protected $productService;

    public function __construct()
    {
        $this->productService = new ProductService();
    }

    private function getRequestData()
    {
        return $this->request->getPost();
    }

    // GET: /api/product
    public function index()
    {
        $products = $this->productService->getAll();
        return $this->respond($products);
    }

    // GET: /api/product/{id}
    public function show($id = null)
    {
        $product = $this->productService->getById($id);
        if (!$product) {
            return $this->failNotFound("Produk tidak ditemukan.");
        }

        return $this->respond($product);
    }

    // POST: /api/product
    public function create()
    {
        $data = $this->getRequestData();

        $rules = [
            'nama_produk' => 'required|min_length[3]',
            'id_kategori' => 'required|is_natural_no_zero',
            'harga'       => 'required|decimal|greater_than_equal_to[0]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('alertType', 'danger')
                ->with('alertTitle', 'PERINGATAN')
                ->with('alertMessage', implode('<br>', $this->validator->getErrors()));
        }

        $this->productService->create($data);

        return redirect()->back()
            ->with('alertType', 'success')
            ->with('alertTitle', 'BERHASIL')
            ->with('alertMessage', 'Produk berhasil ditambahkan.');
    }

    // POST: /api/product/{id} (edit form biasanya pakai POST juga)
    public function update($id = null)
    {
        if (!$this->productService->getById($id)) {
            return redirect()->back()
                ->with('alertType', 'danger')
                ->with('alertTitle', 'PERINGATAN')
                ->with('alertMessage', 'Produk tidak ditemukan.');
        }

        $data = $this->getRequestData();

        $rules = [
            'nama_produk' => 'required|min_length[3]',
            'id_kategori' => 'required|is_natural_no_zero',
            'harga'       => 'required|decimal|greater_than_equal_to[0]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('alertType', 'danger')
                ->with('alertTitle', 'PERINGATAN')
                ->with('alertMessage', implode('<br>', $this->validator->getErrors()));
        }

        $this->productService->update($id, $data);

        return redirect()->back()
            ->with('alertType', 'success')
            ->with('alertTitle', 'BERHASIL')
            ->with('alertMessage', 'Produk berhasil diperbarui.');
    }

    // POST: /api/product/delete/{id}
    public function delete($id = null)
    {
        if (!$this->productService->getById($id)) {
            return redirect()->back()
                ->with('alertType', 'danger')
                ->with('alertTitle', 'PERINGATAN')
                ->with('alertMessage', 'Produk tidak ditemukan.');
        }

        $this->productService->delete($id);

        return redirect()->back()
            ->with('alertType', 'success')
            ->with('alertTitle', 'BERHASIL')
            ->with('alertMessage', 'Produk berhasil dihapus.');
    }
}
