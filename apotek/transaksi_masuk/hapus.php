<?php
// transaksi_masuk/hapus.php
require_once '../includes/session.php';
require_once '../config/koneksi.php';
$id = (int)($_GET['id'] ?? 0);
$row = $conn->query("SELECT kode_transaksi FROM transaksi_masuk WHERE id_masuk=$id")->fetch_assoc();
if ($row) {
    $conn->query("DELETE FROM transaksi_masuk WHERE id_masuk=$id");
    $_SESSION['pesan'] = "Transaksi {$row['kode_transaksi']} dihapus. Stok dikurangi kembali.";
}
header('Location: index.php'); exit;
