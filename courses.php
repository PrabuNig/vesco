<?php
require_once __DIR__ . '/includes/functions.php';
$activeNav = 'courses';
$pageTitle = 'Courses';

$categories = rows('SELECT * FROM course_categories ORDER BY sort');
$catSlug    = (string) ($_GET['cat'] ?? '');
$current    = null;
foreach ($categories as $c) if ($c['slug'] === $catSlug) $current = $c;
if ($catSlug !== '' && !$current) {
    $notFoundTitle = 'Category not found';
    $notFoundText  = 'This course category does not exist. Browse all our courses instead.';
    $notFoundBack  = ['View All Courses', url('courses.php')];
    require __DIR__ . '/404.php';
    exit;
}

$sql = 'SELECT c.*, cc.name AS cat_name, cc.icon FROM courses c JOIN course_categories cc ON cc.id=c.category_id WHERE c.status=1';
$params = [];
if ($current) { $sql .= ' AND c.category_id=?'; $params[] = $current['id']; }
$courses = rows($sql . ' ORDER BY cc.sort, c.sort', $params);
$total   = (int) val('SELECT COUNT(*) FROM courses WHERE status=1');

require __DIR__ . '/includes/header.php';
page_banner($current ? $current['name'] . ' Courses' : 'Our Courses', 'Welding, fitting, electrician, NDT and QA/QC courses with hands-on practice in our ' . (int) setting('stat_booths') . ' welding booths and NDT lab.');
?>
<section class="section">
  <div class="container">
    <div class="filters">
      <a href="<?= e(url('courses.php')) ?>" class="<?= $current ? '' : 'active' ?>">All Courses (<?= $total ?>)</a>
      <?php foreach ($categories as $c): ?>
        <a href="<?= e(url('courses.php?cat=' . urlencode($c['slug']))) ?>" class="<?= $current && $current['id'] === $c['id'] ? 'active' : '' ?>"><?= e($c['name']) ?></a>
      <?php endforeach; ?>
    </div>
    <?php if ($courses): ?>
      <div class="grid g3">
        <?php foreach ($courses as $c) include __DIR__ . '/includes/course-card.php'; ?>
      </div>
    <?php else: ?>
      <p class="center">No courses found in this category yet.</p>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/cta.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
