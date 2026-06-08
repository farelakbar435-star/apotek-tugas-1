<?php
// kategori/index.php
require_once '../includes/session.php';
require_once '../config/koneksi.php';
$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'tambah') {
    $nama = $conn->real_escape_string(trim($_POST['nama_kategori']));
    $desk = $conn->real_escape_string(trim($_POST['deskripsi']));
    if ($nama) {
        $conn->query("INSERT INTO kategori_obat (nama_kategori,deskripsi) VALUES ('$nama','$desk')");
        $_SESSION['pesan'] = "Kategori <strong>$nama</strong> ditambahkan!";
        header('Location: index.php');
        exit;
    }
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $r  = $conn->query("SELECT nama_kategori FROM kategori_obat WHERE id_kategori=$id")->fetch_assoc();
    $conn->query("DELETE FROM kategori_obat WHERE id_kategori=$id");
    $_SESSION['pesan'] = "Kategori {$r['nama_kategori']} dihapus.";
    header('Location: index.php');
    exit;
}

$result = $conn->query("SELECT k.*, COUNT(o.id_obat) AS jumlah_obat FROM kategori_obat k LEFT JOIN obat o ON k.id_kategori=o.id_kategori GROUP BY k.id_kategori ORDER BY k.nama_kategori");

require_once '../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Data <span>Kategori Obat</span></h1>
        <div class="page-meta">Kelompokkan obat agar pencarian dan laporan lebih cepat.</div>
    </div>
</div>

<?php if ($pesan): ?><div class="alert alert-success"><?= $pesan ?></div><?php endif; ?>

<div class="split-layout">
    <div class="card">
        <div class="card-title">Tambah Kategori</div>
        <form method="POST">
            <input type="hidden" name="aksi" value="tambah">
            <div class="form-group" style="margin-bottom:12px">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" required placeholder="cth: Antibiotik">
            </div>
            <div class="form-group" style="margin-bottom:12px">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="2" placeholder="Opsional..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">+ Tambah</button>
        </form>
    </div>

    <div class="card">
        <div class="card-title">Daftar Kategori</div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jml Obat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($row['nama_kategori']) ?></strong></td>
                        <td><?= htmlspecialchars($row['deskripsi'] ?: '-') ?></td>
                        <td><span class="badge badge-primary"><?= $row['jumlah_obat'] ?></span></td>
                        <td>
                            <?php if ($row['jumlah_obat'] == 0): ?>
                                <a href="?hapus=<?= $row['id_kategori'] ?>" class="btn btn-danger btn-sm btn-hapus">Hapus</a>
                            <?php else: ?>
                                <span style="color:var(--muted);font-size:.8rem;font-weight:700">Ada obat</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
