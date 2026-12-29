<?php
if (!defined('APP_ROOT')) { http_response_code(404); exit('Not Found'); }
// Shared dashboard chrome (header, sidebar, topbar, footer).

function dash_head($title) {
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
       . '<title>PHAR CORP</title>'
       . '<link rel="stylesheet" href="assets/style.css">'
       . '<link rel="stylesheet" href="assets/dashboard.css"></head><body><div class="app">';
}

function dash_sidebar($active, $me) {
    $main = [
        ['dashboard',  '📊', 'Overview'],
        ['analytics',  '📈', 'Analytics'],
        ['orders',     '🧾', 'Orders'],
        ['products',   '📦', 'Products'],
        ['customers',  '👥', 'Customers'],
        ['payouts',    '💳', 'Payouts'],
    ];
    $store = [
        ['reviews',    '⭐', 'Reviews'],
        ['promotions', '📣', 'Promotions'],
        ['settings',   '⚙️', 'Settings'],
    ];
    echo '<aside class="side"><div class="brand"><div class="logo">P</div><div>PHAR CORP</div></div>';
    echo '<div class="grp">Menu Utama</div><nav>';
    foreach ($main as $i) {
        $cls = ($active === $i[0]) ? ' class="active"' : '';
        echo '<a href="?page=' . $i[0] . '"' . $cls . '><span class="ic">' . $i[1] . '</span> ' . $i[2] . '</a>';
    }
    echo '</nav><div class="grp">Toko</div><nav>';
    foreach ($store as $i) {
        $cls = ($active === $i[0]) ? ' class="active"' : '';
        echo '<a href="?page=' . $i[0] . '"' . $cls . '><span class="ic">' . $i[1] . '</span> ' . $i[2] . '</a>';
    }
    if (is_admin($me)) {
        $cls = ($active === 'profile') ? ' admin-only active' : ' admin-only';
        echo '<a href="?page=profile" class="' . trim($cls) . '"><span class="ic">🛡️</span> Admin Panel</a>';
    }
    echo '</nav><div class="grp">Akun</div><nav>';
    echo '<a href="?page=logout"><span class="ic">🚪</span> Logout</a>';
    echo '</nav></aside>';
}

function dash_topbar($title, $subtitle, $me) {
    $uname = htmlspecialchars($me['username']);
    $q = trim($_GET['q'] ?? '');
    echo '<main class="main"><div class="topbar"><div>';
    echo '<h1>' . $title . '</h1>';
    echo '<div style="color:var(--muted); font-size:14px;">' . $subtitle . '</div></div>';
    echo '<div class="who"><form method="GET" style="margin:0;">'
       . '<input type="hidden" name="page" value="' . htmlspecialchars($_GET['page'] ?? 'dashboard') . '">'
       . '<input class="search" type="text" name="q" placeholder="🔍 Cari..." value="' . htmlspecialchars($q) . '"></form>';
    echo '<div class="chip">👤 <b>' . $uname . '</b></div>';
    echo '<div class="role">' . (is_admin($me) ? 'ADMIN' : 'SELLER') . '</div></div></div>';
    if ($q !== '') {
        echo '<div class="alert alert-info mb18" style="margin-top:0;">🔍 Hasil pencarian untuk <b>"'
           . htmlspecialchars($q) . '"</b> — tidak ditemukan. Coba kata kunci lain.</div>';
    }
}

function dash_foot() {
    echo '<p style="color:var(--muted); font-size:13px; margin-top:26px;">'
       . 'PHAR CORP Seller Hub v2.4.1 — © 2026</p></main></div></body></html>';
}
