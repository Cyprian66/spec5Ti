<?php
define('_ROOT_PATH', str_replace('\\', '/', dirname(__FILE__)));
define('MASS_LIMIT', 1000);

$docRoot = rtrim(str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'])), '/');
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';

define('_SERVER_NAME', $_SERVER['HTTP_HOST'] ?? 'localhost');
define('_SERVER_URL', $scheme.'://'._SERVER_NAME);
define('_APP_ROOT', substr(str_replace('\\', '/', (string)realpath(_ROOT_PATH)), strlen($docRoot)));
define('_APP_URL', _SERVER_URL._APP_ROOT);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
