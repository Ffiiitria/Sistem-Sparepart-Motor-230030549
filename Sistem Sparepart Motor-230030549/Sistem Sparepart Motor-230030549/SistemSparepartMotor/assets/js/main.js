/**
 * =====================================================
 * File: assets/js/main.js
 * Description: Custom JavaScript untuk Sistem Sparepart Motor
 * Author: Sistem Sparepart Motor
 * Version: 1.0
 * =====================================================
 */

// =====================================================
// UTILITY FUNCTIONS
// =====================================================

/**
 * Fungsi untuk format angka ke format Rupiah
 * @param {number} angka Angka yang akan diformat
 * @returns {string} Format Rupiah
 */
function formatRupiah(angka) {
    return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

/**
 * Fungsi untuk menghapus format Rupiah
 * @param {string} rupiah String Rupiah
 * @returns {number} Angka
 */
function unformatRupiah(rupiah) {
    return parseInt(rupiah.replace(/[^0-9]/g, '')) || 0;
}

/**
 * Fungsi untuk menampilkan loading overlay
 */
function showLoading() {
    const loadingOverlay = document.getElementById('loadingOverlay');
    if (loadingOverlay) {
        loadingOverlay.classList.add('show');
    }
}

/**
 * Fungsi untuk menyembunyikan loading overlay
 */
function hideLoading() {
    const loadingOverlay = document.getElementById('loadingOverlay');
    if (loadingOverlay) {
        loadingOverlay.classList.remove('show');
    }
}

/**
 * Fungsi untuk menampilkan toast notification
 * @param {string} message Pesan yang akan ditampilkan
 * @param {string} type Tipe toast (success, error, warning, info)
 */
function showToast(message, type = 'success') {
    // Buat elemen toast
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    // Tambahkan ke container
    let toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toastContainer';
        toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
        toastContainer.style.zIndex = '9999';
        document.body.appendChild(toastContainer);
    }
    
    toastContainer.appendChild(toast);
    
    // Inisialisasi dan tampilkan toast
    const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
    bsToast.show();
    
    // Hapus elemen setelah toast ditutup
    toast.addEventListener('hidden.bs.toast', function() {
        toast.remove();
    });
}

/**
 * Fungsi untuk konfirmasi aksi
 * @param {string} message Pesan konfirmasi
 * @param {function} callback Fungsi yang dipanggil jika user mengkonfirmasi
 */
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

// =====================================================
// VALIDATION FUNCTIONS
// =====================================================

/**
 * Fungsi untuk validasi form sparepart
 * @param {HTMLFormElement} form Element form
 * @returns {boolean} True jika valid
 */
function validateSparepartForm(form) {
    let isValid = true;
    const errors = [];
    
    // Ambil nilai input
    const idSparepart = form.querySelector('[name="id_sparepart"]')?.value.trim();
    const namaSparepart = form.querySelector('[name="nama_sparepart"]')?.value.trim();
    const merk = form.querySelector('[name="merk"]')?.value.trim();
    const harga = form.querySelector('[name="harga"]')?.value;
    const stok = form.querySelector('[name="stok"]')?.value;
    
    // Validasi ID Sparepart
    if (!idSparepart) {
        errors.push('ID Sparepart harus diisi');
        isValid = false;
    } else if (idSparepart.length > 10) {
        errors.push('ID Sparepart maksimal 10 karakter');
        isValid = false;
    }
    
    // Validasi Nama Sparepart
    if (!namaSparepart) {
        errors.push('Nama Sparepart harus diisi');
        isValid = false;
    } else if (namaSparepart.length > 100) {
        errors.push('Nama Sparepart maksimal 100 karakter');
        isValid = false;
    }
    
    // Validasi Merk
    if (!merk) {
        errors.push('Merk harus diisi');
        isValid = false;
    } else if (merk.length > 50) {
        errors.push('Merk maksimal 50 karakter');
        isValid = false;
    }
    
    // Validasi Harga
    if (harga === '' || harga === null) {
        errors.push('Harga harus diisi');
        isValid = false;
    } else if (parseInt(harga) < 0) {
        errors.push('Harga tidak boleh negatif');
        isValid = false;
    }
    
    // Validasi Stok
    if (stok === '' || stok === null) {
        errors.push('Stok harus diisi');
        isValid = false;
    } else if (parseInt(stok) < 0) {
        errors.push('Stok tidak boleh negatif');
        isValid = false;
    }
    
    // Tampilkan error jika ada
    if (!isValid) {
        alert('Validasi Gagal:\n\n' + errors.join('\n'));
    }
    
    return isValid;
}

/**
 * Fungsi untuk validasi input harga (hanya angka)
 * @param {Event} event Event input
 */
function validateHargaInput(event) {
    const value = event.target.value;
    // Hapus karakter non-angka
    event.target.value = value.replace(/[^0-9]/g, '');
}

/**
 * Fungsi untuk validasi input stok (hanya angka)
 * @param {Event} event Event input
 */
function validateStokInput(event) {
    const value = event.target.value;
    // Hapus karakter non-angka
    event.target.value = value.replace(/[^0-9]/g, '');
}

// =====================================================
// DELETE CONFIRMATION
// =====================================================

/**
 * Fungsi untuk konfirmasi hapus sparepart
 * @param {string} id ID sparepart
 * @param {string} nama Nama sparepart
 */
function confirmDelete(id, nama) {
    // Set nilai ke modal
    document.getElementById('deleteId').value = id;
    document.getElementById('deleteNama').textContent = nama;
    
    // Tampilkan modal
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}

/**
 * Fungsi untuk submit form hapus
 */
function submitDelete() {
    const form = document.getElementById('deleteForm');
    if (form) {
        form.submit();
    }
}

// =====================================================
// SEARCH FUNCTIONALITY
// =====================================================

/**
 * Fungsi untuk filter tabel sparepart
 * @param {string} keyword Keyword pencarian
 */
function filterTable(keyword) {
    const table = document.getElementById('sparepartTable');
    if (!table) return;
    
    const rows = table.querySelectorAll('tbody tr');
    const lowerKeyword = keyword.toLowerCase();
    
    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        let found = false;
        
        cells.forEach(cell => {
            if (cell.textContent.toLowerCase().includes(lowerKeyword)) {
                found = true;
            }
        });
        
        row.style.display = found ? '' : 'none';
    });
}

// =====================================================
// EVENT LISTENERS
// =====================================================

document.addEventListener('DOMContentLoaded', function() {
    
    // =====================================================
    // Input Validation
    // =====================================================
    
    // Validasi input harga
    const hargaInputs = document.querySelectorAll('input[name="harga"]');
    hargaInputs.forEach(input => {
        input.addEventListener('input', validateHargaInput);
    });
    
    // Validasi input stok
    const stokInputs = document.querySelectorAll('input[name="stok"]');
    stokInputs.forEach(input => {
        input.addEventListener('input', validateStokInput);
    });
    
    // =====================================================
    // Form Validation
    // =====================================================
    
    const sparepartForms = document.querySelectorAll('.sparepart-form');
    sparepartForms.forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!validateSparepartForm(this)) {
                event.preventDefault();
            }
        });
    });
    
    // =====================================================
    // Search Functionality
    // =====================================================
    
    const searchInput = document.getElementById('tableSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            filterTable(this.value);
        });
    }
    
    // =====================================================
    // Tooltip Initialization
    // =====================================================
    
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipTriggerList.forEach(tooltipTriggerEl => {
        new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // =====================================================
    // Auto-hide Alerts
    // =====================================================
    
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
    
    // =====================================================
    // Number Input Enhancement
    // =====================================================
    
    // Format harga saat blur
    const hargaFormatInputs = document.querySelectorAll('.harga-format');
    hargaFormatInputs.forEach(input => {
        input.addEventListener('blur', function() {
            const value = unformatRupiah(this.value);
            if (value > 0) {
                this.value = formatRupiah(value);
            }
        });
        
        input.addEventListener('focus', function() {
            this.value = unformatRupiah(this.value);
        });
    });
});

// =====================================================
// EXPORT FUNCTIONS
// =====================================================

/**
 * Fungsi untuk export tabel ke CSV
 * @param {string} tableId ID tabel
 * @param {string} filename Nama file
 */
function exportTableToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const rowData = [];
        
        cols.forEach(col => {
            // Hapus HTML tags dan trim
            let data = col.textContent.replace(/(\r\n|\n|\r)/gm, '').trim();
            rowData.push('"' + data + '"');
        });
        
        csv.push(rowData.join(','));
    });
    
    downloadCSV(csv.join('\n'), filename);
}

/**
 * Fungsi untuk download CSV
 * @param {string} csv Content CSV
 * @param {string} filename Nama file
 */
function downloadCSV(csv, filename) {
    const csvFile = new Blob([csv], { type: 'text/csv' });
    const downloadLink = document.createElement('a');
    
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = 'none';
    
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}

// =====================================================
// PRINT FUNCTION
// =====================================================

/**
 * Fungsi untuk print tabel
 * @param {string} tableId ID tabel
 */
function printTable(tableId) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>Data Sparepart</title>
            <style>
                body { font-family: Arial, sans-serif; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
                .no-print { display: none; }
            </style>
        </head>
        <body>
            <h2>Data Sparepart Motor</h2>
            ${table.outerHTML}
        </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.print();
}
