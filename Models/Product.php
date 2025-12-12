<?php
// Models/Product.php
namespace Models;

class Product extends Model {
    protected $table = 'products';
    
    public function getAllActiveProducts($limit = null, $offset = 0) {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' 
                  ORDER BY created_at DESC";
        if ($limit) {
            $query .= " LIMIT {$limit} OFFSET {$offset}";
        }
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getFeaturedProducts($limit = 12) {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' AND is_featured = 1 
                  ORDER BY created_at DESC LIMIT {$limit}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getProductBySlug($slug) {
        return $this->first('slug', $slug);
    }
    
    public function getProductsByCategory($categoryId, $limit = null, $offset = 0) {
        $query = "SELECT DISTINCT p.* FROM {$this->table} p 
                  INNER JOIN product_categories pc ON p.id = pc.product_id 
                  WHERE p.status = 'active' AND pc.category_id = :category_id 
                  ORDER BY p.created_at DESC";
        if ($limit) {
            $query .= " LIMIT {$limit} OFFSET {$offset}";
        }
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':category_id', $categoryId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getProductsByStore($storeId, $limit = null, $offset = 0) {
        $query = "SELECT p.*, ps.store_price, ps.store_cashback, ps.store_url, ps.store_coupon_code 
                  FROM {$this->table} p 
                  INNER JOIN product_stores ps ON p.id = ps.product_id 
                  WHERE p.status = 'active' AND ps.store_id = :store_id 
                  ORDER BY p.created_at DESC";
        if ($limit) {
            $query .= " LIMIT {$limit} OFFSET {$offset}";
        }
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':store_id', $storeId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // Get product images
    public function getProductImages($productId) {
        $query = "SELECT * FROM product_images WHERE product_id = :product_id AND is_active = 1 
                  ORDER BY display_order ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':product_id', $productId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // Get product stores (all stores where this product is available)
    public function getProductStores($productId) {
        $query = "SELECT s.*, ps.store_price, ps.store_original_price, ps.store_discount_percentage,
                  ps.store_cashback, ps.store_cashback_percentage, ps.store_url, 
                  ps.store_coupon_code, ps.is_primary, ps.id as product_store_id 
                  FROM stores s 
                  INNER JOIN product_stores ps ON s.id = ps.store_id 
                  WHERE ps.product_id = :product_id AND s.status = 'active' 
                  ORDER BY ps.is_primary DESC, ps.store_price ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':product_id', $productId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // Get product categories
    public function getProductCategories($productId) {
        $query = "SELECT c.* FROM categories c 
                  INNER JOIN product_categories pc ON c.id = pc.category_id 
                  WHERE pc.product_id = :product_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':product_id', $productId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // Get similar products
    public function getSimilarProducts($productId, $limit = 6) {
        $query = "SELECT p.* FROM {$this->table} p 
                  INNER JOIN similar_products sp ON p.id = sp.similar_product_id 
                  WHERE sp.product_id = :product_id AND p.status = 'active' 
                  ORDER BY sp.display_order ASC LIMIT {$limit}";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':product_id', $productId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // Add product image
    public function addProductImage($productId, $imageUrl, $displayOrder = 0) {
        $query = "INSERT INTO product_images (product_id, image_url, display_order) 
                  VALUES (:product_id, :image_url, :display_order)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':product_id', $productId);
        $stmt->bindParam(':image_url', $imageUrl);
        $stmt->bindParam(':display_order', $displayOrder);
        return $stmt->execute();
    }
    
    // Delete product image
    public function deleteProductImage($imageId) {
        $query = "DELETE FROM product_images WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $imageId);
        return $stmt->execute();
    }
    
    // Get product image by ID
    public function getProductImageById($imageId) {
        $query = "SELECT * FROM product_images WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $imageId);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    // Add store to product
    public function addStoreToProduct($data) {
        $query = "INSERT INTO product_stores (product_id, store_id, store_price, store_original_price, 
                  store_discount_percentage, store_cashback, store_cashback_percentage, store_url, 
                  store_coupon_code, is_primary) 
                  VALUES (:product_id, :store_id, :store_price, :store_original_price, 
                  :store_discount_percentage, :store_cashback, :store_cashback_percentage, :store_url, 
                  :store_coupon_code, :is_primary)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute($data);
    }
    
    // Update product store
    public function updateProductStore($productStoreId, $data) {
        $query = "UPDATE product_stores SET 
                  store_price = :store_price,
                  store_original_price = :store_original_price,
                  store_discount_percentage = :store_discount_percentage,
                  store_cashback = :store_cashback,
                  store_cashback_percentage = :store_cashback_percentage,
                  store_url = :store_url,
                  store_coupon_code = :store_coupon_code,
                  is_primary = :is_primary
                  WHERE id = :id";
        $data['id'] = $productStoreId;
        $stmt = $this->db->prepare($query);
        return $stmt->execute($data);
    }
    
    // Remove store from product
    public function removeStoreFromProduct($productStoreId) {
        $query = "DELETE FROM product_stores WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $productStoreId);
        return $stmt->execute();
    }
    
    // Add category to product
    public function addCategoryToProduct($productId, $categoryId) {
        $query = "INSERT IGNORE INTO product_categories (product_id, category_id) 
                  VALUES (:product_id, :category_id)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':product_id', $productId);
        $stmt->bindParam(':category_id', $categoryId);
        return $stmt->execute();
    }
    
    // Remove all categories from product
    public function removeAllCategoriesFromProduct($productId) {
        $query = "DELETE FROM product_categories WHERE product_id = :product_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':product_id', $productId);
        return $stmt->execute();
    }
    
    // Remove all stores from product
    public function removeAllStoresFromProduct($productId) {
        $query = "DELETE FROM product_stores WHERE product_id = :product_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':product_id', $productId);
        return $stmt->execute();
    }
    
    // Increment click count
    public function incrementClickCount($productId) {
        $query = "UPDATE {$this->table} SET click_count = click_count + 1 WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $productId);
        return $stmt->execute();
    }

    public function getTrendingProducts($limit = 12) {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' AND is_trending = 1 
                  ORDER BY click_count DESC, created_at DESC LIMIT {$limit}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getBestsellerProducts($limit = 12) {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' AND is_bestseller = 1 
                  ORDER BY conversion_count DESC, created_at DESC LIMIT {$limit}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function searchProducts($keyword, $limit = null, $offset = 0) {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' 
                  AND (name LIKE :keyword OR description LIKE :keyword OR brand LIKE :keyword) 
                  ORDER BY name ASC";
        if ($limit) {
            $query .= " LIMIT {$limit} OFFSET {$offset}";
        }
        $stmt = $this->db->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Count total products
    public function countProducts($categoryId = null, $storeId = null) {
        if ($categoryId) {
            $query = "SELECT COUNT(DISTINCT p.id) as total FROM {$this->table} p 
                      INNER JOIN product_categories pc ON p.id = pc.product_id 
                      WHERE p.status = 'active' AND pc.category_id = :category_id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':category_id', $categoryId);
        } elseif ($storeId) {
            $query = "SELECT COUNT(DISTINCT p.id) as total FROM {$this->table} p 
                      INNER JOIN product_stores ps ON p.id = ps.product_id 
                      WHERE p.status = 'active' AND ps.store_id = :store_id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':store_id', $storeId);
        } else {
            $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE status = 'active'";
            $stmt = $this->db->prepare($query);
        }
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'];
    }







}
?>