<?php
declare(strict_types=1);
$local = __DIR__ . '/local.php';
$settings = is_file($local) ? require $local : [];
if (!is_array($settings)) { $settings = []; }
define('BASE_URL', rtrim((string)($settings['base_url'] ?? '/customer_rewards'), '/'));
define('DB_HOST', (string)($settings['db_host'] ?? '127.0.0.1'));
define('DB_NAME', (string)($settings['db_name'] ?? 'customer_rewards_db'));
define('DB_USER', (string)($settings['db_user'] ?? 'root'));
define('DB_PASS', (string)($settings['db_pass'] ?? ''));
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') { ini_set('session.cookie_secure', '1'); }
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
