<?php
// Controllers/Admin/StoreController.php

namespace Controllers\Admin;

use Controllers\Controller;
use Models\Store;
use Models\Category;

class StoreController extends Controller {
    private $storeModel;
    private $categoryModel;
    
    public function __construct() {
        $this->requireAdmin();
        $this->storeModel = new Store();
        $this->categoryModel = new Category();
    }

    public function create() {
        if (isPost()) {
            $data = [
                'name' => post('name'),
                'slug' => generateSlug(post('name')),
                'description' => post('description'),
                'website_url' => post('website_url'),
                'affiliate_url' => post('affiliate_url'),
                'cashback_text' => post('cashback_text'),
                'cashback_percentage' => post('cashback_percentage', 0),
                'category_id' => post('category_id'),
                'is_featured' => post('is_featured', 0),
                'is_popular' => post('is_popular', 0),
                'is_top' => post('is_top', 0),
                'is_product_display' => post('is_product_display', 0),
                'is_product_display_txt' => post('is_product_display_txt'),
                'sale_label' => post('sale_label'),
                'display_order' => post('display_order', 0),
                'status' => post('status', 'active')
            ];

            // Handle logo upload
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
                $logo = $this->uploadFile($_FILES['logo'], 'stores');
                if ($logo) {
                    $data['logo'] = $logo;
                }
            }

            // Handle card image upload
            if (isset($_FILES['card_image']) && $_FILES['card_image']['error'] === UPLOAD_ERR_OK) {
                $cardImage = $this->uploadFile($_FILES['card_image'], 'stores');
                if ($cardImage) {
                    $data['card_image'] = $cardImage;
                }
            }

            $storeId = $this->storeModel->create($data);

            if ($storeId) {
                // Handle multiple banner images upload
                if (isset($_FILES['banner_images']) && !empty($_FILES['banner_images']['name'][0])) {
                    $this->handleMultipleBanners($storeId, $_FILES['banner_images']);
                }
                
                $this->setFlash('success', 'Store created successfully');
                $this->redirect('/admin/stores');
            } else {
                $this->setFlash('error', 'Failed to create store');
            }
        }

        $categories = $this->categoryModel->getAllActiveCategories();
        
        $data = [
            'title' => 'Create Store - Admin',
            'categories' => $categories,
            'user' => $this->getUser()
        ];

        $this->view('admin/stores/create', $data);
    }

    public function edit($id) {
        $store = $this->storeModel->find($id);

        if (!$store) {
            $this->setFlash('error', 'Store not found');
            $this->redirect('/admin/stores');
        }

        if (isPost()) {
            $data = [
                'name' => post('name'),
                'slug' => generateSlug(post('name')),
                'description' => post('description'),
                'website_url' => post('website_url'),
                'affiliate_url' => post('affiliate_url'),
                'cashback_text' => post('cashback_text'),
                'cashback_percentage' => post('cashback_percentage', 0),
                'category_id' => post('category_id'),
                'is_featured' => post('is_featured', 0),
                'is_popular' => post('is_popular', 0),
                'is_top' => post('is_top', 0),
                'is_product_display' => post('is_product_display', 0),
                'is_product_display_txt' => post('is_product_display_txt'),
                'sale_label' => post('sale_label'),
                'display_order' => post('display_order', 0),
                'status' => post('status', 'active')
            ];

            // Handle logo upload
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
                $logo = $this->uploadFile($_FILES['logo'], 'stores');
                if ($logo) {
                    $data['logo'] = $logo;
                }
            }

            // Handle card image upload
            if (isset($_FILES['card_image']) && $_FILES['card_image']['error'] === UPLOAD_ERR_OK) {
                $cardImage = $this->uploadFile($_FILES['card_image'], 'stores');
                if ($cardImage) {
                    $data['card_image'] = $cardImage;
                }
            }

            if ($this->storeModel->update($id, $data)) {
                // Handle multiple banner images upload
                if (isset($_FILES['banner_images']) && !empty($_FILES['banner_images']['name'][0])) {
                    $this->handleMultipleBanners($id, $_FILES['banner_images']);
                }
                
                $this->setFlash('success', 'Store updated successfully');
                $this->redirect('/admin/stores');
            } else {
                $this->setFlash('error', 'Failed to update store');
            }
        }

        $categories = $this->categoryModel->getAllActiveCategories();
        $banners = $this->storeModel->getStoreBanners($id);
        
        $data = [
            'title' => 'Edit Store - Admin',
            'store' => $store,
            'categories' => $categories,
            'banners' => $banners,
            'user' => $this->getUser()
        ];

        $this->view('admin/stores/edit', $data);
    }

    public function delete($id) {
        if ($this->storeModel->delete($id)) {
            $this->setFlash('success', 'Store deleted successfully');
        } else {
            $this->setFlash('error', 'Failed to delete store');
        }

        $this->redirect('/admin/stores');
    }
    
    public function deleteBanner($bannerId) {
        $banner = $this->storeModel->getBannerById($bannerId);
        
        if (!$banner) {
            $this->setFlash('error', 'Banner not found');
            $this->redirect('/admin/stores');
            return;
        }
        
        // Delete the file from server
        $filePath = __DIR__ . '/../../public/uploads/stores/' . $banner['banner_image'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        if ($this->storeModel->deleteBanner($bannerId)) {
            $this->setFlash('success', 'Banner deleted successfully');
        } else {
            $this->setFlash('error', 'Failed to delete banner');
        }
        
        // Redirect back to the edit page
        $storeId = $banner['store_id'];
        $this->redirect('/admin/store/edit/' . $storeId);
    }
    
    private function handleMultipleBanners($storeId, $files) {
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
                
                $bannerImage = $this->uploadFile($file, 'stores');
                if ($bannerImage) {
                    $this->storeModel->addBanner($storeId, $bannerImage, $i);
                }
            }
        }
    }
}
?>