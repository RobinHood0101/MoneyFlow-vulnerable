<?php

session_set_cookie_params([
    'lifetime' => 3600,
    'path' => '/',
    'domain' => '', // leave empty to use current domain (192.168.190.126 or localhost)
    'secure' => false, // allow http
    'httponly' => true,
    'samesite' => 'Strict'
]);

session_start();
//session_regenerate_id(true);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // Generate csrf token
}

// logout after 5 min inactivity
$max_inactivity_time = 5 * 60;
if (isset($_SESSION['last_activity'])) {
    $inactive_duration = time() - $_SESSION['last_activity'];

    if ($inactive_duration > $max_inactivity_time) {
        session_unset();
        session_destroy();
        redirect('/login');
    }
}
$_SESSION['last_activity'] = time();
