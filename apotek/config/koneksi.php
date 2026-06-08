<?php
// config/koneksi.php
// Koneksi database untuk aplikasi Apotek Stok Obat.

if (!defined('DB_HOST')) {
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'db_apotek');
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_errno) {
    http_response_code(500);
    die(
        '<div style="font-family:Arial,sans-serif;margin:24px;padding:18px;border:1px solid #fecdd3;background:#fff1f2;color:#9f1239;border-radius:8px">' .
        '<strong>Koneksi database gagal.</strong><br>' .
        'Pastikan MySQL XAMPP sudah menyala dan database <strong>' . DB_NAME . '</strong> sudah di-import.<br>' .
        'Detail error: ' . htmlspecialchars($conn->connect_error) .
        '</div>'
    );
}

if (!$conn->set_charset('utf8mb4')) {
    http_response_code(500);
    die(
        '<div style="font-family:Arial,sans-serif;margin:24px;padding:18px;border:1px solid #fecdd3;background:#fff1f2;color:#9f1239;border-radius:8px">' .
        '<strong>Gagal mengatur charset database.</strong><br>' .
        'Detail error: ' . htmlspecialchars($conn->error) .
        '</div>'
    );
}
