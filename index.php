<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SMK Muhammadiyah 1 Sukoharjo</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- CUSTOM CURSOR -->
<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<!-- PAGE LOADER -->
<div class="page-loader" id="pageLoader">
  <img src="images/logo.jpeg" alt="Logo" class="loader-logo">
  <div class="loader-text">SMK Muhammadiyah 1 Sukoharjo</div>
  <div class="loader-bar"><div class="loader-bar-inner"></div></div>
</div>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
  <a href="index.php" class="nav-brand">
    <img src="images/logo.jpeg" alt="Logo SMK" style="border-radius:50%;object-fit:cover;width:44px;height:44px;">
    <div class="nav-brand-text">
      <div class="title">SMK Muhammadiyah 1</div>
      <div class="sub">Sukoharjo · Center of Excellence</div>
    </div>
  </a>
  <div class="nav-links">
    <a href="index.php" class="active">Beranda</a>
    <a href="#profil">Profil</a>
    <a href="#jurusan">Jurusan</a>
    <a href="#spmb">SPMB</a>
    <a href="list-siswa.php">Data Siswa</a>
    <a href="biaya.php">Biaya</a>
    <a href="form-daftar.php" class="nav-cta ripple">✦ Daftar Sekarang</a>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-orb hero-orb-1"></div>
  <div class="hero-orb hero-orb-2"></div>
  <div class="hero-orb hero-orb-3"></div>

  <!-- Particles -->
  <div class="particle" style="left:10%;top:30%;animation-delay:0s;animation-duration:5s"></div>
  <div class="particle" style="left:25%;top:60%;animation-delay:1s;animation-duration:7s"></div>
  <div class="particle" style="left:70%;top:25%;animation-delay:2s;animation-duration:6s"></div>
  <div class="particle" style="left:85%;top:55%;animation-delay:0.5s;animation-duration:8s"></div>
  <div class="particle" style="left:50%;top:70%;animation-delay:1.5s;animation-duration:5.5s"></div>

  <div class="hero-badge">
    <div class="dot"></div>
    SMK Pusat Keunggulan · Center of Excellence
  </div>

  <div class="hero-logo-wrap">
    <img src="images/logo.jpeg" alt="Logo" class="hero-logo" style="border-radius:50%;object-fit:cover;">
    <div class="hero-logo-ring"></div>
  </div>

  <h1>SMK <span class="grad">Muhammadiyah 1</span><br>Sukoharjo</h1>
  <p class="sub-title">Siap Kerja · Santun · Mandiri · Kreatif</p>
  <p>Sekolah kejuruan berbasis Islam yang unggul dalam kompetensi teknologi dan siap mencetak generasi berdaya saing global sejak 1993.</p>

  <div class="hero-buttons">
    <a href="form-daftar.php" class="btn btn-primary ripple">✦ Daftar Sekarang</a>
    <a href="#profil" class="btn btn-outline ripple">Lihat Profil →</a>
  </div>

  <div class="hero-stats">
    <div class="stat"><div class="stat-num" data-count="1993">1993</div><div class="stat-label">Tahun Berdiri</div></div>
    <div class="stat"><div class="stat-num" data-count="6">6</div><div class="stat-label">Kompetensi Keahlian</div></div>
    <div class="stat"><div class="stat-num">30+</div><div class="stat-label">Tahun Pengalaman</div></div>
    <div class="stat"><div class="stat-num">DU/DI</div><div class="stat-label">Mitra Industri</div></div>
  </div>
</section>

<!-- PROFIL SEKOLAH -->
<section class="about-section" id="profil">
  <div class="section-inner">
    <div class="about-grid">
      <div class="about-image-wrap reveal-left">
        <div class="about-img-placeholder">
          <img src="images/gedung.jpeg" alt="Gedung SMK" style="width:100%;height:100%;object-fit:cover;border-radius:calc(var(--r) - 2px);">
        </div>
        <div class="about-badge-float">
          <div class="num">30+</div>
          <div class="lbl">Tahun Berdiri</div>
        </div>
      </div>
      <div class="about-content reveal-right">
        <div class="section-tag">Profil Sekolah</div>
        <h3>Mengenal SMK Muhammadiyah 1 Sukoharjo</h3>
        <p>SMK Muhammadiyah 1 Sukoharjo adalah sekolah kejuruan berbasis Islam yang berdiri sejak tahun 1993. Sebagai SMK Pusat Keunggulan <em>(Center of Excellence)</em>, kami berkomitmen mencetak lulusan yang kompeten, berakhlak mulia, dan siap bersaing di dunia industri global.</p>
        <p>Dengan 6 program keahlian unggulan dan jaringan mitra industri yang luas, kami memastikan setiap siswa mendapatkan pendidikan berkualitas yang relevan dengan kebutuhan industri modern.</p>
        <ul class="info-list">
          <li><span class="lbl">📍 Alamat</span> JL. Anggrek No.2, Sukoharjo, Jawa Tengah</li>
          <li><span class="lbl">📞 Telepon</span> 0856-4750-2098 (Sabardi, ST)</li>
          <li><span class="lbl">📱 Instagram</span> @smk.mutuharjo</li>
          <li><span class="lbl">🌐 Website</span> ppdb.smkmuh1-skh.sch.id</li>
          <li><span class="lbl">📅 Berdiri</span> Tahun 1993</li>
          <li><span class="lbl">🏆 Status</span> SMK Pusat Keunggulan</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- VISI MISI -->
<section class="visi-misi-section">
  <div class="section-inner">
    <div class="section-header reveal">
      <div class="section-tag">Visi & Misi</div>
      <h2>Landasan <em>Kami Bergerak</em></h2>
      <p>Fondasi nilai yang mengarahkan seluruh gerak langkah SMK Muhammadiyah 1 Sukoharjo.</p>
    </div>
    <div class="vm-grid">
      <div class="vm-card reveal-left">
        <div class="vm-icon">🎯</div>
        <h3>Visi</h3>
        <p>Unggul dalam kompetensi <em>(skill)</em>, berakhlak mulia <em>(berbasis Islam)</em>, siap kerja dan berdaya saing global.</p>
      </div>
      <div class="vm-card reveal-right">
        <div class="vm-icon">🚀</div>
        <h3>Misi</h3>
        <ul>
          <li>Menyelenggarakan pendidikan berbasis kejuruan & teknologi</li>
          <li>Menanamkan nilai-nilai Islam & karakter disiplin</li>
          <li>Meningkatkan kompetensi siswa sesuai kebutuhan industri</li>
          <li>Menjalin kerja sama dengan dunia usaha & industri (DU/DI)</li>
          <li>Mengembangkan kreativitas dan kewirausahaan siswa</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- JURUSAN -->
<section class="jurusan-section" id="jurusan">
  <div class="section-inner">
    <div class="section-header reveal">
      <div class="section-tag">Kompetensi Keahlian</div>
      <h2>Program <em>Jurusan Unggulan</em></h2>
      <p>6 program keahlian dengan mitra industri terpercaya untuk masa depanmu.</p>
    </div>
    <div class="jurusan-grid reveal">
      <div class="jurusan-card">
        <img src="images/jurusan_tei.jpeg" alt="TEI">
        <div class="jurusan-label-hover">Teknik Elektronika Industri</div>
        <div class="card-foot"><span class="name">Teknik Elektronika Industri</span><span class="tag">TEI</span></div>
      </div>
      <div class="jurusan-card">
        <img src="images/jurusan_tp.jpeg" alt="TP">
        <div class="jurusan-label-hover">Teknik Pemesinan</div>
        <div class="card-foot"><span class="name">Teknik Pemesinan</span><span class="tag">TP</span></div>
      </div>
      <div class="jurusan-card">
        <img src="images/jurusan_tkr.jpeg" alt="TKR">
        <div class="jurusan-label-hover">Teknik Kendaraan Ringan</div>
        <div class="card-foot"><span class="name">Teknik Kendaraan Ringan</span><span class="tag">TKR</span></div>
      </div>
      <div class="jurusan-card">
        <img src="images/jurusan_tkj.jpeg" alt="TKJ">
        <div class="jurusan-label-hover">Teknik Komputer & Jaringan</div>
        <div class="card-foot"><span class="name">Teknik Komputer & Jaringan</span><span class="tag">TKJ</span></div>
      </div>
      <div class="jurusan-card">
        <img src="images/jurusan_tsm.jpeg" alt="TSM">
        <div class="jurusan-label-hover">Teknik Sepeda Motor</div>
        <div class="card-foot"><span class="name">Teknik Sepeda Motor</span><span class="tag">TSM</span></div>
      </div>
      <div class="jurusan-card">
        <img src="images/jurusan_rpl.jpeg" alt="RPL">
        <div class="jurusan-label-hover">Rekayasa Perangkat Lunak</div>
        <div class="card-foot"><span class="name">Rekayasa Perangkat Lunak</span><span class="tag">RPL</span></div>
      </div>
    </div>
  </div>
</section>

<!-- SPMB -->
<section class="spmb-section" id="spmb">
  <div class="section-inner">
    <div class="section-header reveal">
      <div class="section-tag">Penerimaan Siswa Baru</div>
      <h2>SPMB <em>2026/2027</em></h2>
      <p>Daftarkan dirimu sekarang dan raih masa depan bersama kami!</p>
    </div>
    <div class="spmb-wrap">
      <div class="spmb-poster reveal-left">
        <div class="spmb-poster-glow"></div>
        <img src="images/spmb.jpeg" alt="Poster SPMB">
      </div>
      <div class="spmb-info reveal-right">
        <h3>Seleksi Penerimaan Murid Baru Gelombang 3</h3>
        <p>Dapatkan potongan khusus <strong style="color:var(--o1)">Rp250.000</strong> bagi pendaftar ulang di bulan Maret–Mei 2026. Kuota terbatas, segera daftarkan dirimu!</p>
        <ul class="spmb-steps">
          <li><span class="step-num">1</span> Isi formulir pendaftaran online</li>
          <li><span class="step-num">2</span> Lengkapi dokumen persyaratan</li>
          <li><span class="step-num">3</span> Ikuti seleksi & wawancara</li>
          <li><span class="step-num">4</span> Pengumuman hasil seleksi</li>
          <li><span class="step-num">5</span> Daftar ulang & bayar administrasi</li>
        </ul>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
          <a href="form-daftar.php" class="btn btn-primary ripple">✦ Daftar Online</a>
          <a href="https://ppdb.smkmuh1-skh.sch.id/" target="_blank" class="btn btn-outline ripple">Website Resmi →</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PENDAFTARAN -->
<section class="daftar-section" id="daftar">
  <div class="section-inner">
    <div class="section-header reveal">
      <div class="section-tag">Formulir Pendaftaran</div>
      <h2>Daftar <em>Calon Siswa</em></h2>
      <p>Isi data dengan lengkap dan benar untuk menyelesaikan pendaftaran.</p>
    </div>
    <div class="form-card reveal">
      <form action="proses-pendaftaran.php" method="POST" id="formDaftar">
        <div class="form-grid">
          <div class="form-group fg-full">
            <label>Nama Lengkap *</label>
            <input type="text" name="nama" placeholder="Masukkan nama lengkap..." required>
          </div>
          <div class="form-group fg-full">
            <label>Alamat</label>
            <textarea name="alamat" placeholder="Jalan, kelurahan, kota..."></textarea>
          </div>
          <div class="form-group">
            <label>Jenis Kelamin</label>
            <div class="select-wrap">
              <select name="jenis_kelamin">
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label>Agama</label>
            <div class="select-wrap">
              <select name="agama">
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Katolik">Katolik</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
              </select>
            </div>
          </div>
          <div class="form-group fg-full">
            <label>Sekolah Asal</label>
            <input type="text" name="sekolah_asal" placeholder="Nama sekolah asal (SMP/MTs)...">
          </div>
        </div>
        <div style="display:flex;gap:12px;margin-top:8px;flex-wrap:wrap;">
          <button type="submit" class="btn btn-primary ripple" id="submitBtn">✦ Kirim Pendaftaran</button>
          <a href="list-siswa.php" class="btn btn-outline ripple">Lihat Data →</a>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- PROFIL PEMBUAT -->
<section class="profil-section" id="pembuat">
  <div class="section-inner">
    <div class="profil-wrap reveal">
      <div class="profil-photo-wrap">
        <div class="profil-photo-ring-outer">
          <div class="profil-photo-inner">
            <img src="images/foto_rafi.jpeg" alt="Rafi">
          </div>
        </div>
        <div class="profil-photo-ring-inner"></div>
        <div class="profil-pulse"></div>
        <div class="profil-pulse2"></div>
      </div>
      <div class="profil-info">
        <div class="profil-tag">👨‍💻 Pembuat Website</div>
        <h2>Fathiqurahman Rafi<br>Darul Adam</h2>
        <p class="kelas">Kelas <span>X RPL 2</span> · SMK Muhammadiyah 1 Sukoharjo</p>
        <p class="profil-desc">Siswa jurusan Rekayasa Perangkat Lunak yang antusias dalam pengembangan web dan teknologi. Website ini dibuat sebagai tugas mata pelajaran Pemrograman Web dengan PHP & MySQL.</p>
        <div class="profil-badges">
          <span class="profil-badge">🖥️ Web Developer</span>
          <span class="profil-badge">📱 RPL Student</span>
          <span class="profil-badge">⚡ PHP & MySQL</span>
          <span class="profil-badge">🎨 UI Design</span>
        </div>
        <div class="profil-socials">
          <a href="https://instagram.com/rafz_del_rey_83" target="_blank" class="social-btn social-ig">
            📸 @rafz_del_rey_83
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-inner">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="logo-row">
          <img src="images/logo.jpeg" alt="Logo">
          <div class="name">SMK Muhammadiyah 1 Sukoharjo</div>
        </div>
        <p>Sekolah kejuruan berbasis Islam yang unggul dalam kompetensi teknologi dan siap mencetak generasi berdaya saing global.</p>
      </div>
      <div class="footer-col">
        <h4>Navigasi</h4>
        <ul>
          <li><a href="#profil">Profil Sekolah</a></li>
          <li><a href="#jurusan">Jurusan</a></li>
          <li><a href="#spmb">SPMB 2026/2027</a></li>
          <li><a href="form-daftar.php">Pendaftaran</a></li>
          <li><a href="list-siswa.php">Data Siswa</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Kontak</h4>
        <ul>
          <li>📍 JL. Anggrek No.2, Sukoharjo</li>
          <li>📞 0856-4750-2098</li>
          <li>📱 @smk.mutuharjo</li>
          <li>🌐 ppdb.smkmuh1-skh.sch.id</li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2026 SMK Muhammadiyah 1 Sukoharjo. All rights reserved.</span>
      <span>Dibuat oleh <span class="credit">Fathiqurahman Rafi Darul Adam</span> · X RPL 2</span>
    </div>
  </div>
</footer>

<!-- TOAST -->
<div class="toast" id="toast">✅ Berhasil!</div>

<script>
// ── PAGE LOADER ──
window.addEventListener('load', () => {
  setTimeout(() => {
    document.getElementById('pageLoader').classList.add('hidden');
  }, 1800);
});

// ── CUSTOM CURSOR ──
const cursor = document.getElementById('cursor');
const ring = document.getElementById('cursorRing');
let mx=0,my=0,rx=0,ry=0;
document.addEventListener('mousemove', e => {
  mx=e.clientX; my=e.clientY;
  cursor.style.left=mx+'px'; cursor.style.top=my+'px';
});
function animRing(){
  rx+=(mx-rx)*0.12; ry+=(my-ry)*0.12;
  ring.style.left=rx+'px'; ring.style.top=ry+'px';
  requestAnimationFrame(animRing);
}
animRing();
document.querySelectorAll('a,button,.jurusan-card,.vm-card,.stat,.info-list li').forEach(el => {
  el.addEventListener('mouseenter',()=>{cursor.classList.add('hover');ring.classList.add('hover')});
  el.addEventListener('mouseleave',()=>{cursor.classList.remove('hover');ring.classList.remove('hover')});
});

// ── SCROLL REVEAL ──
const obs = new IntersectionObserver((entries) => {
  entries.forEach((e,i) => {
    if(e.isIntersecting) setTimeout(()=>e.target.classList.add('visible'), i*100);
  });
},{threshold:0.08});
document.querySelectorAll('.reveal,.reveal-left,.reveal-right').forEach(el=>obs.observe(el));

// ── NAVBAR SCROLL ──
window.addEventListener('scroll',()=>{
  document.getElementById('navbar').classList.toggle('scrolled',window.scrollY>40);
});

// ── SMOOTH SCROLL ──
document.querySelectorAll('a[href^="#"]').forEach(a=>{
  a.addEventListener('click',function(e){
    const t=document.querySelector(this.getAttribute('href'));
    if(t){e.preventDefault();t.scrollIntoView({behavior:'smooth',block:'start'})}
  });
});

// ── RIPPLE EFFECT ──
document.querySelectorAll('.ripple').forEach(btn=>{
  btn.addEventListener('click',function(e){
    const r=document.createElement('span');
    const rect=this.getBoundingClientRect();
    const size=Math.max(rect.width,rect.height);
    r.className='ripple-effect';
    r.style.cssText=`width:${size}px;height:${size}px;left:${e.clientX-rect.left-size/2}px;top:${e.clientY-rect.top-size/2}px`;
    this.appendChild(r);
    setTimeout(()=>r.remove(),700);
  });
});

// ── FORM SUBMIT ──
document.getElementById('formDaftar').addEventListener('submit',function(){
  const btn=document.getElementById('submitBtn');
  btn.innerHTML='⏳ Memproses...';
  btn.style.opacity='0.75';
  btn.disabled=true;
});

// ── ACTIVE NAV ──
window.addEventListener('scroll',()=>{
  const secs=document.querySelectorAll('section[id]');
  const links=document.querySelectorAll('.nav-links a');
  let cur='';
  secs.forEach(s=>{if(window.scrollY>=s.offsetTop-100)cur=s.id});
  links.forEach(a=>{
    a.classList.remove('active');
    if(a.getAttribute('href')==='#'+cur)a.classList.add('active');
    if(a.getAttribute('href')==='index.php'&&!cur)a.classList.add('active');
  });
});
</script>
</body>
</html>