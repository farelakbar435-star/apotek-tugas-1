<?php
// includes/session.php
$sessionDir = __DIR__ . '/../storage/sessions';

if (!is_dir($sessionDir)) {
    mkdir($sessionDir, 0777, true);
}

if (session_status() === PHP_SESSION_NONE) {
    session_save_path($sessionDir);
    session_start();
}

// Tentukan path relatif ke root project
$_projectRoot = realpath(__DIR__ . '/..');
$_scriptDir   = realpath(dirname($_SERVER['SCRIPT_FILENAME'] ?? __FILE__));
$_relDir      = '';

if ($_projectRoot && $_scriptDir && strpos($_scriptDir, $_projectRoot) === 0) {
    $_relDir = trim(substr($_scriptDir, strlen($_projectRoot)), DIRECTORY_SEPARATOR);
}

$_depthToRoot = $_relDir === '' ? 0 : count(explode(DIRECTORY_SEPARATOR, $_relDir));
$_baseToRoot  = str_repeat('../', $_depthToRoot);

// Halaman-halaman yang dikecualikan dari proteksi redirect
$_currentPage = basename($_SERVER['SCRIPT_FILENAME'] ?? '');

if (!isset($_SESSION['user_id'])) {
    if ($_currentPage !== 'login.php' && $_currentPage !== 'proses_login.php' && $_currentPage !== 'setup_users.php') {
        header('Location: ' . $_baseToRoot . 'login.php');
        exit;
    }
}
