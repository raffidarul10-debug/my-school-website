<?php
session_start();
if(!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: login.php");
    exit();
}
include 'config.php';
$data     = mysqli_query($conn, "SELECT * FROM calon_siswa ORDER BY id DESC");
$total    = mysqli_num_rows($data);
$laki     = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM calon_siswa WHERE jenis_kelamin='Laki-laki'"));
$perempuan= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM calon_siswa WHERE jenis_kelamin='Perempuan'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Siswa — SMK Muhammadiyah 1 Sukoharjo</title>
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
    <a href="index.php#profil">Profil</a>
    <a href="index.php#jurusan">Jurusan</a>
    <a href="index.php#spmb">SPMB</a>
    <a href="list-siswa.php" class="active">Data Siswa</a>
    <a href="form-daftar.php" class="nav-cta">Daftar Sekarang</a>
  </div>
</nav>

<div style="min-height:100vh;background:var(--cream);padding-top:72px;">
  <div style="max-width:1100px;margin:0 auto;padding:60px 30px;">

    <!-- Header -->
    <div style="margin-bottom:36px;" class="reveal">
      <div class="section-tag">Manajemen Data</div>
      <h2 style="font-family:'Cormorant Garamond',serif;font-size:2.2rem;font-weight:700;color:var(--text);margin-top:10px;">
        Data <em style="color:var(--orange)">Calon Siswa</em>
      </h2>
      <p style="color:var(--muted);margin-top:8px;">Kelola seluruh data pendaftar SMK Muhammadiyah 1 Sukoharjo.</p>
    </div>

    <!-- Stats -->
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-bottom:32px;" class="reveal">
      <div style="background:white;border:1px solid var(--border);border-radius:14px;padding:22px 26px;border-top:4px solid var(--orange);">
        <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--muted);margin-bottom:6px;">Total Pendaftar</div>
        <div style="font-family:'Cormorant Garamond',serif;font-size:2.2rem;font-weight:700;color:var(--orange);"><?= $total ?></div>
      </div>
      <div style="background:white;border:1px solid var(--border);border-radius:14px;padding:22px 26px;border-top:4px solid #3b82f6;">
        <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--muted);margin-bottom:6px;">Laki-laki</div>
        <div style="font-family:'Cormorant Garamond',serif;font-size:2.2rem;font-weight:700;color:#3b82f6;"><?= $laki ?></div>
      </div>
      <div style="background:white;border:1px solid var(--border);border-radius:14px;padding:22px 26px;border-top:4px solid #ec4899;">
        <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--muted);margin-bottom:6px;">Perempuan</div>
        <div style="font-family:'Cormorant Garamond',serif;font-size:2.2rem;font-weight:700;color:#ec4899;"><?= $perempuan ?></div>
      </div>
    </div>

    <!-- Toolbar -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px;" class="reveal">
      <span style="font-size:0.85rem;color:var(--muted);">Menampilkan <strong style="color:var(--text);"><?= $total ?></strong> pendaftar · Login sebagai <strong style="color:var(--o1);"><?= $_SESSION['admin_user'] ?></strong></span>
      <div style="display:flex;gap:10px;">
        <a href="form-daftar.php" class="btn btn-primary btn-sm">✦ Tambah Pendaftar</a>
        <a href="logout.php" class="btn btn-outline btn-sm" onclick="return confirm('Yakin mau keluar?')">🚪 Logout</a>
      </div>
    </div>

    <!-- Table -->
    <div class="table-wrap reveal">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>Alamat</th>
            <th>Jenis Kelamin</th>
            <th>Agama</th>
            <th>Sekolah Asal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($total == 0): ?>
          <tr>
            <td colspan="7" style="text-align:center;padding:50px;color:var(--muted);">
              <div style="font-size:2.5rem;margin-bottom:12px;">📭</div>
              <p>Belum ada data pendaftar.</p>
              <a href="form-daftar.php" class="btn btn-primary btn-sm" style="margin-top:14px;">Tambah Sekarang</a>
            </td>
          </tr>
          <?php endif; ?>
          <?php
          $no = 1;
          mysqli_data_seek($data, 0);
          while ($d = mysqli_fetch_array($data)):
          ?>
          <tr>
            <td><span class="no-num"><?= $no++ ?></span></td>
            <td style="font-weight:600;color:var(--text);"><?= htmlspecialchars($d['nama']) ?></td>
            <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--muted);" title="<?= htmlspecialchars($d['alamat']) ?>"><?= htmlspecialchars($d['alamat']) ?></td>
            <td>
              <span class="badge <?= $d['jenis_kelamin']=='Laki-laki'?'badge-blue':'badge-pink' ?>">
                <?= $d['jenis_kelamin']=='Laki-laki'?'♂ L':'♀ P' ?>
              </span>
            </td>
            <td style="color:var(--muted);"><?= htmlspecialchars($d['agama']) ?></td>
            <td style="color:var(--muted);"><?= htmlspecialchars($d['sekolah_asal']) ?></td>
            <td>
              <div class="action-group">
                <a href="form-edit.php?id=<?= $d['id'] ?>" class="btn btn-outline btn-sm">✎ Edit</a>
                <a href="#" onclick="hapus(<?= $d['id'] ?>,'<?= htmlspecialchars($d['nama']) ?>')" class="btn btn-danger btn-sm">✕ Hapus</a>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div style="margin-top:24px;text-align:center;">
      <a href="index.php" class="btn btn-outline">← Kembali ke Beranda</a>
    </div>
  </div>
</div>

<!-- Modal Hapus -->
<div class="modal-overlay" id="modalHapus">
  <div class="modal-box">
    <div style="font-size:2.5rem;margin-bottom:14px;">🗑️</div>
    <h3 style="font-family:'Cormorant Garamond',serif;font-size:1.4rem;color:var(--text);margin-bottom:8px;">Hapus Data?</h3>
    <p style="color:var(--muted);font-size:0.88rem;margin-bottom:24px;" id="hapusMsg">Data ini akan dihapus secara permanen.</p>
    <div style="display:flex;gap:10px;justify-content:center;">
      <a id="hapusBtn" href="#" class="btn btn-danger">Ya, Hapus</a>
      <button class="btn btn-outline" onclick="tutupModal()">Batal</button>
    </div>
  </div>
</div>

<script>
const observer = new IntersectionObserver(entries => {
  entries.forEach(e => { if(e.isIntersecting) e.target.classList.add('visible'); });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

function hapus(id, nama) {
  document.getElementById('hapusMsg').textContent = 'Yakin ingin menghapus data "' + nama + '"?';
  document.getElementById('hapusBtn').href = 'hapus.php?id=' + id;
  document.getElementById('modalHapus').classList.add('show');
}
function tutupModal() {
  document.getElementById('modalHapus').classList.remove('show');
}
document.getElementById('modalHapus').addEventListener('click', function(e) {
  if (e.target === this) tutupModal();
});
</script>
</body>
</html>