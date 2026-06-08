<?php
// obat/hapus.php
require_once '../includes/session.php';
require_once '../config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$row = $conn->query("SELECT nama_obat FROM obat WHERE id_obat=$id")->fetch_assoc();

if ($row) {
    $conn->query("DELETE FROM obat WHERE id_obat=$id");
    $_SESSION['pesan'] = "Obat <strong>{$row['nama_obat']}</strong> berhasil dihapus.";
}
header('Location: index.php'); exit;
