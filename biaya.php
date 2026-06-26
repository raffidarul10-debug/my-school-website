<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rincian Biaya — SMK Muhammadiyah 1 Sukoharjo</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* ── BIAYA PAGE SPECIFIC ── */
    .biaya-hero{
      background:linear-gradient(135deg,#1e0e00 0%,#3d1f05 50%,#2a1000 100%);
      padding:140px 40px 80px;text-align:center;position:relative;overflow:hidden;
    }
    .biaya-hero::before{
      content:'';position:absolute;inset:0;
      background-image:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23e8631a' fill-opacity='0.04'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/svg%3E");
      pointer-events:none;
    }
    .biaya-hero-orb{
      position:absolute;border-radius:50%;filter:blur(80px);pointer-events:none;
    }
    .biaya-hero-orb-1{
      width:500px;height:500px;top:-150px;right:-100px;
      background:radial-gradient(circle,rgba(232,99,26,0.15),transparent 70%);
      animation:orbFloat 8s ease-in-out infinite;
    }
    .biaya-hero-orb-2{
      width:300px;height:300px;bottom:-80px;left:-60px;
      background:radial-gradient(circle,rgba(245,147,66,0.1),transparent 70%);
      animation:orbFloat 10s ease-in-out infinite reverse;
    }
    @keyframes orbFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-25px)}}

    .biaya-hero-tag{
      display:inline-flex;align-items:center;gap:8px;
      background:rgba(232,99,26,0.15);color:var(--o2);
      border:1px solid rgba(232,99,26,0.3);border-radius:50px;
      padding:7px 18px;font-size:0.72rem;font-weight:700;
      letter-spacing:0.14em;text-transform:uppercase;margin-bottom:22px;
      animation:fadeUp 0.8s cubic-bezier(0.16,1,0.3,1) 0.2s both;
    }
    .biaya-hero h1{
      font-family:'Cormorant Garamond',serif;
      font-size:clamp(2.2rem,4.5vw,3.6rem);
      font-weight:700;color:white;line-height:1.1;margin-bottom:14px;
      animation:fadeUp 0.8s cubic-bezier(0.16,1,0.3,1) 0.3s both;
    }
    .biaya-hero h1 em{
      background:linear-gradient(135deg,var(--o1),var(--o3));
      -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
    }
    .biaya-hero p{
      color:rgba(255,255,255,0.6);font-size:0.97rem;max-width:520px;
      margin:0 auto 36px;line-height:1.75;
      animation:fadeUp 0.8s cubic-bezier(0.16,1,0.3,1) 0.4s both;
    }
    .biaya-hero-stats{
      display:inline-flex;gap:0;
      background:rgba(255,255,255,0.05);
      border:1px solid rgba(255,255,255,0.1);border-radius:16px;overflow:hidden;
      animation:fadeUp 0.8s cubic-bezier(0.16,1,0.3,1) 0.5s both;
    }
    .bhs{padding:20px 32px;text-align:center;border-right:1px solid rgba(255,255,255,0.08)}
    .bhs:last-child{border-right:none}
    .bhs-num{
      font-family:'Cormorant Garamond',serif;font-size:1.8rem;font-weight:700;
      background:linear-gradient(135deg,var(--o1),var(--o3));
      -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
      line-height:1;
    }
    .bhs-label{font-size:0.68rem;color:rgba(255,255,255,0.45);text-transform:uppercase;letter-spacing:0.1em;margin-top:4px}

    /* ── BREADCRUMB ── */
    .breadcrumb{
      background:white;border-bottom:1px solid var(--border);
      padding:14px 40px;
      display:flex;align-items:center;gap:8px;
      font-size:0.8rem;color:var(--muted);
    }
    .breadcrumb a{color:var(--o1);text-decoration:none;font-weight:600;transition:opacity 0.2s}
    .breadcrumb a:hover{opacity:0.7}
    .breadcrumb span{color:var(--border2)}

    /* ── SECTION BIAYA ── */
    .biaya-section{background:var(--c1);padding:80px 0}
    .biaya-inner{max-width:1060px;margin:0 auto;padding:0 40px}

    /* ── INFO CARD ── */
    .info-banner{
      background:linear-gradient(135deg,rgba(232,99,26,0.08),rgba(245,147,66,0.05));
      border:1px solid rgba(232,99,26,0.2);border-left:4px solid var(--o1);
      border-radius:var(--r-sm);padding:20px 24px;margin-bottom:48px;
      display:flex;align-items:flex-start;gap:14px;
      animation:fadeUp 0.7s cubic-bezier(0.16,1,0.3,1) 0.1s both;
    }
    .info-banner .icon{font-size:1.4rem;flex-shrink:0;margin-top:2px}
    .info-banner p{font-size:0.88rem;color:var(--text2);line-height:1.7}
    .info-banner strong{color:var(--o1)}

    /* ── BIAYA CARD ── */
    .biaya-card{
      background:white;border:1px solid var(--border);
      border-radius:var(--r);overflow:hidden;margin-bottom:32px;
      box-shadow:0 4px 20px var(--shadow2);
      transition:transform 0.4s cubic-bezier(0.34,1.56,0.64,1),box-shadow 0.4s;
    }
    .biaya-card:hover{transform:translateY(-4px);box-shadow:0 12px 40px var(--shadow2)}

    .biaya-card-header{
      background:linear-gradient(135deg,var(--o1),var(--o2));
      padding:22px 28px;display:flex;align-items:center;gap:14px;
    }
    .biaya-card-header .hicon{
      width:44px;height:44px;background:rgba(255,255,255,0.15);
      border-radius:12px;display:flex;align-items:center;justify-content:center;
      font-size:1.3rem;flex-shrink:0;
    }
    .biaya-card-header h3{
      font-family:'Cormorant Garamond',serif;
      font-size:1.4rem;font-weight:700;color:white;
    }
    .biaya-card-header p{font-size:0.8rem;color:rgba(255,255,255,0.75);margin-top:2px}

    .biaya-card-body{padding:28px}

    /* ── COMPARISON TABLE ── */
    .comp-table{width:100%;border-collapse:collapse;font-size:0.88rem}
    .comp-table thead tr{background:var(--c2)}
    .comp-table thead th{
      padding:14px 20px;text-align:center;
      font-size:0.75rem;font-weight:800;letter-spacing:0.1em;text-transform:uppercase;
      color:var(--text);border-bottom:2px solid var(--border2);
    }
    .comp-table thead th:first-child{text-align:left}
    .comp-table thead th.smk-col{
      background:linear-gradient(135deg,rgba(232,99,26,0.1),rgba(245,147,66,0.06));
      color:var(--o1);border-bottom:2px solid var(--o1);
    }
    .comp-table tbody tr{
      border-bottom:1px solid var(--border);
      transition:background 0.2s;
    }
    .comp-table tbody tr:last-child{border-bottom:none}
    .comp-table tbody tr:hover{background:rgba(232,99,26,0.02)}
    .comp-table tbody td{
      padding:14px 20px;color:var(--text2);vertical-align:middle;
    }
    .comp-table tbody td.smk-col{
      background:rgba(232,99,26,0.02);text-align:center;
    }
    .comp-table tbody td.other-col{text-align:center}

    .tag-tidak{
      display:inline-flex;align-items:center;gap:5px;
      background:#dcfce7;color:#16a34a;
      border:1px solid #bbf7d0;border-radius:50px;
      padding:4px 12px;font-size:0.75rem;font-weight:700;
    }
    .tag-bayar{
      display:inline-flex;align-items:center;gap:5px;
      background:#fee2e2;color:#dc2626;
      border:1px solid #fecaca;border-radius:50px;
      padding:4px 12px;font-size:0.75rem;font-weight:700;
    }

    /* ── HIGHLIGHT ROW ── */
    .highlight-row{
      background:linear-gradient(135deg,rgba(232,99,26,0.05),rgba(245,147,66,0.03)) !important;
    }
    .highlight-row td{font-weight:600 !important;color:var(--text) !important}

    /* ── BIAYA MASUK DETAIL ── */
    .biaya-masuk-grid{
      display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:8px;
    }
    .bm-box{
      border-radius:var(--r-sm);padding:24px;border:1px solid var(--border);
    }
    .bm-box.smk{
      background:linear-gradient(135deg,rgba(232,99,26,0.06),rgba(245,147,66,0.03));
      border-color:rgba(232,99,26,0.2);
    }
    .bm-box.other{background:var(--c2);border-color:var(--border2)}
    .bm-box .bm-title{
      font-size:0.7rem;font-weight:800;letter-spacing:0.12em;text-transform:uppercase;
      margin-bottom:14px;padding-bottom:10px;border-bottom:1px solid var(--border);
    }
    .bm-box.smk .bm-title{color:var(--o1)}
    .bm-box.other .bm-title{color:var(--muted)}
    .bm-price{
      font-family:'Cormorant Garamond',serif;
      font-size:1.8rem;font-weight:700;color:var(--text);margin-bottom:4px;
    }
    .bm-box.smk .bm-price{color:var(--o1)}
    .bm-sub{font-size:0.8rem;color:var(--muted);margin-bottom:16px}
    .bm-list{list-style:none;font-size:0.85rem;color:var(--text2)}
    .bm-list li{
      padding:7px 0;border-bottom:1px solid rgba(0,0,0,0.05);
      display:flex;align-items:flex-start;gap:8px;
    }
    .bm-list li:last-child{border-bottom:none}
    .bm-list li::before{content:'→';color:var(--o1);font-weight:700;flex-shrink:0}
    .bm-list.sub li{padding:5px 0 5px 20px;font-size:0.82rem;color:var(--muted)}
    .bm-list.sub li::before{content:'·';color:var(--o3)}

    /* ── KESIMPULAN ── */
    .kesimpulan{
      background:linear-gradient(135deg,var(--o1),var(--o2));
      border-radius:var(--r);padding:36px 40px;margin-top:40px;
      display:flex;align-items:flex-start;gap:20px;
      box-shadow:0 8px 32px var(--shadow);
      position:relative;overflow:hidden;
    }
    .kesimpulan::before{
      content:'';position:absolute;top:-30px;right:-30px;
      width:150px;height:150px;
      background:rgba(255,255,255,0.06);border-radius:50%;
    }
    .kesimpulan::after{
      content:'';position:absolute;bottom:-40px;right:60px;
      width:100px;height:100px;
      background:rgba(255,255,255,0.04);border-radius:50%;
    }
    .kesimpulan .k-icon{
      font-size:2.2rem;flex-shrink:0;
      background:rgba(255,255,255,0.15);
      width:60px;height:60px;border-radius:16px;
      display:flex;align-items:center;justify-content:center;
    }
    .kesimpulan h4{
      font-family:'Cormorant Garamond',serif;
      font-size:1.3rem;font-weight:700;color:white;margin-bottom:8px;
    }
    .kesimpulan p{color:rgba(255,255,255,0.85);font-size:0.9rem;line-height:1.7}

    /* ── CTA SECTION ── */
    .cta-section{
      background:var(--c2);padding:70px 40px;text-align:center;
      border-top:1px solid var(--border);
    }
    .cta-section h3{
      font-family:'Cormorant Garamond',serif;
      font-size:2rem;font-weight:700;color:var(--text);margin-bottom:12px;
    }
    .cta-section p{color:var(--muted);font-size:0.93rem;margin-bottom:28px}

    @media(max-width:700px){
      .biaya-masuk-grid{grid-template-columns:1fr}
      .biaya-hero{padding:120px 20px 60px}
      .biaya-inner{padding:0 20px}
      .breadcrumb{padding:12px 20px}
      .biaya-hero-stats{flex-direction:column;width:100%}
      .bhs{border-right:none;border-bottom:1px solid rgba(255,255,255,0.08)}
      .bhs:last-child{border-bottom:none}
      .kesimpulan{flex-direction:column}
    }
  </style>
</head>
<body>

<!-- CUSTOM CURSOR -->
<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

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
    <a href="index.php">Beranda</a>
    <a href="index.php#profil">Profil</a>
    <a href="index.php#jurusan">Jurusan</a>
    <a href="index.php#spmb">SPMB</a>
    <a href="biaya.php" class="active">Biaya</a>
    <a href="form-daftar.php" class="nav-cta ripple">✦ Daftar Sekarang</a>
  </div>
</nav>

<!-- HERO -->
<div class="biaya-hero">
  <div class="biaya-hero-orb biaya-hero-orb-1"></div>
  <div class="biaya-hero-orb biaya-hero-orb-2"></div>
  <div style="position:relative;z-index:1;">
    <div class="biaya-hero-tag">💰 Transparansi Biaya Pendidikan</div>
    <h1>Uraian <em>Pembiayaan</em><br>SMK Muhammadiyah 1</h1>
    <p>Semua biaya dijelaskan secara transparan di awal. Tidak ada biaya tersembunyi selama 3 tahun pendidikan bersama kami.</p>
    <div class="biaya-hero-stats">
      <div class="bhs">
        <div class="bhs-num">Rp 2 Jt</div>
        <div class="bhs-label">Biaya Masuk</div>
      </div>
      <div class="bhs">
        <div class="bhs-num">Rp 375 Rb</div>
        <div class="bhs-label">BOP/Bulan</div>
      </div>
      <div class="bhs">
        <div class="bhs-num">0</div>
        <div class="bhs-label">Biaya Tersembunyi</div>
      </div>
      <div class="bhs">
        <div class="bhs-num">3 Tahun</div>
        <div class="bhs-label">Sudah Tercakup</div>
      </div>
    </div>
  </div>
</div>

<!-- BREADCRUMB -->
<div class="breadcrumb">
  <a href="index.php">🏠 Beranda</a>
  <span>›</span>
  <span style="color:var(--text);">Rincian Biaya</span>
</div>

<!-- MAIN CONTENT -->
<section class="biaya-section">
  <div class="biaya-inner">

    <!-- INFO BANNER -->
    <div class="info-banner reveal">
      <div class="icon">ℹ️</div>
      <p>Dalam hal pembiayaan, SMK Muhammadiyah 1 Sukoharjo sangat transparan — semua dijelaskan di awal sehingga <strong>tidak ada biaya yang tidak terinci</strong>. Biaya per bulan sudah mencakup seluruh keperluan siswa selama <strong>3 tahun pendidikan</strong>.</p>
    </div>

    <!-- CARD 1: BIAYA MASUK -->
    <div class="biaya-card reveal">
      <div class="biaya-card-header">
        <div class="hicon">🎒</div>
        <div>
          <h3>Biaya Masuk (Daftar Ulang)</h3>
          <p>Biaya awal yang dibayarkan satu kali saat pertama masuk sekolah</p>
        </div>
      </div>
      <div class="biaya-card-body">
        <div class="biaya-masuk-grid">

          <!-- SMK Muhammadiyah -->
          <div class="bm-box smk">
            <div class="bm-title">SMK Muhammadiyah 1 Sukoharjo</div>
            <div class="bm-price">Rp 2.000.000</div>
            <div class="bm-sub">Bisa diangsur Rp 500.000 · Sudah terinci lengkap</div>
            <ul class="bm-list">
              <li>
                <span><strong>A. Seragam Sekolah</strong>
                  <ul class="bm-list sub" style="margin-top:6px;">
                    <li>Seragam Hari Senin – Selasa (OSIS)</li>
                    <li>Seragam Hari Rabu – Kamis (Kejuruan)</li>
                    <li>Seragam Hari Jumat (Hizbul Wathan)</li>
                    <li>Seragam Bengkel (Werpack)</li>
                    <li>Seragam Olahraga</li>
                    <li>Seragam Tapak Suci</li>
                    <li>Atribut (Topi, Dasi, Ikat Pinggang, Kaos Kaki, 3 Kerudung bagi siswi)</li>
                  </ul>
                </span>
              </li>
              <li>B. Sepatu Safety</li>
              <li>C. PLS (Pengenalan Lingkungan Sekolah)</li>
              <li>D. Toolkit Kejuruan</li>
              <li>E. Kegiatan Pendidikan Karakter (Ketarunaan)</li>
            </ul>
          </div>

          <!-- Sekolah Lain -->
          <div class="bm-box other">
            <div class="bm-title">Sekolah Lain</div>
            <div class="bm-price" style="color:var(--muted);">Rp 1.500.000</div>
            <div class="bm-sub">Tanpa rincian kegunaan biaya</div>
            <ul class="bm-list">
              <li style="color:var(--muted);">Biaya masuk tanpa penjelasan rincian penggunaan dana</li>
              <li style="color:var(--muted);">Tidak diketahui untuk apa saja biaya digunakan</li>
            </ul>
          </div>

        </div>
      </div>
    </div>

    <!-- CARD 2: BIAYA PER BULAN -->
    <div class="biaya-card reveal">
      <div class="biaya-card-header">
        <div class="hicon">📅</div>
        <div>
          <h3>Biaya Per Bulan</h3>
          <p>Perbandingan biaya bulanan SMK Muhammadiyah 1 vs Sekolah Lain</p>
        </div>
      </div>
      <div class="biaya-card-body" style="padding:0;">
        <table class="comp-table">
          <thead>
            <tr>
              <th style="width:40%;">Komponen Biaya</th>
              <th class="smk-col" style="width:30%;">
                SMK Muhammadiyah 1<br>
                <span style="font-size:0.9rem;font-weight:900;color:var(--o1);">BOP Rp 375.000/bln</span>
              </th>
              <th style="width:30%;">
                Sekolah Lain<br>
                <span style="font-size:0.9rem;font-weight:700;color:var(--muted);">SPP Rp 150.000/bln</span>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Biaya Buku / LKS</td>
              <td class="smk-col"><span class="tag-tidak">✓ Tidak Bayar</span></td>
              <td class="other-col"><span class="tag-bayar">✕ Bayar</span></td>
            </tr>
            <tr>
              <td>Biaya Praktik Jurusan</td>
              <td class="smk-col"><span class="tag-tidak">✓ Tidak Bayar</span></td>
              <td class="other-col"><span class="tag-bayar">✕ Bayar</span></td>
            </tr>
            <tr>
              <td>Biaya Ujian (UTS, UAS, UN)</td>
              <td class="smk-col"><span class="tag-tidak">✓ Tidak Bayar</span></td>
              <td class="other-col"><span class="tag-bayar">✕ Bayar</span></td>
            </tr>
            <tr>
              <td>Asuransi Siswa</td>
              <td class="smk-col"><span class="tag-tidak">✓ Tidak Bayar</span></td>
              <td class="other-col"><span class="tag-bayar">✕ Bayar</span></td>
            </tr>
            <tr>
              <td>Biaya Kunjungan Industri</td>
              <td class="smk-col"><span class="tag-tidak">✓ Tidak Bayar</span></td>
              <td class="other-col"><span class="tag-bayar">✕ Bayar</span></td>
            </tr>
            <tr>
              <td>Biaya PKL (Praktik Kerja Lapangan)</td>
              <td class="smk-col"><span class="tag-tidak">✓ Tidak Bayar</span></td>
              <td class="other-col"><span class="tag-bayar">✕ Bayar</span></td>
            </tr>
            <tr>
              <td>Biaya Seragam Olahraga (tiap tahun ganti)</td>
              <td class="smk-col"><span class="tag-tidak">✓ Tidak Bayar</span></td>
              <td class="other-col"><span class="tag-bayar">✕ Bayar</span></td>
            </tr>
            <tr>
              <td>Daftar Ulang Setiap Kenaikan Kelas</td>
              <td class="smk-col"><span class="tag-tidak">✓ Tidak Bayar</span></td>
              <td class="other-col"><span class="tag-bayar">✕ Bayar</span></td>
            </tr>
            <tr>
              <td>Nyembelih Qurban di Sekolah</td>
              <td class="smk-col"><span class="tag-tidak">✓ Tidak Bayar</span></td>
              <td class="other-col"><span class="tag-bayar">✕ Bayar</span></td>
            </tr>
            <tr>
              <td>Kalender Tahunan</td>
              <td class="smk-col"><span class="tag-tidak">✓ Tidak Bayar</span></td>
              <td class="other-col"><span class="tag-bayar">✕ Bayar</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- KESIMPULAN -->
    <div class="kesimpulan reveal">
      <div class="k-icon">💡</div>
      <div>
        <h4>Kesimpulan</h4>
        <p>Biaya per bulan di SMK Muhammadiyah 1 Sukoharjo sudah mencakup seluruh keperluan biaya siswa dalam pendidikan. <strong>Tidak ada penarikan biaya tambahan lagi selain itu selama 3 tahun.</strong> Berbeda dengan sekolah lain yang biaya SPP-nya lebih murah namun masih banyak biaya tambahan yang harus dibayar di luar itu.</p>
      </div>
    </div>

  </div>
</section>

<!-- CTA -->
<div class="cta-section reveal">
  <img src="images/logo.jpeg" alt="Logo" style="width:64px;height:64px;border-radius:50%;object-fit:cover;border:3px solid var(--o1);margin-bottom:20px;box-shadow:0 4px 16px var(--shadow);">
  <h3>Tertarik Bergabung?</h3>
  <p>Daftarkan dirimu sekarang dan raih masa depan bersama SMK Muhammadiyah 1 Sukoharjo!</p>
  <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
    <a href="form-daftar.php" class="btn btn-primary ripple">✦ Daftar Sekarang</a>
    <a href="index.php#spmb" class="btn btn-outline ripple">Info SPMB →</a>
  </div>
</div>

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
          <li><a href="index.php#profil">Profil Sekolah</a></li>
          <li><a href="index.php#jurusan">Jurusan</a></li>
          <li><a href="index.php#spmb">SPMB 2026/2027</a></li>
          <li><a href="biaya.php">Rincian Biaya</a></li>
          <li><a href="form-daftar.php">Pendaftaran</a></li>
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

<script>
// CUSTOM CURSOR
const cursor = document.getElementById('cursor');
const ring = document.getElementById('cursorRing');
let mx=0,my=0,rx=0,ry=0;
document.addEventListener('mousemove',e=>{
  mx=e.clientX;my=e.clientY;
  cursor.style.left=mx+'px';cursor.style.top=my+'px';
});
function animRing(){
  rx+=(mx-rx)*0.12;ry+=(my-ry)*0.12;
  ring.style.left=rx+'px';ring.style.top=ry+'px';
  requestAnimationFrame(animRing);
}
animRing();
document.querySelectorAll('a,button,.biaya-card,.bm-box,.bhs').forEach(el=>{
  el.addEventListener('mouseenter',()=>{cursor.classList.add('hover');ring.classList.add('hover')});
  el.addEventListener('mouseleave',()=>{cursor.classList.remove('hover');ring.classList.remove('hover')});
});

// SCROLL REVEAL
const obs=new IntersectionObserver(entries=>{
  entries.forEach((e,i)=>{
    if(e.isIntersecting)setTimeout(()=>e.target.classList.add('visible'),i*100);
  });
},{threshold:0.08});
document.querySelectorAll('.reveal').forEach(el=>obs.observe(el));

// NAVBAR SCROLL
window.addEventListener('scroll',()=>{
  document.getElementById('navbar').classList.toggle('scrolled',window.scrollY>40);
});

// RIPPLE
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

// COUNT UP ANIMATION
function countUp(el,target,duration=1500){
  let start=0;
  const step=target/duration*16;
  const timer=setInterval(()=>{
    start+=step;
    if(start>=target){el.textContent=target;clearInterval(timer);}
    else el.textContent=Math.floor(start);
  },16);
}
</script>
</body>
</html>