<?php
if (!defined('APP_ROOT')) { http_response_code(404); exit('Not Found'); }
dash_head('Dashboard');
dash_sidebar('dashboard', $me);
dash_topbar('Selamat datang kembali, ' . htmlspecialchars($me['username']) . ' 👋', 'Ringkasan performa tokomu • 15 Juli 2026', $me);
?>
    <!-- Pengumuman dari admin -->
    <div class="panel mb18" style="border-left:4px solid var(--brand);">
      <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
        <span class="ava" style="background:linear-gradient(135deg,#f43f5e,#8b5cf6);">A</span>
        <div style="flex:1;">
          <div style="font-weight:800;">ADMIN <span style="color:var(--muted); font-weight:500; font-size:13px;">&lt;admin@phar.com&gt;</span></div>
          <div style="color:var(--muted); font-size:12px;">📌 Disematkan • 14 Juli 2026, 09:12</div>
        </div>
        <span class="tag b">PENGUMUMAN</span>
      </div>
      <p style="margin:0; color:var(--txt);">
        Halo para <b>seller</b> 👋 Sistem login kami baru saja bermigrasi ke <b>JWT</b> untuk pengalaman
        yang lebih cepat dan lancar. Jika kamu mengalami kendala login atau sesi tiba-tiba keluar sendiri,
        coba logout lalu login ulang. Tim kami terus memantau kestabilan sistem selama masa rollout ini.
        Terima kasih atas pengertiannya! — <i>Tim Admin</i>
      </p>
    </div>
    <?php if (is_admin($me)): ?>
      <div class="alert alert-info mb18">🔓 Mode Administrator aktif. Kamu punya akses ke pengaturan lanjutan termasuk <a href="?page=profile">Admin Panel</a>.</div>
    <?php endif; ?>
    <div class="stats">
      <div class="stat"><div class="lbl"><span>Total Revenue</span><div class="ic">💰</div></div><div class="val">Rp 128,4jt</div><div class="delta up">▲ 12,4% dari bulan lalu</div></div>
      <div class="stat"><div class="lbl"><span>Pesanan</span><div class="ic">🧾</div></div><div class="val">1,204</div><div class="delta up">▲ 8,1% minggu ini</div></div>
      <div class="stat"><div class="lbl"><span>Pengunjung</span><div class="ic">👁️</div></div><div class="val">89,302</div><div class="delta down">▼ 2,3% dari kemarin</div></div>
      <div class="stat"><div class="lbl"><span>Konversi</span><div class="ic">🎯</div></div><div class="val">3,84%</div><div class="delta up">▲ 0,6%</div></div>
    </div>
    <div class="panels">
      <div class="panel">
        <h3>Grafik Penjualan</h3><p class="muted">Pendapatan 7 hari terakhir (dalam juta Rupiah)</p>
        <div class="chart">
          <div class="bar" style="height:55%"><span>Sen</span></div><div class="bar" style="height:72%"><span>Sel</span></div>
          <div class="bar" style="height:48%"><span>Rab</span></div><div class="bar" style="height:85%"><span>Kam</span></div>
          <div class="bar" style="height:66%"><span>Jum</span></div><div class="bar" style="height:95%"><span>Sab</span></div>
          <div class="bar" style="height:78%"><span>Min</span></div>
        </div><div style="height:14px"></div>
      </div>
      <div class="panel">
        <h3>Kategori Terlaris</h3><p class="muted">Distribusi penjualan per kategori</p>
        <div class="donut"></div>
        <ul class="legend">
          <li><span class="dot" style="background:var(--brand)"></span> Elektronik — 45%</li>
          <li><span class="dot" style="background:var(--brand2)"></span> Fashion — 27%</li>
          <li><span class="dot" style="background:var(--accent)"></span> Rumah Tangga — 16%</li>
          <li><span class="dot" style="background:var(--card2)"></span> Lainnya — 12%</li>
        </ul>
      </div>
    </div>
    <div class="panel">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
        <h3 style="margin:0;">Pesanan Terbaru</h3><button class="btn btn-ghost" onclick="return false">Export CSV</button>
      </div>
      <table class="tbl"><thead><tr><th>Order ID</th><th>Produk</th><th>Pelanggan</th><th>Total</th><th>Status</th></tr></thead><tbody>
        <tr><td>#ORD-90241</td><td>Headset</td><td>Rina S.</td><td>Rp 299.000</td><td><span class="status ok">Selesai</span></td></tr>
        <tr><td>#ORD-90238</td><td>Smartwatch Ultra</td><td>Budi H.</td><td>Rp 749.000</td><td><span class="status pend">Dikirim</span></td></tr>
        <tr><td>#ORD-90233</td><td>Keyboard Mechanical</td><td>Sari W.</td><td>Rp 399.000</td><td><span class="status ok">Selesai</span></td></tr>
        <tr><td>#ORD-90230</td><td>Powerbank 20.000mAh</td><td>Andi P.</td><td>Rp 169.000</td><td><span class="status can">Dibatalkan</span></td></tr>
        <tr><td>#ORD-90228</td><td>Headset</td><td>Maya L.</td><td>Rp 299.000</td><td><span class="status pend">Diproses</span></td></tr>
      </tbody></table>
    </div>
    <?php dash_foot();
