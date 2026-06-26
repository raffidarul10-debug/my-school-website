<?php
include 'config.php';
$id   = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM calon_siswa WHERE id='$id'");
$d    = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Data — SMK Muhammadiyah 1 Sukoharjo</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
  <a href="index.php" class="nav-brand">
    <img src="images/logo.jpeg" alt="Logo SMK">
    <div class="nav-brand-text">
      <div class="title">SMK Muhammadiyah 1</div>
      <div class="sub">Sukoharjo — Center of Excellence</div>
    </div>
  </a>
  <div class="nav-links">
    <a href="index.php">Beranda</a>
    <a href="list-siswa.php" class="active">Data Siswa</a>
    <a href="form-daftar.php" class="nav-cta">Daftar Sekarang</a>
  </div>
</nav>

<div style="min-height:100vh;background:var(--cream);padding-top:72px;">
  <div style="max-width:760px;margin:0 auto;padding:60px 30px;">

    <div style="text-align:center;margin-bottom:40px;" class="reveal">
      <img src="images/logo.jpeg" alt="Logo" style="height:56px;margin-bottom:16px;">
      <div class="section-tag">Edit Data</div>
      <h2 style="font-family:'Cormorant Garamond',serif;font-size:2rem;font-weight:700;color:var(--text);margin-top:10px;">
        Ubah Data <em style="color:var(--orange)">Siswa</em>
      </h2>
    </div>

    <div class="form-card reveal">
      <form action="proses-edit.php" method="POST" id="formEdit">
        <input type="hidden" name="id" value="<?= $d['id'] ?>">

        <div class="form-grid">
          <div class="form-group fg-full">
            <label>Nama Lengkap *</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($d['nama']) ?>" required>
          </div>
          <div class="form-group fg-full">
            <label>Alamat Lengkap</label>
            <textarea name="alamat"><?= htmlspecialchars($d['alamat']) ?></textarea>
          </div>
          <div class="form-group">
            <label>Jenis Kelamin</label>
            <div class="select-wrap">
              <select name="jenis_kelamin">
                <option value="Laki-laki"  <?= $d['jenis_kelamin']=='Laki-laki'?'selected':'' ?>>Laki-laki</option>
                <option value="Perempuan"  <?= $d['jenis_kelamin']=='Perempuan'?'selected':'' ?>>Perempuan</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label>Agama</label>
            <input type="text" name="agama" value="<?= htmlspecialchars($d['agama']) ?>">
          </div>
          <div class="form-group fg-full">
            <label>Sekolah Asal</label>
            <input type="text" name="sekolah_asal" value="<?= htmlspecialchars($d['sekolah_asal']) ?>">
          </div>
        </div>

        <div style="display:flex;gap:12px;margin-top:10px;flex-wrap:wrap;">
          <button type="submit" class="btn btn-primary" id="submitBtn">✦ Simpan Perubahan</button>
          <a href="list-siswa.php" class="btn btn-outline">← Kembali</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
const observer = new IntersectionObserver(entries => {
  entries.forEach(e => { if(e.isIntersecting) e.target.classList.add('visible'); });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

document.getElementById('formEdit').addEventListener('submit', function() {
  const btn = document.getElementById('submitBtn');
  btn.textContent = '⏳ Menyimpan...';
  btn.style.opacity = '0.7';
  btn.disabled = true;
});
</script>
</body>
</html>