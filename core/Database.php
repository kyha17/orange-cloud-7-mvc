<?php

class Database {
    private static $instance = null;
    private $conn;

    private function __construct() {
        $dsn = _DRIVER . ':dbname=' . _DB . ';host=' . _HOST;

        $options = [
            PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8',
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ];

        $this->conn = new PDO($dsn, _USER, _PASS, $options);
    }

    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }
}