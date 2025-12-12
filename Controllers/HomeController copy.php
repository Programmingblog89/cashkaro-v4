<?php
// Controllers/HomeController.php

namespace Controllers;

use Models\Store;
use Models\Category;
use Models\Offer;
use Models\Click;

class HomeController extends Controller {
    private $storeModel;
    private $categoryModel;
    private $offerModel;
    
    public function __construct() {
        $this->storeModel = new Store();
        $this->categoryModel = new Category();
        $this->offerModel = new Offer();
    }
    
    public function index() {
        $data = [
            'title' => 'CashKaro Clone - Best Cashback & Coupons',
            'featuredStores' => $this->storeModel->getFeaturedStores(12),
            'popularStores' => $this->storeModel->getPopularStores(12),
            'topStores' => $this->storeModel->getTopStores(6),
            'categories' => $this->categoryModel->getAllActiveCategories(),
            'flashDeals' => $this->offerModel->getFlashDeals(5),
            'topOffers' => $this->offerModel->getFeaturedOffers(10),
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

        $data = [
            'title' => $store['name'] . ' - Cashback & Offers',
            'store' => $store,
            'offers' => $this->offerModel->getOffersByStore($store['id']),
            'coupons' => $this->offerModel->getCouponOffers($store['id']),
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

        $data = [
            'title' => $category['name'] . ' - CashKaro Clone',
            'category' => $category,
            'stores' => $this->storeModel->getStoresByCategory($category['id']),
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