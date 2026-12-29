<?php
if (!defined('APP_ROOT')) { http_response_code(404); exit('Not Found'); }
dash_head('Reviews'); dash_sidebar('reviews', $me);
dash_topbar('Reviews', 'Ulasan & rating dari pelanggan', $me);
$reviews = [
  ['R','Rina Susanti','★★★★★','Headset','Kualitas suara jernih, pengiriman cepat. Sangat direkomendasikan!'],
  ['B','Budi Hartono','★★★★☆','Smartwatch Ultra','Baterai awet, tapi strap-nya agak keras. Secara keseluruhan puas.'],
  ['S','Sari Wulandari','★★★★★','Keyboard Mechanical','Switch-nya enak dipakai untuk mengetik & gaming. Packing rapi.'],
  ['A','Andi Pratama','★★★☆☆','Powerbank 20.000mAh','Waktu ngecas agak lama, tapi kapasitas sesuai deskripsi.'],
]; ?>
    <div class="grid-2c mb18">
      <div class="panel" style="text-align:center;"><h3>Rating Toko</h3><div class="rating-big" style="color:var(--accent);">4.9</div><div class="stars-y" style="font-size:20px;">★★★★★</div><p class="muted" style="margin-top:8px;">dari 12.480 ulasan</p></div>
      <div class="panel"><h3>Distribusi Bintang</h3><p class="muted">Sebaran rating pelanggan</p>
        <?php foreach ([['5★',82],['4★',12],['3★',4],['2★',1],['1★',1]] as $r): ?>
          <div style="display:flex; align-items:center; gap:12px; margin-bottom:10px;"><span style="width:34px; color:var(--muted); font-size:13px;"><?= $r[0] ?></span><div class="progress" style="flex:1;"><i style="width:<?= $r[1] ?>%"></i></div><span style="width:40px; text-align:right; font-size:13px;"><?= $r[1] ?>%</span></div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="grid-2">
      <?php foreach ($reviews as $rv): ?>
      <div class="panel">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
          <div style="display:flex; align-items:center; gap:10px;"><span class="ava"><?= $rv[0] ?></span><div><div style="font-weight:700;"><?= htmlspecialchars($rv[1]) ?></div><div class="stars-y" style="font-size:13px;"><?= $rv[2] ?></div></div></div>
          <span class="tag b"><?= htmlspecialchars($rv[3]) ?></span>
        </div>
        <p style="color:var(--muted); font-size:14px; margin:0 0 12px;">"<?= htmlspecialchars($rv[4]) ?>"</p>
        <button class="btn btn-ghost" onclick="return false">↩️ Balas Ulasan</button>
      </div>
      <?php endforeach; ?>
    </div>
    <?php dash_foot();
