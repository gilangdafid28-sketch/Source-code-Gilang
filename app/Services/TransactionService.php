<?php

namespace App\Services;

use App\Models\TransaksiModel;
use App\Models\DetailTransaksiModel;
use App\Models\ProductModel;
use CodeIgniter\Database\Exceptions\DataException;

class TransactionService
{
    protected $transactionModel;
    protected $detailTransactionModel;
    protected $productModel;

    public function __construct()
    {
        $this->transactionModel = new TransaksiModel();
        $this->detailTransactionModel = new DetailTransaksiModel();
        $this->productModel = new ProductModel();
    }

    // ======================
    // CRUD & Detail Handling
    // ======================

    public function getAllWithTotal()
    {
        return $this->transactionModel->findAll();
    }

    public function getById($id)
    {
        return $this->transactionModel->find($id);
    }

    public function getDetailsByTransactionId($id_transaksi)
    {
        return $this->detailTransactionModel
            ->select('detail_transaksi.*, produk.nama_produk, produk.harga')
            ->join('produk', 'produk.id_produk = detail_transaksi.id_produk')
            ->where('id_transaksi', $id_transaksi)
            ->findAll();
    }

    public function create(array $data)
    {
        if (empty($data['produk']) || !is_array($data['produk'])) {
            throw new DataException('Detail produk harus diisi.');
        }

        $db = db_connect();
        $db->transStart();

        // Hitung total otomatis
        $total = 0;
        foreach ($data['produk'] as $item) {
            $produk = $this->productModel->find($item['id_produk']);
            if (!$produk) {
                throw new DataException('Produk tidak ditemukan.');
            }
            $total += $produk['harga'] * $item['jumlah'];
        }

        // Simpan transaksi
        $this->transactionModel->insert([
            'tanggal' => $data['tanggal'],
            'total'   => $total
        ]);
        $transaksiId = $this->transactionModel->getInsertID();

        // Simpan detail transaksi
        foreach ($data['produk'] as $item) {
            $produk = $this->productModel->find($item['id_produk']);
            $subtotal = $produk['harga'] * $item['jumlah'];

            $this->detailTransactionModel->insert([
                'id_transaksi' => $transaksiId,
                'id_produk'    => $item['id_produk'],
                'jumlah'       => $item['jumlah'],
                'subtotal'     => $subtotal
            ]);
        }

        $db->transComplete();

        return $transaksiId;
    }

    // ======================
    // Data untuk Analisis
    // ======================

    /**
     * Ambil agregat per transaksi — total_belanja dan total_item
     * Return array of ['id_transaksi','total_belanja','total_item']
     */
    public function getAggregatedPerTransaction()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('transaksi t')
            ->select('t.id_transaksi, t.total AS total_belanja, COALESCE(SUM(dt.jumlah),0) AS total_item')
            ->join('detail_transaksi dt', 'dt.id_transaksi = t.id_transaksi', 'left')
            ->groupBy('t.id_transaksi, t.total')
            ->orderBy('t.id_transaksi', 'ASC');

        return $builder->get()->getResultArray();
    }

    /**
     * Ambil list transaksi => array of product id per transaksi
     * Return array keyed by id_transaksi with array of product ids (duplicates allowed)
     */
    public function getTransactionsAsItemLists()
    {
        $db = \Config\Database::connect();
        $rows = $db->table('detail_transaksi')
            ->select('id_transaksi, id_produk, jumlah')
            ->orderBy('id_transaksi')
            ->get()->getResultArray();

        $tx = [];
        foreach ($rows as $r) {
            for ($i = 0; $i < intval($r['jumlah']); $i++) {
                $tx[$r['id_transaksi']][] = (int)$r['id_produk'];
            }
        }
        return $tx;
    }

    public function getTransactionsWithProducts()
    {
        $db = \Config\Database::connect();
        $rows = $db->table('detail_transaksi dt')
            ->select('dt.id_transaksi, p.nama_produk, dt.jumlah')
            ->join('produk p', 'p.id_produk = dt.id_produk')
            ->orderBy('dt.id_transaksi')
            ->get()->getResultArray();

        $transactions = [];
        foreach ($rows as $row) {
            for ($i = 0; $i < intval($row['jumlah']); $i++) {
                $transactions[$row['id_transaksi']][] = $row['nama_produk'];
            }
        }

        // Ubah ke bentuk array numerik (tanpa key transaksi)
        return array_values($transactions);
    }

    public function countAllTransactions()
    {
        return $this->transactionModel->countAllResults();
    }

    /**
     * Ambil produk terlaris
     * @param int $limit
     * @return array
     */
    public function getTopSellingProducts($limit = 5)
    {
        $db = \Config\Database::connect();
        return $db->table('detail_transaksi dt')
            ->select('p.nama_produk, SUM(dt.jumlah) as total_jual')
            ->join('produk p', 'p.id_produk = dt.id_produk')
            ->groupBy('p.id_produk, p.nama_produk')
            ->orderBy('total_jual', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }
}
