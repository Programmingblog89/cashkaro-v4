<?php
// test.php - Debug file

session_start();
define('BASE_PATH', __DIR__);
define('BASE_URL', 'http://localhost/cashkaro');

echo "<h2>CashKaro Debug Test</h2>";

echo "<h3>1. Basic Info</h3>";
echo "BASE_PATH: " . BASE_PATH . "<br>";
echo "BASE_URL: " . BASE_URL . "<br>";
echo "REQUEST_URI: " . $_SERVER['REQUEST_URI'] . "<br>";
echo "SCRIPT_NAME: " . $_SERVER['SCRIPT_NAME'] . "<br>";
echo "DOCUMENT_ROOT: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";

echo "<h3>2. File Structure Check</h3>";
$files = [
    'Core/Router.php',
    'Controllers/Controller.php',
    'Controllers/HomeController.php',
    'Controllers/AuthController.php',
    'Models/Model.php',
    'Models/User.php',
    'Models/Store.php',
    'Models/Category.php',
    'Models/Offer.php',
    'views/home.php',
    'config/database.php',
    'helpers/functions.php',
    'routes/web.php'
];

foreach ($files as $file) {
    $exists = file_exists(BASE_PATH . '/' . $file);
    $color = $exists ? 'green' : 'red';
    $status = $exists ? '✓' : '✗';
    echo "<span style='color: $color;'>$status $file</span><br>";
}

echo "<h3>3. Autoloader Test</h3>";
spl_autoload_register(function ($class) {
    $file = BASE_PATH . '/' . str_replace('\\', '/', $class) . '.php';
    echo "Trying to load: $class from $file<br>";
    if (file_exists($file)) {
        require_once $file;
        echo "<span style='color: green;'>✓ Loaded successfully</span><br>";
    } else {
        echo "<span style='color: red;'>✗ File not found</span><br>";
    }
});

try {
    $router = new Core\Router();
    echo "<span style='color: green;'>✓ Router class loaded</span><br>";
} catch (Exception $e) {
    echo "<span style='color: red;'>✗ Error: " . $e->getMessage() . "</span><br>";
}

echo "<h3>4. Database Connection Test</h3>";
try {
    require_once 'config/database.php';
    $db = new Database();
    $conn = $db->getConnection();
    if ($conn) {
        echo "<span style='color: green;'>✓ Database connected</span><br>";
    }
} catch (Exception $e) {
    echo "<span style='color: red;'>✗ Database Error: " . $e->getMessage() . "</span><br>";
}

echo "<h3>5. .htaccess Test</h3>";
if (file_exists('.htaccess')) {
    echo "<span style='color: green;'>✓ .htaccess file exists</span><br>";
    echo "<pre>" . htmlspecialchars(file_get_contents('.htaccess')) . "</pre>";
} else {
    echo "<span style='color: red;'>✗ .htaccess file not found</span><br>";
}