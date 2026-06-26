<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'config.php';

$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$jk = $_POST['jenis_kelamin'];
$agama = $_POST['agama'];
$sekolah = $_POST['sekolah_asal'];

$query = "INSERT INTO calon_siswa 
(nama, alamat, jenis_kelamin, agama, sekolah_asal)
VALUES 
('$nama', '$alamat', '$jk', '$agama', '$sekolah')";

if (mysqli_query($conn, $query)) {
    header("Location: list-siswa.php");
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>