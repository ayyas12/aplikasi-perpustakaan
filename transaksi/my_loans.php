<?php 
include "../includes/header.php"; 
require "../config/db.php";
require "../config/session.php";
$db = new db();

// Hanya mahasiswa yang bisa akses
requireMahasiswa();

// Ambil id_anggota dari session atau database
$id_anggota = null;
if (isset($_SESSION['id_anggota']) && $_SESSION['id_anggota']) {
    $id_anggota = (int)$_SESSION['id_anggota'];
} else {
    // Coba ambil dari database
    $username = $_SESSION['username'] ?? '';
    if ($username) {
        $q_user = $db->conn->query("SELECT id_anggota FROM tbl_user WHERE username = '" . $db->esc($username) . "' LIMIT 1");
        if ($q_user->num_rows > 0) {
            $user_data = $q_user->fetch_assoc();
            $id_anggota = $user_data['id_anggota'] ? (int)$user_data['id_anggota'] : null;
        }
    }
}

if (!$id_anggota) {
    echo "<div class='alert alert-warning'>Akun Anda belum terhubung dengan data anggota.</div>";
    echo "<a href='../index.php' class='btn btn-secondary'>Kembali</a>";
    include "../includes/footer.php";
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>📋 Peminjaman Saya</h3>
    <a href="../index.php" class="btn btn-secondary">Kembali</a>
</div>

<p class="text-muted">Halaman ini menampilkan semua riwayat peminjaman buku Anda.</p>

<?php
// Ambil data peminjaman mahasiswa
$q = $db->conn->query("
    SELECT 
        p.*,
        a.nama AS nama_anggota,
        COUNT(pd.id_detail) AS jumlah_buku
    FROM tbl_peminjaman p
    LEFT JOIN tbl_anggota a ON p.id_anggota = a.id_anggota
    LEFT JOIN tbl_peminjaman_detail pd ON p.id_peminjaman = pd.id_peminjaman
    WHERE p.id_anggota = $id_anggota
    GROUP BY p.id_peminjaman
    ORDER BY p.created_at DESC
");

if ($q->num_rows > 0):
?>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th width="50">No</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Jumlah Buku</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
        <tbody>
            <?php 
            $no = 1;
            while($r = $q->fetch_assoc()): 
                $status_class = [
                    'dipinjam' => 'warning',
                    'selesai' => 'success',
                    'terlambat' => 'danger'
                ];
                $status_text = [
                    'dipinjam' => 'Dipinjam',
                    'selesai' => 'Selesai',
                    'terlambat' => 'Terlambat'
                ];
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= date('d/m/Y', strtotime($r['tgl_pinjam'])) ?></td>
                <td><?= $r['tgl_kembali'] ? date('d/m/Y', strtotime($r['tgl_kembali'])) : '-' ?></td>
                <td><?= $r['jumlah_buku'] ?> buku</td>
                <td>
                    <span class="badge bg-<?= $status_class[$r['status']] ?>">
                        <?= $status_text[$r['status']] ?>
                    </span>
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?= $r['id_peminjaman'] ?>">
                        Lihat Detail
                    </button>
                </td>
            </tr>
            
            <!-- Modal Detail -->
            <div class="modal fade" id="detailModal<?= $r['id_peminjaman'] ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Detail Peminjaman #<?= $r['id_peminjaman'] ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <?php
                            // Ambil detail buku yang dipinjam
                            $q_detail = $db->conn->query("
                                SELECT pd.*, b.judul, b.isbn
                                FROM tbl_peminjaman_detail pd
                                JOIN tbl_buku b ON pd.id_buku = b.id_buku
                                WHERE pd.id_peminjaman = {$r['id_peminjaman']}
                            ");
                            ?>
                            <p><strong>Tanggal Pinjam:</strong> <?= date('d/m/Y', strtotime($r['tgl_pinjam'])) ?></p>
                            <p><strong>Tanggal Kembali:</strong> <?= $r['tgl_kembali'] ? date('d/m/Y', strtotime($r['tgl_kembali'])) : 'Belum dikembalikan' ?></p>
                            <p><strong>Status:</strong> 
                                <span class="badge bg-<?= $status_class[$r['status']] ?>">
                                    <?= $status_text[$r['status']] ?>
                                </span>
                            </p>
                            <hr>
                            <h6>Buku yang Dipinjam:</h6>
                            <ul>
                                <?php while($d = $q_detail->fetch_assoc()): ?>
                                <li>
                                    <strong><?= htmlspecialchars($d['judul']) ?></strong>
                                    <?php if($d['isbn']): ?>
                                        <br><small>ISBN: <?= $d['isbn'] ?></small>
                                    <?php endif; ?>
                                    <br><small>Qty: <?= $d['qty'] ?></small>
                                    <?php if($d['tgl_pengembalian']): ?>
                                        <br><small class="text-success">Dikembalikan: <?= date('d/m/Y', strtotime($d['tgl_pengembalian'])) ?></small>
                                    <?php endif; ?>
                                    <?php if($d['denda'] > 0): ?>
                                        <br><small class="text-danger">Denda: Rp <?= number_format($d['denda'], 0, ',', '.') ?></small>
                                    <?php endif; ?>
                                </li>
                                <?php endwhile; ?>
                            </ul>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php else: ?>
<div class="alert alert-info">
    <h5>Belum ada peminjaman</h5>
    <p class="mb-0">Anda belum pernah meminjam buku. Silakan pinjam buku dari menu <a href="../buku/list.php">Daftar Buku</a>.</p>
</div>
<?php endif; ?>

<?php include "../includes/footer.php"; ?>

