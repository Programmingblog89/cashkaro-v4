<?php
// Controllers/AuthController.php

namespace Controllers;

use Models\User;

class AuthController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }

    public function showLogin() {
        if (isLoggedIn()) {
            $this->redirect('/user/dashboard');
        }

        $data = [
            'title' => 'Login - CashKaro Clone'
        ];
        $this->view('auth/login', $data);
    }

    public function login() {
        if (isLoggedIn()) {
            $this->redirect('/user/dashboard');
        }

        if (isPost()) {
            $email = post('email');
            $password = post('password');

            $result = $this->userModel->login($email, $password);

            if ($result['success']) {
                $_SESSION['user_id'] = $result['user']['id'];
                $_SESSION['user_name'] = $result['user']['name'];
                $_SESSION['user_email'] = $result['user']['email'];
                $_SESSION['user_role'] = $result['user']['role'];

                $redirectUrl = $_SESSION['redirect_url'] ?? '/user/dashboard';
                unset($_SESSION['redirect_url']);
                
                $this->redirect($redirectUrl);
            } else {
                $data = [
                    'title' => 'Login - CashKaro Clone',
                    'error' => $result['message'],
                    'email' => $email
                ];
                $this->view('auth/login', $data);
            }
        } else {
            $this->showLogin();
        }
    }

    public function showRegister() {
        if (isLoggedIn()) {
            $this->redirect('/user/dashboard');
        }

        $data = [
            'title' => 'Register - CashKaro Clone'
        ];
        $this->view('auth/register', $data);
    }

    public function register() {
        if (isLoggedIn()) {
            $this->redirect('/user/dashboard');
        }

        if (isPost()) {
            $name = post('name');
            $email = post('email');
            $phone = post('phone');
            $password = post('password');
            $confirmPassword = post('confirm_password');
            $referralCode = post('referral_code');

            $errors = [];

            if (empty($name)) {
                $errors[] = 'Name is required';
            }

            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Valid email is required';
            }

            if (empty($password) || strlen($password) < 6) {
                $errors[] = 'Password must be at least 6 characters';
            }

            if ($password !== $confirmPassword) {
                $errors[] = 'Passwords do not match';
            }

            if ($this->userModel->getUserByEmail($email)) {
                $errors[] = 'Email already exists';
            }

            if (empty($errors)) {
                $userData = [
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'password' => $password
                ];

                if ($referralCode) {
                    $referrer = $this->userModel->first('referral_code', $referralCode);
                    if ($referrer) {
                        $userData['referred_by'] = $referrer['id'];
                    }
                }

                $userId = $this->userModel->register($userData);

                if ($userId) {
                    $this->setFlash('success', 'Registration successful! Please login.');
                    $this->redirect('/login');
                } else {
                    $errors[] = 'Registration failed. Please try again.';
                }
            }

            $data = [
                'title' => 'Register - CashKaro Clone',
                'errors' => $errors,
                'name' => $name,
                'email' => $email,
                'phone' => $phone
            ];
            $this->view('auth/register', $data);
        } else {
            $this->showRegister();
        }
    }

    public function logout() {
        session_destroy();
        $this->redirect('/');
    }
}

?>