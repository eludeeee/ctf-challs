<?php
if (!defined('APP_ROOT')) { http_response_code(404); exit('Not Found'); }
dash_head('Orders'); dash_sidebar('orders', $me);
dash_topbar('Orders', 'Kelola semua pesanan tokomu', $me); ?>
    <div class="stats">
      <div class="stat"><div class="lbl"><span>Perlu Diproses</span><div class="ic">⏳</div></div><div class="val">37</div><div class="delta">butuh tindakan</div></div>
      <div class="stat"><div class="lbl"><span>Dikirim</span><div class="ic">🚚</div></div><div class="val">128</div><div class="delta up">on-track</div></div>
      <div class="stat"><div class="lbl"><span>Selesai</span><div class="ic">✅</div></div><div class="val">1.021</div><div class="delta up">▲ 8,1%</div></div>
      <div class="stat"><div class="lbl"><span>Dibatalkan</span><div class="ic">✖️</div></div><div class="val">18</div><div class="delta down">1,5%</div></div>
    </div>
    <div style="display:flex; justify-content:space-between; align-items:center;">
      <div class="filters">
        <button class="pill-tab active" onclick="return false">Semua</button><button class="pill-tab" onclick="return false">Perlu Diproses</button>
        <button class="pill-tab" onclick="return false">Dikirim</button><button class="pill-tab" onclick="return false">Selesai</button>
        <button class="pill-tab" onclick="return false">Dibatalkan</button>
      </div>
      <button class="btn btn-primary" onclick="return false">＋ Buat Pesanan Manual</button>
    </div>
    <div class="panel">
      <table class="tbl"><thead><tr><th>Order ID</th><th>Tanggal</th><th>Produk</th><th>Pelanggan</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
        <tr><td>#ORD-90241</td><td>15 Jul 2026</td><td>Headset</td><td>Rina Susanti</td><td>Rp 299.000</td><td><span class="status ok">Selesai</span></td><td><button class="btn btn-ghost" onclick="return false">Detail</button></td></tr>
        <tr><td>#ORD-90238</td><td>15 Jul 2026</td><td>Smartwatch Ultra</td><td>Budi Hartono</td><td>Rp 749.000</td><td><span class="status pend">Dikirim</span></td><td><button class="btn btn-ghost" onclick="return false">Detail</button></td></tr>
        <tr><td>#ORD-90236</td><td>14 Jul 2026</td><td>Keyboard Mechanical</td><td>Sari Wulandari</td><td>Rp 399.000</td><td><span class="status pend">Diproses</span></td><td><button class="btn btn-ghost" onclick="return false">Detail</button></td></tr>
        <tr><td>#ORD-90233</td><td>14 Jul 2026</td><td>Powerbank 20.000mAh</td><td>Andi Pratama</td><td>Rp 169.000</td><td><span class="status ok">Selesai</span></td><td><button class="btn btn-ghost" onclick="return false">Detail</button></td></tr>
        <tr><td>#ORD-90230</td><td>13 Jul 2026</td><td>Headset</td><td>Maya Lestari</td><td>Rp 299.000</td><td><span class="status can">Dibatalkan</span></td><td><button class="btn btn-ghost" onclick="return false">Detail</button></td></tr>
        <tr><td>#ORD-90228</td><td>13 Jul 2026</td><td>Smartwatch Ultra</td><td>Rizky Ananda</td><td>Rp 749.000</td><td><span class="status pend">Diproses</span></td><td><button class="btn btn-ghost" onclick="return false">Detail</button></td></tr>
        <tr><td>#ORD-90225</td><td>12 Jul 2026</td><td>Keyboard Mechanical</td><td>Dewi Anggraini</td><td>Rp 399.000</td><td><span class="status ok">Selesai</span></td><td><button class="btn btn-ghost" onclick="return false">Detail</button></td></tr>
      </tbody></table>
      <div style="display:flex; justify-content:space-between; align-items:center; margin-top:16px; color:var(--muted); font-size:13px;">
        <span>Menampilkan 6 dari 1.204 pesanan</span>
        <div class="filters" style="margin:0;"><button class="pill-tab" onclick="return false">‹ Prev</button><button class="pill-tab active" onclick="return false">1</button><button class="pill-tab" onclick="return false">2</button><button class="pill-tab" onclick="return false">3</button><button class="pill-tab" onclick="return false">Next ›</button></div>
      </div>
    </div>
    <?php dash_foot();
