<?php
if (!defined('APP_ROOT')) { http_response_code(404); exit('Not Found'); }
dash_head('Settings'); dash_sidebar('settings', $me);
dash_topbar('Settings', 'Pengaturan toko & akun', $me); ?>
    <div class="filters" id="settabs">
      <button class="pill-tab active" onclick="showTab(this,'toko')">Toko</button>
      <button class="pill-tab" onclick="showTab(this,'akun')">Akun</button>
      <button class="pill-tab" onclick="showTab(this,'notif')">Notifikasi</button>
      <button class="pill-tab" onclick="showTab(this,'keamanan')">Keamanan</button>
    </div>

    <!-- ===== TAB: TOKO ===== -->
    <div class="settab" id="tab-toko">
      <div class="grid-2c">
        <div class="panel">
          <h3>Informasi Toko</h3><p class="muted">Data ini tampil di halaman toko-mu</p>
          <form onsubmit="return false">
            <div class="form-row"><label>Nama Toko</label><input class="input" value="PHAR CORP Official Store"></div>
            <div class="form-row"><label>Deskripsi</label><textarea class="input" rows="3">Pusat elektronik & gadget terpercaya. Garansi resmi, pengiriman cepat.</textarea></div>
            <div class="grid-2"><div class="form-row"><label>Kota</label><input class="input" value="Jakarta Selatan"></div><div class="form-row"><label>Kategori Utama</label><select class="input"><option>Elektronik</option><option>Fashion</option><option>Rumah Tangga</option></select></div></div>
            <div class="form-row"><label>Email Kontak</label><input class="input" value="support@phar.com"></div>
            <button class="btn btn-primary" onclick="return false">💾 Simpan Perubahan</button>
          </form>
        </div>
        <div class="panel">
          <h3>Preferensi</h3><p class="muted">Atur perilaku toko</p>
          <div class="setting-line"><div><div class="t">Mode Liburan</div><div class="d">Tutup toko sementara</div></div><label class="toggle"><input type="checkbox"><span class="track"></span></label></div>
          <div class="setting-line"><div><div class="t">Auto-Accept Order</div><div class="d">Terima pesanan otomatis</div></div><label class="toggle"><input type="checkbox" checked><span class="track"></span></label></div>
          <div class="setting-line"><div><div class="t">Notifikasi Email</div><div class="d">Kirim ringkasan harian</div></div><label class="toggle"><input type="checkbox" checked><span class="track"></span></label></div>
          <div class="setting-line"><div><div class="t">Tampilkan Stok</div><div class="d">Perlihatkan jumlah stok ke pembeli</div></div><label class="toggle"><input type="checkbox"><span class="track"></span></label></div>
          <div class="setting-line"><div><div class="t">Chat Otomatis</div><div class="d">Balasan cepat saat offline</div></div><label class="toggle"><input type="checkbox" checked><span class="track"></span></label></div>
        </div>
      </div>
      <div class="panel" style="margin-top:18px;">
        <h3>Zona Berbahaya</h3><p class="muted">Tindakan berikut bersifat permanen</p>
        <div style="display:flex; gap:10px;"><button class="btn btn-ghost" onclick="return false">Reset Pengaturan</button><button class="btn" style="background:rgba(255,92,122,.15); color:var(--danger);" onclick="return false">Nonaktifkan Toko</button></div>
      </div>
    </div>

    <!-- ===== TAB: AKUN ===== -->
    <div class="settab" id="tab-akun" style="display:none;">
      <div class="grid-2c">
        <div class="panel">
          <h3>Informasi Akun</h3><p class="muted">Data pribadi pemilik akun</p>
          <form onsubmit="return false">
            <div class="form-row"><label>Nama Lengkap</label><input class="input" value="Tanto Wijaya"></div>
            <div class="grid-2"><div class="form-row"><label>Username</label><input class="input" value="tanto"></div><div class="form-row"><label>No. HP</label><input class="input" value="0812-3456-7890"></div></div>
            <div class="form-row"><label>Email</label><input class="input" value="tanto@phar.com"></div>
            <div class="form-row"><label>Zona Waktu</label><select class="input"><option>WIB (GMT+7)</option><option>WITA (GMT+8)</option><option>WIT (GMT+9)</option></select></div>
            <button class="btn btn-primary" onclick="return false">💾 Simpan Akun</button>
          </form>
        </div>
        <div class="panel">
          <h3>Ganti Password</h3><p class="muted">Perbarui kata sandi akunmu</p>
          <form onsubmit="return false">
            <div class="form-row"><label>Password Lama</label><input class="input" type="password" placeholder="••••••••"></div>
            <div class="form-row"><label>Password Baru</label><input class="input" type="password" placeholder="••••••••"></div>
            <div class="form-row"><label>Konfirmasi Password Baru</label><input class="input" type="password" placeholder="••••••••"></div>
            <button class="btn btn-primary" onclick="return false">🔒 Perbarui Password</button>
          </form>
          <div class="setting-line" style="margin-top:8px;"><div><div class="t">Foto Profil</div><div class="d">Kelola avatar akun</div></div><span class="ava">T</span></div>
        </div>
      </div>
    </div>

    <!-- ===== TAB: NOTIFIKASI ===== -->
    <div class="settab" id="tab-notif" style="display:none;">
      <div class="panel">
        <h3>Preferensi Notifikasi</h3><p class="muted">Pilih notifikasi yang ingin kamu terima</p>
        <div class="setting-line"><div><div class="t">Pesanan Baru (Email)</div><div class="d">Email tiap ada order masuk</div></div><label class="toggle"><input type="checkbox" checked><span class="track"></span></label></div>
        <div class="setting-line"><div><div class="t">Pesanan Baru (Push)</div><div class="d">Notifikasi push di perangkat</div></div><label class="toggle"><input type="checkbox" checked><span class="track"></span></label></div>
        <div class="setting-line"><div><div class="t">Ulasan Baru</div><div class="d">Saat pelanggan memberi rating</div></div><label class="toggle"><input type="checkbox" checked><span class="track"></span></label></div>
        <div class="setting-line"><div><div class="t">Promo & Kampanye</div><div class="d">Info program promo PHAR CORP</div></div><label class="toggle"><input type="checkbox"><span class="track"></span></label></div>
        <div class="setting-line"><div><div class="t">Newsletter Mingguan</div><div class="d">Ringkasan performa toko</div></div><label class="toggle"><input type="checkbox" checked><span class="track"></span></label></div>
        <div class="setting-line"><div><div class="t">SMS</div><div class="d">Notifikasi via pesan singkat</div></div><label class="toggle"><input type="checkbox"><span class="track"></span></label></div>
        <div style="margin-top:16px;"><button class="btn btn-primary" onclick="return false">💾 Simpan Preferensi</button></div>
      </div>
    </div>

    <!-- ===== TAB: KEAMANAN ===== -->
    <div class="settab" id="tab-keamanan" style="display:none;">
      <div class="grid-2c mb18">
        <div class="panel">
          <h3>Autentikasi Dua Faktor (2FA)</h3><p class="muted">Lapisan keamanan tambahan saat login</p>
          <div class="setting-line"><div><div class="t">Aktifkan 2FA</div><div class="d">Kode OTP via aplikasi authenticator</div></div><label class="toggle"><input type="checkbox"><span class="track"></span></label></div>
          <div class="setting-line"><div><div class="t">Login Alert</div><div class="d">Email saat ada login dari perangkat baru</div></div><label class="toggle"><input type="checkbox" checked><span class="track"></span></label></div>
          <div style="margin-top:16px;"><button class="btn btn-ghost" onclick="return false">🔑 Atur Ulang Kunci Pemulihan</button></div>
        </div>
        <div class="panel">
          <h3>Sesi Aktif</h3><p class="muted">Perangkat yang sedang login</p>
          <div class="setting-line"><div><div class="t">💻 Chrome · Windows</div><div class="d">Jakarta, ID • sesi ini</div></div><span class="tag g">Aktif</span></div>
          <div class="setting-line"><div><div class="t">📱 Android · App</div><div class="d">Bandung, ID • 2 jam lalu</div></div><button class="btn btn-ghost" style="padding:6px 12px;" onclick="return false">Keluarkan</button></div>
          <div class="setting-line"><div><div class="t">💻 Safari · macOS</div><div class="d">Surabaya, ID • kemarin</div></div><button class="btn btn-ghost" style="padding:6px 12px;" onclick="return false">Keluarkan</button></div>
          <div style="margin-top:16px;"><button class="btn" style="background:rgba(255,92,122,.15); color:var(--danger);" onclick="return false">🚪 Keluar dari Semua Perangkat</button></div>
        </div>
      </div>
      <div class="panel">
        <h3 style="margin:0 0 14px;">Riwayat Login</h3>
        <table class="tbl"><thead><tr><th>Waktu</th><th>Perangkat</th><th>Lokasi / IP</th><th>Status</th></tr></thead><tbody>
          <tr><td>15 Jul 2026, 08:41</td><td>Chrome · Windows</td><td>Jakarta · 103.xx.xx.12</td><td><span class="status ok">Berhasil</span></td></tr>
          <tr><td>14 Jul 2026, 21:07</td><td>Android · App</td><td>Bandung · 114.xx.xx.88</td><td><span class="status ok">Berhasil</span></td></tr>
          <tr><td>13 Jul 2026, 02:19</td><td>Unknown · Linux</td><td>Singapura · 45.xx.xx.7</td><td><span class="status can">Ditolak</span></td></tr>
          <tr><td>12 Jul 2026, 19:55</td><td>Safari · macOS</td><td>Surabaya · 180.xx.xx.4</td><td><span class="status ok">Berhasil</span></td></tr>
        </tbody></table>
      </div>
    </div>

    <script>
    function showTab(btn, id) {
      document.querySelectorAll('#settabs .pill-tab').forEach(function(b){ b.classList.remove('active'); });
      btn.classList.add('active');
      document.querySelectorAll('.settab').forEach(function(t){ t.style.display = 'none'; });
      document.getElementById('tab-' + id).style.display = '';
    }
    </script>
    <?php dash_foot();
