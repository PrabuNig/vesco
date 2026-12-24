<?php
// ---------------------------------------------------------------
//  VESCO demo website – configuration
// ---------------------------------------------------------------
declare(strict_types=1);

// Project root on disk
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads');

/**
 * Minimal .env loader: reads KEY=VALUE lines from the project's .env file.
 * Real environment variables (e.g. set by the web server) take precedence.
 */
function load_env(string $file): void
{
    if (!is_readable($file)) {
        return;
    }
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        if ($key === '' || getenv($key) !== false) {
            continue;
        }
        // Strip matching surrounding quotes: KEY="value" or KEY='value'
        if (strlen($value) >= 2 && ($value[0] === '"' || $value[0] === "'") && $value[-1] === $value[0]) {
            $value = substr($value, 1, -1);
        } else {
            $value = preg_replace('/\s+#.*$/', '', $value);   // inline comment
        }
        putenv("$key=$value");
        $_ENV[$key] = $value;
    }
}

function env(string $key, string $default = ''): string
{
    $v = getenv($key);
    return $v === false ? $default : $v;
}

load_env(ROOT_PATH . '/.env');

// Database (defaults match XAMPP)
define('DB_HOST', env('DB_HOST', '127.0.0.1'));
define('DB_PORT', env('DB_PORT', '3306'));
define('DB_NAME', env('DB_NAME', 'vesco'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));

// Show PHP errors while developing; set APP_DEBUG=false on a live server.
define('APP_DEBUG', filter_var(env('APP_DEBUG', 'true'), FILTER_VALIDATE_BOOLEAN));

// Links without .php (needs Apache mod_rewrite + AllowOverride All). Set CLEAN_URLS=false if links give 404.
define('CLEAN_URLS', filter_var(env('CLEAN_URLS', 'true'), FILTER_VALIDATE_BOOLEAN));

// Public address of the site (scheme + domain, no path), used for absolute links in sitemap.xml and robots.txt.
// Empty = taken from the current request (fine on XAMPP). Set it on a live server, e.g. https://www.example.com
define('SITE_URL', rtrim(env('SITE_URL', ''), '/'));

// false = ask search engines not to index the site (robots.txt "Disallow: /"). Use false on demo/staging servers.
define('ALLOW_INDEXING', filter_var(env('ALLOW_INDEXING', 'true'), FILTER_VALIDATE_BOOLEAN));

// Timezone
define('APP_TIMEZONE', env('APP_TIMEZONE', 'Asia/Kolkata'));

// Base URL. Detected automatically (works in htdocs/vesco or a vhost).
// Set BASE_URL in .env if it is detected wrongly, e.g. BASE_URL=/vesco/
if (env('BASE_URL') !== '') {
    define('BASE_URL', rtrim(env('BASE_URL'), '/') . '/');
}
if (!defined('BASE_URL')) {
    $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
    $root    = realpath(ROOT_PATH) ?: ROOT_PATH;
    $rel     = ($docRoot !== '' && str_starts_with($root, $docRoot)) ? substr($root, strlen($docRoot)) : '';
    define('BASE_URL', rtrim(str_replace('\\', '/', $rel), '/') . '/');
}

if (APP_DEBUG) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

date_default_timezone_set(APP_TIMEZONE);

if (session_status() === PHP_SESSION_NONE) {
    session_name('vesco_sess');
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
}
