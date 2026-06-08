<?php
// proses_login.php - Memproses autentikasi user
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/config/koneksi.php';

// Hanya menerima request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validasi input
if ($username === '' || $password === '') {
    $_SESSION['login_error'] = 'Username dan password harus diisi.';
    header('Location: login.php');
    exit;
}

// Cari user di database
$stmt = $conn->prepare("SELECT id_user, username, password, nama_lengkap, role FROM users WHERE username = ? AND is_active = 1 LIMIT 1");
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['login_error'] = 'Username tidak ditemukan atau akun tidak aktif.';
    header('Location: login.php');
    exit;
}

$user = $result->fetch_assoc();
$stmt->close();

// Verifikasi password (mendukung teks biasa/plaintext untuk kemudahan uji coba dan hashed untuk keamanan)
if ($password !== $user['password'] && !password_verify($password, $user['password'])) {
    $_SESSION['login_error'] = 'Password yang Anda masukkan salah.';
    header('Location: login.php');
    exit;
}

// Login berhasil - simpan data session
$_SESSION['user_id']       = $user['id_user'];
$_SESSION['username']      = $user['username'];
$_SESSION['nama_lengkap']  = $user['nama_lengkap'];
$_SESSION['role']          = $user['role'];
$_SESSION['login_time']    = date('Y-m-d H:i:s');

// Update last_login di database
$updateStmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id_user = ?");
$updateStmt->bind_param('i', $user['id_user']);
$updateStmt->execute();
$updateStmt->close();

// Regenerate session ID untuk keamanan
session_regenerate_id(true);

// Redirect ke dashboard
header('Location: index.php');
exit;
