<?php
/**
 * =====================================================
 * File: tambah_sparepart.php
 * Description: Halaman untuk menambah data sparepart baru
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

// Generate ID otomatis
$autoId = $service->generateAutoId();

// Variabel untuk menyimpan pesan
$successMessage = '';
$errorMessage = '';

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
    } elseif ($service->isIdExists($id_sparepart)) {
        $errors[] = "ID Sparepart sudah digunakan";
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
    
    // Jika tidak ada error, simpan data
    if (empty($errors)) {
        // Buat objek Sparepart
        $sparepart = new Sparepart($id_sparepart, $nama_sparepart, $merk, $harga, $stok);
        
        // Simpan ke database
        if ($service->tambahSparepart($sparepart)) {
            $successMessage = "Data sparepart berhasil ditambahkan!";
            // Reset form
            $id_sparepart = '';
            $nama_sparepart = '';
            $merk = '';
            $harga = 0;
            $stok = 0;
            // Generate ID baru
            $autoId = $service->generateAutoId();
        } else {
            $errorMessage = "Gagal menambahkan data sparepart. Silakan coba lagi.";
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
    <title>Tambah Sparepart - Sistem Sparepart Motor</title>
    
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
                            <i class="fas fa-plus-circle text-primary me-2"></i>Tambah Sparepart
                        </h4>
                        <p class="text-muted mb-0">Tambah data sparepart motor baru</p>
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
                    <div class="card-header">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-box me-2 text-primary"></i>Form Data Sparepart
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="tambah_sparepart.php" method="POST" class="sparepart-form" id="sparepartForm">
                            <div class="row">
                                <!-- ID Sparepart -->
                                <div class="col-md-6 mb-3">
                                    <label for="id_sparepart" class="form-label">
                                        <i class="fas fa-barcode me-1 text-muted"></i>ID Sparepart <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text form-icon">
                                            <i class="fas fa-fingerprint text-primary"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control with-icon" 
                                               id="id_sparepart" 
                                               name="id_sparepart" 
                                               placeholder="Contoh: SP001"
                                               value="<?php echo isset($_POST['id_sparepart']) ? htmlspecialchars($_POST['id_sparepart']) : $autoId; ?>"
                                               maxlength="10"
                                               required>
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        ID unik untuk sparepart (maksimal 10 karakter)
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
                                               value="<?php echo isset($_POST['nama_sparepart']) ? htmlspecialchars($_POST['nama_sparepart']) : ''; ?>"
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
                                               value="<?php echo isset($_POST['merk']) ? htmlspecialchars($_POST['merk']) : ''; ?>"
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
                                               value="<?php echo isset($_POST['harga']) ? (int)$_POST['harga'] : ''; ?>"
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
                                               value="<?php echo isset($_POST['stok']) ? (int)$_POST['stok'] : ''; ?>"
                                               min="0"
                                               required>
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Jumlah stok tersedia
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Preview Card -->
                            <div class="card bg-light mt-4 mb-4">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-3">
                                        <i class="fas fa-eye me-2"></i>Preview Data
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-sm table-borderless mb-0">
                                                <tr>
                                                    <td width="40%" class="text-muted">ID:</td>
                                                    <td id="previewId" class="fw-semibold">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Nama:</td>
                                                    <td id="previewNama">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Merk:</td>
                                                    <td id="previewMerk">-</td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-sm table-borderless mb-0">
                                                <tr>
                                                    <td width="40%" class="text-muted">Harga:</td>
                                                    <td id="previewHarga" class="text-success fw-semibold">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Stok:</td>
                                                    <td id="previewStok">-</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Status:</td>
                                                    <td id="previewStatus">
                                                        <span class="badge bg-secondary">-</span>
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
                                    <i class="fas fa-save me-2"></i>Simpan Data
                                </button>
                                <button type="reset" class="btn btn-light" onclick="resetPreview()">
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
        
        // Preview functionality
        const idInput = document.getElementById('id_sparepart');
        const namaInput = document.getElementById('nama_sparepart');
        const merkInput = document.getElementById('merk');
        const hargaInput = document.getElementById('harga');
        const stokInput = document.getElementById('stok');
        
        const previewId = document.getElementById('previewId');
        const previewNama = document.getElementById('previewNama');
        const previewMerk = document.getElementById('previewMerk');
        const previewHarga = document.getElementById('previewHarga');
        const previewStok = document.getElementById('previewStok');
        const previewStatus = document.getElementById('previewStatus');
        
        function updatePreview() {
            previewId.textContent = idInput.value || '-';
            previewNama.textContent = namaInput.value || '-';
            previewMerk.textContent = merkInput.value || '-';
            previewHarga.textContent = hargaInput.value ? formatRupiah(hargaInput.value) : '-';
            previewStok.textContent = stokInput.value || '-';
            
            // Update status badge
            const stok = parseInt(stokInput.value) || 0;
            if (stok === 0) {
                previewStatus.innerHTML = '<span class="badge bg-danger">Habis</span>';
            } else if (stok < 10) {
                previewStatus.innerHTML = '<span class="badge bg-warning text-dark">Rendah</span>';
            } else {
                previewStatus.innerHTML = '<span class="badge bg-success">Tersedia</span>';
            }
        }
        
        function resetPreview() {
            previewId.textContent = '-';
            previewNama.textContent = '-';
            previewMerk.textContent = '-';
            previewHarga.textContent = '-';
            previewStok.textContent = '-';
            previewStatus.innerHTML = '<span class="badge bg-secondary">-</span>';
        }
        
        // Add event listeners
        [idInput, namaInput, merkInput, hargaInput, stokInput].forEach(input => {
            input.addEventListener('input', updatePreview);
        });
        
        // Initial preview update
        updatePreview();
        
        // Form validation
        document.getElementById('sparepartForm').addEventListener('submit', function(e) {
            showLoading();
        });
    </script>
</body>
</html>
