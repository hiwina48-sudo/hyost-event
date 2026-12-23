<?php
require_once 'config.php';

$lang = (isset($_GET['lang']) && $_GET['lang'] === 'en') ? 'en' : 'am';

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

header('Location: login.php?lang=' . urlencode($lang));
exit;