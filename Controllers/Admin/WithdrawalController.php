<?php
// Controllers/Admin/WithdrawalController.php

namespace Controllers\Admin;

use Controllers\Controller;
use Models\User;

class WithdrawalController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->requireAdmin();
        $this->userModel = new User();
    }

    public function updateStatus($id) {
        if (isPost()) {
            $status = post('status');
            $remarks = post('remarks');

            $db = new \Database();
            $conn = $db->getConnection();

            $data = [
                'status' => $status,
                'processed_by' => $_SESSION['user_id'],
                'processed_at' => date('Y-m-d H:i:s')
            ];

            if ($remarks) {
                $data['remarks'] = $remarks;
            }

            // If completed, deduct from user wallet
            if ($status === 'completed') {
                $query = "SELECT * FROM withdrawals WHERE id = :id";
                $stmt = $conn->prepare($query);
                $stmt->bindParam(':id', $id);
                $stmt->execute();
                $withdrawal = $stmt->fetch();

                if ($withdrawal) {
                    $this->userModel->updateWalletBalance(
                        $withdrawal['user_id'], 
                        -$withdrawal['amount']
                    );

                    // Update total redeemed
                    $user = $this->userModel->find($withdrawal['user_id']);
                    $newRedeemed = $user['total_cashback_redeemed'] + $withdrawal['amount'];
                    $this->userModel->update($withdrawal['user_id'], [
                        'total_cashback_redeemed' => $newRedeemed
                    ]);
                }
            }

            // Update withdrawal
            $sets = [];
            foreach ($data as $key => $value) {
                $sets[] = "$key = :$key";
            }
            $setString = implode(', ', $sets);

            $query = "UPDATE withdrawals SET $setString WHERE id = :id";
            $stmt = $conn->prepare($query);
            foreach ($data as $key => $value) {
                $stmt->bindValue(":$key", $value);
            }
            $stmt->bindValue(':id', $id);

            if ($stmt->execute()) {
                $this->setFlash('success', 'Withdrawal status updated successfully');
            } else {
                $this->setFlash('error', 'Failed to update withdrawal status');
            }
        }

        $this->redirect('/admin/withdrawals');
    }

    public function delete($id) {
        $db = new \Database();
        $conn = $db->getConnection();

        $query = "DELETE FROM withdrawals WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            $this->setFlash('success', 'Withdrawal deleted successfully');
        } else {
            $this->setFlash('error', 'Failed to delete withdrawal');
        }

        $this->redirect('/admin/withdrawals');
    }
}

?>