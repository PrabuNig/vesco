<?php
require_once __DIR__ . '/includes/functions.php';
$activeNav = 'gallery';
$pageTitle = 'Gallery';
$items = rows('SELECT * FROM gallery ORDER BY sort, id DESC');
$cats  = array_values(array_unique(array_column($items, 'category')));
$catIcon = ['Workshop' => 'flame', 'Classroom' => 'monitor', 'Testing' => 'shield', 'Events' => 'users'];
require __DIR__ . '/includes/header.php';
page_banner('Gallery', 'A look inside our workshops, classrooms, skill tests and events.');
?>
<section class="section">
  <div class="container">
    <?php if (!$items): ?>
      <p class="center">Photos will appear here once they are uploaded from the admin panel.</p>
    <?php else: ?>
      <div class="filters">
        <button type="button" data-filter="all" class="active">All</button>
        <?php foreach ($cats as $c): ?><button type="button" data-filter="<?= e($c) ?>"><?= e($c) ?></button><?php endforeach; ?>
      </div>
      <div class="gallery-grid">
        <?php foreach ($items as $g): ?>
          <figure class="g-item" data-cat="<?= e($g['category']) ?>" style="margin:0">
            <?php if ($g['image']): ?>
              <img src="<?= e(upload_url($g['image'])) ?>" alt="<?= e($g['title']) ?>" loading="lazy">
            <?php else: ?>
              <?= thumb(null, $g['category'], $catIcon[$g['category']] ?? 'flame') ?>
            <?php endif; ?>
            <?php if ($g['title']): ?><figcaption><?= e($g['title']) ?></figcaption><?php endif; ?>
          </figure>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<div class="lightbox" id="lightbox" role="dialog" aria-label="Image preview"><button type="button" aria-label="Close">&times;</button><img src="" alt=""></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
