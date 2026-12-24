<?php
/**
 * XML sitemap, served at /sitemap.xml (see .htaccess).
 * Built from the database, so new courses, categories and blog posts appear automatically.
 */
require_once __DIR__ . '/includes/functions.php';

// [page file, change frequency, priority]
$pages = [
    ['index.php',      'weekly',  '1.0'],
    ['courses.php',    'weekly',  '0.9'],
    ['admissions.php', 'monthly', '0.9'],
    ['testing.php',    'monthly', '0.8'],
    ['about.php',      'monthly', '0.7'],
    ['services.php',   'monthly', '0.7'],
    ['placements.php', 'monthly', '0.7'],
    ['facilities.php', 'monthly', '0.6'],
    ['contact.php',    'yearly',  '0.7'],
    ['gallery.php',    'monthly', '0.5'],
    ['blog.php',       'weekly',  '0.6'],
    ['privacy.php',    'yearly',  '0.2'],
    ['terms.php',      'yearly',  '0.2'],
];

$urls = [];
$add = function (string $path, ?string $lastmod, string $freq, string $prio) use (&$urls) {
    $urls[] = ['loc' => abs_url($path), 'lastmod' => $lastmod, 'freq' => $freq, 'prio' => $prio];
};

foreach ($pages as [$file, $freq, $prio]) {
    $add($file, date('Y-m-d', (int) filemtime(__DIR__ . '/' . $file)), $freq, $prio);
}
foreach (rows('SELECT slug FROM course_categories ORDER BY sort') as $c) {
    $add('courses.php?cat=' . urlencode($c['slug']), null, 'weekly', '0.8');
}
foreach (rows('SELECT slug, created_at FROM courses WHERE status=1 ORDER BY category_id, sort') as $c) {
    $add('course.php?slug=' . urlencode($c['slug']), date('Y-m-d', strtotime($c['created_at'])), 'monthly', '0.8');
}
foreach (rows('SELECT slug, published_at FROM posts WHERE status=1 AND published_at <= CURDATE() ORDER BY published_at DESC') as $p) {
    $add('post.php?slug=' . urlencode($p['slug']), $p['published_at'], 'yearly', '0.6');
}

header('Content-Type: application/xml; charset=utf-8');
header('X-Robots-Tag: noindex');
$x = fn(string $s) => htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');

echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach ($urls as $u) {
    echo "  <url>\n    <loc>", $x($u['loc']), "</loc>\n";
    if ($u['lastmod']) echo '    <lastmod>', $x($u['lastmod']), "</lastmod>\n";
    echo '    <changefreq>', $u['freq'], "</changefreq>\n    <priority>", $u['prio'], "</priority>\n  </url>\n";
}
echo "</urlset>\n";
