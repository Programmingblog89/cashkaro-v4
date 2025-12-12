<?php
// Controllers/Admin/AuthController.php

namespace Controllers\Admin;

use Controllers\Controller;
use Models\User;

class AuthController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }

    public function showLogin() {
        if (isAdmin()) {
            $this->redirect('/admin/dashboard');
        }
        
        $data = [
            'title' => 'Admin Login - CashKaro Clone'
        ];
        $this->view('admin/auth/login', $data);
    }

    public function login() {
        if (isAdmin()) {
            $this->redirect('/admin/dashboard');
        }

        if (isPost()) {
            $email = post('email');
            $password = post('password');

            $result = $this->userModel->login($email, $password);

            if ($result['success'] && $result['user']['role'] === 'admin') {
                $_SESSION['user_id'] = $result['user']['id'];
                $_SESSION['user_name'] = $result['user']['name'];
                $_SESSION['user_email'] = $result['user']['email'];
                $_SESSION['user_role'] = $result['user']['role'];

                $this->redirect('/admin/dashboard');
            } else {
                $data = [
                    'title' => 'Admin Login - CashKaro Clone',
                    'error' => 'Invalid credentials or unauthorized access',
                    'email' => $email
                ];
                $this->view('admin/auth/login', $data);
            }
        } else {
            $this->showLogin();
        }
    }

    public function logout() {
        session_destroy();
        $this->redirect('/admin/login');
    }
}

