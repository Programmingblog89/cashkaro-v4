<?php
// Models/Store.php
namespace Models;

class Store extends Model {
    protected $table = 'stores';
    
    public function getAllActiveStores($limit = null) {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' 
                  ORDER BY display_order ASC, name ASC";
        if ($limit) {
            $query .= " LIMIT {$limit}";
        }
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getFeaturedStores($limit = 12) {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' AND is_featured = 1 
                  ORDER BY display_order ASC LIMIT {$limit}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getPopularStores($limit = 12) {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' AND is_popular = 1 
                  ORDER BY display_order ASC LIMIT {$limit}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getTopStores($limit = 12) {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' AND is_top = 1 
                  ORDER BY display_order ASC LIMIT {$limit}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getStoreBySlug($slug) {
        return $this->first('slug', $slug);
    }
    
    public function getStoresByCategory($categoryId, $limit = null) {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' AND category_id = :category_id 
                  ORDER BY display_order ASC";
        if ($limit) {
            $query .= " LIMIT {$limit}";
        }
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':category_id', $categoryId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function searchStores($keyword) {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' 
                  AND (name LIKE :keyword OR description LIKE :keyword) ORDER BY name ASC";
        $stmt = $this->db->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function incrementClickCount($storeId) {
        $query = "UPDATE {$this->table} SET display_order = display_order + 1 WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $storeId);
        return $stmt->execute();
    }
    
    // Banner management methods
    public function getStoreBanners($storeId) {
        $query = "SELECT * FROM store_banners WHERE store_id = :store_id AND is_active = 1 
                  ORDER BY display_order ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':store_id', $storeId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function addBanner($storeId, $bannerImage, $displayOrder = 0) {
        $query = "INSERT INTO store_banners (store_id, banner_image, display_order) 
                  VALUES (:store_id, :banner_image, :display_order)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':store_id', $storeId);
        $stmt->bindParam(':banner_image', $bannerImage);
        $stmt->bindParam(':display_order', $displayOrder);
        return $stmt->execute();
    }
    
    public function deleteBanner($bannerId) {
        $query = "DELETE FROM store_banners WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $bannerId);
        return $stmt->execute();
    }
    
    public function getBannerById($bannerId) {
        $query = "SELECT * FROM store_banners WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $bannerId);
        $stmt->execute();
        return $stmt->fetch();
    }
}
?>