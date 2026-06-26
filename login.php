<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin — SMK Muhammadiyah 1 Sukoharjo</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body{display:flex;align-items:center;justify-content:center;min-height:100vh;overflow:hidden;
      background:linear-gradient(135deg,#1e0e00 0%,#3d1f05 50%,#2a1000 100%);}

    /* BG ORBS */
    .bg-orb{position:fixed;border-radius:50%;filter:blur(80px);pointer-events:none;z-index:0}
    .bg-orb-1{width:600px;height:600px;top:-150px;right:-150px;
      background:radial-gradient(circle,rgba(232,99,26,0.2),transparent 70%);
      animation:orbFloat 8s ease-in-out infinite;}
    .bg-orb-2{width:400px;height:400px;bottom:-100px;left:-100px;
      background:radial-gradient(circle,rgba(245,147,66,0.15),transparent 70%);
      animation:orbFloat 10s ease-in-out infinite reverse;}
    .bg-orb-3{width:250px;height:250px;top:50%;left:50%;transform:translate(-50%,-50%);
      background:radial-gradient(circle,rgba(232,99,26,0.08),transparent 70%);
      animation:orbFloat 6s ease-in-out infinite 2s;}
    @keyframes orbFloat{0%,100%{transform:translateY(0) scale(1)}50%{transform:translateY(-30px) scale(1.05)}}

    /* BG PATTERN */
    .bg-pattern{
      position:fixed;inset:0;z-index:0;
      background-image:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23e8631a' fill-opacity='0.04'%3E%3Ccircle cx='30' cy='30' r='1.5'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* LOGIN WRAPPER */
    .login-wrap{
      position:relative;z-index:1;
      width:100%;max-width:440px;
      padding:20px;
      animation:loginEntry 0.9s cubic-bezier(0.16,1,0.3,1) both;
    }
    @keyframes loginEntry{
      from{opacity:0;transform:translateY(40px) scale(0.96)}
      to{opacity:1;transform:translateY(0) scale(1)}
    }

    /* LOGO AREA */
    .login-logo-wrap{text-align:center;margin-bottom:32px}
    .login-logo-ring{
      display:inline-block;
      width:90px;height:90px;border-radius:50%;padding:4px;
      background:conic-gradient(var(--o1),var(--o2),#fbbf24,var(--o2),var(--o1));
      animation:spinSlow 6s linear infinite;
      box-shadow:0 0 40px rgba(232,99,26,0.4);
      margin-bottom:20px;
    }
    @keyframes spinSlow{to{transform:rotate(360deg)}}
    .login-logo-inner{
      width:100%;height:100%;border-radius:50%;
      overflow:hidden;border:4px solid #1e0e00;
    }
    .login-logo-inner img{width:100%;height:100%;object-fit:cover}
    .login-school-name{
      font-family:'Cormorant Garamond',serif;
      font-size:1.3rem;font-weight:700;color:white;
      margin-bottom:4px;letter-spacing:-0.01em;
    }
    .login-school-sub{
      font-size:0.72rem;color:rgba(255,255,255,0.45);
      text-transform:uppercase;letter-spacing:0.12em;
    }

    /* CARD */
    .login-card{
      background:rgba(253,246,238,0.97);
      border:1px solid rgba(232,99,26,0.15);
      border-radius:24px;padding:40px;
      box-shadow:0 32px 80px rgba(0,0,0,0.4),0 0 0 1px rgba(232,99,26,0.1);
      position:relative;overflow:hidden;
    }
    .login-card::before{
      content:'';position:absolute;top:0;left:0;right:0;height:4px;
      background:linear-gradient(90deg,var(--o1),var(--o2),var(--o3),var(--o2),var(--o1));
      background-size:200% 100%;
      animation:shimmer 3s linear infinite;
    }
    @keyframes shimmer{0%{background-position:200% 0}100%{background-position:-200% 0}}

    .login-card::after{
      content:'';position:absolute;bottom:-60px;right:-60px;
      width:180px;height:180px;
      background:radial-gradient(circle,rgba(232,99,26,0.06),transparent 70%);
      border-radius:50%;pointer-events:none;
    }

    .login-title{
      font-family:'Cormorant Garamond',serif;
      font-size:1.7rem;font-weight:700;color:var(--text);
      margin-bottom:6px;text-align:center;
    }
    .login-sub{
      font-size:0.82rem;color:var(--muted);text-align:center;
      margin-bottom:28px;
    }

    /* FORM */
    .login-form-group{margin-bottom:20px;position:relative}
    .login-form-group label{
      display:block;font-size:0.75rem;font-weight:700;
      letter-spacing:0.08em;text-transform:uppercase;
      color:var(--text2);margin-bottom:8px;
    }
    .input-wrap{position:relative}
    .input-wrap .input-icon{
      position:absolute;left:14px;top:50%;transform:translateY(-50%);
      font-size:1rem;color:var(--muted);pointer-events:none;
      transition:color 0.3s;
    }
    .input-wrap input{
      width:100%;padding:13px 16px 13px 44px;
      background:white;border:1.5px solid var(--border);
      border-radius:12px;font-family:'Plus Jakarta Sans',sans-serif;
      font-size:0.93rem;color:var(--text);outline:none;
      transition:all 0.3s ease;
    }
    .input-wrap input:focus{
      border-color:var(--o1);
      box-shadow:0 0 0 4px rgba(232,99,26,0.1);
      transform:translateY(-1px);
    }
    .input-wrap input:focus + .input-icon,
    .input-wrap:focus-within .input-icon{color:var(--o1)}

    .toggle-pass{
      position:absolute;right:14px;top:50%;transform:translateY(-50%);
      background:none;border:none;cursor:pointer;
      font-size:1rem;color:var(--muted);padding:4px;
      transition:color 0.2s;
    }
    .toggle-pass:hover{color:var(--o1)}

    /* ERROR */
    .login-error{
      background:rgba(220,38,38,0.08);
      border:1px solid rgba(220,38,38,0.2);
      border-left:3px solid #dc2626;
      border-radius:10px;padding:12px 16px;
      font-size:0.83rem;color:#dc2626;
      margin-bottom:20px;
      display:flex;align-items:center;gap:8px;
      animation:shake 0.4s cubic-bezier(0.36,0.07,0.19,0.97) both;
    }
    @keyframes shake{
      10%,90%{transform:translateX(-2px)}
      20%,80%{transform:translateX(3px)}
      30%,50%,70%{transform:translateX(-4px)}
      40%,60%{transform:translateX(4px)}
    }

    /* SUBMIT BTN */
    .login-btn{
      width:100%;padding:14px;
      background:linear-gradient(135deg,var(--o1),var(--o2));
      color:white;border:none;border-radius:12px;
      font-family:'Plus Jakarta Sans',sans-serif;
      font-size:0.92rem;font-weight:700;
      cursor:pointer;letter-spacing:0.04em;
      box-shadow:0 4px 20px rgba(232,99,26,0.35);
      transition:all 0.35s cubic-bezier(0.34,1.56,0.64,1);
      position:relative;overflow:hidden;
      display:flex;align-items:center;justify-content:center;gap:8px;
    }
    .login-btn::before{
      content:'';position:absolute;inset:0;
      background:rgba(255,255,255,0.15);
      transform:translateX(-100%);transition:transform 0.4s ease;
    }
    .login-btn:hover::before{transform:translateX(100%)}
    .login-btn:hover{
      transform:translateY(-2px);
      box-shadow:0 8px 28px rgba(232,99,26,0.45);
    }
    .login-btn:active{transform:scale(0.97)}

    /* DIVIDER */
    .login-divider{
      display:flex;align-items:center;gap:12px;
      margin:20px 0;color:var(--muted);font-size:0.75rem;
    }
    .login-divider::before,.login-divider::after{
      content:'';flex:1;height:1px;background:var(--border);
    }

    /* BACK LINK */
    .back-link{
      display:flex;align-items:center;justify-content:center;gap:6px;
      font-size:0.82rem;color:var(--muted);text-decoration:none;
      transition:color 0.2s;
      margin-top:16px;
    }
    .back-link:hover{color:var(--o1)}

    /* SECURITY BADGE */
    .security-badge{
      display:flex;align-items:center;justify-content:center;gap:6px;
      font-size:0.72rem;color:rgba(255,255,255,0.35);
      margin-top:20px;text-align:center;
    }

    /* LOADING STATE */
    .spinner{
      width:18px;height:18px;border:2px solid rgba(255,255,255,0.3);
      border-top-color:white;border-radius:50%;
      animation:spin 0.7s linear infinite;display:none;
    }
    @keyframes spin{to{transform:rotate(360deg)}}
  </style>
</head>
<body>

<!-- CURSOR -->
<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<!-- BG -->
<div class="bg-orb bg-orb-1"></div>
<div class="bg-orb bg-orb-2"></div>
<div class="bg-orb bg-orb-3"></div>
<div class="bg-pattern"></div>

<div class="login-wrap">

  <!-- LOGO -->
  <div class="login-logo-wrap">
    <div class="login-logo-ring">
      <div class="login-logo-inner">
        <img src="images/logo.jpeg" alt="Logo SMK">
      </div>
    </div>
    <div class="login-school-name">SMK Muhammadiyah 1 Sukoharjo</div>
    <div class="login-school-sub">Panel Admin · Data Calon Siswa</div>
  </div>

  <!-- CARD -->
  <div class="login-card">
    <h2 class="login-title">Selamat Datang 👋</h2>
    <p class="login-sub">Masuk untuk mengelola data calon siswa</p>

    <?php if(isset($_GET['error'])): ?>
    <div class="login-error">
      ⚠️ Username atau password salah. Coba lagi.
    </div>
    <?php endif; ?>

    <?php if(isset($_GET['logout'])): ?>
    <div style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);border-left:3px solid #10b981;border-radius:10px;padding:12px 16px;font-size:0.83rem;color:#059669;margin-bottom:20px;display:flex;align-items:center;gap:8px;">
      ✓ Kamu telah berhasil keluar.
    </div>
    <?php endif; ?>

    <form action="cek-login.php" method="POST" id="loginForm">

      <div class="login-form-group">
        <label>Username</label>
        <div class="input-wrap">
          <span class="input-icon">👤</span>
          <input type="text" name="username" placeholder="Masukkan username..." required autocomplete="off">
        </div>
      </div>

      <div class="login-form-group">
        <label>Password</label>
        <div class="input-wrap" style="position:relative">
          <span class="input-icon">🔒</span>
          <input type="password" name="password" id="passInput" placeholder="Masukkan password..." required>
          <button type="button" class="toggle-pass" id="togglePass" title="Tampilkan password">👁️</button>
        </div>
      </div>

      <button type="submit" class="login-btn" id="loginBtn">
        <span id="btnText">🔐 Masuk ke Panel Admin</span>
        <div class="spinner" id="spinner"></div>
      </button>

    </form>

    <div class="login-divider">atau</div>

    <a href="index.php" class="back-link">← Kembali ke Halaman Utama</a>
  </div>

  <div class="security-badge">
    🔒 Halaman ini dilindungi · Hanya untuk Admin
  </div>

</div>

<script>
// CURSOR
const cursor=document.getElementById('cursor');
const ring=document.getElementById('cursorRing');
let mx=0,my=0,rx=0,ry=0;
document.addEventListener('mousemove',e=>{
  mx=e.clientX;my=e.clientY;
  cursor.style.left=mx+'px';cursor.style.top=my+'px';
});
(function animRing(){
  rx+=(mx-rx)*0.12;ry+=(my-ry)*0.12;
  ring.style.left=rx+'px';ring.style.top=ry+'px';
  requestAnimationFrame(animRing);
})();
document.querySelectorAll('input,button,a').forEach(el=>{
  el.addEventListener('mouseenter',()=>{cursor.classList.add('hover');ring.classList.add('hover')});
  el.addEventListener('mouseleave',()=>{cursor.classList.remove('hover');ring.classList.remove('hover')});
});

// TOGGLE PASSWORD
document.getElementById('togglePass').addEventListener('click',function(){
  const inp=document.getElementById('passInput');
  if(inp.type==='password'){inp.type='text';this.textContent='🙈'}
  else{inp.type='password';this.textContent='👁️'}
});

// LOADING STATE
document.getElementById('loginForm').addEventListener('submit',function(){
  document.getElementById('btnText').textContent='Memproses...';
  document.getElementById('spinner').style.display='block';
  document.getElementById('loginBtn').disabled=true;
  document.getElementById('loginBtn').style.opacity='0.8';
});
</script>
</body>
</html>