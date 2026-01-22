<?php 
include "../includes/header.php"; 
require "../config/db.php"; 
require "../config/session.php";
$db = new db(); 
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><?= (isMahasiswa()) ? 'Katalog Buku' : 'Data Buku' ?></h3>
    <?php if (isAdmin() || isPetugas()): ?>
    <a href="add.php" class="btn btn-primary">Tambah Buku</a>
    <?php endif; ?>
</div>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Form Pencarian -->
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Cari Buku</label>
                <input type="text" name="search" class="form-control" placeholder="Judul, pengarang, ISBN..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-control">
                    <option value="">-- Semua Kategori --</option>
                    <?php
                    $q_kat = $db->conn->query("SELECT * FROM tbl_kategori ORDER BY nama");
                    while($kat = $q_kat->fetch_assoc()): ?>
                    <option value="<?= $kat['id_kategori'] ?>" <?= (isset($_GET['kategori']) && $_GET['kategori'] == $kat['id_kategori']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($kat['nama']) ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Penerbit</label>
                <select name="penerbit" class="form-control">
                    <option value="">-- Semua Penerbit --</option>
                    <?php
                    $q_pnb = $db->conn->query("SELECT * FROM tbl_penerbit ORDER BY nama");
                    while($pnb = $q_pnb->fetch_assoc()): ?>
                    <option value="<?= $pnb['id_penerbit'] ?>" <?= (isset($_GET['penerbit']) && $_GET['penerbit'] == $pnb['id_penerbit']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($pnb['nama']) ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </div>
            <?php if(isset($_GET['search']) || isset($_GET['kategori']) || isset($_GET['penerbit'])): ?>
            <div class="col-12">
                <a href="list.php" class="btn btn-sm btn-secondary">Reset</a>
            </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th width="50">No</th>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Kategori</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Tersedia</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Build query dengan filter pencarian
                    $search = trim($_GET['search'] ?? '');
                    $kategori = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
                    $penerbit = isset($_GET['penerbit']) ? (int)$_GET['penerbit'] : 0;
                    
                    $where = [];
                    $search_escaped = $db->esc($search);
                    
                    if (!empty($search)) {
                        $where[] = "(b.judul LIKE '%$search_escaped%' OR b.pengarang LIKE '%$search_escaped%' OR b.isbn LIKE '%$search_escaped%' OR b.deskripsi LIKE '%$search_escaped%')";
                    }
                    
                    if ($kategori > 0) {
                        $where[] = "b.id_kategori = $kategori";
                    }
                    
                    if ($penerbit > 0) {
                        $where[] = "b.id_penerbit = $penerbit";
                    }
                    
                    $where_clause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
                    
                    $sql = "
                        SELECT b.*, k.nama AS nama_kategori, p.nama AS nama_penerbit 
                        FROM tbl_buku b 
                        LEFT JOIN tbl_kategori k ON b.id_kategori = k.id_kategori 
                        LEFT JOIN tbl_penerbit p ON b.id_penerbit = p.id_penerbit 
                        $where_clause
                        ORDER BY b.id_buku DESC
                    ";
                    
                    $q = $db->conn->query($sql);
                    
                    if($q->num_rows > 0):
                        $no = 1;
                        while($r = $q->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($r['judul']) ?></strong>
                            <?php if($r['isbn']): ?>
                                <br><small class="text-muted">ISBN: <?= $r['isbn'] ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($r['pengarang'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($r['nama_kategori'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($r['nama_penerbit'] ?? '-') ?></td>
                        <td><?= $r['tahun_terbit'] ?? '-' ?></td>
                        <td>
                            <span class="badge <?= $r['tersedia'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                                <?= $r['tersedia'] ?>/<?= $r['jumlah'] ?>
                            </span>
                        </td>
                        <td>
                            <?php if (isAdmin() || isPetugas()): ?>
                                <a href="edit.php?id=<?= $r['id_buku'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a onclick="return confirm('Yakin hapus buku ini?')" href="delete.php?id=<?= $r['id_buku'] ?>" class="btn btn-danger btn-sm">Hapus</a>
                            <?php elseif (isMahasiswa() && $r['tersedia'] > 0): ?>
                                <a href="../transaksi/borrow.php?buku=<?= $r['id_buku'] ?>" class="btn btn-success btn-sm">Pinjam</a>
                            <?php else: ?>
                                <span class="text-muted">Tidak tersedia</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            <?php if(isset($_GET['search']) || isset($_GET['kategori']) || isset($_GET['penerbit'])): ?>
                                Tidak ada buku yang ditemukan dengan filter yang dipilih.
                            <?php else: ?>
                                Belum ada data buku
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<a href="../index.php" class="btn btn-secondary mt-3">Kembali</a>

<?php include "../includes/footer.php"; ?>