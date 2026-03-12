<?php
/**
 * =====================================================
 * File: services/SparepartService.php
 * Description: Service class untuk operasi CRUD data Sparepart
 * Author: Sistem Sparepart Motor
 * Version: 1.0
 * =====================================================
 */

// Include file koneksi dan model
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../models/Sparepart.php';

// =====================================================
// INTERFACE: SparepartServiceInterface
// =====================================================

/**
 * Interface SparepartServiceInterface
 * Mendefinisikan kontrak untuk service sparepart
 */
interface SparepartServiceInterface {
    /**
     * Menambahkan sparepart baru
     * @param Sparepart $sparepart Objek sparepart
     * @return bool True jika berhasil
     */
    public function tambahSparepart(Sparepart $sparepart);
    
    /**
     * Mengupdate data sparepart
     * @param Sparepart $sparepart Objek sparepart
     * @return bool True jika berhasil
     */
    public function updateSparepart(Sparepart $sparepart);
    
    /**
     * Menghapus data sparepart
     * @param string $id ID sparepart
     * @return bool True jika berhasil
     */
    public function hapusSparepart($id);
    
    /**
     * Mendapatkan semua data sparepart
     * @return array Array objek Sparepart
     */
    public function getAllSparepart();
    
    /**
     * Mendapatkan sparepart berdasarkan ID
     * @param string $id ID sparepart
     * @return Sparepart|null Objek Sparepart atau null
     */
    public function getSparepartById($id);
    
    /**
     * Mencari sparepart berdasarkan keyword
     * @param string $keyword Keyword pencarian
     * @return array Array objek Sparepart
     */
    public function cariSparepart($keyword);
}

// =====================================================
// CLASS: SparepartService
// =====================================================

/**
 * Class SparepartService
 * Service class untuk mengelola operasi database sparepart
 * Mengimplementasikan SparepartServiceInterface
 */
class SparepartService implements SparepartServiceInterface {
    
    // =====================================================
    // PROPERTIES
    // =====================================================
    
    /** @var mysqli Koneksi database */
    private $conn;
    
    /** @var string Nama tabel */
    private $table = 'sparepart';
    
    // =====================================================
    // CONSTRUCTOR
    // =====================================================
    
    /**
     * Constructor
     * Inisialisasi koneksi database
     */
    public function __construct() {
        $this->conn = getDBConnection();
    }
    
    // =====================================================
    // CRUD METHODS
    // =====================================================
    
    /**
     * Menambahkan sparepart baru ke database
     * @param Sparepart $sparepart Objek sparepart yang akan ditambahkan
     * @return bool True jika berhasil, False jika gagal
     */
    public function tambahSparepart(Sparepart $sparepart) {
        // Validasi data terlebih dahulu
        $errors = $sparepart->validate();
        if (!empty($errors)) {
            return false;
        }
        
        // Escape data untuk mencegah SQL injection
        $id = escapeString($sparepart->getId());
        $nama = escapeString($sparepart->getNama());
        $merk = escapeString($sparepart->getMerk());
        $harga = (int) $sparepart->getHarga();
        $stok = (int) $sparepart->getStok();
        
        // Query INSERT
        $query = "INSERT INTO {$this->table} (id_sparepart, nama_sparepart, merk, harga, stok) 
                  VALUES (?, ?, ?, ?, ?)";
        
        // Gunakan prepared statement untuk keamanan
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sssii", $id, $nama, $merk, $harga, $stok);
        
        // Eksekusi query
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }
    
    /**
     * Mengupdate data sparepart di database
     * @param Sparepart $sparepart Objek sparepart yang akan diupdate
     * @return bool True jika berhasil, False jika gagal
     */
    public function updateSparepart(Sparepart $sparepart) {
        // Validasi data terlebih dahulu
        $errors = $sparepart->validate();
        if (!empty($errors)) {
            return false;
        }
        
        // Escape data untuk mencegah SQL injection
        $id = escapeString($sparepart->getId());
        $nama = escapeString($sparepart->getNama());
        $merk = escapeString($sparepart->getMerk());
        $harga = (int) $sparepart->getHarga();
        $stok = (int) $sparepart->getStok();
        
        // Query UPDATE
        $query = "UPDATE {$this->table} 
                  SET nama_sparepart = ?, merk = ?, harga = ?, stok = ? 
                  WHERE id_sparepart = ?";
        
        // Gunakan prepared statement
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssiis", $nama, $merk, $harga, $stok, $id);
        
        // Eksekusi query
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }
    
    /**
     * Menghapus data sparepart dari database
     * @param string $id ID sparepart yang akan dihapus
     * @return bool True jika berhasil, False jika gagal
     */
    public function hapusSparepart($id) {
        // Escape ID untuk keamanan
        $id = escapeString($id);
        
        // Query DELETE
        $query = "DELETE FROM {$this->table} WHERE id_sparepart = ?";
        
        // Gunakan prepared statement
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $id);
        
        // Eksekusi query
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }
    
    /**
     * Mendapatkan semua data sparepart dari database
     * @return array Array berisi objek Sparepart
     */
    public function getAllSparepart() {
        $spareparts = [];
        
        // Query SELECT semua data
        $query = "SELECT * FROM {$this->table} ORDER BY id_sparepart ASC";
        
        // Eksekusi query
        $result = $this->conn->query($query);
        
        // Jika ada data, konversi ke array objek Sparepart
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $spareparts[] = Sparepart::fromArray($row);
            }
        }
        
        return $spareparts;
    }
    
    /**
     * Mendapatkan data sparepart berdasarkan ID
     * @param string $id ID sparepart
     * @return Sparepart|null Objek Sparepart atau null jika tidak ditemukan
     */
    public function getSparepartById($id) {
        // Escape ID untuk keamanan
        $id = escapeString($id);
        
        // Query SELECT dengan WHERE
        $query = "SELECT * FROM {$this->table} WHERE id_sparepart = ?";
        
        // Gunakan prepared statement
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        
        // Ambil hasil
        $result = $stmt->get_result();
        $stmt->close();
        
        // Jika ada data, kembalikan objek Sparepart
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return Sparepart::fromArray($row);
        }
        
        return null;
    }
    
    /**
     * Mencari sparepart berdasarkan keyword
     * @param string $keyword Keyword pencarian
     * @return array Array berisi objek Sparepart yang cocok
     */
    public function cariSparepart($keyword) {
        $spareparts = [];
        
        // Escape keyword untuk keamanan
        $keyword = escapeString($keyword);
        $searchTerm = "%{$keyword}%";
        
        // Query SELECT dengan LIKE untuk pencarian
        $query = "SELECT * FROM {$this->table} 
                  WHERE id_sparepart LIKE ? 
                  OR nama_sparepart LIKE ? 
                  OR merk LIKE ? 
                  ORDER BY id_sparepart ASC";
        
        // Gunakan prepared statement
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        
        // Ambil hasil
        $result = $stmt->get_result();
        $stmt->close();
        
        // Konversi ke array objek Sparepart
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $spareparts[] = Sparepart::fromArray($row);
            }
        }
        
        return $spareparts;
    }
    
    // =====================================================
    // STATISTIK METHODS
    // =====================================================
    
    /**
     * Mendapatkan jumlah total sparepart
     * @return int Jumlah total sparepart
     */
    public function getTotalSparepart() {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        $result = $this->conn->query($query);
        
        if ($result && $row = $result->fetch_assoc()) {
            return (int) $row['total'];
        }
        
        return 0;
    }
    
    /**
     * Mendapatkan jumlah sparepart dengan stok rendah
     * @return int Jumlah sparepart stok rendah
     */
    public function getStokRendah() {
        $batas = Sparepart::BATAS_STOK_RENDAH;
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE stok < {$batas}";
        $result = $this->conn->query($query);
        
        if ($result && $row = $result->fetch_assoc()) {
            return (int) $row['total'];
        }
        
        return 0;
    }
    
    /**
     * Mendapatkan sparepart dengan harga termahal
     * @return Sparepart|null Objek sparepart termahal
     */
    public function getSparepartTermahal() {
        $query = "SELECT * FROM {$this->table} ORDER BY harga DESC LIMIT 1";
        $result = $this->conn->query($query);
        
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return Sparepart::fromArray($row);
        }
        
        return null;
    }
    
    /**
     * Mendapatkan sparepart terbaru
     * @return Sparepart|null Objek sparepart terbaru
     */
    public function getSparepartTerbaru() {
        $query = "SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT 1";
        $result = $this->conn->query($query);
        
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return Sparepart::fromArray($row);
        }
        
        return null;
    }
    
    /**
     * Mendapatkan total nilai inventori
     * @return int Total nilai inventori
     */
    public function getTotalNilaiInventori() {
        $query = "SELECT SUM(harga * stok) as total FROM {$this->table}";
        $result = $this->conn->query($query);
        
        if ($result && $row = $result->fetch_assoc()) {
            return (int) $row['total'];
        }
        
        return 0;
    }
    
    /**
     * Mendapatkan statistik lengkap
     * @return array Array berisi statistik
     */
    public function getStatistik() {
        return [
            'total_sparepart' => $this->getTotalSparepart(),
            'stok_rendah' => $this->getStokRendah(),
            'sparepart_termahal' => $this->getSparepartTermahal(),
            'sparepart_terbaru' => $this->getSparepartTerbaru(),
            'total_nilai_inventori' => $this->getTotalNilaiInventori()
        ];
    }
    
    // =====================================================
    // UTILITY METHODS
    // =====================================================
    
    /**
     * Memeriksa apakah ID sparepart sudah ada
     * @param string $id ID sparepart
     * @return bool True jika ID sudah ada
     */
    public function isIdExists($id) {
        $id = escapeString($id);
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE id_sparepart = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $stmt->close();
        
        if ($result && $row = $result->fetch_assoc()) {
            return $row['total'] > 0;
        }
        
        return false;
    }
    
    /**
     * Generate ID sparepart otomatis
     * @return string ID sparepart baru
     */
    public function generateAutoId() {
        $query = "SELECT id_sparepart FROM {$this->table} ORDER BY id_sparepart DESC LIMIT 1";
        $result = $this->conn->query($query);
        
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $lastId = $row['id_sparepart'];
            
            // Extract nomor dari ID (misal: SP001 -> 1)
            $nomor = (int) substr($lastId, 2);
            $nomor++;
            
            return Sparepart::generateId($nomor);
        }
        
        // Jika belum ada data, mulai dari SP001
        return Sparepart::generateId(1);
    }
}
