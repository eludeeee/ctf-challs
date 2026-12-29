<?php
if (!defined('APP_ROOT')) { http_response_code(404); exit('Not Found'); }
// PHAR CORP Seller Hub — configuration

// Seller accounts (email => password).
$USERS = [
    'owen@phar.com'    => '10281038103810381082',
    'dean@phar.com'    => '10281038103810381082',
    'tanto@phar.com'   => 'PHAR190206',
    'udin@phar.com'    => '10281038103810381082',
    'bintang@phar.com' => '10281038103810381082',
];

// Directory where JWT signing keys live.
$SECRET_DIR = '/app/keys/';
