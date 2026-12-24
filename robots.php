<?php
/**
 * robots.txt, served at /robots.txt (see .htaccess).
 * Generated so the paths and the sitemap address follow BASE_URL / SITE_URL.
 * Set ALLOW_INDEXING=false in .env to keep a demo or staging copy out of search engines.
 */
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: text/plain; charset=utf-8');
$base = BASE_URL;

echo "User-agent: *\n";
if (!ALLOW_INDEXING) {
    echo "Disallow: /\n";
    exit;
}
echo "Disallow: {$base}admin/\n";
echo "Disallow: {$base}includes/\n";
echo "Disallow: {$base}database/\n";
echo "Disallow: {$base}404\n";
echo "Allow: {$base}\n";
echo "\nSitemap: " . site_origin() . $base . "sitemap.xml\n";
