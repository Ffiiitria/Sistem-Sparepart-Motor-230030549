<?php
/**
 * =====================================================
 * File: ui/sidebar.php
 * Description: Komponen Sidebar untuk aplikasi
 * Author: Sistem Sparepart Motor
 * Version: 1.0
 * =====================================================
 */

// Dapatkan halaman aktif untuk styling menu
$currentPage = basename($_SERVER['PHP_SELF'], '.php');

/**
 * Fungsi untuk mengecek apakah menu aktif
 * @param string $page Nama halaman
 * @param string $current Halaman aktif saat ini
 * @return string Class 'active' jika halaman sesuai
 */
function isActive($page, $current) {
    if ($page === $current) {
        return 'active';
    }
    // Cek untuk halaman terkait
    if ($page === 'index' && ($current === 'index' || $current === '')) {
        return 'active';
    }
    return '';
}
?>

<!-- Sidebar Overlay (Mobile) -->
<div class="sidebar-overlay d-lg-none" id="sidebarOverlay"></div>

<!-- Sidebar -->
<aside class="sidebar bg-white shadow-sm" id="sidebar">
    <!-- Sidebar Header -->
    <div class="sidebar-header d-flex align-items-center justify-content-between p-3 border-bottom">
        <div class="d-flex align-items-center">
            <div class="sidebar-brand-icon me-2">
                <i class="fas fa-motorcycle fa-lg text-primary"></i>
            </div>
            <span class="sidebar-brand-text fw-bold text-primary">SPAREPART</span>
        </div>
        <button class="btn btn-link text-muted d-lg-none p-0" id="sidebarClose">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <!-- Sidebar Menu -->
    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <!-- Section Label -->
            <li class="nav-item">
                <span class="nav-section-label">MENU UTAMA</span>
            </li>
            
            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link <?php echo isActive('index', $currentPage); ?>" href="index.php">
                    <span class="nav-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </span>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            
            <!-- Data Sparepart -->
            <li class="nav-item">
                <a class="nav-link <?php echo isActive('index', $currentPage); ?>" href="index.php">
                    <span class="nav-icon">
                        <i class="fas fa-boxes"></i>
                    </span>
                    <span class="nav-text">Data Sparepart</span>
                    <span class="badge bg-primary rounded-pill ms-auto" id="sidebarTotalSparepart">0</span>
                </a>
            </li>
            
            <!-- Tambah Sparepart -->
            <li class="nav-item">
                <a class="nav-link <?php echo isActive('tambah_sparepart', $currentPage); ?>" href="tambah_sparepart.php">
                    <span class="nav-icon">
                        <i class="fas fa-plus-circle"></i>
                    </span>
                    <span class="nav-text">Tambah Sparepart</span>
                </a>
            </li>
            
            <!-- Divider -->
            <li class="nav-item">
                <hr class="nav-divider">
            </li>
            
            <!-- Section Label -->
            <li class="nav-item">
                <span class="nav-section-label">LAPORAN</span>
            </li>
            
            <!-- Laporan -->
            <li class="nav-item">
                <a class="nav-link" href="#" onclick="showComingSoon()">
                    <span class="nav-icon">
                        <i class="fas fa-file-alt"></i>
                    </span>
                    <span class="nav-text">Laporan</span>
                </a>
            </li>
            
            <!-- Stok Rendah -->
            <li class="nav-item">
                <a class="nav-link" href="index.php?filter=stok_rendah">
                    <span class="nav-icon">
                        <i class="fas fa-exclamation-triangle text-warning"></i>
                    </span>
                    <span class="nav-text">Stok Rendah</span>
                    <span class="badge bg-warning text-dark rounded-pill ms-auto" id="sidebarStokRendah">0</span>
                </a>
            </li>
            
            <!-- Divider -->
            <li class="nav-item">
                <hr class="nav-divider">
            </li>
            
            <!-- Section Label -->
            <li class="nav-item">
                <span class="nav-section-label">SISTEM</span>
            </li>
            
            <!-- Logout -->
            <li class="nav-item">
                <a class="nav-link text-danger" href="#" onclick="confirmLogout()">
                    <span class="nav-icon">
                        <i class="fas fa-sign-out-alt"></i>
                    </span>
                    <span class="nav-text">Logout</span>
                </a>
            </li>
        </ul>
    </nav>
    
    <!-- Sidebar Footer -->
    <div class="sidebar-footer p-3 border-top">
        <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-primary fa-lg"></i>
            </div>
            <div class="flex-grow-1 ms-2">
                <small class="text-muted d-block">Versi 1.0</small>
                <small class="text-muted">&copy; 2024 Sistem Sparepart</small>
            </div>
        </div>
    </div>
</aside>

<script>
/**
 * Fungsi untuk menampilkan pesan fitur coming soon
 */
function showComingSoon() {
    alert('Fitur ini akan segera hadir!');
}

/**
 * Toggle sidebar pada mobile
 */
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarClose = document.getElementById('sidebarClose');
    
    // Buka sidebar
    sidebarToggle?.addEventListener('click', function() {
        sidebar.classList.add('show');
        sidebarOverlay.classList.add('show');
        document.body.style.overflow = 'hidden';
    });
    
    // Tutup sidebar
    function closeSidebar() {
        sidebar.classList.remove('show');
        sidebarOverlay.classList.remove('show');
        document.body.style.overflow = '';
    }
    
    sidebarClose?.addEventListener('click', closeSidebar);
    sidebarOverlay?.addEventListener('click', closeSidebar);
    
    // Tutup sidebar saat klik link di mobile
    const navLinks = sidebar?.querySelectorAll('.nav-link');
    navLinks?.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth < 992) {
                closeSidebar();
            }
        });
    });
});

/**
 * Update badge statistik di sidebar
 * @param {number} total Total sparepart
 * @param {number} stokRendah Jumlah stok rendah
 */
function updateSidebarStats(total, stokRendah) {
    const totalEl = document.getElementById('sidebarTotalSparepart');
    const stokRendahEl = document.getElementById('sidebarStokRendah');
    
    if (totalEl) totalEl.textContent = total;
    if (stokRendahEl) stokRendahEl.textContent = stokRendah;
}
</script>
