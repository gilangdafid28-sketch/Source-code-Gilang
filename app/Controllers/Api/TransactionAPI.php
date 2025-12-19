<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Services\TransactionService;
use CodeIgniter\RESTful\ResourceController;

class TransactionApi extends ResourceController
{
    protected $transactionService;

    public function __construct()
    {
        $this->transactionService = new TransactionService();
    }

    private function getRequestData()
    {
        return $this->request->getPost();
    }

    public function index()
    {
        $data = $this->transactionService->getAllWithTotal();
        return $this->respond($data);
    }

    public function show($id = null)
    {
        $transaction = $this->transactionService->getById($id);
        if (!$transaction) {
            return $this->failNotFound('Transaksi tidak ditemukan.');
        }

        $details = $this->transactionService->getDetailsByTransactionId($id);
        return $this->respond([
            'transaksi' => $transaction,
            'detail'    => $details
        ]);
    }

    public function create()
    {
        $data = $this->getRequestData();

        $rules = [
            'tanggal' => 'required|valid_date',
            'produk'  => 'required|array',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('alertType', 'danger')
                                     ->with('alertTitle', 'PERINGATAN')
                                     ->with('alertMessage', implode(', ', $this->validator->getErrors()));
        }

        $total = 0;
        foreach ($data['produk'] as &$item) {
            if (!isset($item['id_produk']) || !isset($item['jumlah'])) {
                return redirect()->back()->with('alertType', 'danger')
                                         ->with('alertTitle', 'PERINGATAN')
                                         ->with('alertMessage', 'Format produk tidak valid.');
            }
            $item['jumlah'] = (int)$item['jumlah'];
        }

        // Hitung total dalam service (dengan harga dari DB)
        $data['total'] = 0;

        $this->transactionService->create($data);

        return redirect()->back()->with('alertType', 'success')
                                 ->with('alertTitle', 'SELAMAT!')
                                 ->with('alertMessage', 'Transaksi berhasil ditambahkan.');
    }
}