<?php
// Controllers/OfferController.php

namespace Controllers;

use Controllers\Controller;
use Models\Offer;
use Models\Store;

class OfferController extends Controller {
    private $offerModel;
    private $storeModel;
    
    public function __construct() {
        $this->offerModel = new Offer();
        $this->storeModel = new Store();
    }



    // Show all flash deals
    public function flashDeals() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 24;
        $offset = ($page - 1) * $perPage;
        
        $flashDeals = $this->offerModel->getAllFlashDeals($perPage, $offset);
        $totalFlashDeals = $this->offerModel->countFlashDeals();
        $totalPages = ceil($totalFlashDeals / $perPage);
        
        $data = [
            'title' => 'Flash Deals - Limited Time Offers',
            'flashDeals' => $flashDeals,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'breadcrumb' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Flash Deals', 'url' => '']
            ]
        ];
        
        $this->view('offers/flash-deals', $data);
    }

    // Show all offers
    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $type = isset($_GET['type']) ? $_GET['type'] : null;
        $perPage = 24;
        $offset = ($page - 1) * $perPage;
        
        // Validate type
        $validTypes = ['flash', 'coupon', 'cashback', 'deal'];
        if ($type && !in_array($type, $validTypes)) {
            $type = null;
        }
        
        // Get offers based on filter
        $offers = $this->offerModel->getAllActiveOffers($perPage, $offset, $type);
        $totalOffers = $this->offerModel->countOffers($type);
        $totalPages = ceil($totalOffers / $perPage);
        
        // Get counts for each type
        $flashCount = $this->offerModel->countOffers('flash');
        $couponCount = $this->offerModel->countOffers('coupon');
        $cashbackCount = $this->offerModel->countOffers('cashback');
        $dealCount = $this->offerModel->countOffers('deal');
        $allCount = $this->offerModel->countOffers();
        
        // Set title based on filter
        $title = 'All Offers & Deals';
        if ($type === 'flash') {
            $title = 'Flash Deals - Limited Time Offers';
        } elseif ($type === 'coupon') {
            $title = 'Coupon Offers';
        } elseif ($type === 'cashback') {
            $title = 'Cashback Offers';
        } elseif ($type === 'deal') {
            $title = 'Deal Offers';
        }
        
        $data = [
            'title' => $title,
            'offers' => $offers,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalOffers' => $totalOffers,
            'selectedType' => $type,
            'flashCount' => $flashCount,
            'couponCount' => $couponCount,
            'cashbackCount' => $cashbackCount,
            'dealCount' => $dealCount,
            'allCount' => $allCount,
            'breadcrumb' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => $type ? ucfirst($type) . ' Offers' : 'All Offers', 'url' => '']
            ]
        ];
        
        $this->view('offers/index', $data);
    }

    // Show offer detail
    public function detail($slug) {
        $offer = $this->offerModel->getOfferBySlug($slug);
        
        if (!$offer) {
            $this->redirect('/offers');
            return;
        }
        
        // Increment click count
        $this->offerModel->incrementClickCount($offer['id']);
        
        // Get more offers from same store
        $storeOffers = $this->offerModel->getOffersByStore($offer['store_id'], 6);
        
        // Get flash deals
        $flashDeals = $this->offerModel->getFlashDeals(6);
        
        $data = [
            'title' => $offer['title'] . ' - ' . $offer['store_name'],
            'offer' => $offer,
            'storeOffers' => $storeOffers,
            'flashDeals' => $flashDeals,
            'breadcrumb' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Offers', 'url' => '/offers'],
                ['name' => $offer['title'], 'url' => '']
            ]
        ];
        
        $this->view('offers/detail', $data);
    }
}
?>