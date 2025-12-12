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
    
    public function getUserClickHistory($userId, $limit = 20, $offset = 0, $type = null, $range = 'all') {
        $query = "SELECT c.*, 
                  s.name as store_name, 
                  s.logo as store_logo, 
                  o.title as offer_title,
                  p.name as product_name
                  FROM {$this->table} c 
                  INNER JOIN stores s ON c.store_id = s.id 
                  LEFT JOIN offers o ON c.offer_id = o.id 
                  LEFT JOIN products p ON c.product_id = p.id
                  WHERE c.user_id = :user_id";
        
        $params = [':user_id' => $userId];
        
        // Add type filter
        if ($type && in_array($type, ['store', 'offer', 'product'])) {
            $query .= " AND c.click_type = :type";
            $params[':type'] = $type;
        }
        
        // Add date range filter
        if ($range === 'today') {
            $query .= " AND DATE(c.created_at) = CURDATE()";
        } elseif ($range === 'week') {
            $query .= " AND c.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        } elseif ($range === 'month') {
            $query .= " AND c.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
        }
        
        $query .= " ORDER BY c.created_at DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($query);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, \PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    public function countUserClicks($userId, $type = null, $range = 'all') {
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE user_id = :user_id";
        
        $params = [':user_id' => $userId];
        
        if ($type && in_array($type, ['store', 'offer', 'product'])) {
            $query .= " AND click_type = :type";
            $params[':type'] = $type;
        }
        
        if ($range === 'today') {
            $query .= " AND DATE(created_at) = CURDATE()";
        } elseif ($range === 'week') {
            $query .= " AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        } elseif ($range === 'month') {
            $query .= " AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
        }
        
        $stmt = $this->db->prepare($query);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return (int)($result['total'] ?? 0);
    }
    
    public function getUserClickStats($userId) {
        $query = "SELECT 
                    COUNT(*) as total_clicks,
                    SUM(CASE WHEN click_type = 'store' THEN 1 ELSE 0 END) as store_clicks,
                    SUM(CASE WHEN click_type = 'offer' THEN 1 ELSE 0 END) as offer_clicks,
                    SUM(CASE WHEN click_type = 'product' THEN 1 ELSE 0 END) as product_clicks
                  FROM {$this->table} 
                  WHERE user_id = :user_id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':user_id', $userId);
        $stmt->execute();
        
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
?>