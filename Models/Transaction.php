<?php
// Models/Transaction.php

namespace Models;

class Transaction extends Model {
    protected $table = 'transactions';

    public function getUserTransactions($userId, $limit = null) {
        $query = "SELECT t.*, s.name as store_name, s.logo as store_logo 
                  FROM {$this->table} t 
                  INNER JOIN stores s ON t.store_id = s.id 
                  WHERE t.user_id = :user_id 
                  ORDER BY t.created_at DESC";
        if ($limit) {
            $query .= " LIMIT {$limit}";
        }
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getPendingTransactions($userId) {
        $query = "SELECT t.*, s.name as store_name, s.logo as store_logo 
                  FROM {$this->table} t 
                  INNER JOIN stores s ON t.store_id = s.id 
                  WHERE t.user_id = :user_id AND t.cashback_status = 'pending' 
                  ORDER BY t.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getConfirmedTransactions($userId) {
        $query = "SELECT t.*, s.name as store_name, s.logo as store_logo 
                  FROM {$this->table} t 
                  INNER JOIN stores s ON t.store_id = s.id 
                  WHERE t.user_id = :user_id AND t.cashback_status = 'confirmed' 
                  ORDER BY t.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTotalEarnings($userId) {
        $query = "SELECT 
                    SUM(CASE WHEN cashback_status = 'confirmed' THEN cashback_amount ELSE 0 END) as confirmed,
                    SUM(CASE WHEN cashback_status = 'pending' THEN cashback_amount ELSE 0 END) as pending,
                    SUM(CASE WHEN cashback_status = 'paid' THEN cashback_amount ELSE 0 END) as paid
                  FROM {$this->table} WHERE user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getTransactionStats($userId) {
        $query = "SELECT 
                    COUNT(*) as total_transactions,
                    COUNT(CASE WHEN cashback_status = 'confirmed' THEN 1 END) as confirmed_count,
                    COUNT(CASE WHEN cashback_status = 'pending' THEN 1 END) as pending_count,
                    SUM(order_amount) as total_spent,
                    SUM(cashback_amount) as total_cashback
                  FROM {$this->table} WHERE user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetch();
    }
}

?>