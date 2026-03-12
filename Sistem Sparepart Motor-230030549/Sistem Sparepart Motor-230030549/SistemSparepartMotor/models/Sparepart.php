<?php
/**
 * =====================================================
 * File: models/Sparepart.php
 * Description: Model class untuk data Sparepart dengan konsep OOP
 * Author: Sistem Sparepart Motor
 * Version: 1.0
 * =====================================================
 */

// =====================================================
// INTERFACE: ProdukInterface
// =====================================================

/**
 * Interface ProdukInterface
 * Mendefinisikan kontrak yang harus diimplementasikan oleh class Produk
 */
interface ProdukInterface {
    /**
     * Mendapatkan ID produk
     * @return string ID produk
     */
    public function getId();
    
    /**
     * Mendapatkan nama produk
     * @return string Nama produk
     */
    public function getNama();
    
    /**
     * Mendapatkan harga produk
     * @return int Harga produk
     */
    public function getHarga();
    
    /**
     * Mendapatkan stok produk
     * @return int Stok produk
     */
    public function getStok();
    
    /**
     * Memeriksa apakah stok tersedia
     * @return bool True jika stok tersedia
     */
    public function isStokTersedia();
}

// =====================================================
// CLASS: Produk (Base Class)
// =====================================================

/**
 * Class Produk
 * Base class untuk semua jenis produk
 * Mengimplementasikan ProdukInterface
 */
class Produk implements ProdukInterface {
    
    // =====================================================
    // PROPERTIES
    // =====================================================
    
    /** @var string ID produk */
    protected $id;
    
    /** @var string Nama produk */
    protected $nama;
    
    /** @var string Merk produk */
    protected $merk;
    
    /** @var int Harga produk dalam Rupiah */
    protected $harga;
    
    /** @var int Jumlah stok produk */
    protected $stok;
    
    /** @var string Tanggal pembuatan */
    protected $createdAt;
    
    /** @var string Tanggal update terakhir */
    protected $updatedAt;
    
    // =====================================================
    // CONSTRUCTOR
    // =====================================================
    
    /**
     * Constructor untuk class Produk
     * @param string $id ID produk
     * @param string $nama Nama produk
     * @param string $merk Merk produk
     * @param int $harga Harga produk
     * @param int $stok Stok produk
     */
    public function __construct($id = '', $nama = '', $merk = '', $harga = 0, $stok = 0) {
        $this->id = $id;
        $this->nama = $nama;
        $this->merk = $merk;
        $this->harga = $harga;
        $this->stok = $stok;
        $this->createdAt = date('Y-m-d H:i:s');
        $this->updatedAt = date('Y-m-d H:i:s');
    }
    
    // =====================================================
    // GETTER METHODS
    // =====================================================
    
    /**
     * Mendapatkan ID produk
     * @return string ID produk
     */
    public function getId() {
        return $this->id;
    }
    
    /**
     * Mendapatkan nama produk
     * @return string Nama produk
     */
    public function getNama() {
        return $this->nama;
    }
    
    /**
     * Mendapatkan merk produk
     * @return string Merk produk
     */
    public function getMerk() {
        return $this->merk;
    }
    
    /**
     * Mendapatkan harga produk
     * @return int Harga produk
     */
    public function getHarga() {
        return $this->harga;
    }
    
    /**
     * Mendapatkan stok produk
     * @return int Stok produk
     */
    public function getStok() {
        return $this->stok;
    }
    
    /**
     * Mendapatkan tanggal pembuatan
     * @return string Tanggal pembuatan
     */
    public function getCreatedAt() {
        return $this->createdAt;
    }
    
    /**
     * Mendapatkan tanggal update terakhir
     * @return string Tanggal update terakhir
     */
    public function getUpdatedAt() {
        return $this->updatedAt;
    }
    
    // =====================================================
    // SETTER METHODS
    // =====================================================
    
    /**
     * Set ID produk
     * @param string $id ID produk
     */
    public function setId($id) {
        $this->id = $id;
    }
    
    /**
     * Set nama produk
     * @param string $nama Nama produk
     */
    public function setNama($nama) {
        $this->nama = $nama;
    }
    
    /**
     * Set merk produk
     * @param string $merk Merk produk
     */
    public function setMerk($merk) {
        $this->merk = $merk;
    }
    
    /**
     * Set harga produk
     * @param int $harga Harga produk
     */
    public function setHarga($harga) {
        $this->harga = $harga;
    }
    
    /**
     * Set stok produk
     * @param int $stok Stok produk
     */
    public function setStok($stok) {
        $this->stok = $stok;
    }
    
    // =====================================================
    // BUSINESS LOGIC METHODS
    // =====================================================
    
    /**
     * Memeriksa apakah stok tersedia
     * @return bool True jika stok lebih dari 0
     */
    public function isStokTersedia() {
        return $this->stok > 0;
    }
    
    /**
     * Memeriksa apakah stok rendah (kurang dari 10)
     * @return bool True jika stok rendah
     */
    public function isStokRendah() {
        return $this->stok < 10;
    }
    
    /**
     * Mendapatkan nilai total inventori (harga * stok)
     * @return int Nilai total inventori
     */
    public function getNilaiInventori() {
        return $this->harga * $this->stok;
    }
    
    /**
     * Format harga ke format Rupiah
     * @return string Harga dalam format Rupiah
     */
    public function getHargaFormatted() {
        return "Rp " . number_format($this->harga, 0, ',', '.');
    }
    
    /**
     * Mengkonversi objek ke array
     * @return array Data produk dalam bentuk array
     */
    public function toArray() {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'merk' => $this->merk,
            'harga' => $this->harga,
            'stok' => $this->stok,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt
        ];
    }
}

// =====================================================
// CLASS: Sparepart (Extends Produk)
// =====================================================

/**
 * Class Sparepart
 * Class untuk data sparepart motor yang mewarisi class Produk
 * Menambahkan fitur khusus untuk sparepart motor
 */
class Sparepart extends Produk {
    
    // =====================================================
    // KONSTANTA
    // =====================================================
    
    /** @var int Batas stok rendah */
    const BATAS_STOK_RENDAH = 10;
    
    /** @var string Prefix ID sparepart */
    const PREFIX_ID = "SP";
    
    // =====================================================
    // STATIC PROPERTIES
    // =====================================================
    
    /** @var array Daftar kategori sparepart */
    private static $kategori = [
        'Mesin' => 'Sparepart Mesin',
        'Kelistrikan' => 'Sparepart Kelistrikan',
        'Rem' => 'Sistem Rem',
        'Transmisi' => 'Sistem Transmisi',
        'Body' => 'Body dan Aksesoris'
    ];
    
    // =====================================================
    // CONSTRUCTOR
    // =====================================================
    
    /**
     * Constructor untuk class Sparepart
     * @param string $id ID sparepart
     * @param string $nama Nama sparepart
     * @param string $merk Merk sparepart
     * @param int $harga Harga sparepart
     * @param int $stok Stok sparepart
     */
    public function __construct($id = '', $nama = '', $merk = '', $harga = 0, $stok = 0) {
        // Panggil constructor parent
        parent::__construct($id, $nama, $merk, $harga, $stok);
    }
    
    // =====================================================
    // STATIC METHODS
    // =====================================================
    
    /**
     * Generate ID sparepart baru
     * @param int $nomor Nomor urut
     * @return string ID sparepart
     */
    public static function generateId($nomor) {
        return self::PREFIX_ID . str_pad($nomor, 3, '0', STR_PAD_LEFT);
    }
    
    /**
     * Mendapatkan daftar kategori sparepart
     * @return array Daftar kategori
     */
    public static function getKategoriList() {
        return self::$kategori;
    }
    
    /**
     * Membuat objek Sparepart dari array data
     * @param array $data Data sparepart
     * @return Sparepart Objek Sparepart
     */
    public static function fromArray($data) {
        $sparepart = new Sparepart(
            $data['id_sparepart'] ?? '',
            $data['nama_sparepart'] ?? '',
            $data['merk'] ?? '',
            $data['harga'] ?? 0,
            $data['stok'] ?? 0
        );
        
        if (isset($data['created_at'])) {
            $sparepart->createdAt = $data['created_at'];
        }
        
        if (isset($data['updated_at'])) {
            $sparepart->updatedAt = $data['updated_at'];
        }
        
        return $sparepart;
    }
    
    // =====================================================
    // OVERRIDE METHODS
    // =====================================================
    
    /**
     * Override isStokRendah dengan batas khusus sparepart
     * @return bool True jika stok rendah
     */
    public function isStokRendah() {
        return $this->stok < self::BATAS_STOK_RENDAH;
    }
    
    /**
     * Override toArray untuk menambahkan data khusus sparepart
     * @return array Data sparepart dalam bentuk array
     */
    public function toArray() {
        $data = parent::toArray();
        $data['is_stok_rendah'] = $this->isStokRendah();
        $data['nilai_inventori'] = $this->getNilaiInventori();
        $data['harga_formatted'] = $this->getHargaFormatted();
        return $data;
    }
    
    // =====================================================
    // SPAREPART SPECIFIC METHODS
    // =====================================================
    
    /**
     * Mendapatkan badge class untuk stok
     * @return string Class Bootstrap badge
     */
    public function getStokBadgeClass() {
        if ($this->stok == 0) {
            return 'bg-danger';
        } elseif ($this->stok < self::BATAS_STOK_RENDAH) {
            return 'bg-warning text-dark';
        } else {
            return 'bg-success';
        }
    }
    
    /**
     * Mendapatkan status stok
     * @return string Status stok
     */
    public function getStokStatus() {
        if ($this->stok == 0) {
            return 'Habis';
        } elseif ($this->stok < self::BATAS_STOK_RENDAH) {
            return 'Rendah';
        } else {
            return 'Tersedia';
        }
    }
    
    /**
     * Validasi data sparepart
     * @return array Array error jika ada, array kosong jika valid
     */
    public function validate() {
        $errors = [];
        
        // Validasi ID
        if (empty($this->id)) {
            $errors[] = "ID Sparepart harus diisi";
        } elseif (strlen($this->id) > 10) {
            $errors[] = "ID Sparepart maksimal 10 karakter";
        }
        
        // Validasi Nama
        if (empty($this->nama)) {
            $errors[] = "Nama Sparepart harus diisi";
        } elseif (strlen($this->nama) > 100) {
            $errors[] = "Nama Sparepart maksimal 100 karakter";
        }
        
        // Validasi Merk
        if (empty($this->merk)) {
            $errors[] = "Merk harus diisi";
        } elseif (strlen($this->merk) > 50) {
            $errors[] = "Merk maksimal 50 karakter";
        }
        
        // Validasi Harga
        if ($this->harga < 0) {
            $errors[] = "Harga tidak boleh negatif";
        }
        
        // Validasi Stok
        if ($this->stok < 0) {
            $errors[] = "Stok tidak boleh negatif";
        }
        
        return $errors;
    }
    
    /**
     * Mendapatkan informasi lengkap sparepart
     * @return string Informasi sparepart
     */
    public function getInfo() {
        return sprintf(
            "ID: %s | Nama: %s | Merk: %s | Harga: %s | Stok: %d (%s)",
            $this->id,
            $this->nama,
            $this->merk,
            $this->getHargaFormatted(),
            $this->stok,
            $this->getStokStatus()
        );
    }
}
