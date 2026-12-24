<?php
require_once __DIR__ . '/includes/functions.php';
$activeNav = 'blog';
$pageTitle = 'Blog';
$perPage = 9;
$page    = max(1, (int) ($_GET['page'] ?? 1));
$total   = (int) val('SELECT COUNT(*) FROM posts WHERE status=1 AND published_at <= CURDATE()');
$pages   = max(1, (int) ceil($total / $perPage));
$posts   = rows('SELECT * FROM posts WHERE status=1 AND published_at <= CURDATE() ORDER BY published_at DESC, id DESC LIMIT ' . $perPage . ' OFFSET ' . (($page - 1) * $perPage));
require __DIR__ . '/includes/header.php';
page_banner('Blog & News', 'Career guides, welding tips and news from ' . setting('site_name') . '.');
?>
<section class="section">
  <div class="container">
    <?php if (!$posts): ?><p class="center">No articles yet.</p><?php endif; ?>
    <div class="grid g3">
      <?php foreach ($posts as $p): ?>
        <article class="card post-card reveal">
          <a href="<?= e(url('post.php?slug=' . urlencode($p['slug']))) ?>"><?= thumb($p['image'], $p['title'], 'flame') ?></a>
          <div class="course-body">
            <small><?= icon('calendar', 15) ?> <?= e(date('d M Y', strtotime($p['published_at']))) ?></small>
            <h3><a href="<?= e(url('post.php?slug=' . urlencode($p['slug']))) ?>"><?= e($p['title']) ?></a></h3>
            <p><?= e($p['excerpt']) ?></p>
            <a class="link-arrow" href="<?= e(url('post.php?slug=' . urlencode($p['slug']))) ?>">Read More <?= icon('arrow', 16) ?></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <?php if ($pages > 1): ?>
      <div class="filters" style="margin-top:40px">
        <?php for ($i = 1; $i <= $pages; $i++): ?><a href="<?= e(url('blog.php?page=' . $i)) ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a><?php endfor; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
