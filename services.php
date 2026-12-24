<?php
require_once __DIR__ . '/includes/functions.php';
$activeNav  = 'services';
$pageTitle  = 'Services';
$enqErrors  = process_enquiry('service');
$enqTitle   = 'Request a Service';
$services = rows('SELECT * FROM services WHERE status=1 ORDER BY sort');
require __DIR__ . '/includes/header.php';
page_banner('Our Services', 'NDT testing, heat treatment, fabrication and licensed manpower supply for contractors and industries.');
?>
<section class="section">
  <div class="container">
    <div class="grid g3">
      <?php foreach ($services as $s): ?>
        <div class="card reveal"><div class="icon-box"><?= icon($s['icon'], 28) ?></div><h3><?= e($s['title']) ?></h3><p><?= e($s['description']) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="section section-alt">
  <div class="container split" style="align-items:start">
    <div>
      <span class="eyebrow">For Industry</span>
      <h2>Need Skilled Manpower or Corporate Training?</h2>
      <p>Through VESCO Recruitment &amp; Consultancy (Licence No. <?= e(setting('license_no')) ?>) we supply welders, fitters, fabricators, riggers, scaffolders, electricians, painters and blasters, QA/QC and NDT personnel to companies in India and abroad.</p>
      <ul class="ticks">
        <li><?= icon('check', 16) ?>Trade tests in our <?= (int) setting('stat_booths') ?> welding booths, interviews in 5 cabins on campus</li>
        <li><?= icon('check', 16) ?>Specialised alloy welders: titanium, copper, bronze and brass</li>
        <li><?= icon('check', 16) ?><?= number_format((int) setting('stat_deployed')) ?>+ workers supplied to <?= (int) setting('stat_clients') ?>+ clients in <?= (int) setting('stat_countries') ?> countries</li>
      </ul>
    </div>
    <div><?php include __DIR__ . '/includes/enquiry-form.php'; ?></div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
