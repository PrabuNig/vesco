<?php
require_once __DIR__ . '/includes/functions.php';
$activeNav = 'courses';

$course = row('SELECT c.*, cc.name AS cat_name, cc.slug AS cat_slug, cc.icon FROM courses c JOIN course_categories cc ON cc.id=c.category_id WHERE c.slug=? AND c.status=1', [(string) ($_GET['slug'] ?? '')]);
if (!$course) {
    $notFoundTitle = 'Course not found';
    $notFoundText  = 'This course is not available right now. It may have been renamed or replaced by a new course.';
    $notFoundBack  = ['View All Courses', url('courses.php')];
    require __DIR__ . '/404.php';
    exit;
}

$enqErrors  = process_enquiry('course');
$enqTitle   = 'Enquire about this course';
$enqSubject = $course['title'];
$enqCompact = true;
$pageTitle  = $course['title'];
$metaDesc   = $course['short_desc'];
$related    = rows('SELECT c.*, cc.name AS cat_name, cc.icon FROM courses c JOIN course_categories cc ON cc.id=c.category_id WHERE c.status=1 AND c.category_id=? AND c.id<>? ORDER BY c.sort LIMIT 3', [$course['category_id'], $course['id']]);

require __DIR__ . '/includes/header.php';
$bannerMeta = [['layers', $course['cat_name']]];
if ($course['duration']) $bannerMeta[] = ['clock', $course['duration']];
if ($course['fee']) $bannerMeta[] = ['star', 'Fee ₹' . number_format((int) ($course['offer_fee'] ?: $course['fee']))];
$bannerMeta[] = ['award', 'Certified on passing the test'];
page_banner($course['title'], $course['short_desc'], ['Courses' => url('courses.php'), $course['cat_name'] => url('courses.php?cat=' . urlencode($course['cat_slug']))], [
    'image'   => $course['image'] ?: null,
    'eyebrow' => 'Job-oriented course',
    'meta'    => $bannerMeta,
    'actions' => '<a href="' . e(url('admissions.php?course=' . (int) $course['id'])) . '" class="btn btn-primary">Apply Now</a>'
               . '<a href="#enquiry" class="btn btn-outline">Ask a Question</a>',
]);
?>
<section class="section">
  <div class="container detail-grid">
    <div>
      <?php if (!$course['image']) echo thumb(null, $course['title'], $course['icon']); ?>
      <span class="eyebrow">Course Overview</span>
      <h2>About the <?= e($course['title']) ?></h2>
      <div class="prose"><?php foreach (nl2list($course['description']) as $p): ?><p><?= e($p) ?></p><?php endforeach; ?></div>

      <?php if ($syl = nl2list($course['syllabus'])): ?>
        <div class="box">
          <h3>What you will learn</h3>
          <ul class="ticks" style="columns:2;column-gap:30px">
            <?php foreach ($syl as $s): ?><li style="break-inside:avoid"><?= icon('check', 16) ?><?= e($s) ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <h3>Why learn it at <?= e(setting('site_name')) ?>?</h3>
      <ul class="ticks">
        <li><?= icon('check', 16) ?>Hands-on practice in <?= (int) setting('stat_booths') ?> welding booths and our NDT lab</li>
        <li><?= icon('check', 16) ?>Trainers with 7 to 25 years of industry experience</li>
        <li><?= icon('check', 16) ?>ISO 9001:2015 certified, MSME registered institute</li>
        <li><?= icon('check', 16) ?>Licensed overseas placement with <?= (int) setting('stat_clients') ?>+ client companies</li>
        <li><?= icon('check', 16) ?>Accommodation provided during the training</li>
      </ul>
    </div>

    <aside class="sidebar">
      <div class="form-card">
        <h3>Course Details</h3>
        <ul class="facts">
          <li><span><?= icon('layers', 16) ?> Category</span><strong><?= e($course['cat_name']) ?></strong></li>
          <li><span><?= icon('clock', 16) ?> Duration</span><strong><?= e($course['duration']) ?></strong></li>
          <?php if ($course['eligibility']): ?><li><span><?= icon('users', 16) ?> Eligibility</span><strong><?= e($course['eligibility']) ?></strong></li><?php endif; ?>
          <li><span><?= icon('award', 16) ?> Certificate</span><strong>On passing the test</strong></li>
          <?php if ($course['fee']): ?>
            <li><span><?= icon('star', 16) ?> Fee</span><strong class="price">₹<?= number_format((int) ($course['offer_fee'] ?: $course['fee'])) ?><?php if ($course['offer_fee'] && $course['offer_fee'] < $course['fee']): ?><del>₹<?= number_format((int) $course['fee']) ?></del><?php endif; ?></strong></li>
          <?php endif; ?>
        </ul>
        <a href="<?= e(url('admissions.php?course=' . (int) $course['id'])) ?>" class="btn btn-primary btn-block">Apply for Admission</a>
        <a href="<?= e(whatsapp_link('Hello ' . setting('site_name') . ', I am interested in the ' . $course['title'] . '. Please share the details.')) ?>" target="_blank" rel="noopener" class="btn btn-wa btn-block" style="margin-top:10px"><?= whatsapp_icon(20) ?> Ask on WhatsApp</a>
      </div>
      <?php include __DIR__ . '/includes/enquiry-form.php'; ?>
    </aside>
  </div>
</section>

<?php if ($related): ?>
<section class="section section-alt">
  <div class="container">
    <div class="section-head center"><span class="eyebrow">Related</span><h2>More <?= e($course['cat_name']) ?> Courses</h2></div>
    <div class="grid g3"><?php foreach ($related as $c) include __DIR__ . '/includes/course-card.php'; ?></div>
  </div>
</section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
