<?php
// config/config.php

// Application Configuration
define('APP_NAME', 'CashKaro Clone');
define('APP_VERSION', '1.0.0');
define('APP_DEBUG', true); // Set to false in production

// Assets and Uploads URLs
define('ASSETS_URL', BASE_URL . '/public');
define('UPLOADS_URL', BASE_URL . '/public/uploads');

// Paths
define('VIEWS_PATH', BASE_PATH . '/views');
define('UPLOADS_PATH', BASE_PATH . '/public/uploads');

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_lifetime', 86400); // 24 hours
}

// Error Reporting
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

?>