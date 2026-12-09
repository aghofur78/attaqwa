<?php
// Auto-load config file if present at root
if (file_exists(__DIR__ . '/../config.php')) {
    require_once __DIR__ . '/../config.php';
}

class Database {
    private static $instance = null;
    private $conn;

    private function __construct() {
        // Priority 1: Constants defined in config.php
        // Priority 2: Environment variables
        // Priority 3: Default local fallback
        $host = defined('DB_HOST') ? DB_HOST : (getenv('DB_HOST') ?: '127.0.0.1');
        $user = defined('DB_USER') ? DB_USER : (getenv('DB_USER') ?: 'root');
        $pass = defined('DB_PASS') ? DB_PASS : (getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
        $name = defined('DB_NAME') ? DB_NAME : (getenv('DB_NAME') ?: 'yayasan_attaqwa');
        $port = defined('DB_PORT') ? DB_PORT : (getenv('DB_PORT') ?: '3306');

        try {
            $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
            $this->conn = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() == 1049) {
                die("Database Connection Error: Database '{$name}' does not exist on host '{$host}'. Please verify DB_NAME in config.php.");
            } elseif ($e->getCode() == 1045) {
                die("Database Connection Error: Access denied for user '{$user}'@'{$host}'. Please verify DB_USER and DB_PASS in config.php.");
            }
            die("Database Connection Error: " . $e->getMessage() . " (Host: {$host}, DB: {$name}, User: {$user})");
        }
    }

    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance->conn;
    }
}
