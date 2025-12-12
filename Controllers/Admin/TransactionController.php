<?php
// Controllers/Admin/TransactionController.php

namespace Controllers\Admin;

use Controllers\Controller;
use Models\Transaction;
use Models\User;

class TransactionController extends Controller {
    private $transactionModel;
    private $userModel;
    
    public function __construct() {
        $this->requireAdmin();
        $this->transactionModel = new Transaction();
        $this->userModel = new User();
    }

    public function updateStatus($id) {
        if (isPost()) {
            $status = post('status');
            $notes = post('notes');

            $data = ['cashback_status' => $status];

            if ($notes) {
                $data['notes'] = $notes;
            }

            if ($status === 'confirmed') {
                $data['confirmation_date'] = date('Y-m-d H:i:s');
                
                // Update user wallet
                $transaction = $this->transactionModel->find($id);
                if ($transaction) {
                    $this->userModel->updateWalletBalance(
                        $transaction['user_id'], 
                        $transaction['cashback_amount']
                    );
                }
            } elseif ($status === 'paid') {
                $data['payment_date'] = date('Y-m-d H:i:s');
            }

            if ($this->transactionModel->update($id, $data)) {
                $this->setFlash('success', 'Transaction status updated successfully');
            } else {
                $this->setFlash('error', 'Failed to update transaction status');
            }
        }

        $this->redirect('/admin/transactions');
    }

    public function delete($id) {
        if ($this->transactionModel->delete($id)) {
            $this->setFlash('success', 'Transaction deleted successfully');
        } else {
            $this->setFlash('error', 'Failed to delete transaction');
        }

        $this->redirect('/admin/transactions');
    }
}

?>