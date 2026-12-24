<?php /** @var array $c  course row joined with cat_name + icon */ ?>
<article class="card course-card reveal">
  <a href="<?= e(url('course.php?slug=' . urlencode($c['slug']))) ?>"><?= thumb($c['image'], $c['title'], $c['icon'] ?? 'flame') ?></a>
  <div class="course-body">
    <span class="tag"><?= e($c['cat_name'] ?? '') ?></span>
    <h3><a href="<?= e(url('course.php?slug=' . urlencode($c['slug']))) ?>"><?= e($c['title']) ?></a></h3>
    <p><?= e($c['short_desc']) ?></p>
    <div class="course-meta">
      <span><?= icon('clock', 16) ?> <?= e($c['duration']) ?></span>
      <a class="link-arrow" href="<?= e(url('course.php?slug=' . urlencode($c['slug']))) ?>">Details <?= icon('arrow', 16) ?></a>
    </div>
  </div>
</article>
