<?php
/**
 * =====================================================
 * File: index.php
 * Description: Halaman Dashboard utama aplikasi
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

// Ambil statistik
$statistik = $service->getStatistik();

// Ambil semua data sparepart
$spareparts = [];
if (isset($_GET['search']) && !empty($_GET['search'])) {
    // Jika ada pencarian
    $spareparts = $service->cariSparepart($_GET['search']);
} elseif (isset($_GET['filter']) && $_GET['filter'] === 'stok_rendah') {
    // Filter stok rendah
    $allSpareparts = $service->getAllSparepart();
    foreach ($allSpareparts as $sp) {
        if ($sp->isStokRendah()) {
            $spareparts[] = $sp;
        }
    }
} else {
    // Tampilkan semua
    $spareparts = $service->getAllSparepart();
}

// Hitung total sparepart untuk sidebar
$totalSparepart = $statistik['total_sparepart'];
$stokRendah = $statistik['stok_rendah'];

// Cek pesan sukses dari session atau URL
$successMessage = isset($_GET['success']) ? $_GET['success'] : '';
$errorMessage = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Sparepart Motor</title>
    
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
                            <i class="fas fa-tachometer-alt text-primary me-2"></i>Dashboard
                        </h4>
                        <p class="text-muted mb-0">Selamat datang di Sistem Manajemen Sparepart Motor</p>
                    </div>
                    <a href="tambah_sparepart.php" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Sparepart
                    </a>
                </div>
                
                <!-- Alert Messages -->
                <?php if ($successMessage): ?>
                    <?php echo showAlert($successMessage, 'success'); ?>
                <?php endif; ?>
                
                <?php if ($errorMessage): ?>
                    <?php echo showAlert($errorMessage, 'danger'); ?>
                <?php endif; ?>
                
                <!-- Statistik Cards -->
                <div class="row g-4 mb-4">
                    <!-- Total Sparepart -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card stat-card h-100 fade-in">
                            <div class="card-body">
                                <div class="stat-icon primary">
                                    <i class="fas fa-boxes"></i>
                                </div>
                                <div class="stat-value text-primary">
                                    <?php echo $statistik['total_sparepart']; ?>
                                </div>
                                <div class="stat-label">Total Sparepart</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Stok Rendah -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card stat-card h-100 fade-in">
                            <div class="card-body">
                                <div class="stat-icon warning">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="stat-value text-warning">
                                    <?php echo $statistik['stok_rendah']; ?>
                                </div>
                                <div class="stat-label">Stok Rendah</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sparepart Termahal -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card stat-card h-100 fade-in">
                            <div class="card-body">
                                <div class="stat-icon success">
                                    <i class="fas fa-gem"></i>
                                </div>
                                <div class="stat-value text-success" style="font-size: 1.2rem;">
                                    <?php 
                                    if ($statistik['sparepart_termahal']) {
                                        echo formatRupiah($statistik['sparepart_termahal']->getHarga());
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </div>
                                <div class="stat-label">
                                    <?php 
                                    if ($statistik['sparepart_termahal']) {
                                        echo htmlspecialchars($statistik['sparepart_termahal']->getNama());
                                    } else {
                                        echo 'Sparepart Termahal';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sparepart Terbaru -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card stat-card h-100 fade-in">
                            <div class="card-body">
                                <div class="stat-icon info">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="stat-value text-info" style="font-size: 1rem;">
                                    <?php 
                                    if ($statistik['sparepart_terbaru']) {
                                        echo htmlspecialchars($statistik['sparepart_terbaru']->getNama());
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </div>
                                <div class="stat-label">Sparepart Terbaru</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Data Sparepart Table -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-list me-2 text-primary"></i>Data Sparepart
                        </h5>
                        <div class="d-flex gap-2">
                            <!-- Search Input -->
                            <div class="input-group" style="width: 250px;">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" 
                                       class="form-control" 
                                       id="tableSearch" 
                                       placeholder="Cari di tabel...">
                            </div>
                            <!-- Export Buttons -->
                            <button class="btn btn-light btn-icon" 
                                    onclick="exportTableToCSV('sparepartTable', 'data_sparepart.csv')"
                                    data-bs-toggle="tooltip" 
                                    title="Export CSV">
                                <i class="fas fa-file-csv text-success"></i>
                            </button>
                            <button class="btn btn-light btn-icon" 
                                    onclick="printTable('sparepartTable')"
                                    data-bs-toggle="tooltip" 
                                    title="Print">
                                <i class="fas fa-print text-primary"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0" id="sparepartTable">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>ID Sparepart</th>
                                        <th>Nama Sparepart</th>
                                        <th>Merk</th>
                                        <th class="text-end">Harga</th>
                                        <th class="text-center">Stok</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($spareparts) > 0): ?>
                                        <?php $no = 1; foreach ($spareparts as $sparepart): ?>
                                            <tr>
                                                <td class="text-center"><?php echo $no++; ?></td>
                                                <td>
                                                    <span class="fw-semibold">
                                                        <?php echo htmlspecialchars($sparepart->getId()); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo htmlspecialchars($sparepart->getNama()); ?></td>
                                                <td>
                                                    <span class="badge bg-light text-dark">
                                                        <?php echo htmlspecialchars($sparepart->getMerk()); ?>
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <span class="price">
                                                        <?php echo $sparepart->getHargaFormatted(); ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge badge-stock <?php echo $sparepart->getStokBadgeClass(); ?>">
                                                        <?php echo $sparepart->getStok(); ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <?php if ($sparepart->getStok() == 0): ?>
                                                        <span class="badge bg-danger">Habis</span>
                                                    <?php elseif ($sparepart->isStokRendah()): ?>
                                                        <span class="badge bg-warning text-dark">Rendah</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-success">Tersedia</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <a href="edit_sparepart.php?id=<?php echo urlencode($sparepart->getId()); ?>" 
                                                       class="btn btn-sm btn-primary btn-icon me-1"
                                                       data-bs-toggle="tooltip" 
                                                       title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" 
                                                            class="btn btn-sm btn-danger btn-icon"
                                                            onclick="confirmDelete('<?php echo htmlspecialchars($sparepart->getId()); ?>', '<?php echo htmlspecialchars($sparepart->getNama()); ?>')"
                                                            data-bs-toggle="tooltip" 
                                                            title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center py-5">
                                                <div class="empty-state">
                                                    <div class="empty-state-icon">
                                                        <i class="fas fa-box-open"></i>
                                                    </div>
                                                    <div class="empty-state-title">Tidak ada data</div>
                                                    <div class="empty-state-text">
                                                        <?php if (isset($_GET['search'])): ?>
                                                            Tidak ditemukan sparepart dengan kata kunci "<?php echo htmlspecialchars($_GET['search']); ?>"
                                                        <?php else: ?>
                                                            Belum ada data sparepart. Silakan tambah data baru.
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">
                                Menampilkan <strong><?php echo count($spareparts); ?></strong> data
                            </span>
                            <?php if (isset($_GET['search']) || isset($_GET['filter'])): ?>
                                <a href="index.php" class="btn btn-sm btn-light">
                                    <i class="fas fa-times me-1"></i>Hapus Filter
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Total Nilai Inventori -->
                <div class="card mt-4">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Nilai Inventori</h6>
                            <h4 class="fw-bold text-success mb-0">
                                <?php echo formatRupiah($statistik['total_nilai_inventori']); ?>
                            </h4>
                        </div>
                        <div class="stat-icon success" style="margin-bottom: 0;">
                            <i class="fas fa-coins"></i>
                        </div>
                    </div>
                </div>
                
            </div><!-- End Content Area -->
        </div><!-- End Main Content -->
    </div><!-- End Wrapper -->
    
    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">
                        Apakah Anda yakin ingin menghapus sparepart 
                        <strong id="deleteNama"></strong>?
                    </p>
                    <p class="text-muted small mt-2 mb-0">
                        <i class="fas fa-info-circle me-1"></i>
                        Data yang dihapus tidak dapat dikembalikan.
                    </p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Batal
                    </button>
                    <form id="deleteForm" action="hapus_sparepart.php" method="POST" class="d-inline">
                        <input type="hidden" name="id_sparepart" id="deleteId">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
    
    <script>
        // Update sidebar stats
        updateSidebarStats(<?php echo $totalSparepart; ?>, <?php echo $stokRendah; ?>);
    </script>
</body>
</html>
