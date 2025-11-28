<?php
class Database {
    public $conn;

    public function __construct() {
        // Connect to MySQL without database first
        $this->conn = new mysqli("localhost", "root", "","testdb");

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }

        // Create database if not exists
        $this->conn->query("CREATE DATABASE IF NOT EXISTS testdb");

        // Select the database
        $this->conn->select_db("testdb");

        // Create table if not exists
        $this->conn->query("
            CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) NOT NULL UNIQUE,
                email VARCHAR(100) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
    }
}
?>
