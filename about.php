<?php
require_once __DIR__ . '/includes/functions.php';
$activeNav = 'about';
$pageTitle = 'About Us';
$years = (int) date('Y') - (int) setting('founded_year', '2014');
$values = [
    ['shield', 'Safety First', 'Safe working is taught from day one and checked in every practical session.'],
    ['award',  'Quality Training', 'Theory and practical training in fitting, welding and joining, to recognised codes.'],
    ['users',  'Professionalism', 'We promote best practice and professional conduct at every level of fitting and welding.'],
    ['brief',  'Continuous Growth', 'We encourage training, qualification and continuing professional development.'],
];
$group = [
    ['VESCO-MTO', 'Malaysia · since 1999'],
    ['VESCO Robotic Welding Institute of Technology', 'Visakhapatnam · since 2014'],
    ['VESCO NDT Training and Allied Services', 'India'],
    ['VESCO INNFRA Engineering & Construction Works', 'India'],
    ['VESCO Recruitment & Consultancy', 'Licence No. ' . setting('license_no')],
];
$leaders = [
    ['Mr. Mohan Rao', 'Founder, VESCO', '25+ years of industrial experience in three-way logistics and in supplying qualified fire and safety manpower to offshore rigs, and in medical and pharmacy supply.'],
    ['Mr. Durga Prasad L', 'Proprietor, VESCO Robotic Welding Institute', '12+ years in oil and gas, marine, boilers, nuclear piping and space rocket projects. Founded the institute to supply qualified welders, fitters, fabricators, riggers, scaffolders, electricians, painters, QA/QC and NDT personnel.'],
];
$team = [
    ['M V V B Patrudu', 'Welding', 25],
    ['S. Nanaji', 'QA/QC Welding Inspector', 12],
    ['S. Naresh', 'Pipe & Structural Trainer', 10],
    ['M. Anand', 'Welding Trainer', 10],
    ['Y. Suresh', 'Welding Trainer', 7],
    ['L. Rupa', 'Team Head', 10],
    ['Shreya', 'Recruiting Coordinator', 5],
    ['Lalitha', 'Recruiting Coordinator', 5],
];
require __DIR__ . '/includes/header.php';
page_banner('About ' . setting('site_name'), 'Welding, NDT and QA/QC training and licensed manpower supply in Visakhapatnam since ' . setting('founded_year') . '.', [], [
    'meta' => [['award', 'ISO 9001:2015 certified'], ['check', 'MSME registered'], ['shield', 'ASNT corporate partner']],
]);
?>
<section class="section">
  <div class="container split">
    <div class="media-box reveal">
      <img src="<?= e(asset('img/about.jpg')) ?>" alt="TIG welding practice at the bench" loading="lazy">
      <div class="exp-badge"><strong><?= $years ?>+</strong>Years of training</div>
    </div>
    <div class="reveal">
      <span class="eyebrow">Who We Are</span>
      <h2>Building Skilled Hands for Indian &amp; Global Industry</h2>
      <?php foreach (nl2list(setting('about_text')) as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
      <ul class="ticks">
        <li><?= icon('check', 16) ?><?= number_format((int) setting('stat_deployed')) ?>+ workers placed with overseas clients</li>
        <li><?= icon('check', 16) ?><?= (int) setting('stat_clients') ?>+ client companies in <?= (int) setting('stat_countries') ?> countries</li>
        <li><?= icon('check', 16) ?>9,000 sq ft campus with <?= (int) setting('stat_booths') ?> welding booths and 5 interview cabins</li>
      </ul>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container grid g2">
    <div class="card reveal"><div class="icon-box"><?= icon('flame', 28) ?></div><h3>Our Mission</h3><p><?= e(setting('mission')) ?></p></div>
    <div class="card reveal"><div class="icon-box"><?= icon('star', 28) ?></div><h3>Our Vision</h3><p><?= e(setting('vision')) ?></p></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head center"><span class="eyebrow">VESCO Group</span><h2>Group of Companies</h2><p>Five companies covering training, NDT, engineering works and recruitment.</p></div>
    <div class="group-list">
      <?php foreach ($group as $i => [$name, $note]): ?>
        <div class="group-item reveal"><span class="group-num"><?= $i + 1 ?></span><div><strong><?= e($name) ?></strong><small><?= e($note) ?></small></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head center"><span class="eyebrow">Leadership</span><h2>The People Behind VESCO</h2></div>
    <div class="grid g2">
      <?php foreach ($leaders as [$name, $role, $bio]): ?>
        <div class="card person reveal">
          <div class="person-av" aria-hidden="true"><?= e(strtoupper(substr(preg_replace('/^(Mr|Ms|Mrs|Dr)\.\s*/', '', $name), 0, 1))) ?></div>
          <div><h3><?= e($name) ?></h3><span class="tag"><?= e($role) ?></span><p><?= e($bio) ?></p></div>
        </div>
      <?php endforeach; ?>
    </div>

    <h3 class="center" style="margin:56px 0 22px">Our Team</h3>
    <div class="team-grid">
      <?php foreach ($team as [$name, $role, $yrs]): ?>
        <div class="team-card reveal">
          <div class="person-av sm" aria-hidden="true"><?= e(strtoupper(substr(strrchr(' ' . $name, ' '), 1, 1))) ?></div>
          <strong><?= e($name) ?></strong>
          <span><?= e($role) ?></span>
          <small><?= (int) $yrs ?> years</small>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head center"><span class="eyebrow">Our Objectives</span><h2>What We Stand For</h2></div>
    <div class="grid g4">
      <?php foreach ($values as [$ic, $t, $d]): ?>
        <div class="card reveal"><div class="icon-box"><?= icon($ic, 28) ?></div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/cta.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
