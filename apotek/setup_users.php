<?php
// setup_users.php - Script untuk setup awal user di database (Plaintext & Hashed)
require_once __DIR__ . '/config/koneksi.php';

// Cek apakah tabel users sudah ada
$tableExists = $conn->query("SHOW TABLES LIKE 'users'")->num_rows > 0;

if (!$tableExists) {
    // Buat tabel users
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id_user       INT AUTO_INCREMENT PRIMARY KEY,
        username      VARCHAR(50) NOT NULL UNIQUE,
        password      VARCHAR(255) NOT NULL COMMENT 'Hashed atau Plaintext',
        nama_lengkap  VARCHAR(150) NOT NULL,
        role          ENUM('admin', 'apoteker', 'staff') NOT NULL DEFAULT 'staff',
        email         VARCHAR(100),
        is_active     TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = aktif, 0 = nonaktif',
        last_login    DATETIME DEFAULT NULL,
        created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB";

    if (!$conn->query($sql)) {
        die("Gagal membuat tabel users: " . $conn->error);
    }
    echo "<p style='color:green;font-weight:bold'>✅ Tabel 'users' berhasil dibuat!</p>";
}

// Hapus data lama agar bersih
$conn->query("TRUNCATE TABLE users");

// Insert data user sample dengan password 'admin123' (TEKS BIASA / PLAINTEXT)
$users = [
    ['admin',    'admin123', 'Administrator Sistem', 'admin',    'admin@apoteksehat.com'],
    ['apoteker', 'admin123', 'Apt. Siti Rahmawati',  'apoteker', 'siti@apoteksehat.com'],
    ['staff1',   'admin123', 'Budi Santoso',        'staff',    'budi@apoteksehat.com'],
];

$stmt = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, role, email) VALUES (?, ?, ?, ?, ?)");

foreach ($users as $u) {
    $stmt->bind_param('sssss', $u[0], $u[1], $u[2], $u[3], $u[4]);
    $stmt->execute();
    echo "<p>✅ User '<strong>{$u[0]}</strong>' dengan password teks biasa '<code>admin123</code>' berhasil dibuat.</p>";
}

$stmt->close();
echo "<br><div style='padding:16px;background:#dcfce7;border:1px solid #bbf7d0;border-radius:8px;color:#166534;font-weight:bold'>
    🎉 Setup Database User selesai!<br><br>
    <strong>Akun yang siap digunakan langsung:</strong><br>
    ──────────────────────────<br>
    Username: <code>admin</code> | Password: <code>admin123</code> | Role: Administrator<br>
    Username: <code>apoteker</code> | Password: <code>admin123</code> | Role: Apoteker<br>
    Username: <code>staff1</code> | Password: <code>admin123</code> | Role: Staff<br>
    ──────────────────────────<br><br>
    Password disimpan dalam format teks biasa <code>admin123</code> langsung di database sesuai keinginan Anda.
</div>";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Users - Apotek Sehat Mandiri</title>
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            color: #102033;
            background: linear-gradient(135deg, #eef7f5, #e7f0ff);
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
        }
        .box {
            width: min(620px, calc(100% - 32px));
            padding: 32px;
            background: #fff;
            border: 1px solid #dce9e6;
            border-radius: 12px;
            box-shadow: 0 18px 46px rgba(15, 36, 52, .12);
        }
        h1 { margin: 0 0 20px; color: #0f766e; font-size: 1.5rem; }
        p { margin: 6px 0; color: #405467; font-size: .92rem; }
        code { background: #e0f2fe; padding: 3px 8px; border-radius: 4px; font-weight: 700; color: #075985; }
        a { color: #0f766e; font-weight: 700; }
    </style>
</head>
<body>
    <div class="box">
        <h1>🔧 Setup Users Selesai</h1>
        <p style="margin-top:20px"><a href="login.php">→ Kembali ke Halaman Login</a></p>
    </div>
</body>
</html>
