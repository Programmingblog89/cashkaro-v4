<?php
// Controllers/Admin/UserController.php

namespace Controllers\Admin;

use Controllers\Controller;
use Models\User;

class UserController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->requireAdmin();
        $this->userModel = new User();
    }

    public function edit($id) {
        $user = $this->userModel->find($id);

        if (!$user) {
            $this->setFlash('error', 'User not found');
            $this->redirect('/admin/users');
        }

        if (isPost()) {
            $data = [
                'name' => post('name'),
                'email' => post('email'),
                'phone' => post('phone'),
                'role' => post('role', 'user'),
                'status' => post('status', 'active'),
                'wallet_balance' => post('wallet_balance', 0),
                'total_cashback_earned' => post('total_cashback_earned', 0),
                'total_cashback_redeemed' => post('total_cashback_redeemed', 0)
            ];

            // Update password if provided
            $password = post('password');
            if (!empty($password)) {
                $data['password'] = password_hash($password, PASSWORD_DEFAULT);
            }

            if ($this->userModel->update($id, $data)) {
                $this->setFlash('success', 'User updated successfully');
                $this->redirect('/admin/users');
            } else {
                $this->setFlash('error', 'Failed to update user');
            }
        }

        $data = [
            'title' => 'Edit User - Admin',
            'editUser' => $user,
            'user' => $this->getUser()
        ];

        $this->view('admin/users/edit', $data);
    }

    public function delete($id) {
        if ($this->userModel->delete($id)) {
            $this->setFlash('success', 'User deleted successfully');
        } else {
            $this->setFlash('error', 'Failed to delete user');
        }

        $this->redirect('/admin/users');
    }

    public function updateStatus($id) {
        if (isPost()) {
            $status = post('status');

            if ($this->userModel->update($id, ['status' => $status])) {
                $this->json(['success' => true, 'message' => 'Status updated']);
            } else {
                $this->json(['success' => false, 'message' => 'Update failed'], 400);
            }
        }
    }
}

?>