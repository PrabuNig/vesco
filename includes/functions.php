<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/* ---------- Database ---------- */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            $msg = APP_DEBUG ? e($e->getMessage()) : 'Database connection failed.';
            exit('<div style="font-family:sans-serif;max-width:640px;margin:60px auto;padding:24px;border:1px solid #f1c0a8;background:#fff6f1;border-radius:8px">'
                . '<h2 style="margin-top:0">Database not ready</h2><p>' . $msg . '</p>'
                . '<p>Start MySQL in XAMPP and import <code>database/vesco.sql</code> in phpMyAdmin. README.md has the steps.</p></div>');
        }
    }
    return $pdo;
}

function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}

function rows(string $sql, array $params = []): array { return q($sql, $params)->fetchAll(); }
function row(string $sql, array $params = []): ?array { $r = q($sql, $params)->fetch(); return $r ?: null; }
function val(string $sql, array $params = []): mixed { return q($sql, $params)->fetchColumn(); }

/* ---------- Output helpers ---------- */
function e(?string $s): string { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
/**
 * Builds a site URL. Pages are referenced by their PHP file (e.g. url('course.php?slug=x'));
 * when CLEAN_URLS is on, they come out without .php (e.g. /courses/x). See .htaccess.
 */
function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    if (CLEAN_URLS) {
        $path = preg_replace(
            ['#^course\.php\?slug=([^&\#]+)#', '#^post\.php\?slug=([^&\#]+)#', '#^courses\.php\?cat=([^&\#]+)#', '#(^|/)index\.php(?=$|[?\#])#', '#^([\w/-]+)\.php(?=$|[?\#])#'],
            ['courses/$1', 'blog/$1', 'courses/category/$1', '$1', '$1'],
            $path,
            1
        );
    }
    return BASE_URL . $path;
}
/** Scheme + host of the site: SITE_URL from .env, or the current request (host header sanitised). */
function site_origin(): string
{
    if (SITE_URL !== '') {
        return SITE_URL;
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
    $host = preg_replace('/[^A-Za-z0-9.\-:\[\]]/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost')) ?: 'localhost';
    return ($https ? 'https' : 'http') . '://' . $host;
}

/** Absolute URL (https://domain/path) for sitemap.xml, robots.txt, etc. */
function abs_url(string $path = ''): string
{
    return site_origin() . url($path);
}

/** URL of a file in /assets, with ?v=<modified time> so browsers fetch the new copy after every change. */
function asset(string $path): string
{
    $path = ltrim($path, '/');
    $file = ROOT_PATH . '/assets/' . $path;
    return url('assets/' . $path) . (is_file($file) ? '?v=' . filemtime($file) : '');
}

function upload_url(?string $file): ?string
{
    return $file ? url('uploads/' . $file) : null;
}

function nl2list(?string $text): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $text))));
}

function slugify(string $s): string
{
    $s = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $s), '-'));
    return $s !== '' ? $s : 'item-' . time();
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

/* ---------- Settings ---------- */
function setting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (rows('SELECT `key`, `value` FROM settings') as $r) {
            $cache[$r['key']] = (string) $r['value'];
        }
    }
    return $cache[$key] ?? $default;
}

function tel_link(string $phone): string { return 'tel:' . preg_replace('/[^0-9+]/', '', $phone); }

function whatsapp_link(string $text = ''): string
{
    $num = preg_replace('/\D/', '', setting('whatsapp'));
    $text = $text ?: setting('whatsapp_message', 'Hello, I would like to know more about your training programs.');
    return 'https://wa.me/' . $num . '?text=' . rawurlencode($text);
}

/* ---------- CSRF + flash ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): bool
{
    return isset($_POST['csrf']) && is_string($_POST['csrf']) && hash_equals(csrf_token(), $_POST['csrf']);
}

function flash(string $type, string $msg): void { $_SESSION['flash'][] = [$type, $msg]; }

function flashes(): string
{
    $out = '';
    foreach ($_SESSION['flash'] ?? [] as [$type, $msg]) {
        $out .= '<div class="alert alert-' . e($type) . '">' . e($msg) . '</div>';
    }
    unset($_SESSION['flash']);
    return $out;
}

function post(string $key, int $max = 2000): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? mb_substr(trim($v), 0, $max) : '';
}

/* ---------- Lead capture (shared by all public forms) ---------- */
/**
 * Validates and stores a public enquiry. Returns a list of errors (empty on success).
 */
function save_enquiry(string $source): array
{
    $errors = [];
    if (!csrf_check()) {
        return ['Your session expired. Please submit the form again.'];
    }
    if (post('website') !== '') {   // honeypot: real people leave it empty
        return [];
    }
    $name    = post('name', 120);
    $mobile  = post('mobile', 20);
    $email   = post('email', 150);
    $subject = post('subject', 200);
    $message = post('message', 3000);

    if (mb_strlen($name) < 2)                                   $errors[] = 'Please enter your name.';
    if (!preg_match('/^[0-9+\-\s]{10,15}$/', $mobile))         $errors[] = 'Please enter a valid mobile number.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';

    if (!$errors) {
        q('INSERT INTO enquiries (source, name, mobile, email, subject, message, ip) VALUES (?,?,?,?,?,?,?)',
          [$source, $name, $mobile, $email, $subject, $message, $_SERVER['REMOTE_ADDR'] ?? '']);
    }
    return $errors;
}

/**
 * Handles a POSTed enquiry form on the current page (Post/Redirect/Get).
 * Returns the errors to show; on success it redirects back to the form with a thank-you message.
 */
function process_enquiry(string $source): array
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['form'] ?? '') !== 'enquiry') {
        return [];
    }
    $errors = save_enquiry($source);
    if (!$errors) {
        flash('success', 'Thank you! Your enquiry has been received. Our team will call you within one working day.');
        redirect($_SERVER['REQUEST_URI'] . '#enquiry');
    }
    return $errors;
}

/* ---------- Uploads ---------- */
/**
 * Moves an uploaded file into /uploads/<folder>. Returns the relative path, or null when no file was sent.
 * Throws RuntimeException with a readable message on an invalid file.
 */
function handle_upload(string $field, string $folder, array $allowed = ['jpg', 'jpeg', 'png', 'webp']): ?string
{
    if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed (error code ' . $f['error'] . ').');
    }
    if ($f['size'] > 8 * 1024 * 1024) {
        throw new RuntimeException('The file is larger than 8 MB.');
    }
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) {
        throw new RuntimeException('Only these file types are allowed: ' . implode(', ', $allowed) . '.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $okMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'pdf' => 'application/pdf'];
    if (($okMime[$ext] ?? '') !== $mime) {
        throw new RuntimeException('The file content does not match its extension.');
    }
    $dir = UPLOAD_PATH . '/' . $folder;
    if (!is_dir($dir) && !mkdir($dir, 0775, true)) {
        throw new RuntimeException('Cannot create the upload folder. Check write permissions on /uploads.');
    }
    $name = date('Ymd') . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) {
        throw new RuntimeException('Could not save the uploaded file.');
    }
    return $folder . '/' . $name;
}

/* ---------- UI helpers ---------- */
/** Inline SVG icons (stroke style), so the site works offline with no icon font. */
function icon(string $name, int $size = 24): string
{
    $p = [
        'phone'   => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
        'mail'    => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/>',
        'pin'     => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
        'clock'   => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        'check'   => '<path d="M20 6 9 17l-5-5"/>',
        'arrow'   => '<path d="M5 12h14M12 5l7 7-7 7"/>',
        'flame'   => '<path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.4-.5-2-1-3-1.1-2.1-.2-4 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.2.4-2.3 1-3.3.3 1.6 1.4 2.8 2.5 2.8z"/>',
        'users'   => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
        'tool'    => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9z"/>',
        'monitor' => '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/>',
        'home'    => '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/>',
        'award'   => '<circle cx="12" cy="8" r="6"/><path d="M15.5 13 17 22l-5-3-5 3 1.5-9"/>',
        'brief'   => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
        'bolt'    => '<path d="M13 2 3 14h9l-1 8 10-12h-9z"/>',
        'layers'  => '<path d="m12 2 10 5-10 5L2 7z"/><path d="m2 17 10 5 10-5M2 12l10 5 10-5"/>',
        'gear'    => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>',
        'shield'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
        'ladder'  => '<path d="M8 2v20M16 2v20M8 6h8M8 11h8M8 16h8"/>',
        'download'=> '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>',
        'chat'    => '<path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 8.6 8.6 0 0 1-3.8-.9L3 21l1.9-5.2A8.4 8.4 0 1 1 21 11.5z"/>',
        'menu'    => '<path d="M3 6h18M3 12h18M3 18h18"/>',
        'star'    => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8-6.2-3.2-6.2 3.2L7 14.2 2 9.3l6.9-1z"/>',
        'factory' => '<path d="M2 20V8l6 4V8l6 4V4h8v16z"/><path d="M6 16h2M12 16h2M18 16h0"/>',
        'calendar'=> '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'up'      => '<path d="M12 19V5M5 12l7-7 7 7"/>',
        'grid'    => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'inbox'   => '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.5 5.1 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.5-6.9A2 2 0 0 0 16.8 4H7.2a2 2 0 0 0-1.7 1.1z"/>',
        'file'    => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/>',
        'image'   => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>',
        'help'    => '<circle cx="12" cy="12" r="10"/><path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3M12 17h.01"/>',
        'key'     => '<circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6M15.5 7.5l3 3L22 7l-3-3"/>',
        'external'=> '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3"/>',
        'logout'  => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
        'search'  => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'plus'    => '<path d="M12 5v14M5 12h14"/>',
        'edit'    => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
        'trash'   => '<path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>',
        'back'    => '<path d="M19 12H5M12 19l-7-7 7-7"/>',
        'x'       => '<path d="M18 6 6 18M6 6l12 12"/>',
        'eye'     => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
        'folder'  => '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>',
        'quote'   => '<path d="M3 21c3 0 7-1 7-8V5c0-1.25-.76-2.02-2-2H4c-1.25 0-2 .75-2 1.97V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .01-1 1.03V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.76-2.02-2-2h-4c-1.25 0-2 .75-2 1.97V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/>',
        'trend'   => '<path d="m23 6-9.5 9.5-5-5L1 18"/><path d="M17 6h6v6"/>',
        'upload'  => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/>',
        'nav'     => '<path d="m3 11 19-9-9 19-2-8z"/>',
        'facebook'  => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
        'instagram' => '<rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.4A4 4 0 1 1 12.6 8 4 4 0 0 1 16 11.4zM17.5 6.5h.01"/>',
        'linkedin'  => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>',
        'youtube'   => '<path d="M22.5 6.4a2.8 2.8 0 0 0-1.9-2C18.9 4 12 4 12 4s-6.9 0-8.6.5a2.8 2.8 0 0 0-1.9 2A29 29 0 0 0 1 11.8a29 29 0 0 0 .5 5.3A2.8 2.8 0 0 0 3.4 19c1.7.5 8.6.5 8.6.5s6.9 0 8.6-.5a2.8 2.8 0 0 0 1.9-2 29 29 0 0 0 .5-5.2 29 29 0 0 0-.5-5.4z"/><path d="m9.8 15 5.7-3.2-5.7-3.3z"/>',
    ];
    $inner = $p[$name] ?? $p['check'];
    return '<svg class="ico" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $inner . '</svg>';
}

/** WhatsApp logo (filled glyph), for WhatsApp chat buttons. */
function whatsapp_icon(int $size = 24): string
{
    return '<svg class="ico wa-ico" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>';
}

/** Course/post thumbnail: the uploaded image, or a branded gradient placeholder. */
function thumb(?string $image, string $label, string $iconName = 'flame', string $class = ''): string
{
    if ($image) {
        return '<div class="thumb ' . e($class) . '"><img src="' . e(upload_url($image)) . '" alt="' . e($label) . '" loading="lazy"></div>';
    }
    return '<div class="thumb thumb-ph ' . e($class) . '">' . icon($iconName, 44) . '<span>' . e($label) . '</span></div>';
}

/**
 * Inner-page banner: photo background, breadcrumb (with schema.org markup),
 * optional eyebrow, meta chips and action buttons.
 *
 * $opts keys: image (path inside /uploads; false for none), eyebrow,
 *             meta (list of [icon, text]), actions (trusted HTML).
 */
function page_banner(string $title, string $subtitle = '', array $crumbs = [], array $opts = []): void
{
    // Default photo for each page, so every banner shows real work.
    $defaults = [
        'about'      => 'gallery/photo-05.jpg',
        'courses'    => 'gallery/photo-02.jpg',
        'testing'    => 'gallery/photo-04.jpg',
        'services'   => 'gallery/photo-10.jpg',
        'facilities' => 'gallery/photo-03.jpg',
        'placements' => 'gallery/photo-01.jpg',
        'gallery'    => 'gallery/photo-09.jpg',
        'blog'       => 'gallery/photo-11.jpg',
        'contact'    => 'gallery/photo-12.jpg',
        'admissions' => 'gallery/photo-08.jpg',
    ];
    $eyebrows = [
        'about' => 'Who we are', 'courses' => 'Training programmes', 'testing' => 'Certification',
        'services' => 'What we do', 'facilities' => 'Campus & workshops', 'placements' => 'Careers',
        'gallery' => 'Inside ' . setting('site_name'), 'blog' => 'Insights', 'contact' => 'Get in touch',
    ];
    $page  = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''), '.php');
    $opts['eyebrow'] ??= $eyebrows[$page] ?? null;
    $image = array_key_exists('image', $opts) ? $opts['image'] : ($defaults[$page] ?? null);
    if ($image && !is_file(UPLOAD_PATH . '/' . $image)) {
        $image = null;
    }

    $style = $image ? ' style="--pb-img:url(\'' . e(upload_url($image)) . '\')"' : '';
    echo '<section class="page-banner' . ($image ? ' has-img' : '') . '"' . $style . '><div class="container pb-in">';

    // Breadcrumb
    $trail = [['Home', url()]];
    foreach ($crumbs as $label => $href) {
        $trail[] = [$label, $href];
    }
    $trail[] = [$title, null];
    echo '<nav class="crumbs" aria-label="Breadcrumb"><ol>';
    $ld = [];
    foreach ($trail as $i => [$label, $href]) {
        $last = $i === count($trail) - 1;
        $text = $i === 0 ? icon('home', 15) . '<span>' . e($label) . '</span>' : e($label);
        echo '<li>' . ($href && !$last ? '<a href="' . e($href) . '">' . $text . '</a>' : '<span aria-current="page">' . $text . '</span>') . '</li>';
        $item = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $label];
        if ($href && !$last) {
            $item['item'] = site_origin() . $href;
        }
        $ld[] = $item;
    }
    echo '</ol></nav>';

    if (!empty($opts['eyebrow'])) {
        echo '<span class="pb-eyebrow">' . e($opts['eyebrow']) . '</span>';
    }
    echo '<h1>' . e($title) . '</h1>';
    if ($subtitle) {
        echo '<p class="pb-lead">' . e($subtitle) . '</p>';
    }
    if (!empty($opts['meta'])) {
        echo '<ul class="pb-meta">';
        foreach ($opts['meta'] as [$ic, $txt]) {
            echo '<li>' . icon($ic) . '<span>' . e($txt) . '</span></li>';
        }
        echo '</ul>';
    }
    if (!empty($opts['actions'])) {
        echo '<div class="pb-actions">' . $opts['actions'] . '</div>';
    }
    echo '</div></section>';

    $json = json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $ld],
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
    echo '<script type="application/ld+json">' . $json . '</script>';
}

function course_options(?int $selected = null): string
{
    $out = '<option value="">Select a course</option>';
    $cats = rows('SELECT id, name FROM course_categories ORDER BY sort, name');
    foreach ($cats as $c) {
        $out .= '<optgroup label="' . e($c['name']) . '">';
        foreach (rows('SELECT id, title, duration FROM courses WHERE status=1 AND category_id=? ORDER BY sort, title', [$c['id']]) as $co) {
            $sel = $selected === (int) $co['id'] ? ' selected' : '';
            $out .= '<option value="' . (int) $co['id'] . '" data-meta="' . e((string) $co['duration']) . '"' . $sel . '>' . e($co['title']) . '</option>';
        }
        $out .= '</optgroup>';
    }
    return $out;
}
