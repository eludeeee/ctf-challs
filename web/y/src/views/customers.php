<?php
if (!defined('APP_ROOT')) { http_response_code(404); exit('Not Found'); }
dash_head('Customers'); dash_sidebar('customers', $me);
dash_topbar('Customers', 'Data pelanggan setia tokomu', $me);
$cust = [
  ['R','Rina Susanti','rina.s@gmail.com',42,'Rp 6.480.000','VIP','a'],['B','Budi Hartono','budi.h@gmail.com',18,'Rp 3.120.000','Reguler','b'],
  ['S','Sari Wulandari','sari.w@gmail.com',31,'Rp 5.010.000','VIP','a'],['A','Andi Pratama','andi.p@gmail.com',7,'Rp 980.000','Baru','g'],
  ['M','Maya Lestari','maya.l@gmail.com',24,'Rp 4.200.000','Reguler','b'],['D','Dewi Anggraini','dewi.a@gmail.com',12,'Rp 2.100.000','Reguler','b'],
]; ?>
    <div class="stats">
      <div class="stat"><div class="lbl"><span>Total Pelanggan</span><div class="ic">👥</div></div><div class="val">18.402</div><div class="delta up">▲ 6,2%</div></div>
      <div class="stat"><div class="lbl"><span>Pelanggan Baru</span><div class="ic">✨</div></div><div class="val">1.204</div><div class="delta up">bulan ini</div></div>
      <div class="stat"><div class="lbl"><span>Pelanggan VIP</span><div class="ic">👑</div></div><div class="val">892</div><div class="delta">≥ Rp 5jt</div></div>
      <div class="stat"><div class="lbl"><span>Retensi</span><div class="ic">🔁</div></div><div class="val">68%</div><div class="delta up">▲ 2,4%</div></div>
    </div>
    <div style="display:flex; justify-content:space-between; align-items:center;">
      <div class="filters"><button class="pill-tab active" onclick="return false">Semua</button><button class="pill-tab" onclick="return false">👑 VIP</button><button class="pill-tab" onclick="return false">Reguler</button><button class="pill-tab" onclick="return false">Baru</button></div>
      <button class="btn btn-primary" onclick="return false">📨 Kirim Broadcast</button>
    </div>
    <div class="panel">
      <table class="tbl"><thead><tr><th>Pelanggan</th><th>Email</th><th>Pesanan</th><th>Total Belanja</th><th>Segmen</th><th></th></tr></thead><tbody>
        <?php foreach ($cust as $c): ?>
        <tr><td><div style="display:flex; align-items:center; gap:10px;"><span class="ava"><?= $c[0] ?></span> <?= htmlspecialchars($c[1]) ?></div></td>
        <td style="color:var(--muted)"><?= htmlspecialchars($c[2]) ?></td><td><?= $c[3] ?></td><td><?= $c[4] ?></td>
        <td><span class="tag <?= $c[6] ?>"><?= $c[5] ?></span></td><td><button class="btn btn-ghost" onclick="return false">Lihat</button></td></tr>
        <?php endforeach; ?>
      </tbody></table>
    </div>
    <?php dash_foot();
