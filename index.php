<?php
session_start();

// 1. Bootstrap: defines BASE_URL (tracked by git)
require_once __DIR__ . '/core/Bootstrap.php';

// 2. Config: DB credentials (NOT tracked by git, user-managed on server)
if (file_exists(__DIR__ . '/config.php')) {
    require_once __DIR__ . '/config.php';
}

// 3. Core files
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Security.php';
require_once __DIR__ . '/core/AccessTracker.php';
require_once __DIR__ . '/core/Router.php';

// Generate CSRF token if not exists
Security::generateCSRFToken();

// Get URL from ?url= param (set by .htaccess RewriteRule)
// If empty, fall back to REQUEST_URI parsing
$url = $_GET['url'] ?? '';
if (empty($url)) {
    $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $base = BASE_URL;
    if ($base !== '' && strpos($requestUri, $base) === 0) {
        $requestUri = substr($requestUri, strlen($base));
    }
    $url = trim($requestUri ?? '', '/');
}

// Normalize: index.php or index = home
if ($url === 'index.php' || $url === 'index') {
    $url = '';
}

// Log visitor access
AccessTracker::log($url);

$router = new Router();
$router->dispatch($url);
