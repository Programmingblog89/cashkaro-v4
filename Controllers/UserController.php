<?php
// Controllers/UserController.php

namespace Controllers;

use Models\User;
use Models\Transaction;
use Models\Click;

class UserController extends Controller {
    private $userModel;
    private $transactionModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->transactionModel = new Transaction();
    }

    public function dashboard() {
        $this->requireLogin();
        
        $user = $this->userModel->find($_SESSION['user_id']);
        $earnings = $this->transactionModel->getTotalEarnings($_SESSION['user_id']);
        $stats = $this->transactionModel->getTransactionStats($_SESSION['user_id']);
        $recentTransactions = $this->transactionModel->getUserTransactions($_SESSION['user_id'], 10);

        $data = [
            'title' => 'My Dashboard - CashKaro Clone',
            'user' => $user,
            'earnings' => $earnings,
            'stats' => $stats,
            'recentTransactions' => $recentTransactions
        ];

        $this->view('user/dashboard', $data);
    }

    public function transactions() {
        $this->requireLogin();
        
        $status = get('status', 'all');

        if ($status === 'pending') {
            $transactions = $this->transactionModel->getPendingTransactions($_SESSION['user_id']);
        } elseif ($status === 'confirmed') {
            $transactions = $this->transactionModel->getConfirmedTransactions($_SESSION['user_id']);
        } else {
            $transactions = $this->transactionModel->getUserTransactions($_SESSION['user_id']);
        }

        $data = [
            'title' => 'My Transactions - CashKaro Clone',
            'transactions' => $transactions,
            'selectedStatus' => $status,
            'user' => $this->getUser()
        ];

        $this->view('user/transactions', $data);
    }

    public function profile() {
        $this->requireLogin();
        
        $user = $this->userModel->find($_SESSION['user_id']);

        $data = [
            'title' => 'My Profile - CashKaro Clone',
            'user' => $user,
            'success' => $this->getFlash('success')
        ];

        $this->view('user/profile', $data);
    }

    public function updateProfile() {
        $this->requireLogin();
        
        if (isPost()) {
            $name = post('name');
            $phone = post('phone');

            $updateData = [
                'name' => $name,
                'phone' => $phone
            ];

            if ($this->userModel->update($_SESSION['user_id'], $updateData)) {
                $_SESSION['user_name'] = $name;
                $this->setFlash('success', 'Profile updated successfully');
            }
        }
        
        $this->redirect('/user/profile');
    }

    public function withdrawal() {
        $this->requireLogin();
        
        $user = $this->userModel->find($_SESSION['user_id']);

        $data = [
            'title' => 'Withdraw Cash - CashKaro Clone',
            'user' => $user,
            'success' => $this->getFlash('success')
        ];

        $this->view('user/withdrawal', $data);
    }

    public function submitWithdrawal() {
        $this->requireLogin();
        
        if (isPost()) {
            $user = $this->userModel->find($_SESSION['user_id']);
            
            $amount = post('amount', 0);
            $paymentMethod = post('payment_method', 'bank_transfer');
            $paymentDetails = post('payment_details');

            $errors = [];

            if ($amount < 500) {
                $errors[] = 'Minimum withdrawal amount is ₹500';
            }

            if ($amount > $user['wallet_balance']) {
                $errors[] = 'Insufficient balance';
            }

            if (empty($paymentDetails)) {
                $errors[] = 'Payment details are required';
            }

            if (empty($errors)) {
                $db = new \Database();
                $conn = $db->getConnection();

                $query = "INSERT INTO withdrawals (user_id, amount, payment_method, payment_details, status) 
                          VALUES (:user_id, :amount, :payment_method, :payment_details, 'pending')";
                $stmt = $conn->prepare($query);
                $stmt->bindParam(':user_id', $_SESSION['user_id']);
                $stmt->bindParam(':amount', $amount);
                $stmt->bindParam(':payment_method', $paymentMethod);
                $stmt->bindParam(':payment_details', $paymentDetails);

                if ($stmt->execute()) {
                    $this->setFlash('success', 'Withdrawal request submitted successfully');
                    $this->redirect('/user/withdrawal');
                }
            } else {
                $data = [
                    'title' => 'Withdraw Cash - CashKaro Clone',
                    'user' => $user,
                    'errors' => $errors
                ];
                $this->view('user/withdrawal', $data);
                return;
            }
        }
        
        $this->redirect('/user/withdrawal');
    }

    public function referral() {
        $this->requireLogin();
        
        $user = $this->userModel->find($_SESSION['user_id']);
        $referralStats = $this->userModel->getReferralStats($_SESSION['user_id']);

        $data = [
            'title' => 'Refer & Earn - CashKaro Clone',
            'user' => $user,
            'referralStats' => $referralStats
        ];

        $this->view('user/referral', $data);
    }

    public function clickHistory() {
        $this->requireLogin();
        
        // Pagination
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 20;
        $offset = ($page - 1) * $perPage;
        
        // Get filters
        $type = isset($_GET['type']) ? $_GET['type'] : null;
        $range = isset($_GET['range']) ? $_GET['range'] : 'all';
        
        // Initialize Click model
        $clickModel = new Click();
        
        // Get clicks with filters
        $clicks = $clickModel->getUserClickHistory(
            $_SESSION['user_id'], 
            $perPage, 
            $offset, 
            $type, 
            $range
        );
        
        // Get total count
        $totalCount = $clickModel->countUserClicks($_SESSION['user_id'], $type, $range);
        $totalPages = ceil($totalCount / $perPage);
        
        // Get stats
        $stats = $clickModel->getUserClickStats($_SESSION['user_id']);

        $data = [
            'title' => 'Click History - My Dashboard',
            'clicks' => $clicks,
            'totalClicks' => $stats['total_clicks'] ?? 0,
            'storeClicks' => $stats['store_clicks'] ?? 0,
            'offerClicks' => $stats['offer_clicks'] ?? 0,
            'productClicks' => $stats['product_clicks'] ?? 0,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'user' => $this->getUser()
        ];

        $this->view('user/click-history', $data);
    }
}
?>