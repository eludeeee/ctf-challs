<?php
if (!defined('APP_ROOT')) { http_response_code(404); exit('Not Found'); }
dash_head('Payouts'); dash_sidebar('payouts', $me);
dash_topbar('Payouts', 'Saldo & pencairan dana penjualan', $me); ?>
    <div class="grid-2c mb18">
      <div class="panel balance">
        <div style="opacity:.85; font-size:14px;">Saldo Tersedia</div><div class="amt">Rp 42.850.000</div>
        <div style="opacity:.85; font-size:13px;">Saldo tertahan: Rp 3.120.000</div>
        <div style="margin-top:18px; display:flex; gap:10px;"><button class="btn" style="background:#fff; color:#4c1d95;" onclick="return false">💸 Tarik Dana</button><button class="btn btn-ghost" style="border-color:rgba(255,255,255,.4); color:#fff;" onclick="return false">Riwayat</button></div>
      </div>
      <div class="panel">
        <h3>Rekening Pencairan</h3><p class="muted">Tujuan transfer dana</p>
        <div class="mini-stat mb18"><div class="ring">🏦</div><div><div class="v">BCA •••• 4021</div><div class="l">a.n. PHAR CORP SELLER</div></div></div>
        <button class="btn btn-ghost btn-block" onclick="return false">＋ Tambah Rekening</button>
      </div>
    </div>
    <div class="stats">
      <div class="stat"><div class="lbl"><span>Total Dicairkan</span><div class="ic">💰</div></div><div class="val">Rp 1,2 M</div><div class="delta up">sepanjang 2026</div></div>
      <div class="stat"><div class="lbl"><span>Bulan Ini</span><div class="ic">📅</div></div><div class="val">Rp 128,4 jt</div><div class="delta up">▲ 12,4%</div></div>
      <div class="stat"><div class="lbl"><span>Proses Pending</span><div class="ic">⏳</div></div><div class="val">Rp 3,1 jt</div><div class="delta">1-2 hari kerja</div></div>
      <div class="stat"><div class="lbl"><span>Biaya Admin</span><div class="ic">🧮</div></div><div class="val">1,5%</div><div class="delta">per transaksi</div></div>
    </div>
    <div class="panel">
      <h3 style="margin:0 0 14px;">Riwayat Pencairan</h3>
      <table class="tbl"><thead><tr><th>ID</th><th>Tanggal</th><th>Jumlah</th><th>Metode</th><th>Status</th></tr></thead><tbody>
        <tr><td>#PO-5521</td><td>14 Jul 2026</td><td>Rp 15.000.000</td><td>BCA •••• 4021</td><td><span class="status ok">Berhasil</span></td></tr>
        <tr><td>#PO-5498</td><td>10 Jul 2026</td><td>Rp 22.500.000</td><td>BCA •••• 4021</td><td><span class="status ok">Berhasil</span></td></tr>
        <tr><td>#PO-5470</td><td>07 Jul 2026</td><td>Rp 3.120.000</td><td>BCA •••• 4021</td><td><span class="status pend">Diproses</span></td></tr>
        <tr><td>#PO-5443</td><td>03 Jul 2026</td><td>Rp 18.000.000</td><td>BCA •••• 4021</td><td><span class="status ok">Berhasil</span></td></tr>
      </tbody></table>
    </div>
    <?php dash_foot();
