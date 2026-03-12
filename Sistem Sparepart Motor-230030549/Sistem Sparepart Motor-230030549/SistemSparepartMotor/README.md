# Sistem Manajemen Sparepart Motor

Aplikasi web untuk mengelola data sparepart motor pada bengkel. Dibangun dengan PHP Native, MySQL, Bootstrap 5, dan konsep OOP.

## Fitur Utama

- ✅ **Dashboard** dengan statistik lengkap
- ✅ **Tambah Sparepart** dengan validasi
- ✅ **Edit Sparepart** dengan data real-time
- ✅ **Hapus Sparepart** dengan konfirmasi modal
- ✅ **Pencarian Sparepart** berdasarkan keyword
- ✅ **Filter Stok Rendah** (kurang dari 10)
- ✅ **Export CSV** dan **Print** data
- ✅ **Responsive Design** untuk mobile dan desktop

## Teknologi yang Digunakan

- **PHP Native** (versi 7.4+)
- **MySQL Database**
- **HTML5 & CSS3**
- **JavaScript**
- **Bootstrap 5**
- **FontAwesome 6**
- **Google Fonts (Poppins)**

## Konsep OOP yang Diterapkan

- ✅ **Interface** (`ProdukInterface`, `SparepartServiceInterface`)
- ✅ **Inheritance** (class `Sparepart` extends `Produk`)
- ✅ **Encapsulation** (private properties, public methods)
- ✅ **Polymorphism** (method overriding)
- ✅ **Singleton Pattern** (koneksi database)

## Struktur Folder

```
/SistemSparepartMotor
│
├── index.php                 # Halaman Dashboard
├── tambah_sparepart.php      # Halaman Tambah Sparepart
├── edit_sparepart.php        # Halaman Edit Sparepart
├── hapus_sparepart.php       # Proses Hapus Sparepart
├── koneksi.php               # Koneksi Database
│
├── models/
│   └── Sparepart.php         # Class Model Sparepart (OOP)
│
├── services/
│   └── SparepartService.php  # Class Service CRUD (OOP)
│
├── database/
│   └── sparepart.sql         # File SQL Database
│
├── ui/
│   ├── navbar.php            # Komponen Navbar
│   └── sidebar.php           # Komponen Sidebar
│
└── assets/
    ├── css/
    │   └── style.css         # Custom CSS
    ├── js/
    │   └── main.js           # Custom JavaScript
    └── images/               # Folder gambar
```

## Cara Instalasi

### 1. Persyaratan

- XAMPP (PHP 7.4+)
- Web Browser (Chrome, Firefox, Edge)
- Text Editor (VS Code, Sublime, dll)

### 2. Langkah Instalasi

1. **Download/Clone** project ini ke folder `htdocs` XAMPP:
   ```
   C:\xampp\htdocs\SistemSparepartMotor
   ```

2. **Import Database**:
   - Buka phpMyAdmin (http://localhost/phpmyadmin)
   - Buat database baru: `db_sparepart_motor`
   - Import file `database/sparepart.sql`

3. **Konfigurasi Koneksi** (jika diperlukan):
   - Buka file `koneksi.php`
   - Sesuaikan konfigurasi database:
     ```php
     private $host = "localhost";
     private $username = "root";
     private $password = "";      // kosong untuk XAMPP default
     private $database = "db_sparepart_motor";
     ```

4. **Jalankan Aplikasi**:
   - Buka browser
   - Akses: `http://localhost/SistemSparepartMotor`

## Struktur Database

```sql
CREATE TABLE sparepart (
    id_sparepart VARCHAR(10) PRIMARY KEY,
    nama_sparepart VARCHAR(100),
    merk VARCHAR(50),
    harga INT,
    stok INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## Fitur Validasi

### Server-Side (PHP)
- ✅ ID Sparepart wajib diisi & unik
- ✅ Nama Sparepart wajib diisi (max 100 karakter)
- ✅ Merk wajib diisi (max 50 karakter)
- ✅ Harga tidak boleh negatif
- ✅ Stok tidak boleh negatif

### Client-Side (JavaScript)
- ✅ Validasi form sebelum submit
- ✅ Input harga hanya menerima angka
- ✅ Input stok hanya menerima angka
- ✅ Preview data real-time

## Statistik Dashboard

- **Total Sparepart**: Jumlah seluruh sparepart
- **Stok Rendah**: Sparepart dengan stok < 10
- **Sparepart Termahal**: Sparepart dengan harga tertinggi
- **Sparepart Terbaru**: Sparepart yang terakhir ditambahkan
- **Total Nilai Inventori**: Total harga × stok

## Screenshot

### Dashboard
- Statistik cards dengan icon
- Tabel data sparepart
- Badge status stok
- Tombol aksi (Edit, Hapus)

### Form Tambah/Edit
- Input dengan icon
- Preview data
- Validasi real-time
- Tombol Simpan, Reset, Batal

## Catatan Penting

1. **Keamanan**:
   - Menggunakan Prepared Statements untuk mencegah SQL Injection
   - Escape string untuk input user
   - Validasi server-side dan client-side

2. **Performance**:
   - Singleton pattern untuk koneksi database
   - Lazy loading untuk data

3. **UX/UI**:
   - Loading animation
   - Toast notifications
   - Modal confirmation
   - Responsive design

## Troubleshooting

### Error: "Koneksi database gagal"
- Pastikan XAMPP MySQL sudah running
- Cek konfigurasi di `koneksi.php`
- Pastikan database `db_sparepart_motor` sudah dibuat

### Error: "Data tidak tampil"
- Pastikan tabel `sparepart` sudah ada
- Cek apakah ada data di tabel
- Lihat error log di browser console

### Error: "Tidak bisa tambah/edit data"
- Pastikan semua field wajib diisi
- Cek validasi input
- Lihat pesan error yang muncul

## Pengembangan Selanjutnya

Fitur yang bisa ditambahkan:
- 🔲 Autentikasi user (login/logout)
- 🔲 Manajemen user (admin, kasir)
- 🔲 Laporan PDF/Excel
- 🔲 Grafik statistik
- 🔲 Manajemen supplier
- 🔲 Transaksi penjualan
- 🔲 Riwayat perubahan stok

## Lisensi

Free to use for educational purposes.

## Kontak

Jika ada pertanyaan atau saran, silakan hubungi developer.

---

**Dibuat dengan ❤️ menggunakan PHP Native & Bootstrap 5**
