<?php
if (!defined('APP_ROOT')) { http_response_code(404); exit('Not Found'); }
dash_head('Products'); dash_sidebar('products', $me);
dash_topbar('Products', 'Katalog produk tokomu', $me);
$products = [
  ['🎧','Headset','Rp 299.000',124,'Aktif','g'],['⌚','Smartwatch Ultra','Rp 749.000',58,'Aktif','g'],
  ['📱','Powerbank 20.000mAh','Rp 169.000',0,'Habis','a'],['⌨️','Keyboard Mechanical','Rp 399.000',33,'Aktif','g'],
  ['🖱️','Mouse Wireless RGB','Rp 149.000',210,'Aktif','g'],['🔌','Charger Fast 65W','Rp 199.000',12,'Stok Menipis','a'],
  ['🎮','Gamepad Bluetooth','Rp 259.000',77,'Aktif','g'],['💡','Lampu LED Strip','Rp 89.000',5,'Stok Menipis','a'],
]; ?>
    <div style="display:flex; justify-content:space-between; align-items:center;">
      <div class="filters"><button class="pill-tab active" onclick="return false">Semua (312)</button><button class="pill-tab" onclick="return false">Aktif (298)</button><button class="pill-tab" onclick="return false">Habis (8)</button><button class="pill-tab" onclick="return false">Arsip (6)</button></div>
      <button class="btn btn-primary" onclick="return false">＋ Tambah Produk</button>
    </div>
    <div class="grid-4">
      <?php foreach ($products as $p): ?>
      <div class="pcard"><div class="ph"><?= $p[0] ?></div><div class="pb">
        <h4><?= htmlspecialchars($p[1]) ?></h4>
        <div style="color:var(--accent); font-weight:800; margin-bottom:8px;"><?= $p[2] ?></div>
        <div style="display:flex; justify-content:space-between; align-items:center;"><span class="tag <?= $p[5] ?>"><?= $p[4] ?></span><span style="color:var(--muted); font-size:12px;">Stok: <?= $p[3] ?></span></div>
        <div style="display:flex; gap:8px; margin-top:12px;"><button class="btn btn-ghost" style="flex:1; padding:8px;" onclick="return false">✏️ Edit</button><button class="btn btn-ghost" style="padding:8px;" onclick="return false">🗑️</button></div>
      </div></div>
      <?php endforeach; ?>
    </div>
    <?php dash_foot();
