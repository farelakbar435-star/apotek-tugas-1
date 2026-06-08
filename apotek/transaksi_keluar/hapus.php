<?php
// transaksi_keluar/hapus.php
require_once '../includes/session.php';
require_once '../config/koneksi.php';
$id = (int)($_GET['id'] ?? 0);
$row = $conn->query("SELECT kode_transaksi FROM transaksi_keluar WHERE id_keluar=$id")->fetch_assoc();
if ($row) {
    $conn->query("DELETE FROM transaksi_keluar WHERE id_keluar=$id");
    $_SESSION['pesan'] = "Transaksi {$row['kode_transaksi']} berhasil dihapus.";
}
header('Location: index.php'); exit;
