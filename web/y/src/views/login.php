<!DOCTYPE html><html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PHAR CORP</title><link rel="stylesheet" href="assets/style.css">
</head><body>
<div class="nav">
  <a href="?page=home" class="brand" style="color:inherit; text-decoration:none;"><div class="logo">P</div><div>PHAR CORP<br><small>Seller Hub</small></div></a>
  <div class="nav-links"><a href="?page=home">← Kembali ke Beranda</a></div>
</div>
<div class="auth-wrap"><div class="auth-card">
  <h1>Masuk Seller</h1>
  <p class="muted">Kelola tokomu di PHAR CORP Seller Hub.</p>
  <?php if ($login_error): ?><div class="alert alert-error"><?= htmlspecialchars($login_error) ?></div><?php endif; ?>
  <form method="POST" action="?page=login">
    <div class="field"><label>Email</label><input type="email" name="email" placeholder="nama@phar.com" required autofocus></div>
    <div class="field"><label>Password</label><input type="password" name="password" placeholder="••••••••" required></div>
    <button type="submit" class="btn btn-primary btn-block">Masuk</button>
  </form>
  <div class="auth-links"><a href="?page=forgot">Lupa password?</a><span class="muted" style="font-size:13px;">Belum punya akun? Hubungi CS.</span></div>
  <div class="divider">butuh bantuan?</div>
  <a href="files/guide.pdf" class="btn btn-ghost btn-block" download>📘 Download Panduan Seller (Guide.pdf)</a>
</div></div>
</body></html>
