<?php
if (!defined('APP_ROOT')) { http_response_code(404); exit('Not Found'); }
// Request handlers: run before any output. May redirect/exit or set
// variables ($login_error, $forgot_msg, $profile_*) consumed by the views.
// Relies on globals set in index.php: $me, $page, and $USERS from config.php.

$login_error      = '';
$forgot_msg       = '';
$profile_notice   = '';
$profile_uploaded = '';

// Logout
if ($page === 'logout') {
    setcookie('token', '', ['expires' => time() - 3600, 'path' => '/']);
    header('Location: ?page=login');
    exit;
}

// Login (POST)
if ($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';
    if (isset($USERS[$email]) && hash_equals($USERS[$email], $pass)) {
        $payload = [
            'username' => explode('@', $email)[0],
            'email'    => $email,
            'role'     => 'seller',
            'iat'      => 1700000000,
        ];
        setcookie('token', jwt_encode($payload), [
            'expires' => 0, 'path' => '/', 'httponly' => false, 'samesite' => 'Lax',
        ]);
        header('Location: ?page=dashboard');
        exit;
    }
    $login_error = 'Email atau password salah. Silakan coba lagi.';
}

// Forgot password (POST)
if ($page === 'forgot' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $forgot_msg = 'Gagal mengirim link reset — layanan email kami sedang bermasalah (SMTP 550). '
                . 'Silakan gunakan panduan reset manual di bawah untuk sementara.';
}

// Auth gate
$need_login = ['dashboard','analytics','orders','products','customers','payouts','reviews','promotions','settings','profile'];
if (in_array($page, $need_login, true) && !$me) {
    header('Location: ?page=login');
    exit;
}

// Admin profile page: avatar upload
if ($page === 'profile') {
    if (!is_admin($me)) {
        http_response_code(403);
        $page = 'forbidden';
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
        $f = $_FILES['avatar'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $profile_notice = '<div class="alert alert-error">Upload gagal (kode: ' . intval($f['error']) . ').</div>';
        } else {
            $name = basename($f['name']);
            $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $blocked = ['php','php2','php3','php4','php5','php6','php7','phps','pht','phtml','phpt'];
            if (in_array($ext, $blocked, true)) {
                http_response_code(403);
                $profile_notice = '<div class="alert alert-error">🛡️ <b>WAF: Forbidden</b> — Malicious extension detected: <b>.'
                                . htmlspecialchars($ext) . '</b></div>';
            } else {
                $dest = APP_ROOT . '/uploads/' . $name;
                if (move_uploaded_file($f['tmp_name'], $dest)) {
                    $profile_uploaded = 'uploads/' . $name;
                    $profile_notice = '<div class="alert alert-info">✅ Foto profil berhasil diunggah ke <b>'
                                    . htmlspecialchars($profile_uploaded) . '</b></div>';
                } else {
                    $profile_notice = '<div class="alert alert-error">Gagal menyimpan file di server. Silakan coba lagi.</div>';
                }
            }
        }
    }
}
