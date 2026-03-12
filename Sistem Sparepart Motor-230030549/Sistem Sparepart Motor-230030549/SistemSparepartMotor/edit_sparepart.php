<?php
/**
 * =====================================================
 * File: edit_sparepart.php
 * Description: Halaman untuk mengedit data sparepart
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

// Ambil ID dari URL
$id = isset($_GET['id']) ? $_GET['id'] : '';

// Jika tidak ada ID, redirect ke index
if (empty($id)) {
    header('Location: index.php?error=ID+sparepart+tidak+ditemukan');
    exit;
}

// Ambil data sparepart
$sparepart = $service->getSparepartById($id);

// Jika data tidak ditemukan, redirect ke index
if (!$sparepart) {
    header('Location: index.php?error=Data+sparepart+tidak+ditemukan');
    exit;
}

// Proses form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $id_sparepart = isset($_POST['id_sparepart']) ? trim($_POST['id_sparepart']) : '';
    $nama_sparepart = isset($_POST['nama_sparepart']) ? trim($_POST['nama_sparepart']) : '';
    $merk = isset($_POST['merk']) ? trim($_POST['merk']) : '';
    $harga = isset($_POST['harga']) ? (int) $_POST['harga'] : 0;
    $stok = isset($_POST['stok']) ? (int) $_POST['stok'] : 0;
    
    // Validasi server-side
    $errors = [];
    
    // Validasi ID
    if (empty($id_sparepart)) {
        $errors[] = "ID Sparepart harus diisi";
    } elseif (strlen($id_sparepart) > 10) {
        $errors[] = "ID Sparepart maksimal 10 karakter";
    }
    
    // Validasi Nama
    if (empty($nama_sparepart)) {
        $errors[] = "Nama Sparepart harus diisi";
    } elseif (strlen($nama_sparepart) > 100) {
        $errors[] = "Nama Sparepart maksimal 100 karakter";
    }
    
    // Validasi Merk
    if (empty($merk)) {
        $errors[] = "Merk harus diisi";
    } elseif (strlen($merk) > 50) {
        $errors[] = "Merk maksimal 50 karakter";
    }
    
    // Validasi Harga
    if ($harga < 0) {
        $errors[] = "Harga tidak boleh negatif";
    }
    
    // Validasi Stok
    if ($stok < 0) {
        $errors[] = "Stok tidak boleh negatif";
    }
    
    // Jika tidak ada error, update data
    if (empty($errors)) {
        // Buat objek Sparepart dengan data baru
        $updatedSparepart = new Sparepart($id_sparepart, $nama_sparepart, $merk, $harga, $stok);
        
        // Update ke database
        if ($service->updateSparepart($updatedSparepart)) {
            $successMessage = "Data sparepart berhasil diupdate!";
            // Refresh data
            $sparepart = $service->getSparepartById($id_sparepart);
        } else {
            $errorMessage = "Gagal mengupdate data sparepart. Silakan coba lagi.";
        }
    } else {
        $errorMessage = implode("<br>", $errors);
    }
}

// Ambil statistik untuk sidebar
$statistik = $service->getStatistik();
$totalSparepart = $statistik['total_sparepart'];
$stokRendah = $statistik['stok_rendah'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sparepart - Sistem Sparepart Motor</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        .form-icon {
            background-color: #f8f9fa;
            border-right: none;
        }
        
        .form-control.with-icon {
            border-left: none;
        }
        
        .form-control.with-icon:focus {
            border-left: none;
            box-shadow: none;
            border-color: #ced4da;
        }
        
        .id-display {
            background-color: #e9ecef;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>
    
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include 'ui/sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Navbar -->
            <?php include 'ui/navbar.php'; ?>
            
            <!-- Content Area -->
            <div class="content-area">
                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1">
                            <i class="fas fa-edit text-primary me-2"></i>Edit Sparepart
                        </h4>
                        <p class="text-muted mb-0">Edit data sparepart motor</p>
                    </div>
                    <a href="index.php" class="btn btn-light">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
                
                <!-- Alert Messages -->
                <?php if ($successMessage): ?>
                    <?php echo showAlert($successMessage, 'success'); ?>
                <?php endif; ?>
                
                <?php if ($errorMessage): ?>
                    <?php echo showAlert($errorMessage, 'danger'); ?>
                <?php endif; ?>
                
                <!-- Form Card -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-box me-2 text-primary"></i>Form Edit Sparepart
                        </h5>
                        <span class="badge bg-primary">
                            <i class="fas fa-fingerprint me-1"></i><?php echo htmlspecialchars($sparepart->getId()); ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <form action="edit_sparepart.php?id=<?php echo urlencode($sparepart->getId()); ?>" method="POST" class="sparepart-form" id="sparepartForm">
                            <div class="row">
                                <!-- ID Sparepart (Read Only) -->
                                <div class="col-md-6 mb-3">
                                    <label for="id_sparepart" class="form-label">
                                        <i class="fas fa-barcode me-1 text-muted"></i>ID Sparepart
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text form-icon">
                                            <i class="fas fa-fingerprint text-primary"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control with-icon id-display" 
                                               id="id_sparepart" 
                                               name="id_sparepart" 
                                               value="<?php echo htmlspecialchars($sparepart->getId()); ?>"
                                               readonly>
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-lock me-1"></i>
                                        ID tidak dapat diubah
                                    </div>
                                </div>
                                
                                <!-- Nama Sparepart -->
                                <div class="col-md-6 mb-3">
                                    <label for="nama_sparepart" class="form-label">
                                        <i class="fas fa-tag me-1 text-muted"></i>Nama Sparepart <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text form-icon">
                                            <i class="fas fa-box text-primary"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control with-icon" 
                                               id="nama_sparepart" 
                                               name="nama_sparepart" 
                                               placeholder="Masukkan nama sparepart"
                                               value="<?php echo htmlspecialchars($sparepart->getNama()); ?>"
                                               maxlength="100"
                                               required>
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Nama lengkap sparepart (maksimal 100 karakter)
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <!-- Merk -->
                                <div class="col-md-4 mb-3">
                                    <label for="merk" class="form-label">
                                        <i class="fas fa-trademark me-1 text-muted"></i>Merk <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text form-icon">
                                            <i class="fas fa-certificate text-primary"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control with-icon" 
                                               id="merk" 
                                               name="merk" 
                                               placeholder="Contoh: Honda"
                                               value="<?php echo htmlspecialchars($sparepart->getMerk()); ?>"
                                               maxlength="50"
                                               required>
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Merk sparepart
                                    </div>
                                </div>
                                
                                <!-- Harga -->
                                <div class="col-md-4 mb-3">
                                    <label for="harga" class="form-label">
                                        <i class="fas fa-money-bill me-1 text-muted"></i>Harga <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text form-icon">
                                            <i class="fas fa-coins text-primary"></i>
                                        </span>
                                        <input type="number" 
                                               class="form-control with-icon" 
                                               id="harga" 
                                               name="harga" 
                                               placeholder="Masukkan harga"
                                               value="<?php echo $sparepart->getHarga(); ?>"
                                               min="0"
                                               required>
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Harga dalam Rupiah
                                    </div>
                                </div>
                                
                                <!-- Stok -->
                                <div class="col-md-4 mb-3">
                                    <label for="stok" class="form-label">
                                        <i class="fas fa-cubes me-1 text-muted"></i>Stok <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text form-icon">
                                            <i class="fas fa-warehouse text-primary"></i>
                                        </span>
                                        <input type="number" 
                                               class="form-control with-icon" 
                                               id="stok" 
                                               name="stok" 
                                               placeholder="Masukkan jumlah stok"
                                               value="<?php echo $sparepart->getStok(); ?>"
                                               min="0"
                                               required>
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Jumlah stok tersedia
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Info Card -->
                            <div class="card bg-light mt-4 mb-4">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-3">
                                        <i class="fas fa-info-circle me-2"></i>Informasi Data
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-sm table-borderless mb-0">
                                                <tr>
                                                    <td width="40%" class="text-muted">Dibuat:</td>
                                                    <td><?php echo $sparepart->getCreatedAt(); ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Diupdate:</td>
                                                    <td><?php echo $sparepart->getUpdatedAt(); ?></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-sm table-borderless mb-0">
                                                <tr>
                                                    <td width="40%" class="text-muted">Nilai Inventori:</td>
                                                    <td class="text-success fw-semibold">
                                                        <?php echo formatRupiah($sparepart->getNilaiInventori()); ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Status Stok:</td>
                                                    <td>
                                                        <?php if ($sparepart->getStok() == 0): ?>
                                                            <span class="badge bg-danger">Habis</span>
                                                        <?php elseif ($sparepart->isStokRendah()): ?>
                                                            <span class="badge bg-warning text-dark">Rendah</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-success">Tersedia</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Buttons -->
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Update Data
                                </button>
                                <button type="reset" class="btn btn-light" onclick="resetForm()">
                                    <i class="fas fa-undo me-2"></i>Reset
                                </button>
                                <a href="index.php" class="btn btn-light">
                                    <i class="fas fa-times me-2"></i>Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
                
            </div><!-- End Content Area -->
        </div><!-- End Main Content -->
    </div><!-- End Wrapper -->
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
    
    <script>
        // Update sidebar stats
        updateSidebarStats(<?php echo $totalSparepart; ?>, <?php echo $stokRendah; ?>);
        
        // Simpan nilai awal untuk reset
        const originalValues = {
            nama: '<?php echo addslashes($sparepart->getNama()); ?>',
            merk: '<?php echo addslashes($sparepart->getMerk()); ?>',
            harga: '<?php echo $sparepart->getHarga(); ?>',
            stok: '<?php echo $sparepart->getStok(); ?>'
        };
        
        // Reset form ke nilai awal
        function resetForm() {
            document.getElementById('nama_sparepart').value = originalValues.nama;
            document.getElementById('merk').value = originalValues.merk;
            document.getElementById('harga').value = originalValues.harga;
            document.getElementById('stok').value = originalValues.stok;
        }
        
        // Form validation
        document.getElementById('sparepartForm').addEventListener('submit', function(e) {
            showLoading();
        });
    </script>
</body>
</html>
