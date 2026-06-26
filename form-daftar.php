<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pendaftaran — SMK Muhammadiyah 1 Sukoharjo</title>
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
    <a href="list-siswa.php">Data Siswa</a>
    <a href="form-daftar.php" class="nav-cta active">Daftar Sekarang</a>
  </div>
</nav>

<div style="min-height:100vh;background:var(--cream);padding-top:72px;">
  <div style="max-width:760px;margin:0 auto;padding:60px 30px;">

    <div style="text-align:center;margin-bottom:40px;" class="reveal">
      <img src="images/logo.jpeg" alt="Logo" style="width:90px;height:90px;border-radius:50%;object-fit:cover;margin-bottom:18px;border:3px solid var(--o1);box-shadow:0 4px 20px rgba(232,99,26,0.25);">
      <div class="section-tag">Formulir Online</div>
      <h2 style="font-family:'Cormorant Garamond',serif;font-size:2.2rem;font-weight:700;color:var(--text);margin-top:10px;">
        Pendaftaran <em style="color:var(--orange)">Calon Siswa</em>
      </h2>
      <p style="color:var(--muted);margin-top:10px;font-size:0.93rem;">Isi semua data dengan benar. Tahun Ajaran 2026/2027</p>
    </div>

    <div class="form-card reveal">
      <form action="proses-pendaftaran.php" method="POST" id="formDaftar">

        <div style="background:var(--orange-light);border:1px solid rgba(232,99,26,0.2);border-radius:10px;padding:14px 18px;margin-bottom:28px;font-size:0.83rem;color:var(--orange);display:flex;align-items:center;gap:10px;">
          ℹ️ Pastikan semua data yang diisi sudah benar sebelum mengirim formulir.
        </div>

        <div class="form-grid">
          <div class="form-group fg-full">
            <label>Nama Lengkap *</label>
            <input type="text" name="nama" placeholder="Masukkan nama lengkap sesuai ijazah..." required>
          </div>
          <div class="form-group fg-full">
            <label>Alamat Lengkap</label>
            <textarea name="alamat" placeholder="Jalan, No. Rumah, RT/RW, Kelurahan, Kecamatan, Kota..."></textarea>
          </div>
          <div class="form-group">
            <label>Jenis Kelamin *</label>
            <div class="select-wrap">
              <select name="jenis_kelamin" required>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label>Agama *</label>
            <div class="select-wrap">
              <select name="agama" required>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Katolik">Katolik</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
                <option value="Konghucu">Konghucu</option>
              </select>
            </div>
          </div>
          <div class="form-group fg-full">
            <label>Sekolah Asal *</label>
            <input type="text" name="sekolah_asal" placeholder="Nama sekolah asal (SMP/MTs)..." required>
          </div>
        </div>

        <div style="display:flex;gap:12px;margin-top:10px;flex-wrap:wrap;">
          <button type="submit" class="btn btn-primary" id="submitBtn">✦ Kirim Pendaftaran</button>
          <a href="index.php" class="btn btn-outline">← Kembali</a>
        </div>
      </form>
    </div>

    <div style="text-align:center;margin-top:24px;font-size:0.8rem;color:var(--muted);">
      Butuh bantuan? Hubungi kami di <strong style="color:var(--orange)">0856-4750-2098</strong> (Sabardi, ST)
    </div>
  </div>
</div>

<script>
const observer = new IntersectionObserver(entries => {
  entries.forEach(e => { if(e.isIntersecting) e.target.classList.add('visible'); });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

document.getElementById('formDaftar').addEventListener('submit', function() {
  const btn = document.getElementById('submitBtn');
  btn.textContent = '⏳ Memproses...';
  btn.style.opacity = '0.7';
  btn.disabled = true;
});
</script>
</body>
</html>