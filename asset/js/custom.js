// Custom JavaScript untuk Aplikasi Perpustakaan

// Konfirmasi sebelum hapus
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts setelah 5 detik
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        if (!alert.classList.contains('alert-permanent')) {
            setTimeout(function() {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 500);
            }, 5000);
        }
    });
    
    // Konfirmasi hapus dengan sweet alert style
    const deleteLinks = document.querySelectorAll('a[href*="delete.php"]');
    deleteLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                e.preventDefault();
                return false;
            }
        });
    });
    
    // Format tanggal Indonesia
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            // Validasi tanggal tidak boleh lebih dari hari ini untuk beberapa field
            if (this.name === 'tgl_daftar' || this.name === 'tgl_pinjam') {
                const today = new Date().toISOString().split('T')[0];
                if (this.value > today) {
                    alert('Tanggal tidak boleh lebih dari hari ini!');
                    this.value = today;
                }
            }
        });
    });
    
    // Auto-format nomor HP
    const phoneInputs = document.querySelectorAll('input[name="no_hp"]');
    phoneInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    });
    
    // Validasi form sebelum submit
    const forms = document.querySelectorAll('form');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Mohon lengkapi semua field yang wajib diisi!');
                return false;
            }
        });
    });
    
    // Loading state untuk tombol submit (kecuali form login)
    const submitButtons = document.querySelectorAll('button[type="submit"]');
    submitButtons.forEach(function(button) {
        const form = button.closest('form');
        // Skip untuk form login - biarkan redirect normal
        if (form && form.action && form.action.includes('login_process')) {
            return;
        }
        
        form.addEventListener('submit', function(e) {
            if (form.checkValidity()) {
                const originalText = button.innerHTML;
                button.disabled = true;
                button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
                
                // Reset setelah 10 detik jika tidak ada redirect (fallback)
                setTimeout(function() {
                    if (button.disabled) {
                        button.disabled = false;
                        button.innerHTML = originalText;
                    }
                }, 10000);
            }
        });
    });
});

// Fungsi untuk format angka (ribuan)
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Fungsi untuk format rupiah
function formatRupiah(angka) {
    return 'Rp ' + formatNumber(angka) + ',-';
}

// Fungsi untuk validasi email
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Fungsi untuk copy to clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Berhasil disalin!');
    });
}

// Fungsi untuk print page
function printPage() {
    window.print();
}

// Fungsi untuk export table ke CSV (basic)
function exportTableToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    for (let i = 0; i < rows.length; i++) {
        const row = [], cols = rows[i].querySelectorAll('td, th');
        
        for (let j = 0; j < cols.length; j++) {
            row.push(cols[j].innerText);
        }
        
        csv.push(row.join(','));
    }
    
    const csvFile = new Blob([csv.join('\n')], { type: 'text/csv' });
    const downloadLink = document.createElement('a');
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = 'none';
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}

