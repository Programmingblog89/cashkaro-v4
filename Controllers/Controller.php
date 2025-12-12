<?php
// Controllers/Controller.php

namespace Controllers;

abstract class Controller {
    
    protected function view($view, $data = []) {
        extract($data);
        
        $viewFile = BASE_PATH . '/views/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            throw new \Exception("View not found: $view");
        }
    }
    
    protected function redirect($url) {
        if (strpos($url, 'http') !== 0) {
            $url = url($url);
        }
        header("Location: $url");
        exit;
    }
    
    protected function json($data, $status = 200) {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($data);
        exit;
    }
    
    protected function requireLogin() {
        if (!isLoggedIn()) {
            $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
            $this->redirect('/login');
        }
    }
    
    protected function requireAdmin() {
        $this->requireLogin();
        if (!isAdmin()) {
            $this->redirect('/');
        }
    }
    
    protected function getUser() {
        return currentUser();
    }
    
    protected function setFlash($type, $message) {
        setFlash($type, $message);
    }
    
    protected function getFlash($type) {
        return getFlash($type);
    }
    
    protected function uploadFile($file, $folder) {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        
        $uploadDir = BASE_PATH . '/public/uploads/' . $folder . '/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $uploadPath = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return $filename;
        }
        
        return null;
    }
}

?>