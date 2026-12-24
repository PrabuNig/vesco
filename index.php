<?php
require_once __DIR__ . '/includes/functions.php';
$activeNav = 'home';

$categories   = rows('SELECT * FROM course_categories ORDER BY sort');
$featured     = rows('SELECT c.*, cc.name AS cat_name, cc.icon FROM courses c JOIN course_categories cc ON cc.id=c.category_id WHERE c.status=1 AND c.is_featured=1 ORDER BY cc.sort, c.sort LIMIT 6');
$testimonials = rows('SELECT * FROM testimonials WHERE status=1 ORDER BY sort LIMIT 3');
$faqs         = rows("SELECT * FROM faqs WHERE status=1 AND page='home' ORDER BY sort");
$courseCount  = (int) val('SELECT COUNT(*) FROM courses WHERE status=1');
$years        = (int) date('Y') - (int) setting('founded_year', '2014');
$enqErrors    = process_enquiry('home');

$why = [
    ['users',   'Experienced Trainers',      'Trainers with 7 to 25 years in welding, pipe and structural fitting, and QA/QC welding inspection.'],
    ['flame',   '30 Welding Booths',         'Hands-on practice on 30 TIG & ARC, 10 ARC and 10 MIG/MAG welding machines.'],
    ['shield',  'NDT & Inspection Courses',  'ASNT Level II and III, CSWIP 3.1 & 3.2 and QA/QC welding, with UT, MPI and LPT equipment.'],
    ['home',    'Accommodation Provided',    'Accommodation and utensils are provided for trainees during the course.'],
    ['award',   'ISO 9001:2015 & MSME',      'An ISO 9001:2015 certified, MSME registered institute and a corporate partner of ASNT.'],
    ['brief',   'Licensed Overseas Placement', 'Our own licensed recruitment agency has placed workers with ' . (int) setting('stat_clients') . '+ client companies in ' . (int) setting('stat_countries') . ' countries.'],
];
$process = [
    ['Enquiry', 'Call, visit or apply'], ['Counselling', 'Pick the right course'], ['Theory', 'Codes & drawings'],
    ['Booth Practice', 'Hands-on welding'], ['Trade Test', 'Test like a client would'], ['Certification', 'Get certified'], ['Placement', 'India or abroad'],
];
$industries = ['Oil & Gas Refineries', 'Power Plants', 'Marine & Dockyards', 'Steel Plants', 'EPC Companies', 'Manufacturing', 'Boilers', 'Petrochemical', 'Construction', 'Offshore'];

require __DIR__ . '/includes/header.php';
?>

<section class="hero" style="--hero-img:url('<?= e(asset('img/hero.jpg')) ?>')">
  <div class="container hero-in">
    <div class="hero-copy">
      <span class="badge"><?= icon('flame', 16) ?> Since <?= e(setting('founded_year')) ?> · ISO 9001:2015 · MSME</span>
      <h1>Skilled in our booths.<br> <em>Hired around the world.</em></h1>
      <p class="hero-lead">Welding, pipe fitting and NDT courses in Visakhapatnam, with placement to <?= number_format((int) setting('stat_deployed')) ?>+ jobs in <?= (int) setting('stat_countries') ?> countries.</p>
      <ul class="hero-points">
        <li><?= icon('flame', 20) ?><span><strong><?= (int) setting('stat_booths') ?> welding booths</strong> for practice</span></li>
        <li><?= icon('award', 20) ?><span><strong>ASNT Level II</strong> NDT certification</span></li>
        <li><?= icon('home', 20) ?><span><strong>Accommodation</strong> during training</span></li>
        <li><?= icon('brief', 20) ?><span><strong><?= (int) setting('stat_clients') ?> overseas</strong> client companies</span></li>
      </ul>
      <div class="hero-actions">
        <a href="<?= e(url('courses.php')) ?>" class="btn btn-primary">Explore Courses <?= icon('arrow', 18) ?></a>
        <?php if (setting('brochure')): ?>
          <a href="<?= e(upload_url(setting('brochure'))) ?>" class="btn btn-outline" download="VESCO-Brochure.pdf"><?= icon('download', 18) ?> Brochure</a>
        <?php else: ?>
          <a href="<?= e(whatsapp_link()) ?>" class="btn btn-outline" target="_blank" rel="noopener"><?= whatsapp_icon(20) ?> WhatsApp Us</a>
        <?php endif; ?>
      </div>
      <p class="hero-batch"><span class="dot"></span> <strong>Admissions open</strong> · call <a href="<?= e(tel_link(setting('phone1'))) ?>" style="color:inherit;text-decoration:underline"><?= e(setting('phone1')) ?></a> for the next batch date</p>
    </div>

    <div class="hero-form" id="enquiry">
      <h2>Get free career counselling</h2>
      <p>Tell us what you want to learn. Our counsellor will call you within one working day.</p>
      <?= flashes() ?>
      <?php if ($enqErrors): ?><div class="alert alert-error"><?= implode('<br>', array_map('e', $enqErrors)) ?></div><?php endif; ?>
      <form method="post" action="#enquiry" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="form" value="enquiry">
        <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <label for="h-name">Full name</label>
        <input id="h-name" name="name" required maxlength="120" autocomplete="name" placeholder="Your name" value="<?= e($enqErrors ? post('name') : '') ?>">
        <label for="h-mobile">Mobile number</label>
        <input id="h-mobile" name="mobile" type="tel" inputmode="numeric" required maxlength="15" autocomplete="tel" placeholder="10-digit mobile" value="<?= e($enqErrors ? post('mobile') : '') ?>">
        <label for="h-course">Interested in</label>
        <select id="h-course" name="subject" data-enhance data-search="Search courses…">
          <option value="">Not sure yet: help me choose</option>
          <?php foreach ($categories as $cat): ?>
            <optgroup label="<?= e($cat['name']) ?>">
              <?php foreach (rows('SELECT title, duration FROM courses WHERE status=1 AND category_id=? ORDER BY sort', [$cat['id']]) as $co): ?>
                <option data-meta="<?= e((string) $co['duration']) ?>"<?= $enqErrors && post('subject') === $co['title'] ? ' selected' : '' ?>><?= e($co['title']) ?></option>
              <?php endforeach; ?>
            </optgroup>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-primary btn-block" type="submit">Request a Call Back <?= icon('phone', 18) ?></button>
        <p class="hero-form-note"><?= icon('shield', 14) ?> No spam. We only call about your enquiry.</p>
      </form>
    </div>
  </div>
</section>

<section class="stats">
  <div class="container">
    <div class="stats-grid">
      <div class="stat"><strong data-count="<?= (int) setting('stat_deployed') ?>" data-suffix="+"><?= number_format((int) setting('stat_deployed')) ?>+</strong><span>Workers Placed Abroad</span></div>
      <div class="stat"><strong data-count="<?= (int) setting('stat_clients') ?>" data-suffix="+"><?= number_format((int) setting('stat_clients')) ?>+</strong><span>Overseas Clients</span></div>
      <div class="stat"><strong data-count="<?= (int) setting('stat_countries') ?>" data-suffix=""><?= number_format((int) setting('stat_countries')) ?></strong><span>Countries</span></div>
      <div class="stat"><strong data-count="<?= (int) setting('stat_booths') ?>" data-suffix=""><?= number_format((int) setting('stat_booths')) ?></strong><span>Welding Booths</span></div>
      <div class="stat"><strong data-count="<?= $years ?>" data-suffix="+"><?= number_format($years) ?>+</strong><span>Years of Training</span></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container split">
    <div class="media-box reveal">
      <img src="<?= e(asset('img/about.jpg')) ?>" alt="TIG welding practice at the bench" loading="lazy">
      <div class="exp-badge"><strong><?= $years ?>+</strong>Years of training</div>
    </div>
    <div class="reveal">
      <span class="eyebrow">Since <?= e(setting('founded_year')) ?> · Trusted Training Partner</span>
      <h2>Welding, NDT &amp; Manpower Experts in Visakhapatnam</h2>
      <p><?= e(nl2list(setting('about_text'))[0] ?? '') ?></p>
      <div class="mv-grid">
        <div class="mv"><h4>Our Mission</h4><p><?= e(setting('mission')) ?></p></div>
        <div class="mv"><h4>Our Vision</h4><p><?= e(setting('vision')) ?></p></div>
      </div>
      <a href="<?= e(url('about.php')) ?>" class="btn btn-dark">Learn More About Us</a>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">Why Choose Us</span>
      <h2>Built for Real Industrial Careers</h2>
      <p>Everything at <?= e(setting('site_name')) ?> is built around one goal: getting you selected for industrial jobs in India and abroad.</p>
    </div>
    <div class="grid g3">
      <?php foreach ($why as [$ic, $t, $d]): ?>
        <div class="card reveal"><div class="icon-box"><?= icon($ic, 28) ?></div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row-between">
      <div class="section-head">
        <span class="eyebrow">Our Training Programs</span>
        <h2>Specialised Courses for the Global Industry</h2>
      </div>
      <a href="<?= e(url('courses.php')) ?>" class="btn btn-ghost">View All Courses</a>
    </div>
    <div class="grid <?= count($categories) === 3 ? 'g3' : 'g4' ?>">
      <?php foreach ($categories as $cat): ?>
        <div class="card program reveal">
          <div class="program-top"><?= icon($cat['icon'], 30) ?><h3><?= e($cat['name']) ?></h3></div>
          <div class="program-body">
            <ul class="ticks">
              <?php foreach (nl2list($cat['highlights']) as $h): ?><li><?= icon('check', 16) ?><?= e($h) ?></li><?php endforeach; ?>
            </ul>
            <a class="link-arrow" href="<?= e(url('courses.php?cat=' . urlencode($cat['slug']))) ?>">Explore Courses <?= icon('arrow', 16) ?></a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-dark">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">Training Process</span>
      <h2>From Enrollment to Employment</h2>
      <p>A clear seven-step path that takes you from your first day to your first job.</p>
    </div>
    <div class="process">
      <?php foreach ($process as $i => [$t, $d]): ?>
        <div class="step reveal"><div class="step-num"><?= sprintf('%02d', $i + 1) ?></div><h4><?= e($t) ?></h4><p><?= e($d) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($featured): ?>
<section class="section">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">Popular Courses</span>
      <h2>Most In-Demand Programs</h2>
    </div>
    <div class="grid g3">
      <?php foreach ($featured as $c) include __DIR__ . '/includes/course-card.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section section-alt">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">Industries We Serve</span>
      <h2>Trusted Across Heavy Industry</h2>
    </div>
    <div class="chips">
      <?php foreach ($industries as $ind): ?><span class="chip"><?= icon('factory', 18) ?><?= e($ind) ?></span><?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($testimonials): ?>
<section class="section">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">Testimonials</span>
      <h2>What Our Students Say</h2>
    </div>
    <div class="grid g3">
      <?php foreach ($testimonials as $t) include __DIR__ . '/includes/testimonial-card.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($faqs): ?>
<section class="section section-alt">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">FAQ</span>
      <h2>Frequently Asked Questions</h2>
    </div>
    <div class="faq">
      <?php foreach ($faqs as $i => $f): ?>
        <details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($f['question']) ?></summary><p><?= e($f['answer']) ?></p></details>
      <?php endforeach; ?>
    </div>
    <p class="center" style="margin-top:28px"><a href="<?= e(url('contact.php')) ?>" class="btn btn-ghost">Ask a Question</a></p>
  </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/includes/cta.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
