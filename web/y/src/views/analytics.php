<?php
if (!defined('APP_ROOT')) { http_response_code(404); exit('Not Found'); }
dash_head('Analytics'); dash_sidebar('analytics', $me);
dash_topbar('Analytics', 'Wawasan performa toko secara mendalam', $me); ?>
    <div class="filters">
      <button class="pill-tab active" onclick="return false">7 Hari</button><button class="pill-tab" onclick="return false">30 Hari</button>
      <button class="pill-tab" onclick="return false">3 Bulan</button><button class="pill-tab" onclick="return false">1 Tahun</button>
      <button class="pill-tab" onclick="return false">📅 Custom</button>
    </div>
    <div class="stats">
      <div class="stat"><div class="lbl"><span>Impresi</span><div class="ic">👁️</div></div><div class="val">1,24 jt</div><div class="delta up">▲ 18,2%</div></div>
      <div class="stat"><div class="lbl"><span>Klik Produk</span><div class="ic">🖱️</div></div><div class="val">312 rb</div><div class="delta up">▲ 9,4%</div></div>
      <div class="stat"><div class="lbl"><span>Add to Cart</span><div class="ic">🛒</div></div><div class="val">48,9 rb</div><div class="delta down">▼ 3,1%</div></div>
      <div class="stat"><div class="lbl"><span>Konversi</span><div class="ic">🎯</div></div><div class="val">3,84%</div><div class="delta up">▲ 0,6%</div></div>
    </div>
    <div class="grid-2c mb18">
      <div class="panel">
        <h3>Tren Pendapatan</h3><p class="muted">Perbandingan minggu ini vs minggu lalu</p>
        <svg class="linechart" viewBox="0 0 600 200" preserveAspectRatio="none">
          <defs><linearGradient id="g1" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#8b5cf6" stop-opacity="0.5"/><stop offset="100%" stop-color="#8b5cf6" stop-opacity="0"/></linearGradient></defs>
          <polyline fill="url(#g1)" stroke="none" points="0,150 100,110 200,130 300,70 400,90 500,40 600,60 600,200 0,200"/>
          <polyline fill="none" stroke="#c084fc" stroke-width="3" points="0,150 100,110 200,130 300,70 400,90 500,40 600,60"/>
          <polyline fill="none" stroke="#8a97b4" stroke-width="2" stroke-dasharray="5 5" points="0,170 100,150 200,155 300,120 400,130 500,110 600,120"/>
        </svg>
      </div>
      <div class="panel">
        <h3>Sumber Trafik</h3><p class="muted">Dari mana pengunjung datang</p>
        <div class="mb18"><div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:6px;"><span>Organik</span><b>42%</b></div><div class="progress"><i style="width:42%"></i></div></div>
        <div class="mb18"><div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:6px;"><span>Iklan</span><b>28%</b></div><div class="progress"><i style="width:28%"></i></div></div>
        <div class="mb18"><div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:6px;"><span>Sosial Media</span><b>19%</b></div><div class="progress"><i style="width:19%"></i></div></div>
        <div><div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:6px;"><span>Referral</span><b>11%</b></div><div class="progress"><i style="width:11%"></i></div></div>
      </div>
    </div>
    <div class="panel">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;"><h3 style="margin:0;">Produk Paling Dilihat</h3><button class="btn btn-ghost" onclick="return false">Unduh Laporan</button></div>
      <table class="tbl"><thead><tr><th>Produk</th><th>Dilihat</th><th>Terjual</th><th>Konversi</th><th>Tren</th></tr></thead><tbody>
        <tr><td>Headset</td><td>84.201</td><td>3.120</td><td>3,7%</td><td><span class="tag g">▲ naik</span></td></tr>
        <tr><td>Smartwatch Ultra</td><td>61.882</td><td>1.905</td><td>3,1%</td><td><span class="tag g">▲ naik</span></td></tr>
        <tr><td>Keyboard Mechanical</td><td>44.310</td><td>1.410</td><td>3,2%</td><td><span class="tag">— stabil</span></td></tr>
        <tr><td>Powerbank 20.000mAh</td><td>39.775</td><td>980</td><td>2,5%</td><td><span class="tag a">▼ turun</span></td></tr>
      </tbody></table>
    </div>
    <?php dash_foot();
