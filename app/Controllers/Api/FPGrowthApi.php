<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Services\TransactionService;
use App\Services\FPGrowthService;
use App\Models\FrequentItemsetModel;
use App\Models\AssociationRulesModel;

class FPGrowthApi extends ResourceController
{
    protected $transactionService;
    protected $fpGrowthService;
    protected $frequentItemsetModel;
    protected $associationRulesModel;

    public function __construct()
    {
        $this->transactionService    = new TransactionService();
        $this->fpGrowthService       = new FPGrowthService();
        $this->frequentItemsetModel  = new FrequentItemsetModel();
        $this->associationRulesModel = new AssociationRulesModel();
    }

    public function run()
    {
        $minSupport    = floatval($this->request->getPost('min_support') ?? 50);
        $minConfidence = floatval($this->request->getPost('min_confidence') ?? 60);

        $transactions = $this->transactionService->getTransactionsWithProducts();

        if (empty($transactions)) {
            return redirect()->back()
                ->with('alertType', 'warning')
                ->with('alertTitle', 'PERINGATAN')
                ->with('alertMessage', 'Tidak ada data transaksi untuk dianalisis.');
        }

        try {
            $result = $this->fpGrowthService->run($transactions, $minSupport, $minConfidence);

            $this->frequentItemsetModel->truncate();
            $this->associationRulesModel->truncate();

            foreach ($result['frequent_items'] as $itemset => $support) {
                $this->frequentItemsetModel->insert([
                    'itemset' => $itemset,
                    'support' => $support
                ]);
            }

            foreach ($result['association_rules'] as $rule) {
                $this->associationRulesModel->insert([
                    'itemset_antecedent' => implode(',', $rule['antecedent']),
                    'itemset_consequent' => implode(',', $rule['consequent']),
                    'support'            => $rule['support'],
                    'confidence'         => $rule['confidence'],
                    'lift'               => $rule['lift']
                ]);
            }

            return redirect()->back()
                ->with('alertType', 'success')
                ->with('alertTitle', 'SUKSES')
                ->with('alertMessage', "FP-Growth selesai. Hasil disimpan.");
        } catch (\Throwable $e) {
            return redirect()->back()
                ->with('alertType', 'danger')
                ->with('alertTitle', 'ERROR')
                ->with('alertMessage', 'Kesalahan saat proses FP-Growth: ' . $e->getMessage());
        }
    }

    public function index()
    {
        return $this->respond([
            'frequent_itemset'   => $this->frequentItemsetModel->findAll(),
            'association_rules'  => $this->associationRulesModel->findAll()
        ]);
    }
}
