<?php
/**
 * Kelas Database Singleton
 * Mengelola koneksi PDO ke MySQL
 * 
 * Menggunakan:
 * - ERRMODE_EXCEPTION (untuk menangkap error sebagai Exception)
 * - ATTR_EMULATE_PREPARES = false (untuk prepared statement asli)
 */

class Database {
    private static $instance = null;
    private $pdo;

    // Private constructor untuk singleton pattern
    private function __construct() {
        $host     = '127.0.0.1';
        $dbname   = 'siakad_mini';
        $username = 'root';     // Sesuaikan dengan XAMPP Anda
        $password = '';         // Sesuaikan jika ada password
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
        
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,  // PENTING: Untuk keamanan SQL Injection
        ];

        try {
            $this->pdo = new PDO($dsn, $username, $password, $options);
        } catch (PDOException $e) {
            // Jangan tampilkan error detail ke user
            error_log("Database Error: " . $e->getMessage());
            die("Koneksi database gagal. Silakan hubungi administrator.");
        }
    }

    // Method untuk mengambil instance PDO
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new self();
        }
        return self::$instance->pdo;
    }
}