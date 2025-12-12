<?php
// Controllers/Admin/DashboardController.php

namespace Controllers\Admin;

use Controllers\Controller;
use Models\User;
use Models\Store;
use Models\Offer;
use Models\Transaction;
use Models\Category;

class DashboardController extends Controller {
    private $userModel;
    private $storeModel;
    private $offerModel;
    private $transactionModel;
    private $categoryModel;
    
    public function __construct() {
        $this->requireAdmin();
        
        $this->userModel = new User();
        $this->storeModel = new Store();
        $this->offerModel = new Offer();
        $this->transactionModel = new Transaction();
        $this->categoryModel = new Category();
    }

    public function index() {
        $totalUsers = $this->userModel->count("role = 'user'");
        $totalStores = $this->storeModel->count("status = 'active'");
        $totalOffers = $this->offerModel->count("status = 'active'");
        $totalTransactions = $this->transactionModel->count();

        $recentUsers = $this->userModel->query("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC LIMIT 10");
        $recentTransactions = $this->transactionModel->query("SELECT t.*, u.name as user_name, s.name as store_name 
                                                        FROM transactions t 
                                                        INNER JOIN users u ON t.user_id = u.id 
                                                        INNER JOIN stores s ON t.store_id = s.id 
                                                        ORDER BY t.created_at DESC LIMIT 10");

        $data = [
            'title' => 'Admin Dashboard - CashKaro Clone',
            'totalUsers' => $totalUsers,
            'totalStores' => $totalStores,
            'totalOffers' => $totalOffers,
            'totalTransactions' => $totalTransactions,
            'recentUsers' => $recentUsers,
            'recentTransactions' => $recentTransactions,
            'user' => $this->getUser()
        ];

        $this->view('admin/dashboard', $data);
    }

    public function users() {
        $users = $this->userModel->query("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC");

        $data = [
            'title' => 'Manage Users - Admin',
            'users' => $users,
            'user' => $this->getUser()
        ];

        $this->view('admin/users', $data);
    }

    public function stores() {
        $stores = $this->storeModel->all('id', 'ASC');
        $categories = $this->categoryModel->getAllActiveCategories();

        $data = [
            'title' => 'Manage Stores - Admin',
            'stores' => $stores,
            'categories' => $categories,
            'success' => $this->getFlash('success'),
            'user' => $this->getUser()
        ];

        $this->view('admin/stores', $data);
    }

    public function offers() {
        $offers = $this->offerModel->query("SELECT o.*, s.name as store_name 
                                      FROM offers o 
                                      INNER JOIN stores s ON o.store_id = s.id 
                                      ORDER BY o.created_at DESC");
        $stores = $this->storeModel->getAllActiveStores();

        $data = [
            'title' => 'Manage Offers - Admin',
            'offers' => $offers,
            'stores' => $stores,
            'success' => $this->getFlash('success'),
            'user' => $this->getUser()
        ];

        $this->view('admin/offers', $data);
    }

    public function categories() {
        $categories = $this->categoryModel->all('display_order', 'ASC');

        $data = [
            'title' => 'Manage Categories - Admin',
            'categories' => $categories,
            'success' => $this->getFlash('success'),
            'user' => $this->getUser()
        ];

        $this->view('admin/categories', $data);
    }

    public function transactions() {
        $transactions = $this->transactionModel->query("SELECT t.*, u.name as user_name, u.email as user_email, s.name as store_name 
                                                   FROM transactions t 
                                                   INNER JOIN users u ON t.user_id = u.id 
                                                   INNER JOIN stores s ON t.store_id = s.id 
                                                   ORDER BY t.created_at DESC");

        $data = [
            'title' => 'Manage Transactions - Admin',
            'transactions' => $transactions,
            'success' => $this->getFlash('success'),
            'user' => $this->getUser()
        ];

        $this->view('admin/transactions', $data);
    }

    public function withdrawals() {
        $database = new \Database();
        $db = $database->getConnection();

        $query = "SELECT w.*, u.name as user_name, u.email as user_email 
                  FROM withdrawals w 
                  INNER JOIN users u ON w.user_id = u.id 
                  ORDER BY w.created_at DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $withdrawals = $stmt->fetchAll();

        $data = [
            'title' => 'Manage Withdrawals - Admin',
            'withdrawals' => $withdrawals,
            'success' => $this->getFlash('success'),
            'user' => $this->getUser()
        ];

        $this->view('admin/withdrawals', $data);
    }

    public function settings() {
        $database = new \Database();
        $db = $database->getConnection();

        $query = "SELECT * FROM settings ORDER BY setting_key ASC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $settings = $stmt->fetchAll();

        $settingsArray = [];
        foreach ($settings as $setting) {
            $settingsArray[$setting['setting_key']] = $setting['setting_value'];
        }

        $data = [
            'title' => 'Settings - Admin',
            'settings' => $settingsArray,
            'success' => $this->getFlash('success'),
            'user' => $this->getUser()
        ];

        $this->view('admin/settings', $data);
    }
}

?>