<?php
// obat/index.php - Halaman Lihat Data Obat
require_once '../includes/session.php';
require_once '../config/koneksi.php';

$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);

$cari = isset($_GET['cari']) ? $conn->real_escape_string($_GET['cari']) : '';
$where = $cari ? "WHERE o.nama_obat LIKE '%$cari%' OR o.kode_obat LIKE '%$cari%'" : '';

$result = $conn->query("
    SELECT o.*, k.nama_kategori, s.nama_supplier
    FROM obat o
    JOIN kategori_obat k ON o.id_kategori = k.id_kategori
    JOIN supplier s ON o.id_supplier = s.id_supplier
    $where
    ORDER BY o.nama_obat
");

require_once '../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Data <span>Obat</span></h1>
        <div class="page-meta">Kelola stok, kategori, harga, dan status kadaluarsa.</div>
    </div>
    <a href="tambah.php" class="btn btn-primary">+ Tambah Obat</a>
</div>

<?php if ($pesan): ?><div class="alert alert-success"><?= $pesan ?></div><?php endif; ?>

<div class="card">
    <form method="GET" class="search-bar">
        <input type="text" name="cari" placeholder="Cari nama obat atau kode..." value="<?= htmlspecialchars($cari) ?>">
        <button type="submit" class="btn btn-primary">Cari</button>
        <?php if ($cari): ?><a href="index.php" class="btn btn-secondary">Reset</a><?php endif; ?>
    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Obat</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Stok</th>
                    <th>Harga Jual</th>
                    <th>Kadaluarsa</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            while ($row = $result->fetch_assoc()):
                $status  = $row['stok'] <= $row['stok_minimum'] ? '<span class="badge badge-danger">Menipis</span>' : '<span class="badge badge-success">Aman</span>';
                $expired = $row['tanggal_kadaluarsa'] && strtotime($row['tanggal_kadaluarsa']) < time();
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><code><?= htmlspecialchars($row['kode_obat']) ?></code></td>
                    <td><strong><?= htmlspecialchars($row['nama_obat']) ?></strong></td>
                    <td><span class="badge badge-primary"><?= htmlspecialchars($row['nama_kategori']) ?></span></td>
                    <td><?= $row['satuan'] ?></td>
                    <td><strong><?= number_format($row['stok']) ?></strong></td>
                    <td>Rp <?= number_format($row['harga_jual'], 0, ',', '.') ?></td>
                    <td><?= $expired ? '<span class="badge badge-danger">'.$row['tanggal_kadaluarsa'].'</span>' : $row['tanggal_kadaluarsa'] ?></td>
                    <td><?= $status ?></td>
                    <td>
                        <div class="row-actions">
                            <a href="edit.php?id=<?= $row['id_obat'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="hapus.php?id=<?= $row['id_obat'] ?>" class="btn btn-danger btn-sm btn-hapus">Hapus</a>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if ($result->num_rows == 0): ?>
                <tr>
                    <td colspan="10" class="empty-state">Tidak ada data obat.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
