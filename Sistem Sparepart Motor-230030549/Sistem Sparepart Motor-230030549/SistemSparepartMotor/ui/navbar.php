<?php
/**
 * =====================================================
 * File: ui/navbar.php
 * Description: Komponen Navbar untuk aplikasi
 * Author: Sistem Sparepart Motor
 * Version: 1.0
 * =====================================================
 */

// Dapatkan halaman aktif untuk styling
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container-fluid">
        <!-- Toggle Sidebar Button (Mobile) -->
        <button class="btn btn-link text-primary d-lg-none me-2" id="sidebarToggle" type="button">
            <i class="fas fa-bars fa-lg"></i>
        </button>
        
        <!-- Brand/Title -->
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <div class="brand-icon me-2">
                <i class="fas fa-motorcycle"></i>
            </div>
            <span class="brand-text">Sistem Sparepart Motor</span>
        </a>
        
        <!-- Toggle Navbar Button (Mobile) -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <i class="fas fa-ellipsis-v text-primary"></i>
        </button>
        
        <!-- Navbar Content -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <div class="ms-auto d-flex align-items-center">
                <!-- Search Bar -->
                <form class="d-none d-md-flex me-3" action="index.php" method="GET">
                    <div class="input-group search-box">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" 
                               class="form-control bg-light border-start-0" 
                               name="search" 
                               placeholder="Cari sparepart..." 
                               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    </div>
                </form>
                
                <!-- Divider -->
                <div class="d-none d-md-block border-start mx-2" style="height: 30px;"></div>
                
                <!-- User Profile Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-link text-decoration-none dropdown-toggle d-flex align-items-center" 
                            type="button" 
                            id="userDropdown" 
                            data-bs-toggle="dropdown" 
                            aria-expanded="false">
                        <div class="user-avatar me-2">
                            <i class="fas fa-user-circle fa-2x text-primary"></i>
                        </div>
                        <div class="d-none d-md-block text-start">
                            <div class="fw-semibold text-dark small">Administrator</div>
                            <div class="text-muted smaller">Admin</div>
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="userDropdown">
                        <li>
                            <h6 class="dropdown-header">
                                <i class="fas fa-user me-2"></i>Profil Pengguna
                            </h6>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-cog me-2 text-muted"></i>Pengaturan
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-key me-2 text-muted"></i>Ubah Password
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="#" onclick="confirmLogout()">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Search (Visible only on mobile) -->
<div class="d-md-none bg-white border-bottom p-2">
    <form action="index.php" method="GET">
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0">
                <i class="fas fa-search text-muted"></i>
            </span>
            <input type="text" 
                   class="form-control bg-light border-start-0" 
                   name="search" 
                   placeholder="Cari sparepart..."
                   value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        </div>
    </form>
</div>

<!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <i class="fas fa-sign-out-alt text-danger me-2"></i>Konfirmasi Logout
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Apakah Anda yakin ingin keluar dari aplikasi?</p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" onclick="logout()">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </button>
            </div>
        </div>
    </div>
</div>

<script>
/**
 * Fungsi untuk menampilkan modal konfirmasi logout
 */
function confirmLogout() {
    var logoutModal = new bootstrap.Modal(document.getElementById('logoutModal'));
    logoutModal.show();
}

/**
 * Fungsi untuk logout
 */
function logout() {
    // Di sini bisa ditambahkan logic logout sesungguhnya
    alert('Anda telah logout dari sistem');
    window.location.href = 'index.php';
}

/**
 * Toggle sidebar pada mobile
 */
document.getElementById('sidebarToggle')?.addEventListener('click', function() {
    document.querySelector('.sidebar').classList.toggle('show');
});
</script>
