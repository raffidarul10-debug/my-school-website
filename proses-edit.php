<?php
include 'config.php';

$id      = $_POST['id'];
$nama    = $_POST['nama'];
$alamat  = $_POST['alamat'];
$jk      = $_POST['jenis_kelamin'];
$agama   = $_POST['agama'];
$sekolah = $_POST['sekolah_asal'];

mysqli_query($conn, "UPDATE calon_siswa SET
  nama='$nama',
  alamat='$alamat',
  jenis_kelamin='$jk',
  agama='$agama',
  sekolah_asal='$sekolah'
  WHERE id='$id'");

header("Location: list-siswa.php");
exit();
?>