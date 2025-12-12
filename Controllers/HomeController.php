<?php
// Controllers/HomeController.php

namespace Controllers;

use Models\Store;
use Models\Category;
use Models\Offer;
use Models\Click;
use Models\Product;

class HomeController extends Controller {
    private $storeModel;
    private $categoryModel;
    private $offerModel;
    private $productModel;
    
    public function __construct() {
        $this->storeModel = new Store();
        $this->categoryModel = new Category();
        $this->offerModel = new Offer();
        $this->productModel = new Product();
    }
    
    public function index() {
        // Get featured products with their stores
        $featuredProducts = $this->productModel->getFeaturedProducts(8);
        foreach ($featuredProducts as &$product) {
            $product['stores'] = $this->productModel->getProductStores($product['id']);
        }
        
        // Get trending products with their stores
        $trendingProducts = $this->productModel->getTrendingProducts(8);
        foreach ($trendingProducts as &$product) {
            $product['stores'] = $this->productModel->getProductStores($product['id']);
        }
        
        // Get bestseller products with their stores
        $bestsellerProducts = $this->productModel->getBestsellerProducts(8);
        foreach ($bestsellerProducts as &$product) {
            $product['stores'] = $this->productModel->getProductStores($product['id']);
        }
        
        $data = [
            'title' => 'CashKaro Clone - Best Cashback & Coupons',
            'featuredStores' => $this->storeModel->getFeaturedStores(12),
            'popularStores' => $this->storeModel->getPopularStores(12),
            'topStores' => $this->storeModel->getTopStores(6),
            'categories' => $this->categoryModel->getAllActiveCategories(),
            'flashDeals' => $this->offerModel->getFlashDeals(5),
            'topOffers' => $this->offerModel->getFeaturedOffers(10),
            'featuredProducts' => $featuredProducts,
            'trendingProducts' => $trendingProducts,
            'bestsellerProducts' => $bestsellerProducts,
            'user' => $this->getUser()
        ];

        $this->view('home', $data);
    }

    public function stores() {
        $categoryId = get('category');
        $search = get('search');

        if ($search) {
            $stores = $this->storeModel->searchStores($search);
        } elseif ($categoryId) {
            $stores = $this->storeModel->getStoresByCategory($categoryId);
        } else {
            $stores = $this->storeModel->getAllActiveStores();
        }

        $data = [
            'title' => 'All Stores - CashKaro Clone',
            'stores' => $stores,
            'categories' => $this->categoryModel->getAllActiveCategories(),
            'selectedCategory' => $categoryId,
            'searchKeyword' => $search,
            'user' => $this->getUser()
        ];

        $this->view('stores', $data);
    }

    public function storeDetail($slug) {
        $store = $this->storeModel->getStoreBySlug($slug);

        if (!$store) {
            $this->redirect('/stores');
            return;
        }

        // Get products available in this store
        $storeProducts = $this->productModel->getProductsByStore($store['id'], 12);
        foreach ($storeProducts as &$product) {
            $product['stores'] = $this->productModel->getProductStores($product['id']);
        }

        $data = [
            'title' => $store['name'] . ' - Cashback & Offers',
            'store' => $store,
            'offers' => $this->offerModel->getOffersByStore($store['id']),
            'coupons' => $this->offerModel->getCouponOffers($store['id']),
            'products' => $storeProducts,
            'user' => $this->getUser()
        ];

        $this->view('store-detail', $data);
    }

    public function offers() {
        $data = [
            'title' => 'All Offers & Deals - CashKaro Clone',
            'offers' => $this->offerModel->getAllActiveOffers(),
            'featuredOffers' => $this->offerModel->getFeaturedOffers(10),
            'categories' => $this->categoryModel->getAllActiveCategories(),
            'user' => $this->getUser()
        ];

        $this->view('offers', $data);
    }

    public function categories() {
        $data = [
            'title' => 'Browse by Categories - CashKaro Clone',
            'categories' => $this->categoryModel->getAllActiveCategories(),
            'user' => $this->getUser()
        ];

        $this->view('categories', $data);
    }

    public function categoryDetail($slug) {
        $category = $this->categoryModel->getCategoryBySlug($slug);

        if (!$category) {
            $this->redirect('/categories');
            return;
        }

        // Get products in this category
        $categoryProducts = $this->productModel->getProductsByCategory($category['id'], 12);
        foreach ($categoryProducts as &$product) {
            $product['stores'] = $this->productModel->getProductStores($product['id']);
        }

        $data = [
            'title' => $category['name'] . ' - CashKaro Clone',
            'category' => $category,
            'stores' => $this->storeModel->getStoresByCategory($category['id']),
            'products' => $categoryProducts,
            'user' => $this->getUser()
        ];

        $this->view('category-detail', $data);
    }

    public function handleRedirect() {
        $clickModel = new Click();
        
        $type = get('type', 'store');
        $id = get('id');

        if (!$id) {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
            return;
        }

        $clickData = ['click_type' => $type];

        if (isLoggedIn()) {
            $clickData['user_id'] = $_SESSION['user_id'];
        }

        $url = '';

        if ($type === 'store') {
            $store = $this->storeModel->find($id);
            if ($store) {
                $clickData['store_id'] = $id;
                $url = $store['affiliate_url'] ?: $store['website_url'];
                $this->storeModel->incrementClickCount($id);
            }
        } elseif ($type === 'offer') {
            $offer = $this->offerModel->find($id);
            if ($offer) {
                $store = $this->storeModel->find($offer['store_id']);
                $clickData['store_id'] = $offer['store_id'];
                $clickData['offer_id'] = $id;
                $url = $store['affiliate_url'] ?: $store['website_url'];
                $this->offerModel->incrementClickCount($id);
            }
        } elseif ($type === 'product') {
            $product = $this->productModel->find($id);
            if ($product) {
                // Get store URL from query parameter or use primary store
                $storeId = get('store_id');
                if ($storeId) {
                    $store = $this->storeModel->find($storeId);
                    $productStores = $this->productModel->getProductStores($product['id']);
                    
                    // Find the specific store data for this product
                    foreach ($productStores as $ps) {
                        if ($ps['id'] == $storeId) {
                            $url = $ps['store_url'] ?: ($store['affiliate_url'] ?: $store['website_url']);
                            $clickData['store_id'] = $storeId;
                            break;
                        }
                    }
                } else {
                    // Use primary store or first available store
                    $productStores = $this->productModel->getProductStores($product['id']);
                    if (!empty($productStores)) {
                        $primaryStore = $productStores[0];
                        $store = $this->storeModel->find($primaryStore['id']);
                        $url = $primaryStore['store_url'] ?: ($store['affiliate_url'] ?: $store['website_url']);
                        $clickData['store_id'] = $primaryStore['id'];
                    }
                }
                
                // Track product click
                if ($url) {
                    $this->productModel->incrementClickCount($product['id']);
                }
            }
        }

        if ($url) {
            $clickModel->recordClick($clickData);
            header("Location: " . $url);
            exit;
        }

        $this->redirect('/');
    }
}

?>