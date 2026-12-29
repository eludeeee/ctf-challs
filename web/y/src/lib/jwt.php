<?php
if (!defined('APP_ROOT')) { http_response_code(404); exit('Not Found'); }
// Hand-rolled JWT (HS256) + session helpers.

function b64url_encode($d) { return rtrim(strtr(base64_encode($d), '+/', '-_'), '='); }
function b64url_decode($d) { return base64_decode(strtr($d, '-_', '+/')); }

function jwt_encode(array $payload, $kid = 'keys/default.key') {
    global $SECRET_DIR;
    $secret = @file_get_contents($SECRET_DIR . $kid);
    if ($secret === false) $secret = '';
    $h   = b64url_encode(json_encode(['typ' => 'JWT', 'alg' => 'HS256', 'kid' => $kid]));
    $p   = b64url_encode(json_encode($payload));
    $sig = b64url_encode(hash_hmac('sha256', "$h.$p", $secret, true));
    return "$h.$p.$sig";
}

function jwt_decode($token) {
    global $SECRET_DIR;
    $parts = explode('.', $token);
    if (count($parts) !== 3) return false;
    $header = json_decode(b64url_decode($parts[0]), true);
    if (!is_array($header)) return false;
    $kid = $header['kid'] ?? 'keys/default.key';
    // VULNERABLE: nilai "kid" dipakai langsung sebagai path file tanpa sanitasi
    // -> path traversal (mis. ../../../../dev/null) untuk memilih kunci yang isinya diketahui.
    $secret = @file_get_contents($SECRET_DIR . $kid);
    if ($secret === false) return false; // file kunci harus ada
    $expected = b64url_encode(hash_hmac('sha256', "$parts[0].$parts[1]", $secret, true));
    if (!hash_equals($expected, $parts[2])) return false;
    $payload = json_decode(b64url_decode($parts[1]), true);
    return is_array($payload) ? $payload : false;
}

function current_user() {
    if (empty($_COOKIE['token'])) return null;
    $p = jwt_decode($_COOKIE['token']);
    if (!$p || empty($p['username'])) return null;
    return $p;
}

function is_admin($u) { return $u && isset($u['role']) && $u['role'] === 'admin'; }
