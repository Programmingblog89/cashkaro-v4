<?php
// Controllers/Admin/ProductController.php

namespace Controllers\Admin;

use Controllers\Controller;
use Models\Product;
use Models\Store;
use Models\Category;

class ProductController extends Controller {
    private $productModel;
    private $storeModel;
    private $categoryModel;
    
    public function __construct() {
        $this->requireAdmin();
        $this->productModel = new Product();
        $this->storeModel = new Store();
        $this->categoryModel = new Category();
    }

    public function index() {
        $products = $this->productModel->all('id', 'DESC');
        
        $data = [
            'title' => 'Manage Products - Admin',
            'products' => $products,
            'success' => $this->getFlash('success'),
            'error' => $this->getFlash('error'),
            'user' => $this->getUser()
        ];
        
        $this->view('admin/products/index', $data);
    }

    public function create() {
        if (isPost()) {
            $data = [
                'name' => post('name'),
                'slug' => generateSlug(post('name')),
                'description' => post('description'),
                'short_description' => post('short_description'),
                'price' => post('price', 0),
                'original_price' => post('original_price', 0),
                'discount_percentage' => post('discount_percentage', 0),
                'coupon_code' => post('coupon_code'),
                'coupon_description' => post('coupon_description'),
                'product_url' => post('product_url'),
                'asin' => post('asin'),
                'model_number' => post('model_number'),
                'brand' => post('brand'),
                'manufacturer' => post('manufacturer'),
                'specifications' => post('specifications'),
                'is_featured' => post('is_featured', 0),
                'is_trending' => post('is_trending', 0),
                'is_bestseller' => post('is_bestseller', 0),
                'rating' => post('rating', 0),
                'reviews_count' => post('reviews_count', 0),
                'status' => post('status', 'active')
            ];

            // Handle main image upload
            if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
                $mainImage = $this->uploadFile($_FILES['main_image'], 'products');
                if ($mainImage) {
                    $data['main_image'] = $mainImage;
                }
            }

            $productId = $this->productModel->create($data);

            if ($productId) {
                // Handle multiple product images upload
                if (isset($_FILES['product_images']) && !empty($_FILES['product_images']['name'][0])) {
                    $this->handleMultipleProductImages($productId, $_FILES['product_images']);
                }

                // Handle categories
                $categories = post('categories', []);
                if (!empty($categories)) {
                    foreach ($categories as $categoryId) {
                        $this->productModel->addCategoryToProduct($productId, $categoryId);
                    }
                }

                // Handle stores
                $stores = post('stores', []);
                if (!empty($stores)) {
                    foreach ($stores as $storeId) {
                        $storeData = [
                            'product_id' => $productId,
                            'store_id' => $storeId,
                            'store_price' => post("store_price_{$storeId}", 0),
                            'store_original_price' => post("store_original_price_{$storeId}", 0),
                            'store_discount_percentage' => post("store_discount_{$storeId}", 0),
                            'store_cashback' => post("store_cashback_{$storeId}", 0),
                            'store_cashback_percentage' => post("store_cashback_percentage_{$storeId}", 0),
                            'store_url' => post("store_url_{$storeId}"),
                            'store_coupon_code' => post("store_coupon_{$storeId}"),
                            'is_primary' => post("is_primary_{$storeId}", 0)
                        ];
                        $this->productModel->addStoreToProduct($storeData);
                    }
                }
                
                $this->setFlash('success', 'Product created successfully');
                $this->redirect('/admin/products');
            } else {
                $this->setFlash('error', 'Failed to create product');
            }
        }

        $stores = $this->storeModel->getAllActiveStores();
        $categories = $this->categoryModel->all();
        
        $data = [
            'title' => 'Create Product - Admin',
            'stores' => $stores,
            'categories' => $categories,
            'user' => $this->getUser()
        ];

        $this->view('admin/products/create', $data);
    }

    public function edit($id) {
        $product = $this->productModel->find($id);

        if (!$product) {
            $this->setFlash('error', 'Product not found');
            $this->redirect('/admin/products');
        }

        if (isPost()) {
            $data = [
                'name' => post('name'),
                'slug' => generateSlug(post('name')),
                'description' => post('description'),
                'short_description' => post('short_description'),
                'price' => post('price', 0),
                'original_price' => post('original_price', 0),
                'discount_percentage' => post('discount_percentage', 0),
                'coupon_code' => post('coupon_code'),
                'coupon_description' => post('coupon_description'),
                'product_url' => post('product_url'),
                'asin' => post('asin'),
                'model_number' => post('model_number'),
                'brand' => post('brand'),
                'manufacturer' => post('manufacturer'),
                'specifications' => post('specifications'),
                'is_featured' => post('is_featured', 0),
                'is_trending' => post('is_trending', 0),
                'is_bestseller' => post('is_bestseller', 0),
                'rating' => post('rating', 0),
                'reviews_count' => post('reviews_count', 0),
                'status' => post('status', 'active')
            ];

            // Handle main image upload
            if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
                $mainImage = $this->uploadFile($_FILES['main_image'], 'products');
                if ($mainImage) {
                    // Delete old image if exists
                    if (!empty($product['main_image'])) {
                        $oldImagePath = __DIR__ . '/../../public/uploads/products/' . $product['main_image'];
                        if (file_exists($oldImagePath)) {
                            unlink($oldImagePath);
                        }
                    }
                    $data['main_image'] = $mainImage;
                }
            }

            if ($this->productModel->update($id, $data)) {
                // Handle multiple product images upload
                if (isset($_FILES['product_images']) && !empty($_FILES['product_images']['name'][0])) {
                    $this->handleMultipleProductImages($id, $_FILES['product_images']);
                }

                // Update categories
                $this->productModel->removeAllCategoriesFromProduct($id);
                $categories = post('categories', []);
                if (!empty($categories)) {
                    foreach ($categories as $categoryId) {
                        $this->productModel->addCategoryToProduct($id, $categoryId);
                    }
                }

                // Update stores
                $this->productModel->removeAllStoresFromProduct($id);
                $stores = post('stores', []);
                if (!empty($stores)) {
                    foreach ($stores as $storeId) {
                        $storeData = [
                            'product_id' => $id,
                            'store_id' => $storeId,
                            'store_price' => post("store_price_{$storeId}", 0),
                            'store_original_price' => post("store_original_price_{$storeId}", 0),
                            'store_discount_percentage' => post("store_discount_{$storeId}", 0),
                            'store_cashback' => post("store_cashback_{$storeId}", 0),
                            'store_cashback_percentage' => post("store_cashback_percentage_{$storeId}", 0),
                            'store_url' => post("store_url_{$storeId}"),
                            'store_coupon_code' => post("store_coupon_{$storeId}"),
                            'is_primary' => post("is_primary_{$storeId}", 0)
                        ];
                        $this->productModel->addStoreToProduct($storeData);
                    }
                }
                
                $this->setFlash('success', 'Product updated successfully');
                $this->redirect('/admin/products');
            } else {
                $this->setFlash('error', 'Failed to update product');
            }
        }

        $stores = $this->storeModel->getAllActiveStores();
        $categories = $this->categoryModel->all();
        $productImages = $this->productModel->getProductImages($id);
        $productStores = $this->productModel->getProductStores($id);
        $productCategories = $this->productModel->getProductCategories($id);
        
        $data = [
            'title' => 'Edit Product - Admin',
            'product' => $product,
            'stores' => $stores,
            'categories' => $categories,
            'productImages' => $productImages,
            'productStores' => $productStores,
            'productCategories' => $productCategories,
            'user' => $this->getUser()
        ];

        $this->view('admin/products/edit', $data);
    }

    public function delete($id) {
        $product = $this->productModel->find($id);
        
        // Delete product images if exist
        if ($product && !empty($product['main_image'])) {
            $imagePath = __DIR__ . '/../../public/uploads/products/' . $product['main_image'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        
        // Delete additional product images
        $images = $this->productModel->getProductImages($id);
        foreach ($images as $image) {
            $imagePath = __DIR__ . '/../../public/uploads/products/' . $image['image_url'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        
        if ($this->productModel->delete($id)) {
            $this->setFlash('success', 'Product deleted successfully');
        } else {
            $this->setFlash('error', 'Failed to delete product');
        }

        $this->redirect('/admin/products');
    }
    
    public function deleteImage($imageId) {
        $image = $this->productModel->getProductImageById($imageId);
        
        if (!$image) {
            $this->setFlash('error', 'Image not found');
            $this->redirect('/admin/products');
            return;
        }
        
        // Delete the file from server
        $filePath = __DIR__ . '/../../public/uploads/products/' . $image['image_url'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        if ($this->productModel->deleteProductImage($imageId)) {
            $this->setFlash('success', 'Image deleted successfully');
        } else {
            $this->setFlash('error', 'Failed to delete image');
        }
        
        // Redirect back to the edit page
        $productId = $image['product_id'];
        $this->redirect('/admin/product/edit/' . $productId);
    }
    
    private function handleMultipleProductImages($productId, $files) {
        $fileCount = count($files['name']);
        
        for ($i = 0; $i < $fileCount; $i++) {
            if ($files['error'][$i] === UPLOAD_ERR_OK) {
                $file = [
                    'name' => $files['name'][$i],
                    'type' => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error' => $files['error'][$i],
                    'size' => $files['size'][$i]
                ];
                
                $productImage = $this->uploadFile($file, 'products');
                if ($productImage) {
                    $this->productModel->addProductImage($productId, $productImage, $i);
                }
            }
        }
    }
}
?>