<?php
if (!defined('APP_ROOT')) { http_response_code(404); exit('Not Found'); }
dash_head('Promotions'); dash_sidebar('promotions', $me);
dash_topbar('Promotions', 'Kelola voucher & kampanye promo', $me);
$promos = [
  ['🔥','FLASH SALE 12.12','Diskon 40% semua elektronik','Aktif','g','Berakhir 3 hari lagi'],
  ['🎁','GRATIS ONGKIR','Min. belanja Rp 100.000','Aktif','g','Tanpa batas waktu'],
  ['🎉','WELCOME10','Diskon 10% pelanggan baru','Aktif','g','Otomatis'],
  ['💤','GAJIAN25','Diskon 25% akhir bulan','Terjadwal','a','Mulai 25 Jul 2026'],
]; ?>
    <div style="display:flex; justify-content:space-between; align-items:center;">
      <div class="filters"><button class="pill-tab active" onclick="return false">Semua</button><button class="pill-tab" onclick="return false">Aktif</button><button class="pill-tab" onclick="return false">Terjadwal</button><button class="pill-tab" onclick="return false">Berakhir</button></div>
      <button class="btn btn-primary" onclick="return false">＋ Buat Promo Baru</button>
    </div>
    <div class="grid-2 mb18">
      <?php foreach ($promos as $p): ?>
      <div class="panel">
        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
          <div class="mini-stat"><div class="ring"><?= $p[0] ?></div><div><div class="v" style="font-size:16px;"><?= htmlspecialchars($p[1]) ?></div><div class="l"><?= htmlspecialchars($p[2]) ?></div></div></div>
          <span class="tag <?= $p[4] ?>"><?= $p[3] ?></span>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:16px;">
          <span style="color:var(--muted); font-size:12px;">⏱️ <?= htmlspecialchars($p[5]) ?></span>
          <div style="display:flex; gap:8px;"><button class="btn btn-ghost" style="padding:8px 12px;" onclick="return false">Edit</button><label class="toggle"><input type="checkbox" checked onclick="return false"><span class="track"></span></label></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="panel">
      <h3 style="margin:0 0 14px;">Performa Voucher</h3>
      <table class="tbl"><thead><tr><th>Kode</th><th>Dipakai</th><th>Total Diskon</th><th>Konversi</th><th>Status</th></tr></thead><tbody>
        <tr><td>FLASH1212</td><td>2.104</td><td>Rp 84.160.000</td><td>4,2%</td><td><span class="status ok">Aktif</span></td></tr>
        <tr><td>GRATISONGKIR</td><td>5.881</td><td>Rp 58.810.000</td><td>6,1%</td><td><span class="status ok">Aktif</span></td></tr>
        <tr><td>WELCOME10</td><td>1.204</td><td>Rp 12.040.000</td><td>8,4%</td><td><span class="status ok">Aktif</span></td></tr>
      </tbody></table>
    </div>
    <?php dash_foot();
