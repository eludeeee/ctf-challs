<?php
if (!defined('APP_ROOT')) { http_response_code(404); exit('Not Found'); }
dash_head('Admin Panel'); dash_sidebar('profile', $me);
dash_topbar('Admin Panel', 'Panel Administrator • Personalisasi Akun', $me);
echo $profile_notice; ?>
    <div class="panels">
      <div class="panel" style="text-align:center;">
        <h3>Foto Saat Ini</h3><p class="muted">Preview avatar admin</p>
        <?php if ($profile_uploaded): ?>
          <img class="avatar-preview" src="<?= htmlspecialchars($profile_uploaded) ?>" alt="avatar" onerror="this.style.display='none'">
          <p style="margin-top:14px;"><a href="<?= htmlspecialchars($profile_uploaded) ?>">🔗 <?= htmlspecialchars($profile_uploaded) ?></a></p>
        <?php else: ?>
          <div class="avatar-preview" style="display:inline-grid; place-items:center; font-size:44px;">👤</div>
        <?php endif; ?>
      </div>
      <div class="panel">
        <h3>Upload Foto Baru</h3><p class="muted">Unggah foto profil untuk akun admin toko kamu.</p>
        <form method="POST" enctype="multipart/form-data" action="?page=profile">
          <div class="upload-box"><div class="big">🖼️</div>
            <p style="color:var(--muted); margin:0 0 14px;">Seret & lepas atau pilih foto dari perangkatmu</p>
            <input type="file" name="avatar" required style="color:var(--muted);"><br><br>
            <button type="submit" class="btn btn-primary">Unggah Foto Profil</button>
          </div>
        </form>
        <p class="muted" style="margin-top:14px; font-size:12px;">Maks 2MB. Mendukung berbagai format gambar (JPG, PNG, GIF, WEBP).</p>
      </div>
    </div>
    <?php dash_foot();
