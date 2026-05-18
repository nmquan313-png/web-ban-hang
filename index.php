<?php
session_start();

// Auto-load classes
spl_autoload_register(function ($class) {
    $file = 'app/models/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
    
    $file = 'app/controllers/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Load config
require_once 'app/config/database.php';

// Simple Router
$request = $_SERVER['REQUEST_URI'];
$request = explode('?', $request)[0]; // Remove query string
$request = trim($request, '/');

// Route handling
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($request === '' || $request === 'index.php') {
        // Trang chủ
        $controller = new DefaultController();
        $controller->index();
    } 
    elseif (preg_match('/^product\/(\d+)$/', $request, $matches)) {
        // Chi tiết sản phẩm
        $controller = new ProductController();
        $controller->show($matches[1]);
    }
    elseif (preg_match('/^category\/(\d+)$/', $request, $matches)) {
        // Sản phẩm theo danh mục
        $controller = new CategoryController();
        $controller->products($matches[1]);
    }
    elseif ($request === 'product/add' && $method === 'POST') {
        $controller = new ProductController();
        $controller->add();
    }
    elseif ($request === 'product/add' && $method === 'GET') {
        $controller = new ProductController();
        $controller->add();
    }
    elseif (preg_match('/^product\/edit\/(\d+)$/', $request, $matches)) {
        $controller = new ProductController();
        if ($method === 'POST') {
            $controller->edit($matches[1]);
        } else {
            $controller->edit($matches[1]);
        }
    }
    elseif (preg_match('/^product\/delete\/(\d+)$/', $request, $matches)) {
        $controller = new ProductController();
        $controller->delete($matches[1]);
    }
    elseif ($request === 'search' && $method === 'GET') {
        $controller = new ProductController();
        $controller->search();
    }
    else {
        // 404
        http_response_code(404);
        echo "<h1>404 - Page Not Found</h1>";
        echo "<p>The page you are looking for does not exist.</p>";
        echo "<a href='/'>Go to Homepage</a>";
    }
} catch (Exception $e) {
    http_response_code(500);
    echo "<h1>Error</h1>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
}
?>