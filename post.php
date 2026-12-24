<?php
require_once __DIR__ . '/includes/functions.php';
$activeNav = 'blog';
$post = row('SELECT * FROM posts WHERE slug=? AND status=1 AND published_at <= CURDATE()', [(string) ($_GET['slug'] ?? '')]);
if (!$post) {
    $notFoundTitle = 'Article not found';
    $notFoundText  = 'This article may have been moved or unpublished. Browse our latest articles instead.';
    $notFoundBack  = ['Back to Blog', url('blog.php')];
    require __DIR__ . '/404.php';
    exit;
}
$pageTitle = $post['title'];
$metaDesc  = $post['excerpt'];
$recent = rows('SELECT title, slug, published_at FROM posts WHERE status=1 AND published_at <= CURDATE() AND id<>? ORDER BY published_at DESC LIMIT 3', [$post['id']]);
require __DIR__ . '/includes/header.php';
$readMins = max(1, (int) ceil(str_word_count(strip_tags((string) $post['body'])) / 200));
page_banner($post['title'], (string) $post['excerpt'], ['Blog' => url('blog.php')], [
    'image'   => $post['image'] ?: null,
    'eyebrow' => 'Blog & News',
    'meta'    => [['calendar', date('d M Y', strtotime($post['published_at']))], ['clock', $readMins . ' min read']],
]);
?>
<section class="section">
  <div class="container article">
    <!-- Post body is HTML written by site admins in the admin panel. -->
    <div class="prose"><?= $post['body'] ?></div>
    <?php if ($recent): ?>
      <div class="box">
        <h3>More Articles</h3>
        <ul class="ticks"><?php foreach ($recent as $r): ?><li><?= icon('arrow', 16) ?><a href="<?= e(url('post.php?slug=' . urlencode($r['slug']))) ?>"><?= e($r['title']) ?></a></li><?php endforeach; ?></ul>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/cta.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
