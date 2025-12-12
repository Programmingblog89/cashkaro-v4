<?php
// Models/Click.php

namespace Models;

class Click extends Model {
    protected $table = 'clicks';

    public function recordClick($data) {
        $data['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? null;
        $data['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? null;
        $data['referrer'] = $_SERVER['HTTP_REFERER'] ?? null;
        return $this->create($data);
    }

    public function getUserClickHistory($userId, $limit = 20) {
        $query = "SELECT c.*, s.name as store_name, s.logo as store_logo, o.title as offer_title 
                  FROM {$this->table} c 
                  INNER JOIN stores s ON c.store_id = s.id 
                  LEFT JOIN offers o ON c.offer_id = o.id 
                  WHERE c.user_id = :user_id 
                  ORDER BY c.created_at DESC LIMIT {$limit}";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

?>