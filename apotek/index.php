<?php
// index.php - Dashboard
require_once 'includes/session.php';
require_once 'config/koneksi.php';

$total_obat    = $conn->query("SELECT COUNT(*) FROM obat")->fetch_row()[0];
$stok_menipis  = $conn->query("SELECT COUNT(*) FROM obat WHERE stok <= stok_minimum")->fetch_row()[0];
$total_masuk   = $conn->query("SELECT COALESCE(SUM(jumlah * harga_beli),0) FROM transaksi_masuk WHERE MONTH(tanggal_masuk)=MONTH(NOW())")->fetch_row()[0];
$total_keluar  = $conn->query("SELECT COALESCE(SUM(total_harga),0) FROM transaksi_keluar WHERE MONTH(tanggal_keluar)=MONTH(NOW())")->fetch_row()[0];

$q_menipis = $conn->query("SELECT nama_obat, stok, stok_minimum FROM obat WHERE stok <= stok_minimum ORDER BY stok ASC LIMIT 5");
$q_transaksi = $conn->query("SELECT tk.kode_transaksi, o.nama_obat, tk.jumlah, tk.total_harga, tk.tanggal_keluar FROM transaksi_keluar tk JOIN obat o ON tk.id_obat=o.id_obat ORDER BY tk.tanggal_keluar DESC LIMIT 5");

$bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$tanggal_hari_ini = date('d') . ' ' . $bulan[(int)date('n')] . ' ' . date('Y');

$depth = 0;
require_once 'includes/header.php';
?>

<section class="dashboard-hero">
    <div class="hero-content">
        <div class="hero-kicker">Dashboard Operasional</div>
        <h1 class="hero-title">Apotek Sehat Mandiri</h1>
        <p class="hero-copy">Pantau stok, pembelian, dan penjualan obat dalam satu tampilan yang lebih ringkas dan mudah dibaca.</p>
    </div>
    <div class="hero-date">
        <span>Hari ini</span>
        <strong><?= $tanggal_hari_ini ?></strong>
    </div>
</section>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">OBT</div>
        <div>
            <div class="stat-value"><?= number_format($total_obat) ?></div>
            <div class="stat-label">Total Jenis Obat</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red">MIN</div>
        <div>
            <div class="stat-value"><?= number_format($stok_menipis) ?></div>
            <div class="stat-label">Stok Menipis</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">IN</div>
        <div>
            <div class="stat-value">Rp <?= number_format($total_masuk, 0, ',', '.') ?></div>
            <div class="stat-label">Pembelian Bulan Ini</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow">OUT</div>
        <div>
            <div class="stat-value">Rp <?= number_format($total_keluar, 0, ',', '.') ?></div>
            <div class="stat-label">Penjualan Bulan Ini</div>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="card">
        <div class="card-title">Stok Menipis</div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nama Obat</th>
                        <th>Stok</th>
                        <th>Min.</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $q_menipis->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama_obat']) ?></td>
                        <td><strong style="color:var(--danger)"><?= number_format($row['stok']) ?></strong></td>
                        <td><?= number_format($row['stok_minimum']) ?></td>
                        <td><span class="badge badge-danger">Menipis</span></td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($q_menipis->num_rows == 0): ?>
                    <tr>
                        <td colspan="4" class="empty-state">Semua stok aman.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-title">Penjualan Terbaru</div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Obat</th>
                        <th>Qty</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $q_transaksi->fetch_assoc()): ?>
                    <tr>
                        <td><code><?= $row['kode_transaksi'] ?></code></td>
                        <td><?= htmlspecialchars($row['nama_obat']) ?></td>
                        <td><?= number_format($row['jumlah']) ?></td>
                        <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
