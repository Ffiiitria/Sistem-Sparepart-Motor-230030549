<?php
/**
 * =====================================================
 * File: koneksi.php
 * Description: File koneksi ke database MySQL
 * Author: Sistem Sparepart Motor
 * Version: 1.0
 * =====================================================
 */

/**
 * Class Koneksi
 * Class untuk mengelola koneksi ke database MySQL
 * Menggunakan pola Singleton untuk memastikan hanya satu koneksi
 */
class Koneksi {
    
    // =====================================================
    // KONFIGURASI DATABASE
    // =====================================================
    
    /** @var string Host database */
    private $host = "localhost";
    
    /** @var string Username database */
    private $username = "root";
    
    /** @var string Password database (kosong untuk XAMPP default) */
    private $password = "";
    
    /** @var string Nama database */
    private $database = "db_sparepart_motor";
    
    /** @var mysqli|null Instance koneksi database */
    private $conn = null;
    
    /** @var Koneksi|null Instance singleton */
    private static $instance = null;
    
    // =====================================================
    // CONSTRUCTOR & SINGLETON
    // =====================================================
    
    /**
     * Constructor private untuk mencegah instansiasi langsung
     * Menggunakan pola Singleton
     */
    private function __construct() {
        $this->connect();
    }
    
    /**
     * Mendapatkan instance singleton dari Koneksi
     * @return Koneksi Instance koneksi
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Koneksi();
        }
        return self::$instance;
    }
    
    // =====================================================
    // METHOD KONEKSI
    // =====================================================
    
    /**
     * Membuat koneksi ke database MySQL
     * @return void
     */
    private function connect() {
        // Buat koneksi baru
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->database);
        
        // Cek apakah koneksi berhasil
        if ($this->conn->connect_error) {
            die("Koneksi database gagal: " . $this->conn->connect_error);
        }
        
        // Set charset ke utf8mb4 untuk mendukung karakter Unicode
        $this->conn->set_charset("utf8mb4");
    }
    
    /**
     * Mendapatkan objek koneksi mysqli
     * @return mysqli Objek koneksi database
     */
    public function getConnection() {
        return $this->conn;
    }
    
    // =====================================================
    // METHOD UTILITY
    // =====================================================
    
    /**
     * Menutup koneksi database
     * @return void
     */
    public function close() {
        if ($this->conn !== null) {
            $this->conn->close();
            $this->conn = null;
        }
    }
    
    /**
     * Escape string untuk mencegah SQL Injection
     * @param string $string String yang akan di-escape
     * @return string String yang sudah di-escape
     */
    public function escape($string) {
        return $this->conn->real_escape_string($string);
    }
    
    /**
     * Mendapatkan ID terakhir yang di-insert
     * @return int ID terakhir
     */
    public function getLastId() {
        return $this->conn->insert_id;
    }
    
    /**
     * Mendapatkan jumlah baris yang terpengaruh oleh query terakhir
     * @return int Jumlah baris
     */
    public function getAffectedRows() {
        return $this->conn->affected_rows;
    }
}

// =====================================================
// FUNGSI HELPER
// =====================================================

/**
 * Fungsi helper untuk mendapatkan koneksi database
 * @return mysqli Objek koneksi database
 */
function getDBConnection() {
    return Koneksi::getInstance()->getConnection();
}

/**
 * Fungsi helper untuk menutup koneksi database
 * @return void
 */
function closeDBConnection() {
    Koneksi::getInstance()->close();
}

/**
 * Fungsi helper untuk escape string
 * @param string $string String yang akan di-escape
 * @return string String yang sudah di-escape
 */
function escapeString($string) {
    return Koneksi::getInstance()->escape($string);
}

/**
 * Fungsi helper untuk format Rupiah
 * @param int $angka Angka yang akan diformat
 * @return string Format Rupiah
 */
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

/**
 * Fungsi helper untuk menampilkan pesan alert
 * @param string $message Pesan yang akan ditampilkan
 * @param string $type Tipe alert (success, danger, warning, info)
 * @return string HTML alert
 */
function showAlert($message, $type = 'success') {
    return "
    <div class='alert alert-{$type} alert-dismissible fade show' role='alert'>
        <i class='fas fa-" . ($type == 'success' ? 'check-circle' : ($type == 'danger' ? 'exclamation-circle' : 'info-circle')) . " me-2'></i>
        {$message}
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
    </div>
    ";
}
