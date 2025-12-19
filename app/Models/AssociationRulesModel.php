<?php

namespace App\Models;

use CodeIgniter\Model;

class AssociationRulesModel extends Model
{
    protected $table            = 'association_rules';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['itemset_antecedent', 'itemset_consequent', 'support', 'confidence', 'lift', 'cluster'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function getRulesByTransactions(array $idTransaksi)
    {
        if (empty($idTransaksi)) {
            return [];
        }

        $db = \Config\Database::connect();

        return $db->table('association_rules ar')
            ->join('frequent_itemsets fi', 'fi.id = ar.itemset_id', 'left')
            ->join('detail_transaksi dt', 'FIND_IN_SET(dt.id_produk, fi.items)', 'left', false)
            ->whereIn('dt.id_transaksi', $idTransaksi)
            ->groupBy('ar.id')
            ->select('ar.itemset_antecedent, ar.itemset_consequent, ar.support, ar.confidence, ar.lift')
            ->get()
            ->getResultArray();
    }
}
