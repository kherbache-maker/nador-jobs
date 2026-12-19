<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$savedLang = nj_lang();

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();

header('Location: ' . nj_url('auth/login.php') . '?lang=' . urlencode($savedLang));
exit;
