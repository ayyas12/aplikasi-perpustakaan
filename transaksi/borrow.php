<?php 
include "../includes/header.php"; 
require "../config/db.php";
require "../config/session.php";
$db = new db();

// Jika mahasiswa, otomatis pakai id_anggota mereka
if (isMahasiswa()) {
    $id_anggota = (int)$_SESSION['id_anggota'] ?? 0;

    if (!$id_anggota) {
        // Ambil dari database jika belum ada di session
        $q_user = $db->conn->query("
            SELECT id_anggota 
            FROM tbl_user 
            WHERE username = '" . $db->esc($_SESSION['username']) . "' 
            LIMIT 1
        ");
        if ($q_user->num_rows > 0) {
            $user_data = $q_user->fetch_assoc();
            $id_anggota = (int)$user_data['id_anggota'];
        }
    }

    if (!$id_anggota) {
        echo "<div class='alert alert-warning'>
                Akun Anda belum terhubung dengan data anggota.
              </div>";
        echo "<a href='../index.php' class='btn btn-secondary'>Kembali</a>";
        include "../includes/footer.php";
        exit;
    }
} else {
    requireAdminOrPetugas();
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Peminjaman Buku</h3>
    <a href="list.php" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="process_borrow.php" method="post">

            <!-- Anggota -->
            <?php if (isMahasiswa()): ?>
                <input type="hidden" name="id_anggota" value="<?= $id_anggota ?>">
                <div class="alert alert-info">
                    <strong>Anggota:</strong> <?= htmlspecialchars($_SESSION['nama']) ?>
                </div>
            <?php else: ?>
                <div class="mb-3">
                    <label class="form-label">Anggota <span class="text-danger">*</span></label>
                    <select name="id_anggota" class="form-control" required>
                        <option value="">-- Pilih Anggota --</option>
                        <?php
                        $q = $db->conn->query("SELECT * FROM tbl_anggota ORDER BY nama");
                        while($r = $q->fetch_assoc()):
                        ?>
                            <option value="<?= $r['id_anggota'] ?>">
                                <?= htmlspecialchars($r['nama']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            <?php endif; ?>

            <!-- Buku (bisa diketik) -->
            <div class="mb-3">
                <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                
                <input 
                    type="text" 
                    class="form-control" 
                    list="listBuku"
                    id="judulBuku" 
                    placeholder="Ketik judul buku..."
                    required
                >

                <datalist id="listBuku">
                    <?php
                    $q = $db->conn->query("SELECT * FROM tbl_buku WHERE tersedia > 0 ORDER BY judul");
                    while($r = $q->fetch_assoc()):
                    ?>
                        <option 
                            value="<?= htmlspecialchars($r['judul']) ?>" 
                            data-id="<?= $r['id_buku'] ?>"
                        >
                            (Stok: <?= $r['tersedia'] ?>)
                        </option>
                    <?php endwhile; ?>
                </datalist>

                <!-- Hidden ID buku -->
                <input type="hidden" name="id_buku[]" id="idBukuHidden" required>
            </div>

            <!-- Tanggal Pinjam -->
            <div class="mb-3">
                <label class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                <input type="date" name="tgl_pinjam" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>

            <!-- Tanggal Kembali -->
            <div class="mb-3">
                <label class="form-label">Tanggal Kembali (Estimasi)</label>
                <input type="date" name="tgl_kembali" class="form-control" value="<?= date('Y-m-d', strtotime('+7 days')) ?>">
                <small class="text-muted">Default: 7 hari dari tanggal pinjam</small>
            </div>

            <!-- Tombol -->
            <button type="submit" class="btn btn-primary">Pinjam Buku</button>
            <a href="list.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
document.getElementById('judulBuku').addEventListener('input', function () {
    const input = this.value.trim();
    const options = document.querySelectorAll('#listBuku option');
    let idBuku = '';

    options.forEach(option => {
        if (option.value === input) {
            idBuku = option.dataset.id;
        }
    });

    document.getElementById('idBukuHidden').value = idBuku;
});
</script>

<?php include "../includes/footer.php"; ?>
