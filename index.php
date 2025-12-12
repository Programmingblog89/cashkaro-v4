<?php
// index.php
session_start();

// Define base path
define('BASE_PATH', __DIR__);

// Get base URL dynamically
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$script = dirname($_SERVER['SCRIPT_NAME']);
$baseUrl = $protocol . '://' . $host . ($script !== '/' ? $script : '');
define('BASE_URL', $baseUrl);

// Enhanced Autoloader
spl_autoload_register(function ($class) {
    // Replace namespace separators with directory separators
    $file = BASE_PATH . '/' . str_replace('\\', '/', $class) . '.php';
    
    if (file_exists($file)) {
        require_once $file;
        return true;
    }
    
    // For Models without namespace (legacy support)
    if (strpos($class, 'Models\\') === false && !class_exists($class)) {
        $modelFile = BASE_PATH . '/Models/' . $class . '.php';
        if (file_exists($modelFile)) {
            require_once $modelFile;
            return true;
        }
    }
    
    return false;
});

// Load configuration
require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/config/config.php';

// Load helpers
require_once BASE_PATH . '/helpers/functions.php';

// Initialize Router
$router = new Core\Router();

// Load routes
require_once BASE_PATH . '/routes/web.php';

// Dispatch the request
try {
    $router->dispatch();
} catch (Exception $e) {
    http_response_code(500);
    if (defined('APP_DEBUG') && APP_DEBUG) {
        echo "<h1>Error</h1>";
        echo "<p>" . $e->getMessage() . "</p>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    } else {
        echo "<h1>500 - Internal Server Error</h1>";
    }
}

?>