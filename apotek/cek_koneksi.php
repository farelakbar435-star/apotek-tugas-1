<?php
require_once __DIR__ . '/config/koneksi.php';

$dbInfo = $conn->query("SELECT DATABASE() AS nama_database")->fetch_assoc();
$totalObat = $conn->query("SELECT COUNT(*) AS total FROM obat")->fetch_assoc();
$totalKategori = $conn->query("SELECT COUNT(*) AS total FROM kategori_obat")->fetch_assoc();
$totalSupplier = $conn->query("SELECT COUNT(*) AS total FROM supplier")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Koneksi Database</title>
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            color: #102033;
            background: linear-gradient(135deg, #eef7f5, #e7f0ff);
            font-family: Arial, sans-serif;
        }

        .box {
            width: min(560px, calc(100% - 32px));
            padding: 24px;
            background: #fff;
            border: 1px solid #dce9e6;
            border-radius: 8px;
            box-shadow: 0 18px 46px rgba(15, 36, 52, .12);
        }

        h1 {
            margin: 0 0 10px;
            color: #0f766e;
            font-size: 1.6rem;
        }

        p {
            margin: 8px 0;
            color: #405467;
        }

        strong {
            color: #102033;
        }

        .status {
            display: inline-block;
            margin-bottom: 14px;
            padding: 7px 10px;
            color: #166534;
            background: #dcfce7;
            border-radius: 8px;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="box">
        <div class="status">Koneksi berhasil</div>
        <h1>Database tersambung</h1>
        <p>Nama database: <strong><?= htmlspecialchars($dbInfo['nama_database']) ?></strong></p>
        <p>Total obat: <strong><?= number_format($totalObat['total']) ?></strong></p>
        <p>Total kategori: <strong><?= number_format($totalKategori['total']) ?></strong></p>
        <p>Total supplier: <strong><?= number_format($totalSupplier['total']) ?></strong></p>
    </div>
</body>
</html>
