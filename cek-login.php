<?php
session_start();

// ══════════════════════════════════
// GANTI USERNAME & PASSWORD DI SINI
$USERNAME = "rafi";
$PASSWORD = "ganteng";
// ══════════════════════════════════

$inputUser = $_POST['username'] ?? '';
$inputPass = $_POST['password'] ?? '';

if($inputUser === $USERNAME && $inputPass === $PASSWORD) {
    // Login berhasil
    $_SESSION['admin_login'] = true;
    $_SESSION['admin_user']  = $inputUser;
    $_SESSION['login_time']  = date('Y-m-d H:i:s');
    header("Location: list-siswa.php");
    exit();
} else {
    // Login gagal
    header("Location: login.php?error=1");
    exit();
}
?>