<?php
/**
 * =====================================================
 * File: hapus_sparepart.php
 * Description: Halaman untuk menghapus data sparepart
 * Author: Sistem Sparepart Motor
 * Version: 1.0
 * =====================================================
 */

// Include file yang diperlukan
require_once 'koneksi.php';
require_once 'models/Sparepart.php';
require_once 'services/SparepartService.php';

// Inisialisasi service
$service = new SparepartService();

// Variabel untuk menyimpan pesan
$successMessage = '';
$errorMessage = '';

// Proses penghapusan data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil ID dari form
    $id_sparepart = isset($_POST['id_sparepart']) ? trim($_POST['id_sparepart']) : '';
    
    // Validasi ID
    if (empty($id_sparepart)) {
        header('Location: index.php?error=ID+sparepart+tidak+valid');
        exit;
    }
    
    // Cek apakah data exists
    $sparepart = $service->getSparepartById($id_sparepart);
    
    if (!$sparepart) {
        header('Location: index.php?error=Data+sparepart+tidak+ditemukan');
        exit;
    }
    
    // Hapus data
    if ($service->hapusSparepart($id_sparepart)) {
        // Redirect dengan pesan sukses
        header('Location: index.php?success=Data+sparepart+berhasil+dihapus');
        exit;
    } else {
        // Redirect dengan pesan error
        header('Location: index.php?error=Gagal+menghapus+data+sparepart');
        exit;
    }
} else {
    // Jika akses langsung tanpa POST, redirect ke index
    header('Location: index.php');
    exit;
}
