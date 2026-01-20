<?php
class Database {
    private static $instance = null;
    private $conn;

    private function __construct() {
        // Load config ĐÚNG CÁCH
        $config = require __DIR__ . '/../config/database.php';

        try {
            $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8";

            $this->conn = new PDO(
                $dsn,
                $config['user'],
                $config['pass'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

        } catch (PDOException $e) {
            // Không lộ thông tin hệ thống
            error_log($e->getMessage(), 3, __DIR__ . '/../../logs/error.log');
            die('Không thể kết nối CSDL.');
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->conn;
    }
}
