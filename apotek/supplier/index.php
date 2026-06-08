<?php
// supplier/index.php
require_once '../includes/session.php';
require_once '../config/koneksi.php';
$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = $conn->real_escape_string(trim($_POST['nama_supplier']));
    $alamat= $conn->real_escape_string(trim($_POST['alamat']));
    $telp  = $conn->real_escape_string(trim($_POST['no_telp']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    if ($nama) {
        $conn->query("INSERT INTO supplier (nama_supplier,alamat,no_telp,email) VALUES ('$nama','$alamat','$telp','$email')");
        $_SESSION['pesan'] = "Supplier <strong>$nama</strong> ditambahkan!";
        header('Location: index.php');
        exit;
    }
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $r  = $conn->query("SELECT nama_supplier FROM supplier WHERE id_supplier=$id")->fetch_assoc();
    $conn->query("DELETE FROM supplier WHERE id_supplier=$id");
    $_SESSION['pesan'] = "Supplier {$r['nama_supplier']} dihapus.";
    header('Location: index.php');
    exit;
}

$result = $conn->query("SELECT s.*, COUNT(o.id_obat) AS jml_obat FROM supplier s LEFT JOIN obat o ON s.id_supplier=o.id_supplier GROUP BY s.id_supplier ORDER BY s.nama_supplier");

require_once '../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Data <span>Supplier</span></h1>
        <div class="page-meta">Simpan kontak pemasok untuk pengadaan stok berikutnya.</div>
    </div>
</div>

<?php if ($pesan): ?><div class="alert alert-success"><?= $pesan ?></div><?php endif; ?>

<div class="card">
    <div class="card-title">Tambah Supplier</div>
    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Nama Supplier *</label>
                <input type="text" name="nama_supplier" required placeholder="PT Kimia Farma, dst.">
            </div>
            <div class="form-group">
                <label>No. Telepon</label>
                <input type="text" name="no_telp" placeholder="021-xxxx">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="info@supplier.com">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <input type="text" name="alamat" placeholder="Jl. ...">
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">+ Tambah Supplier</button>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-title">Daftar Supplier</div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Supplier</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Jml Obat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($row['nama_supplier']) ?></strong></td>
                    <td><?= htmlspecialchars($row['no_telp'] ?: '-') ?></td>
                    <td><?= htmlspecialchars($row['email'] ?: '-') ?></td>
                    <td><?= htmlspecialchars($row['alamat'] ?: '-') ?></td>
                    <td><span class="badge badge-primary"><?= $row['jml_obat'] ?></span></td>
                    <td>
                        <?php if ($row['jml_obat'] == 0): ?>
                            <a href="?hapus=<?= $row['id_supplier'] ?>" class="btn btn-danger btn-sm btn-hapus">Hapus</a>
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

<?php require_once '../includes/footer.php'; ?>
