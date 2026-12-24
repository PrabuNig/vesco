<?php
/**
 * "Page not found" page.
 * Served by .htaccess for unknown URLs, and included by course.php / post.php when a slug does not exist.
 * Callers may set $notFoundTitle, $notFoundText and $notFoundBack = [label, url] before including it.
 */
require_once __DIR__ . '/includes/functions.php';
http_response_code(404);

$notFoundTitle = $notFoundTitle ?? 'Page not found';
$notFoundText  = $notFoundText ?? 'The page you are looking for may have been moved, renamed or never existed.';
$notFoundBack  = $notFoundBack ?? null;
$pageTitle     = $notFoundTitle;
$noindex       = true;
$popular = rows('SELECT c.title, c.slug, c.duration, cc.icon FROM courses c JOIN course_categories cc ON cc.id=c.category_id WHERE c.status=1 AND c.is_featured=1 ORDER BY cc.sort, c.sort LIMIT 6');

require __DIR__ . '/includes/header.php';
?>
<section class="nf">
  <div class="container nf-in">
    <div class="nf-code" aria-hidden="true">4<span><?= icon('flame', 96) ?></span>4</div>
    <h1><?= e($notFoundTitle) ?></h1>
    <p><?= e($notFoundText) ?></p>
    <div class="hero-actions nf-actions">
      <?php if ($notFoundBack): ?>
        <a href="<?= e($notFoundBack[1]) ?>" class="btn btn-primary"><?= e($notFoundBack[0]) ?> <?= icon('arrow', 18) ?></a>
        <a href="<?= e(url()) ?>" class="btn btn-outline">Go to Home</a>
      <?php else: ?>
        <a href="<?= e(url()) ?>" class="btn btn-primary">Go to Home <?= icon('arrow', 18) ?></a>
        <a href="<?= e(url('courses.php')) ?>" class="btn btn-outline">View Courses</a>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid g3 nf-links">
      <a class="card" href="<?= e(url('courses.php')) ?>"><div class="icon-box"><?= icon('layers', 26) ?></div><h3>All Courses</h3><p>Welding, fabrication, electrical and site-trade courses.</p></a>
      <a class="card" href="<?= e(url('admissions.php')) ?>"><div class="icon-box"><?= icon('award', 26) ?></div><h3>Admissions</h3><p>Apply online in two minutes.</p></a>
      <a class="card" href="<?= e(url('contact.php')) ?>"><div class="icon-box"><?= icon('phone', 26) ?></div><h3>Contact Us</h3><p>Call <?= e(setting('phone1')) ?> or send us a message.</p></a>
    </div>
    <?php if ($popular): ?>
      <h2 class="center" style="margin-top:60px">Popular Courses</h2>
      <div class="chips" style="margin-top:20px">
        <?php foreach ($popular as $c): ?>
          <a class="chip" href="<?= e(url('course.php?slug=' . urlencode($c['slug']))) ?>"><?= icon($c['icon'], 18) ?><?= e($c['title']) ?></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
