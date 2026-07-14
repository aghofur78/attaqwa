<?php
class Database {
    private static $instance = null;
    private $conn;

    private $host = '127.0.0.1';
    private $user = 'root';
    private $pass = ''; // Default XAMPP
    private $name = 'yayasan_attaqwa'; // Will create this DB later

    private function __construct() {
        try {
            $this->conn = new PDO("mysql:host={$this->host};dbname={$this->name};charset=utf8mb4", $this->user, $this->pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            // Check if error is unknown database
            if ($e->getCode() == 1049) {
                die("Database Connection Error: Database '{$this->name}' does not exist. Please create it first.");
            }
            die("Database Connection Error: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance->conn;
    }
}
