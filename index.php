<?php
session_start();
require_once 'core/Database.php';
require_once 'core/Security.php';
require_once 'core/Router.php';

// Generate CSRF token if not exists
Security::generateCSRFToken();

$router = new Router();
$router->dispatch($_GET['url'] ?? '');
