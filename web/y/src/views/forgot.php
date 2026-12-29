<!DOCTYPE html><html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PHAR CORP</title><link rel="stylesheet" href="assets/style.css">
</head><body>
<div class="nav">
  <a href="?page=home" class="brand" style="color:inherit; text-decoration:none;"><div class="logo">P</div><div>PHAR CORP<br><small>Seller Hub</small></div></a>
  <div class="nav-links"><a href="?page=login">← Kembali ke Login</a></div>
</div>
<div class="auth-wrap"><div class="auth-card">
  <h1>Lupa Password</h1>
  <p class="muted">Masukkan email seller kamu, kami akan mengirim link untuk reset password.</p>
  <?php if ($forgot_msg): ?><div class="alert alert-error"><?= htmlspecialchars($forgot_msg) ?></div><?php endif; ?>
  <form method="POST" action="?page=forgot">
    <div class="field"><label>Email Terdaftar</label><input type="email" name="email" placeholder="nama@phar.com" required autofocus></div>
    <button type="submit" class="btn btn-primary btn-block">Kirim Tautan Reset</button>
  </form>
  <div class="divider">atau</div>
  <a href="files/manual.pdf" class="btn btn-accent btn-block" download>📄 Panduan Reset Manual (Manual.pdf)</a>
  <div class="auth-links" style="justify-content:center;"><a href="?page=login">Ingat password? Masuk di sini</a></div>
</div></div>
</body></html>
